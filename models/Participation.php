<?php

declare(strict_types=1);

class Participation
{
    public const STATUSES = ['En attente', 'Confirmee', 'Annulee'];

    public function __construct(private PDO $pdo) {}

    public function getByVolunteer(int $volunteerId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id_participation, p.id_benevole, p.id_campagne, p.date_inscription,
                    p.statut, p.commentaire, c.titre, c.`date` AS date_campagne,
                    c.lieu, c.statut AS campagne_statut
             FROM participation p
             INNER JOIN campagne c ON c.id_campagne = p.id_campagne
             WHERE p.id_benevole = :id_benevole
             ORDER BY c.`date` DESC, p.id_participation DESC'
        );
        $stmt->execute(['id_benevole' => $volunteerId]);
        return $stmt->fetchAll();
    }

    public function getHistory(?int $volunteerId = null): array
    {
        $sql = 'SELECT p.id_participation, p.id_benevole, p.id_campagne,
                       p.date_inscription, p.statut, p.commentaire,
                       b.nom, b.prenom, b.email,
                       c.titre, c.lieu, c.`date` AS date_campagne
                FROM participation p
                INNER JOIN benevole b ON b.id_benevole = p.id_benevole
                INNER JOIN campagne c ON c.id_campagne = p.id_campagne';
        $params = [];
        if ($volunteerId !== null) {
            $sql .= ' WHERE p.id_benevole = :id_benevole';
            $params['id_benevole'] = $volunteerId;
        }
        $sql .= ' ORDER BY p.date_inscription DESC, p.id_participation DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id_participation, p.id_benevole, p.id_campagne,
                    p.date_inscription, p.statut, p.commentaire,
                    b.nom, b.prenom, c.titre, c.lieu, c.`date` AS date_campagne,
                    c.statut AS campagne_statut, c.capacite_max
             FROM participation p
             INNER JOIN benevole b ON b.id_benevole = p.id_benevole
             INNER JOIN campagne c ON c.id_campagne = p.id_campagne
             WHERE p.id_participation = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getAvailableCampaigns(int $volunteerId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.id_campagne, c.titre, c.`date`, c.lieu, c.capacite_max,
                    (SELECT COUNT(*) FROM participation p
                     WHERE p.id_campagne = c.id_campagne AND p.statut <> 'Annulee') AS nb_participants
             FROM campagne c
             WHERE c.`date` >= :today
               AND c.statut IN ('Planifiee', 'En cours')
               AND (c.capacite_max IS NULL OR
                    (SELECT COUNT(*) FROM participation p
                     WHERE p.id_campagne = c.id_campagne AND p.statut <> 'Annulee') < c.capacite_max)
               AND NOT EXISTS (
                   SELECT 1 FROM participation p
                   WHERE p.id_campagne = c.id_campagne AND p.id_benevole = :id_benevole
               )
             ORDER BY c.`date`"
        );
        $stmt->execute([
            'today' => $this->today(),
            'id_benevole' => $volunteerId,
        ]);
        return $stmt->fetchAll();
    }

    public function getUpcomingCampaigns(int $excludeCampaignId = 0): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.id_campagne, c.titre, c.`date`, c.lieu, c.capacite_max
             FROM campagne c
             WHERE c.`date` >= :today
               AND c.statut IN ('Planifiee', 'En cours')
               AND c.id_campagne <> :exclude_id
               AND (c.capacite_max IS NULL OR
                    (SELECT COUNT(*) FROM participation p
                     WHERE p.id_campagne = c.id_campagne AND p.statut <> 'Annulee') < c.capacite_max)
             ORDER BY c.`date`"
        );
        $stmt->execute([
            'today' => $this->today(),
            'exclude_id' => $excludeCampaignId,
        ]);
        return $stmt->fetchAll();
    }

    public function join(
        int $volunteerId,
        int $campaignId,
        string $status = 'En attente',
        ?string $comment = null
    ): ?string {
        if (!in_array($status, ['En attente', 'Confirmee'], true)) {
            return 'Le statut initial de la participation est invalide.';
        }
        if ($comment !== null && mb_strlen($comment) > 255) {
            return 'Le commentaire ne doit pas dépasser 255 caractères.';
        }

        $this->pdo->beginTransaction();
        try {
            $campaign = $this->lockCampaign($campaignId);
            $error = $this->validateCampaignForJoin($campaign);
            if ($error !== null) {
                return $this->rollbackWithError($error);
            }
            if (!$this->lockVolunteer($volunteerId)) {
                return $this->rollbackWithError("Ce bénévole n'existe pas.");
            }
            if ($this->findByCampaignAndVolunteer($campaignId, $volunteerId) !== null) {
                return $this->rollbackWithError(
                    'Une participation existe déjà pour ce bénévole et cette campagne; une participation annulée ne peut pas être réactivée par le bénévole.'
                );
            }
            if ($campaign['capacite_max'] !== null) {
                $activeCount = $this->countActiveByCampaign($campaignId);
                if ($activeCount >= (int) $campaign['capacite_max']) {
                    return $this->rollbackWithError('Cette campagne a atteint sa capacité maximale.');
                }
            }
            $conflict = $this->findSameDayConflict($volunteerId, (string) $campaign['date'], $campaignId);
            if ($conflict !== null) {
                return $this->rollbackWithError(
                    'Ce bénévole est déjà inscrit à une autre campagne le même jour.'
                );
            }

            $stmt = $this->pdo->prepare(
                'INSERT INTO participation
                    (id_benevole, id_campagne, date_inscription, statut, commentaire)
                 VALUES (:id_benevole, :id_campagne, :date_inscription, :statut, :commentaire)'
            );
            $stmt->execute([
                'id_benevole' => $volunteerId,
                'id_campagne' => $campaignId,
                'date_inscription' => $this->now(),
                'statut' => $status,
                'commentaire' => $comment,
            ]);
            $this->pdo->commit();
            return null;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function update(
        int $participationId,
        int $campaignId,
        ?int $ownerVolunteerId
    ): ?string {
        $this->pdo->beginTransaction();
        try {
            $participation = $this->getByIdForUpdate($participationId);
            $error = $this->validateMutable($participation, $ownerVolunteerId);
            if ($error !== null) {
                return $this->rollbackWithError($error);
            }
            if ((int) $participation['id_campagne'] === $campaignId) {
                return $this->rollbackWithError(
                    'Veuillez choisir une campagne différente de la campagne actuelle.'
                );
            }

            $campaign = $this->lockCampaign($campaignId);
            $error = $this->validateCampaignForJoin($campaign);
            if ($error !== null) {
                return $this->rollbackWithError($error);
            }
            $volunteerId = (int) $participation['id_benevole'];
            if (!$this->lockVolunteer($volunteerId)) {
                return $this->rollbackWithError("Ce bénévole n'existe pas.");
            }
            if ($this->findByCampaignAndVolunteer($campaignId, $volunteerId) !== null) {
                return $this->rollbackWithError('Ce bénévole possède déjà une participation à cette campagne.');
            }
            if (
                $campaign['capacite_max'] !== null
                && $this->countActiveByCampaign($campaignId) >= (int) $campaign['capacite_max']
            ) {
                return $this->rollbackWithError('Cette campagne a atteint sa capacité maximale.');
            }
            if ($this->findSameDayConflict($volunteerId, (string) $campaign['date'], $campaignId, $participationId)) {
                return $this->rollbackWithError(
                    'Ce bénévole est déjà inscrit à une autre campagne le même jour.'
                );
            }

            $sql = 'UPDATE participation SET id_campagne = :id_campagne';
            if ($ownerVolunteerId !== null) {
                $sql .= ", statut = 'En attente'";
            }
            $sql .= ' WHERE id_participation = :id_participation';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'id_campagne' => $campaignId,
                'id_participation' => $participationId,
            ]);
            $this->pdo->commit();
            return null;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function cancel(int $participationId, ?int $ownerVolunteerId): ?string
    {
        $this->pdo->beginTransaction();
        try {
            $participation = $this->getByIdForUpdate($participationId);
            $error = $this->validateMutable($participation, $ownerVolunteerId);
            if ($error !== null) {
                return $this->rollbackWithError($error);
            }
            $this->lockCampaign((int) $participation['id_campagne']);
            if (!$this->lockVolunteer((int) $participation['id_benevole'])) {
                return $this->rollbackWithError("Ce bénévole n'existe pas.");
            }
            $stmt = $this->pdo->prepare(
                "UPDATE participation SET statut = 'Annulee'
                 WHERE id_participation = :id AND statut <> 'Annulee'"
            );
            $stmt->execute(['id' => $participationId]);
            if ($stmt->rowCount() === 0) {
                return $this->rollbackWithError('Cette participation est déjà annulée.');
            }
            $this->pdo->commit();
            return null;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function updateStatus(int $participationId, string $status): ?string
    {
        if (!in_array($status, self::STATUSES, true)) {
            return 'Statut de participation invalide.';
        }
        $this->pdo->beginTransaction();
        try {
            $participation = $this->getByIdForUpdate($participationId);
            if ($participation === null) {
                return $this->rollbackWithError('Participation introuvable.');
            }
            if ($participation['date_campagne'] < $this->today()) {
                return $this->rollbackWithError(
                    'Une participation à une campagne passée ne peut pas être modifiée.'
                );
            }

            $campaign = $this->lockCampaign((int) $participation['id_campagne']);
            if (!$this->lockVolunteer((int) $participation['id_benevole'])) {
                return $this->rollbackWithError("Ce bénévole n'existe pas.");
            }
            if ($status !== 'Annulee' && $participation['statut'] === 'Annulee') {
                $error = $this->validateCampaignForJoin($campaign);
                if ($error !== null) {
                    return $this->rollbackWithError($error);
                }
                if (
                    $campaign['capacite_max'] !== null
                    && $this->countActiveByCampaign((int) $participation['id_campagne'])
                        >= (int) $campaign['capacite_max']
                ) {
                    return $this->rollbackWithError('Cette campagne a atteint sa capacité maximale.');
                }
                if (
                    $this->findSameDayConflict(
                        (int) $participation['id_benevole'],
                        (string) $campaign['date'],
                        (int) $participation['id_campagne'],
                        $participationId
                    )
                ) {
                    return $this->rollbackWithError(
                        'Ce bénévole est déjà inscrit à une autre campagne le même jour.'
                    );
                }
            }

            $stmt = $this->pdo->prepare(
                'UPDATE participation SET statut = :statut WHERE id_participation = :id'
            );
            $stmt->execute(['statut' => $status, 'id' => $participationId]);
            $this->pdo->commit();
            return null;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function deleteAdmin(int $participationId): ?string
    {
        $this->pdo->beginTransaction();
        try {
            $participation = $this->getByIdForUpdate($participationId);
            if ($participation === null) {
                return $this->rollbackWithError('Participation introuvable.');
            }
            if ($participation['date_campagne'] < $this->today()) {
                return $this->rollbackWithError(
                    'Une participation à une campagne passée ne peut pas être supprimée.'
                );
            }
            $this->lockCampaign((int) $participation['id_campagne']);
            $stmt = $this->pdo->prepare(
                'DELETE FROM participation WHERE id_participation = :id'
            );
            $stmt->execute(['id' => $participationId]);
            $this->pdo->commit();
            return null;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    private function countActiveByCampaign(int $campaignId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM participation
             WHERE id_campagne = :id AND statut <> 'Annulee'"
        );
        $stmt->execute(['id' => $campaignId]);
        return (int) $stmt->fetchColumn();
    }

    private function findByCampaignAndVolunteer(int $campaignId, int $volunteerId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_participation, statut FROM participation
             WHERE id_campagne = :campaign AND id_benevole = :volunteer
             LIMIT 1'
        );
        $stmt->execute(['campaign' => $campaignId, 'volunteer' => $volunteerId]);
        return $stmt->fetch() ?: null;
    }

    private function findSameDayConflict(
        int $volunteerId,
        string $date,
        int $excludeCampaignId,
        int $excludeParticipationId = 0
    ): ?array {
        $stmt = $this->pdo->prepare(
            "SELECT p.id_participation
             FROM participation p
             JOIN campagne c ON c.id_campagne = p.id_campagne
             WHERE p.id_benevole = :volunteer
               AND p.statut <> 'Annulee'
               AND c.`date` = :campaign_date
               AND c.id_campagne <> :exclude_campaign
               AND p.id_participation <> :exclude_participation
               AND c.statut NOT IN ('Terminee', 'Annulee')
             LIMIT 1"
        );
        $stmt->execute([
            'volunteer' => $volunteerId,
            'campaign_date' => $date,
            'exclude_campaign' => $excludeCampaignId,
            'exclude_participation' => $excludeParticipationId,
        ]);
        return $stmt->fetch() ?: null;
    }

    private function lockCampaign(int $campaignId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_campagne, `date`, statut, capacite_max
             FROM campagne WHERE id_campagne = :id FOR UPDATE'
        );
        $stmt->execute(['id' => $campaignId]);
        return $stmt->fetch() ?: null;
    }

    private function lockVolunteer(int $volunteerId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_benevole FROM benevole WHERE id_benevole = :id FOR UPDATE'
        );
        $stmt->execute(['id' => $volunteerId]);
        return (bool) $stmt->fetchColumn();
    }

    private function getByIdForUpdate(int $participationId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id_participation, p.id_benevole, p.id_campagne,
                    p.statut, c.`date` AS date_campagne
             FROM participation p
             JOIN campagne c ON c.id_campagne = p.id_campagne
             WHERE p.id_participation = :id FOR UPDATE'
        );
        $stmt->execute(['id' => $participationId]);
        return $stmt->fetch() ?: null;
    }

    private function validateCampaignForJoin(?array $campaign): ?string
    {
        if ($campaign === null) {
            return 'Veuillez choisir une campagne valide.';
        }
        if ($campaign['date'] < $this->today()) {
            return 'Cette campagne est déjà passée : inscription impossible.';
        }
        if (in_array($campaign['statut'], ['Terminee', 'Annulee'], true)) {
            return 'Cette campagne est terminée ou annulée.';
        }
        return null;
    }

    private function validateMutable(?array $participation, ?int $ownerVolunteerId): ?string
    {
        if ($participation === null) {
            return 'Participation introuvable.';
        }
        if (
            $ownerVolunteerId !== null
            && (int) $participation['id_benevole'] !== $ownerVolunteerId
        ) {
            return 'Vous ne pouvez agir que sur vos propres participations.';
        }
        if ($participation['date_campagne'] < $this->today()) {
            return 'Cette campagne est déjà passée : la participation ne peut plus être modifiée ni annulée.';
        }
        if ($participation['statut'] === 'Annulee') {
            return 'Cette participation est annulée et ne peut pas être réactivée par un bénévole.';
        }
        return null;
    }

    private function rollbackWithError(string $message): string
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        return $message;
    }

    private function today(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
    }

    private function now(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d H:i:s');
    }
}

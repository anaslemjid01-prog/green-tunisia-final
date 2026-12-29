<?php

declare(strict_types=1);

class Participation
{
    public function __construct(private PDO $pdo) {}

    public function getByVolunteer(int $volunteerId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id_participation, p.id_benevole, p.id_campagne, p.date_inscription,
                    c.titre, c.`date` AS date_campagne, c.lieu
             FROM participation p
             INNER JOIN campagne c ON c.id_campagne = p.id_campagne
             WHERE p.id_benevole = :id_benevole
             ORDER BY c.`date` DESC'
        );
        $stmt->execute(['id_benevole' => $volunteerId]);
        return $stmt->fetchAll();
    }

    public function getHistory(?int $volunteerId = null): array
    {
        $sql = 'SELECT p.id_participation, p.date_inscription,
                       b.id_benevole, b.nom, b.prenom, b.email,
                       c.id_campagne, c.titre, c.lieu, c.`date` AS date_campagne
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
            'SELECT p.id_participation, p.id_benevole, p.id_campagne, p.date_inscription,
                    b.nom, b.prenom, c.titre, c.lieu, c.`date` AS date_campagne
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
            'SELECT c.id_campagne, c.titre, c.`date`, c.lieu
             FROM campagne c
             WHERE c.`date` >= :today
               AND NOT EXISTS (
                   SELECT 1 FROM participation p
                   WHERE p.id_campagne = c.id_campagne AND p.id_benevole = :id_benevole
               )
             ORDER BY c.`date`'
        );
        $stmt->execute([
            'today' => $this->today(),
            'id_benevole' => $volunteerId,
        ]);
        return $stmt->fetchAll();
    }

    public function getUpcomingCampaigns(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_campagne, titre, `date`, lieu
             FROM campagne
             WHERE `date` >= :today
             ORDER BY `date`'
        );
        $stmt->execute(['today' => $this->today()]);
        return $stmt->fetchAll();
    }

    public function join(int $volunteerId, int $campaignId): ?string
    {
        $error = $this->validateJoin($volunteerId, $campaignId);
        if ($error !== null) {
            return $error;
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO participation (id_benevole, id_campagne, date_inscription)
             VALUES (:id_benevole, :id_campagne, :date_inscription)'
        );
        $stmt->execute([
            'id_benevole' => $volunteerId,
            'id_campagne' => $campaignId,
            'date_inscription' => $this->now(),
        ]);
        return null;
    }

    public function update(
        int $participationId,
        int $campaignId,
        ?int $ownerVolunteerId
    ): ?string {
        $participation = $this->getById($participationId);
        $error = $this->validateMutable($participation, $ownerVolunteerId);
        if ($error !== null) {
            return $error;
        }
        if ((int) $participation['id_campagne'] === $campaignId) {
            return 'Veuillez choisir une campagne différente de la campagne actuelle.';
        }

        $error = $this->validateJoin(
            (int) $participation['id_benevole'],
            $campaignId,
            $participationId
        );
        if ($error !== null) {
            return $error;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE participation SET id_campagne = :id_campagne
             WHERE id_participation = :id_participation'
        );
        $stmt->execute([
            'id_campagne' => $campaignId,
            'id_participation' => $participationId,
        ]);
        return null;
    }

    public function cancel(int $participationId, ?int $ownerVolunteerId): ?string
    {
        $error = $this->validateMutable($this->getById($participationId), $ownerVolunteerId);
        if ($error !== null) {
            return $error;
        }

        $stmt = $this->pdo->prepare(
            'DELETE FROM participation WHERE id_participation = :id_participation'
        );
        $stmt->execute(['id_participation' => $participationId]);
        return null;
    }

    private function validateJoin(
        int $volunteerId,
        int $campaignId,
        ?int $excludeParticipationId = null
    ): ?string {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM benevole WHERE id_benevole = :id');
        $stmt->execute(['id' => $volunteerId]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "Ce bénévole n'existe pas.";
        }

        $stmt = $this->pdo->prepare('SELECT `date` FROM campagne WHERE id_campagne = :id');
        $stmt->execute(['id' => $campaignId]);
        $campaign = $stmt->fetch();
        if (!$campaign) {
            return 'Veuillez choisir une campagne valide.';
        }
        if ($campaign['date'] < $this->today()) {
            return 'Cette campagne est déjà passée : inscription impossible.';
        }

        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM participation
             WHERE id_benevole = :id_benevole AND id_campagne = :id_campagne
               AND id_participation <> :exclude_id'
        );
        $stmt->execute([
            'id_benevole' => $volunteerId,
            'id_campagne' => $campaignId,
            'exclude_id' => $excludeParticipationId ?? 0,
        ]);
        if ((int) $stmt->fetchColumn() > 0) {
            return 'Ce bénévole est déjà inscrit à cette campagne.';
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
        return null;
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

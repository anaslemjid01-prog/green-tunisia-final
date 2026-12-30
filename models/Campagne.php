<?php

declare(strict_types=1);

class Campagne
{
    public const TYPES = ['Nettoyage', 'Plantation', 'Sensibilisation'];
    public const STATUSES = ['Planifiee', 'En cours', 'Terminee', 'Annulee'];

    public function __construct(private PDO $pdo) {}

    public function search(array $filters): array
    {
        $where = [];
        $params = [];
        $query = trim((string) ($filters['query'] ?? ''));
        if ($query !== '') {
            $where[] = '(c.titre LIKE :titre OR c.lieu LIKE :lieu
                         OR c.objectif LIKE :objectif OR c.description LIKE :description)';
            $term = '%' . $query . '%';
            $params['titre'] = $term;
            $params['lieu'] = $term;
            $params['objectif'] = $term;
            $params['description'] = $term;
        }

        $type = $filters['type'] ?? '';
        if (is_string($type) && in_array($type, self::TYPES, true)) {
            $where[] = 'c.type_campagne = :type';
            $params['type'] = $type;
        }

        $status = $filters['status'] ?? '';
        if (is_string($status) && in_array($status, self::STATUSES, true)) {
            $where[] = 'c.statut = :status';
            $params['status'] = $status;
        }

        if (!empty($filters['upcoming'])) {
            $where[] = "c.`date` >= :today AND c.statut IN ('Planifiee', 'En cours')
                AND (c.capacite_max IS NULL OR
                     (SELECT COUNT(*) FROM participation p
                      WHERE p.id_campagne = c.id_campagne AND p.statut <> 'Annulee') < c.capacite_max)";
            $params['today'] = $this->today();
        }

        $sql = $this->selectWithCounts();
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY c.`date` ASC, c.id_campagne DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return array_map([$this, 'addAvailability'], $stmt->fetchAll());
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            $this->selectWithCounts() . ' WHERE c.id_campagne = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->addAvailability($row) : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO campagne
                (titre, description, `date`, lieu, objectif, type_campagne, capacite_max, statut)
             VALUES
                (:titre, :description, :date, :lieu, :objectif, :type_campagne, :capacite_max, :statut)'
        );
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $this->pdo->beginTransaction();
        try {
            $lock = $this->pdo->prepare(
                'SELECT id_campagne FROM campagne WHERE id_campagne = :id FOR UPDATE'
            );
            $lock->execute(['id' => $id]);
            if (!$lock->fetch()) {
                $this->pdo->rollBack();
                return false;
            }
            if (
                $data['capacite_max'] !== null
                && $this->countActiveParticipants($id) > (int) $data['capacite_max']
            ) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare(
                'UPDATE campagne
                 SET titre = :titre, description = :description, `date` = :date,
                     lieu = :lieu, objectif = :objectif, type_campagne = :type_campagne,
                     capacite_max = :capacite_max, statut = :statut
                 WHERE id_campagne = :id'
            );
            $updated = $stmt->execute($data + ['id' => $id]);
            $this->pdo->commit();
            return $updated;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM campagne WHERE id_campagne = :id');
        return $stmt->execute(['id' => $id]) && $stmt->rowCount() > 0;
    }

    public function countActiveParticipants(int $campaignId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM participation
             WHERE id_campagne = :id AND statut <> 'Annulee'"
        );
        $stmt->execute(['id' => $campaignId]);
        return (int) $stmt->fetchColumn();
    }

    public function getStats(): array
    {
        $today = $this->today();
        $totals = $this->pdo->prepare(
            "SELECT COUNT(*) AS total,
                    SUM(CASE WHEN `date` >= :today
                        AND statut IN ('Planifiee', 'En cours') THEN 1 ELSE 0 END) AS active
             FROM campagne"
        );
        $totals->execute(['today' => $today]);
        $summary = $totals->fetch();

        $participations = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM participation WHERE statut <> 'Annulee'"
        )->fetchColumn();
        $pending = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM participation WHERE statut = 'En attente'"
        )->fetchColumn();

        $capacityStmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(capacite_max), 0)
             FROM campagne
             WHERE `date` >= :today AND statut IN ('Planifiee', 'En cours')
               AND capacite_max IS NOT NULL"
        );
        $capacityStmt->execute(['today' => $today]);
        $capacity = (int) $capacityStmt->fetchColumn();

        $activeParticipantStmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM participation p
             JOIN campagne c ON c.id_campagne = p.id_campagne
             WHERE p.statut <> 'Annulee'
               AND c.`date` >= :today AND c.statut IN ('Planifiee', 'En cours')"
        );
        $activeParticipantStmt->execute(['today' => $today]);
        $activeParticipants = (int) $activeParticipantStmt->fetchColumn();

        $byType = $this->pdo->query(
            "SELECT COALESCE(c.type_campagne, 'Autre') AS type_campagne,
                    COUNT(DISTINCT c.id_campagne) AS campaigns,
                    COUNT(CASE WHEN p.statut <> 'Annulee' THEN 1 END) AS participants
             FROM campagne c
             LEFT JOIN participation p ON p.id_campagne = c.id_campagne
             GROUP BY c.type_campagne"
        )->fetchAll();

        return [
            'total' => (int) ($summary['total'] ?? 0),
            'active' => (int) ($summary['active'] ?? 0),
            'participations' => $participations,
            'pending' => $pending,
            'capacity' => $capacity,
            'fill_rate' => $capacity > 0
                ? (int) min(100, round($activeParticipants * 100 / $capacity))
                : 0,
            'by_type' => $byType,
        ];
    }

    private function selectWithCounts(): string
    {
        return "SELECT c.*,
                       (SELECT COUNT(*) FROM participation p
                        WHERE p.id_campagne = c.id_campagne AND p.statut <> 'Annulee') AS nb_participants,
                       (SELECT COUNT(*) FROM participation p
                        WHERE p.id_campagne = c.id_campagne AND p.statut = 'En attente') AS nb_en_attente
                FROM campagne c";
    }

    private function addAvailability(array $row): array
    {
        $row['nb_participants'] = (int) $row['nb_participants'];
        $row['nb_en_attente'] = (int) $row['nb_en_attente'];
        $row['capacite_max'] = $row['capacite_max'] !== null
            ? (int) $row['capacite_max']
            : null;
        $row['places_restantes'] = $row['capacite_max'] === null
            ? null
            : max(0, $row['capacite_max'] - $row['nb_participants']);
        $row['est_complete'] = $row['capacite_max'] !== null
            && $row['nb_participants'] >= $row['capacite_max'];
        return $row;
    }

    private function today(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
    }
}

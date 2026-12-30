<?php

declare(strict_types=1);

class Don
{
    public function __construct(private PDO $pdo) {}

    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT d.*, dn.nom AS donateur_nom, dn.email AS donateur_email,
                    dn.telephone AS donateur_telephone
             FROM don d
             JOIN donateur dn ON dn.id_donateur = d.id_donateur
             ORDER BY d.date_don DESC, d.id_don DESC'
        )->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM don WHERE id_don = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getTopDonors(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT dn.id_donateur, dn.nom, SUM(d.montant) AS total_montant
             FROM donateur dn
             JOIN don d ON d.id_donateur = dn.id_donateur
             GROUP BY dn.id_donateur, dn.nom
             ORDER BY total_montant DESC, dn.id_donateur ASC
             LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO don (montant, date_don, type_don, id_donateur)
             VALUES (:montant, :date_don, :type_don, :id_donateur)'
        );
        $stmt->execute([
            'montant' => $data['montant'],
            'date_don' => $data['date_don'],
            'type_don' => $data['type_don'],
            'id_donateur' => $data['id_donateur'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE don
             SET montant = :montant, date_don = :date_don,
                 type_don = :type_don, id_donateur = :id_donateur
             WHERE id_don = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'montant' => $data['montant'],
            'date_don' => $data['date_don'],
            'type_don' => $data['type_don'],
            'id_donateur' => $data['id_donateur'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM don WHERE id_don = :id');
        return $stmt->execute(['id' => $id]);
    }
}

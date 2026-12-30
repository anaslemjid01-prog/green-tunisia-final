<?php

declare(strict_types=1);

class Donateur
{
    public function __construct(private PDO $pdo) {}

    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT dn.id_donateur, dn.nom, dn.email, dn.telephone,
                    COUNT(d.id_don) AS don_count
             FROM donateur dn
             LEFT JOIN don d ON d.id_donateur = dn.id_donateur
             GROUP BY dn.id_donateur, dn.nom, dn.email, dn.telephone
             ORDER BY dn.nom, dn.id_donateur'
        )->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM donateur WHERE id_donateur = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM donateur
             WHERE email = :email
             ORDER BY id_donateur ASC
             LIMIT 1'
        );
        $stmt->execute(['email' => strtolower(trim($email))]);
        return $stmt->fetch() ?: null;
    }

    public function getDonationCount(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM don WHERE id_donateur = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO donateur (nom, email, telephone)
             VALUES (:nom, :email, :telephone)'
        );
        $stmt->execute($this->parameters($data));
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $params = $this->parameters($data);
        $params['id'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE donateur
             SET nom = :nom, email = :email, telephone = :telephone
             WHERE id_donateur = :id'
        );
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM donateur WHERE id_donateur = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function parameters(array $data): array
    {
        return [
            'nom' => trim($data['nom']),
            'email' => trim($data['email']) !== '' ? strtolower(trim($data['email'])) : null,
            'telephone' => trim($data['telephone']) !== '' ? trim($data['telephone']) : null,
        ];
    }
}

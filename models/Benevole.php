<?php

declare(strict_types=1);

class Benevole
{
    public function __construct(private PDO $pdo) {}

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO benevole (nom, prenom, email, telephone, id_user)
             VALUES (:nom, :prenom, :email, :telephone, :id_user)'
        );
        $stmt->execute($this->parameters($data));
        return (int) $this->pdo->lastInsertId();
    }

    public function getAll(string $search = ''): array
    {
        $search = trim($search);
        $sql = "SELECT b.id_benevole, b.nom, b.prenom, b.email, b.telephone, b.id_user,
                       COUNT(CASE WHEN p.statut <> 'Annulee' THEN p.id_participation END) AS nb_participations
                FROM benevole b
                LEFT JOIN participation p ON p.id_benevole = b.id_benevole";
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE b.nom LIKE :nom OR b.prenom LIKE :prenom
                      OR b.email LIKE :email OR b.telephone LIKE :telephone';
            $term = '%' . trim($search) . '%';
            $params = [
                'nom' => $term,
                'prenom' => $term,
                'email' => $term,
                'telephone' => $term,
            ];
        }
        $sql .= ' GROUP BY b.id_benevole, b.nom, b.prenom, b.email, b.telephone, b.id_user
                  ORDER BY b.nom, b.prenom';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM benevole WHERE id_benevole = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM benevole WHERE id_user = :id_user');
        $stmt->execute(['id_user' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function update(int $id, array $data): bool
    {
        $params = $this->parameters($data);
        unset($params['id_user']); // a profile edit never changes the linked account
        $params['id'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE benevole
             SET nom = :nom, prenom = :prenom, email = :email,
                 telephone = :telephone
             WHERE id_benevole = :id'
        );
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM benevole WHERE id_benevole = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function parameters(array $data): array
    {
        return [
            'nom' => trim($data['nom']),
            'prenom' => trim($data['prenom']),
            'email' => strtolower(trim($data['email'])),
            'telephone' => isset($data['telephone']) && trim($data['telephone']) !== ''
                ? trim($data['telephone'])
                : null,
            'id_user' => isset($data['id_user']) && $data['id_user'] !== ''
                ? (int) $data['id_user']
                : null,
        ];
    }
}

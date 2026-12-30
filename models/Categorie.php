<?php

declare(strict_types=1);

class Categorie
{
    public function __construct(private PDO $pdo) {}

    public function getAll(): array
    {
        return $this->pdo->query('SELECT * FROM categorie ORDER BY nom')->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categorie WHERE id_categorie = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getArticleCount(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM article WHERE id_categorie = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO categorie (nom, description) VALUES (:nom, :description)'
        );
        $stmt->execute([
            'nom' => $data['nom'],
            'description' => $data['description'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE categorie SET nom = :nom, description = :description
             WHERE id_categorie = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'nom' => $data['nom'],
            'description' => $data['description'],
        ]);
    }

    public function delete(int $id): bool
    {
        if ($this->getArticleCount($id) > 0) {
            return false;
        }
        $stmt = $this->pdo->prepare('DELETE FROM categorie WHERE id_categorie = :id');
        return $stmt->execute(['id' => $id]);
    }
}

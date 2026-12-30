<?php

declare(strict_types=1);

class Commentaire
{
    public function __construct(private PDO $pdo) {}

    public function getByArticle(int $articleId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM commentaire
             WHERE id_article = :article_id
             ORDER BY id_commentaire DESC'
        );
        $stmt->execute(['article_id' => $articleId]);
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT m.*, a.titre
             FROM commentaire m
             JOIN article a ON a.id_article = m.id_article
             ORDER BY m.id_commentaire DESC'
        )->fetchAll();
    }

    public function create(int $articleId, string $author, string $content): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO commentaire (id_article, auteur, contenu)
             VALUES (:article_id, :author, :content)'
        );
        $stmt->execute([
            'article_id' => $articleId,
            'author' => $author,
            'content' => $content,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM commentaire WHERE id_commentaire = :id');
        return $stmt->execute(['id' => $id]) && $stmt->rowCount() > 0;
    }
}

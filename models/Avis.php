<?php

declare(strict_types=1);

class Avis
{
    public function __construct(private PDO $pdo) {}

    public function getSummary(int $articleId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(AVG(note), 0) AS moyenne, COUNT(*) AS total
             FROM avis WHERE id_article = :article_id'
        );
        $stmt->execute(['article_id' => $articleId]);
        return $stmt->fetch();
    }

    public function getForVisitor(int $articleId, string $visitorId): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT note FROM avis WHERE id_article = :article_id AND visiteur = :visitor'
        );
        $stmt->execute(['article_id' => $articleId, 'visitor' => $visitorId]);
        return (int) $stmt->fetchColumn();
    }

    public function save(int $articleId, string $visitorId, int $rating): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO avis (id_article, visiteur, note)
             VALUES (:article_id, :visitor, :note)
             ON DUPLICATE KEY UPDATE note = VALUES(note)'
        );
        return $stmt->execute([
            'article_id' => $articleId,
            'visitor' => $visitorId,
            'note' => $rating,
        ]);
    }
}

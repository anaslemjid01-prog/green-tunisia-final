<?php

declare(strict_types=1);

class Article
{
    public function __construct(private PDO $pdo) {}

    public function getAll(): array
    {
        return $this->pdo->query(
            $this->articleSelect() . ' ORDER BY a.date_publication DESC, a.id_article DESC'
        )->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            $this->articleSelect() . ' WHERE a.id_article = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByCategory(int $categoryId, int $excludeId = 0, int $limit = 3): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.id_article, a.titre, a.contenu, a.date_publication, a.image,
                    a.vues, c.nom AS nom_categorie,
                    (SELECT COALESCE(AVG(v.note), 0) FROM avis v WHERE v.id_article = a.id_article) AS moyenne,
                    (SELECT COUNT(*) FROM avis v WHERE v.id_article = a.id_article) AS nb_avis
             FROM article a
             JOIN categorie c ON c.id_categorie = a.id_categorie
             WHERE a.id_categorie = :category AND a.id_article <> :exclude
             ORDER BY a.date_publication DESC, a.id_article DESC
             LIMIT :limit'
        );
        $stmt->bindValue('category', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('exclude', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search(array $filters): array
    {
        $where = [];
        $params = [];
        if ($filters['query'] !== '') {
            $like = '%' . addcslashes($filters['query'], '%_\\') . '%';
            $where[] = '(a.titre LIKE :title OR a.contenu LIKE :content)';
            $params['title'] = $like;
            $params['content'] = $like;
        }
        if ($filters['category'] > 0) {
            $where[] = 'a.id_categorie = :category';
            $params['category'] = $filters['category'];
        }
        if ($filters['rating'] > 0) {
            $where[] = '(SELECT COALESCE(AVG(v.note), 0) FROM avis v WHERE v.id_article = a.id_article) >= :rating';
            $params['rating'] = $filters['rating'];
        }
        if ($filters['period'] > 0) {
            $since = new DateTimeImmutable(
                '-' . $filters['period'] . ' days',
                new DateTimeZone('Africa/Tunis')
            );
            $where[] = 'a.date_publication >= :since';
            $params['since'] = $since->format('Y-m-d');
        }

        $sorts = [
            'recent' => 'a.date_publication DESC',
            'oldest' => 'a.date_publication ASC',
            'rating' => 'moyenne DESC, nb_avis DESC',
            'views' => 'a.vues DESC',
            'comments' => 'nb_commentaires DESC',
        ];
        $sql = $this->articleSelect();
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY ' . ($sorts[$filters['sort']] ?? $sorts['recent'])
            . ', a.id_article DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function addView(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE article SET vues = vues + 1 WHERE id_article = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO article (titre, contenu, date_publication, image, id_categorie)
             VALUES (:titre, :contenu, :date_publication, :image, :id_categorie)'
        );
        $stmt->execute([
            'titre' => $data['titre'],
            'contenu' => $data['contenu'],
            'date_publication' => $data['date_publication'],
            'image' => $data['image'],
            'id_categorie' => $data['id_categorie'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE article
             SET titre = :titre, contenu = :contenu, date_publication = :date_publication,
                 image = :image, id_categorie = :id_categorie
             WHERE id_article = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'titre' => $data['titre'],
            'contenu' => $data['contenu'],
            'date_publication' => $data['date_publication'],
            'image' => $data['image'],
            'id_categorie' => $data['id_categorie'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM article WHERE id_article = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function articleSelect(): string
    {
        return 'SELECT a.*, c.nom AS nom_categorie,
                       (SELECT COALESCE(AVG(v.note), 0) FROM avis v WHERE v.id_article = a.id_article) AS moyenne,
                       (SELECT COUNT(*) FROM avis v WHERE v.id_article = a.id_article) AS nb_avis,
                       (SELECT COUNT(*) FROM commentaire m WHERE m.id_article = a.id_article) AS nb_commentaires
                FROM article a
                JOIN categorie c ON c.id_categorie = a.id_categorie';
    }
}

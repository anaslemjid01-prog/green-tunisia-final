<?php

declare(strict_types=1);

class CommentaireController
{
    public function __construct(
        private Commentaire $commentaires,
        private Article $articles
    ) {}

    public function manage(): void
    {
        $commentaires = $this->commentaires->getAll();
        require __DIR__ . '/../views/commentaires/manage.php';
    }

    public function storePublic(): void
    {
        $articleId = $this->postId('id_article');
        $redirectTo = '/?page=article&id=' . $articleId;
        if (!$this->validCsrf($redirectTo)) {
            return;
        }
        if ($articleId <= 0 || !$this->articles->getById($articleId)) {
            flash('error', 'Article introuvable.');
            redirect('/?page=articles');
        }
        if (!empty($_POST['site_web'])) {
            redirect($redirectTo);
        }

        $author = is_string($_POST['auteur'] ?? null) ? trim($_POST['auteur']) : '';
        $content = is_string($_POST['contenu'] ?? null) ? trim($_POST['contenu']) : '';
        if (mb_strlen($author) < 2 || mb_strlen($author) > 60) {
            flash('error', 'Le nom doit contenir entre 2 et 60 caractères.');
            redirect($redirectTo);
        }
        if (mb_strlen($content) < 3 || mb_strlen($content) > 1000) {
            flash('error', 'Le commentaire doit contenir entre 3 et 1000 caractères.');
            redirect($redirectTo);
        }
        if ($this->commentaires->create($articleId, $author, $content) <= 0) {
            flash('error', 'Le commentaire n’a pas pu être publié.');
            redirect($redirectTo);
        }
        flash('success', 'Commentaire publié.');
        redirect($redirectTo);
    }

    public function delete(): void
    {
        if (!$this->validCsrf('/?page=gestion_commentaires')) {
            return;
        }
        $id = $this->postId('id_commentaire');
        if ($id <= 0 || !$this->commentaires->delete($id)) {
            flash('error', 'Le commentaire est introuvable ou n’a pas pu être supprimé.');
        } else {
            flash('success', 'Commentaire supprimé.');
        }
        redirect('/?page=gestion_commentaires');
    }

    private function validCsrf(string $redirectTo): bool
    {
        if (csrf_verify()) {
            return true;
        }
        flash('error', 'Jeton CSRF invalide. Veuillez réessayer.');
        redirect($redirectTo);
    }

    private function postId(string $key): int
    {
        $value = filter_var($_POST[$key] ?? 0, FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : 0;
    }
}

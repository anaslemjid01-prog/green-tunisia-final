<?php

declare(strict_types=1);

class CategorieController
{
    public function __construct(private Categorie $categories) {}

    public function manage(): void
    {
        $categories = $this->categories->getAll();
        $articleCounts = [];
        foreach ($categories as $category) {
            $articleCounts[(int) $category['id_categorie']] =
                $this->categories->getArticleCount((int) $category['id_categorie']);
        }
        require __DIR__ . '/../views/categories/manage.php';
    }

    public function create(): void
    {
        if (!$this->validCsrf()) {
            return;
        }
        $data = $this->validatedData($_POST);
        if ($data === null) {
            redirect('/?page=gestion_categories');
        }
        if ($this->categories->create($data) <= 0) {
            flash('error', 'La catégorie n’a pas pu être ajoutée.');
            redirect('/?page=gestion_categories');
        }
        flash('success', 'Catégorie ajoutée.');
        redirect('/?page=gestion_categories');
    }

    public function update(): void
    {
        if (!$this->validCsrf()) {
            return;
        }
        $id = $this->postId();
        if ($id <= 0 || !$this->categories->getById($id)) {
            flash('error', 'Catégorie introuvable.');
            redirect('/?page=gestion_categories');
        }
        $data = $this->validatedData($_POST);
        if ($data === null) {
            redirect('/?page=gestion_categories');
        }
        if (!$this->categories->update($id, $data)) {
            flash('error', 'La catégorie n’a pas pu être modifiée.');
            redirect('/?page=gestion_categories');
        }
        flash('success', 'Catégorie modifiée.');
        redirect('/?page=gestion_categories');
    }

    public function delete(): void
    {
        if (!$this->validCsrf()) {
            return;
        }
        $id = $this->postId();
        if ($id <= 0 || !$this->categories->getById($id)) {
            flash('error', 'Catégorie introuvable.');
        } elseif ($this->categories->getArticleCount($id) > 0) {
            flash('error', 'Suppression impossible : cette catégorie contient encore des articles.');
        } elseif (!$this->categories->delete($id)) {
            flash('error', 'La catégorie n’a pas pu être supprimée.');
        } else {
            flash('success', 'Catégorie supprimée.');
        }
        redirect('/?page=gestion_categories');
    }

    private function validatedData(array $input): ?array
    {
        $name = is_string($input['nom'] ?? null) ? trim($input['nom']) : '';
        $description = is_string($input['description'] ?? null)
            ? trim($input['description'])
            : '';
        if ($name === '' || mb_strlen($name) > 100) {
            flash('error', 'Le nom de la catégorie est obligatoire et limité à 100 caractères.');
            return null;
        }
        return ['nom' => $name, 'description' => $description !== '' ? $description : null];
    }

    private function validCsrf(): bool
    {
        if (csrf_verify()) {
            return true;
        }
        flash('error', 'Jeton CSRF invalide. Veuillez réessayer.');
        redirect('/?page=gestion_categories');
    }

    private function postId(): int
    {
        $value = filter_var($_POST['id_categorie'] ?? 0, FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : 0;
    }
}

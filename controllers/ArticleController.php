<?php

declare(strict_types=1);

class ArticleController
{
    private const IMAGE_MAX_SIZE = 2097152;
    private const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    public function __construct(
        private Article $articles,
        private Categorie $categories,
        private Avis $avis,
        private Commentaire $commentaires
    ) {}

    public function index(): void
    {
        $filters = $this->readFilters();
        $articles = $this->articles->search($filters);
        $categories = $this->categories->getAll();
        $hasActiveFilters = $filters['query'] !== ''
            || $filters['category'] > 0
            || $filters['rating'] > 0
            || $filters['period'] > 0
            || (isset($_GET['sort']) && $filters['sort'] !== 'recent');
        $featured = null;
        if (!$hasActiveFilters) {
            $featuredArticles = $this->articles->search(array_merge($filters, ['sort' => 'rating']));
            if ($featuredArticles && (int) $featuredArticles[0]['nb_avis'] > 0) {
                $featured = $featuredArticles[0];
            }
        }
        require __DIR__ . '/../views/articles/index.php';
    }

    public function show(): void
    {
        $id = $this->queryId('id');
        $article = $id > 0 ? $this->articles->getById($id) : null;
        if ($article === null) {
            http_response_code(404);
        } elseif (empty($_SESSION['articles_viewed'][$id])) {
            $this->articles->addView($id);
            $_SESSION['articles_viewed'][$id] = true;
            $article['vues'] = (int) ($article['vues'] ?? 0) + 1;
        }

        $ratingSummary = ['moyenne' => 0, 'total' => 0];
        $visitorRating = 0;
        $comments = [];
        $relatedArticles = [];
        if ($article !== null) {
            $visitorId = $this->visitorId();
            $ratingSummary = $this->avis->getSummary($id);
            $visitorRating = $this->avis->getForVisitor($id, $visitorId);
            $comments = $this->commentaires->getByArticle($id);
            $relatedArticles = $this->articles->getByCategory((int) $article['id_categorie'], $id);
        }
        require __DIR__ . '/../views/articles/show.php';
    }

    public function rate(): void
    {
        $id = $this->postId('id_article');
        if (!$this->validCsrf('/?page=article&id=' . $id)) {
            return;
        }
        $rating = filter_var($_POST['note'] ?? null, FILTER_VALIDATE_INT);
        if ($id <= 0 || !$this->articles->getById($id) || $rating === false || $rating < 1 || $rating > 5) {
            flash('error', 'Choisissez une note de 1 à 5 pour un article existant.');
            redirect('/?page=article&id=' . max(0, $id));
        }
        $this->avis->save($id, $this->visitorId(), $rating);
        flash('success', 'Merci pour votre avis.');
        redirect('/?page=article&id=' . $id);
    }

    public function manage(): void
    {
        $filters = [
            'query' => '',
            'category' => $this->queryId('categorie'),
            'rating' => 0,
            'period' => 0,
            'sort' => 'recent',
        ];
        $articles = $this->articles->search($filters);
        $categories = $this->categories->getAll();
        require __DIR__ . '/../views/articles/manage.php';
    }

    public function createForm(): void
    {
        $article = [
            'titre' => '',
            'contenu' => '',
            'date_publication' => (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d'),
            'id_categorie' => 0,
            'image' => null,
        ];
        $categories = $this->categories->getAll();
        require __DIR__ . '/../views/articles/form.php';
    }

    public function editForm(): void
    {
        $id = $this->queryId('id');
        $article = $id > 0 ? $this->articles->getById($id) : null;
        if ($article === null) {
            flash('error', 'Article introuvable.');
            redirect('/?page=gestion_articles');
        }
        $categories = $this->categories->getAll();
        require __DIR__ . '/../views/articles/form.php';
    }

    public function store(): void
    {
        if (!$this->validCsrf('/?page=article_create')) {
            return;
        }
        $data = $this->validatedData($_POST);
        if ($data === null) {
            redirect('/?page=article_create');
        }
        [$image, $imageError] = $this->uploadImage($_FILES['image'] ?? null);
        if ($imageError !== null) {
            flash('error', $imageError);
            redirect('/?page=article_create');
        }
        $data['image'] = $image;
        try {
            $createdId = $this->articles->create($data);
        } catch (Throwable $exception) {
            $this->removeImage($image);
            throw $exception;
        }
        if ($createdId <= 0) {
            $this->removeImage($image);
            flash('error', 'L’article n’a pas pu être enregistré.');
            redirect('/?page=article_create');
        }
        flash('success', 'Article ajouté avec succès.');
        redirect('/?page=gestion_articles');
    }

    public function update(): void
    {
        $id = $this->postId('id_article');
        if (!$this->validCsrf('/?page=article_edit&id=' . $id)) {
            return;
        }
        $existing = $id > 0 ? $this->articles->getById($id) : null;
        if ($existing === null) {
            flash('error', 'Les données de l’article sont invalides.');
            redirect('/?page=gestion_articles');
        }
        $data = $this->validatedData($_POST);
        if ($data === null) {
            redirect('/?page=article_edit&id=' . $id);
        }

        [$newImage, $imageError] = $this->uploadImage($_FILES['image'] ?? null);
        if ($imageError !== null) {
            flash('error', $imageError);
            redirect('/?page=article_edit&id=' . $id);
        }
        $data['image'] = $newImage ?? $existing['image'];
        try {
            $updated = $this->articles->update($id, $data);
        } catch (Throwable $exception) {
            $this->removeImage($newImage);
            throw $exception;
        }
        if (!$updated) {
            $this->removeImage($newImage);
            flash('error', 'L’article n’a pas pu être modifié.');
            redirect('/?page=article_edit&id=' . $id);
        }
        if ($newImage !== null && $existing['image'] !== $newImage) {
            $this->removeImage($existing['image']);
        }
        flash('success', 'Article modifié avec succès.');
        redirect('/?page=gestion_articles');
    }

    public function delete(): void
    {
        if (!$this->validCsrf('/?page=gestion_articles')) {
            return;
        }
        $id = $this->postId('id_article');
        $article = $id > 0 ? $this->articles->getById($id) : null;
        if ($article === null) {
            flash('error', 'Article introuvable.');
        } elseif (!$this->articles->delete($id)) {
            flash('error', 'L’article n’a pas pu être supprimé.');
        } else {
            $this->removeImage($article['image'] ?? null);
            flash('success', 'Article supprimé.');
        }
        redirect('/?page=gestion_articles');
    }

    public static function readingTime(string $content): int
    {
        $words = preg_split('/\s+/u', trim($content), -1, PREG_SPLIT_NO_EMPTY);
        return max(1, (int) ceil(count($words ?: []) / 200));
    }

    private function validatedData(array $input): ?array
    {
        $title = is_string($input['titre'] ?? null) ? trim($input['titre']) : '';
        $content = is_string($input['contenu'] ?? null) ? trim($input['contenu']) : '';
        $date = is_string($input['date_publication'] ?? null) ? trim($input['date_publication']) : '';
        $categoryId = filter_var($input['id_categorie'] ?? null, FILTER_VALIDATE_INT);
        $errors = [];

        if ($title === '' || mb_strlen($title) > 255) {
            $errors[] = 'Le titre est obligatoire et ne doit pas dépasser 255 caractères.';
        }
        if ($content === '') {
            $errors[] = 'Le contenu de l’article est obligatoire.';
        }
        if (!$this->validDate($date)) {
            $errors[] = 'La date de publication doit être une date réelle.';
        }
        if ($categoryId === false || $categoryId <= 0 || !$this->categories->getById($categoryId)) {
            $errors[] = 'Choisissez une catégorie existante.';
        }
        if ($errors) {
            flash('error', implode(' ', $errors));
            return null;
        }
        return [
            'titre' => $title,
            'contenu' => $content,
            'date_publication' => $date,
            'id_categorie' => $categoryId,
        ];
    }

    private function uploadImage(?array $file): array
    {
        if ($file === null) {
            return [null, null];
        }
        $error = $file['error'] ?? null;
        if ($error === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if (!is_int($error) || $error !== UPLOAD_ERR_OK) {
            return [null, 'Erreur lors de l’envoi de l’image.'];
        }
        $size = $file['size'] ?? null;
        $temporaryPath = $file['tmp_name'] ?? null;
        if (!is_int($size) || $size < 0 || !is_string($temporaryPath) || $temporaryPath === '') {
            return [null, 'Erreur lors de l’envoi de l’image.'];
        }
        if ($size > self::IMAGE_MAX_SIZE) {
            return [null, 'L’image ne doit pas dépasser 2 Mo.'];
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        if (!is_string($mime) || !isset(self::IMAGE_TYPES[$mime])) {
            return [null, 'Format non autorisé (JPEG, PNG, WebP ou GIF).'];
        }

        $directory = __DIR__ . '/../public/uploads/articles';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            return [null, 'Le dossier de téléversement est indisponible.'];
        }
        $filename = bin2hex(random_bytes(16)) . '.' . self::IMAGE_TYPES[$mime];
        if (!move_uploaded_file($temporaryPath, $directory . DIRECTORY_SEPARATOR . $filename)) {
            return [null, 'Impossible d’enregistrer l’image.'];
        }
        return [$filename, null];
    }

    private function removeImage(?string $filename): void
    {
        if ($filename === null || $filename === '') {
            return;
        }
        $path = __DIR__ . '/../public/uploads/articles/' . basename($filename);
        if (is_file($path) && !unlink($path)) {
            error_log('Unable to remove article image: ' . $path);
        }
    }

    private function visitorId(): string
    {
        $id = $_COOKIE['gt_visiteur'] ?? '';
        if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/', $id)) {
            $id = bin2hex(random_bytes(16));
            setcookie('gt_visiteur', $id, [
                'expires' => time() + 31536000,
                'path' => '/',
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            $_COOKIE['gt_visiteur'] = $id;
        }
        return $id;
    }

    private function readFilters(): array
    {
        $query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $category = $this->queryId('categorie');
        $rating = filter_var($_GET['note'] ?? 0, FILTER_VALIDATE_INT);
        $period = filter_var($_GET['periode'] ?? 0, FILTER_VALIDATE_INT);
        $sort = is_string($_GET['tri'] ?? null) ? $_GET['tri'] : 'recent';
        return [
            'query' => mb_substr($query, 0, 100),
            'category' => $category,
            'rating' => in_array($rating, [2, 3, 4], true) ? $rating : 0,
            'period' => in_array($period, [7, 30, 365], true) ? $period : 0,
            'sort' => in_array($sort, ['recent', 'oldest', 'rating', 'views', 'comments'], true)
                ? $sort
                : 'recent',
        ];
    }

    private function validDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();
        return $parsed !== false
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $parsed->format('Y-m-d') === $date;
    }

    private function validCsrf(string $redirectTo): bool
    {
        if (csrf_verify()) {
            return true;
        }
        flash('error', 'Jeton CSRF invalide. Veuillez réessayer.');
        redirect($redirectTo);
    }

    private function queryId(string $key): int
    {
        $value = filter_var($_GET[$key] ?? 0, FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : 0;
    }

    private function postId(string $key): int
    {
        $value = filter_var($_POST[$key] ?? 0, FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : 0;
    }

}

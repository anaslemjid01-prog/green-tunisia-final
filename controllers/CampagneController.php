<?php

declare(strict_types=1);

class CampagneController
{
    public function __construct(private Campagne $campagnes) {}

    public function index(): void
    {
        $filters = $this->readFilters(false);
        $campagnes = $this->campagnes->search($filters);
        $stats = $this->campagnes->getStats();
        require __DIR__ . '/../views/campagnes/index.php';
    }

    public function show(): void
    {
        $id = $this->queryId('id');
        $campagne = $id > 0 ? $this->campagnes->getById($id) : null;
        $capacityPercent = 0;
        $canJoin = false;
        $availabilityMessage = 'Les inscriptions ne sont pas ouvertes pour cette campagne.';
        if ($campagne === null) {
            http_response_code(404);
        } else {
            $isPast = $campagne['date'] < $this->today();
            $isClosed = in_array($campagne['statut'], ['Terminee', 'Annulee'], true);
            $isFull = (bool) $campagne['est_complete'];
            $canJoin = !$isPast && !$isClosed && !$isFull;
            if ($campagne['capacite_max'] !== null && $campagne['capacite_max'] > 0) {
                $capacityPercent = (int) min(
                    100,
                    round($campagne['nb_participants'] * 100 / $campagne['capacite_max'])
                );
            }
            if ($isPast) {
                $availabilityMessage = 'Cette campagne est passée.';
            } elseif ($isClosed) {
                $availabilityMessage = 'Cette campagne est terminée ou annulée.';
            } elseif ($isFull) {
                $availabilityMessage = 'La capacité maximale est atteinte.';
            }
        }
        require __DIR__ . '/../views/campagnes/show.php';
    }

    public function manage(): void
    {
        $filters = $this->readFilters(true);
        $campagnes = $this->campagnes->search($filters);
        $stats = $this->campagnes->getStats();
        require __DIR__ . '/../views/campagnes/manage.php';
    }

    public function createForm(): void
    {
        $campagne = [
            'titre' => '',
            'description' => '',
            'date' => (new DateTimeImmutable('+7 days', new DateTimeZone('Africa/Tunis')))->format('Y-m-d'),
            'lieu' => '',
            'objectif' => '',
            'type_campagne' => null,
            'capacite_max' => null,
            'statut' => 'Planifiee',
        ];
        $editing = false;
        require __DIR__ . '/../views/campagnes/form.php';
    }

    public function editForm(): void
    {
        $id = $this->queryId('id');
        $campagne = $id > 0 ? $this->campagnes->getById($id) : null;
        if ($campagne === null) {
            flash('error', 'Campagne introuvable.');
            redirect('/?page=gestion_campagnes');
        }
        $editing = true;
        require __DIR__ . '/../views/campagnes/form.php';
    }

    public function store(): void
    {
        if (!$this->validCsrf('/?page=campagne_create')) {
            return;
        }
        $data = $this->validatedData($_POST);
        if ($data === null) {
            redirect('/?page=campagne_create');
        }
        if ($this->campagnes->create($data) <= 0) {
            flash('error', 'La campagne n’a pas pu être créée.');
            redirect('/?page=campagne_create');
        }
        flash('success', 'Campagne créée avec succès.');
        redirect('/?page=gestion_campagnes');
    }

    public function update(): void
    {
        $id = $this->postId('id_campagne');
        if (!$this->validCsrf('/?page=campagne_edit&id=' . $id)) {
            return;
        }
        $campagne = $id > 0 ? $this->campagnes->getById($id) : null;
        if ($campagne === null) {
            flash('error', 'Campagne introuvable.');
            redirect('/?page=gestion_campagnes');
        }
        $data = $this->validatedData(
            $_POST,
            $this->campagnes->countActiveParticipants($id)
        );
        if ($data === null) {
            redirect('/?page=campagne_edit&id=' . $id);
        }
        if (!$this->campagnes->update($id, $data)) {
            flash('error', 'La campagne n’a pas pu être modifiée.');
            redirect('/?page=campagne_edit&id=' . $id);
        }
        flash('success', 'Campagne modifiée avec succès.');
        redirect('/?page=gestion_campagnes');
    }

    public function delete(): void
    {
        if (!$this->validCsrf('/?page=gestion_campagnes')) {
            return;
        }
        $id = $this->postId('id_campagne');
        if ($id <= 0 || !$this->campagnes->getById($id)) {
            flash('error', 'Campagne introuvable.');
        } elseif (!$this->campagnes->delete($id)) {
            flash('error', 'La campagne n’a pas pu être supprimée.');
        } else {
            flash('success', 'Campagne supprimée.');
        }
        redirect('/?page=gestion_campagnes');
    }

    private function readFilters(bool $admin): array
    {
        $query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $type = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
        $status = is_string($_GET['statut'] ?? null) ? $_GET['statut'] : '';
        return [
            'query' => mb_substr($query, 0, 100),
            'type' => in_array($type, Campagne::TYPES, true) ? $type : '',
            'status' => $admin && in_array($status, Campagne::STATUSES, true) ? $status : '',
            'upcoming' => !$admin && ($_GET['disponibles'] ?? '') === '1',
        ];
    }

    private function validatedData(array $input, int $activeParticipants = 0): ?array
    {
        $title = is_string($input['titre'] ?? null) ? trim($input['titre']) : '';
        $description = is_string($input['description'] ?? null) ? trim($input['description']) : '';
        $date = is_string($input['date'] ?? null) ? trim($input['date']) : '';
        $location = is_string($input['lieu'] ?? null) ? trim($input['lieu']) : '';
        $objective = is_string($input['objectif'] ?? null) ? trim($input['objectif']) : '';
        $type = is_string($input['type_campagne'] ?? null) ? trim($input['type_campagne']) : '';
        $status = is_string($input['statut'] ?? null) ? trim($input['statut']) : '';
        $capacityInput = $input['capacite_max'] ?? '';
        $capacityText = is_string($capacityInput) || is_int($capacityInput)
            ? trim((string) $capacityInput)
            : '';
        $errors = [];

        if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
            $errors[] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }
        if (mb_strlen($description) < 10) {
            $errors[] = 'La description doit contenir au moins 10 caractères.';
        }
        if (mb_strlen($location) < 3 || mb_strlen($location) > 150) {
            $errors[] = 'Le lieu doit contenir entre 3 et 150 caractères.';
        }
        if (mb_strlen($objective) < 5 || mb_strlen($objective) > 255) {
            $errors[] = 'L’objectif doit contenir entre 5 et 255 caractères.';
        }
        if ($type !== '' && !in_array($type, Campagne::TYPES, true)) {
            $errors[] = 'Le type de campagne est invalide.';
        }
        if (!in_array($status, Campagne::STATUSES, true)) {
            $errors[] = 'Le statut de campagne est invalide.';
        }
        if (!$this->validDate($date)) {
            $errors[] = 'La date de campagne doit être une date réelle.';
        } elseif (
            in_array($status, ['Planifiee', 'En cours'], true)
            && $date < $this->today()
        ) {
            $errors[] = 'Une campagne planifiée ou en cours ne peut pas avoir une date passée.';
        }

        $capacity = null;
        if ($capacityText !== '') {
            if (!ctype_digit($capacityText) || (int) $capacityText < 1 || (int) $capacityText > 5000) {
                $errors[] = 'La capacité doit être vide ou comprise entre 1 et 5000.';
            } else {
                $capacity = (int) $capacityText;
                if ($capacity < $activeParticipants) {
                    $errors[] = 'La capacité ne peut pas être inférieure au nombre de participations actives.';
                }
            }
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            return null;
        }
        return [
            'titre' => $title,
            'description' => $description,
            'date' => $date,
            'lieu' => $location,
            'objectif' => $objective,
            'type_campagne' => $type !== '' ? $type : null,
            'capacite_max' => $capacity,
            'statut' => $status,
        ];
    }

    private function validDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $parsed = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date,
            new DateTimeZone('Africa/Tunis')
        );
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

    private function today(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
    }
}

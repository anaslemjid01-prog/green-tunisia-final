<?php

declare(strict_types=1);

class ParticipationController
{
    public function __construct(
        private Participation $participations,
        private Benevole $benevoles
    ) {}

    public function index(): void
    {
        $benevole = $this->currentVolunteer();
        $volunteerId = (int) $benevole['id_benevole'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                flash('error', 'Jeton CSRF invalide.');
                redirect('/?page=mes_participations');
            }

            $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
            if ($action === 'join') {
                $error = $this->participations->join(
                    $volunteerId,
                    $this->postId('id_campagne'),
                    'En attente',
                    $this->postComment()
                );
            } elseif ($action === 'change') {
                $error = $this->participations->update(
                    $this->postId('id_participation'),
                    $this->postId('id_campagne'),
                    $volunteerId
                );
            } elseif ($action === 'cancel') {
                $error = $this->participations->cancel(
                    $this->postId('id_participation'),
                    $volunteerId
                );
            } else {
                $error = 'Action invalide.';
            }

            if ($error !== null) {
                flash('error', $error);
            } else {
                $successMessages = [
                    'join' => 'Inscription enregistrée.',
                    'change' => 'Votre participation a été modifiée.',
                    'cancel' => 'Votre participation a été annulée.',
                ];
                flash('success', $successMessages[$action] ?? 'Action effectuée.');
            }
            redirect('/?page=mes_participations');
        }

        $participations = $this->participations->getByVolunteer($volunteerId);
        $availableCampaigns = $this->participations->getAvailableCampaigns($volunteerId);
        require __DIR__ . '/../views/benevoles/participations.php';
    }

    public function manage(): void
    {
        $filterVolunteerId = $this->queryId('id_benevole');
        $participations = $filterVolunteerId > 0
            ? $this->participations->getHistory($filterVolunteerId)
            : $this->participations->getHistory();
        $benevoles = $this->benevoles->getAll();
        require __DIR__ . '/../views/participations/manage.php';
    }

    public function createForm(): void
    {
        $participation = [];
        $benevoles = $this->benevoles->getAll();
        $campaigns = $this->participations->getUpcomingCampaigns();
        $selectedVolunteerId = (int) ($_GET['id_benevole'] ?? 0);
        require __DIR__ . '/../views/participations/form.php';
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=participation_create');
        }

        $status = is_string($_POST['statut'] ?? null) ? $_POST['statut'] : 'En attente';
        $error = $this->participations->join(
            $this->postId('id_benevole'),
            $this->postId('id_campagne'),
            $status,
            $this->postComment()
        );
        if ($error !== null) {
            flash('error', $error);
            redirect('/?page=participation_create');
        }

        flash('success', 'La participation a été ajoutée.');
        redirect('/?page=gestion_participations');
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $participation = $this->participations->getById($id);
        if (!$participation) {
            flash('error', 'Participation introuvable.');
            redirect('/?page=gestion_participations');
        }
        if ($this->campaignIsPast($participation['date_campagne'])) {
            flash('error', 'Une participation à une campagne passée ne peut pas être modifiée.');
            redirect('/?page=gestion_participations');
        }

        $benevoles = [];
        $campaigns = $this->participations->getUpcomingCampaigns(
            (int) $participation['id_campagne']
        );
        require __DIR__ . '/../views/participations/form.php';
    }

    public function updateAdmin(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=gestion_participations');
        }

        $error = $this->participations->update(
            $this->postId('id_participation'),
            $this->postId('id_campagne'),
            null
        );
        if ($error !== null) {
            flash('error', $error);
            redirect('/?page=gestion_participations');
        }

        flash('success', 'La participation a été modifiée.');
        redirect('/?page=gestion_participations');
    }

    public function deleteAdmin(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=gestion_participations');
        }

        $error = $this->participations->deleteAdmin(
            $this->postId('id_participation')
        );
        if ($error !== null) {
            flash('error', $error);
            redirect('/?page=gestion_participations');
        }

        flash('success', 'La participation a été supprimée.');
        redirect('/?page=gestion_participations');
    }

    public function updateStatusAdmin(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=gestion_participations');
        }

        $status = is_string($_POST['statut'] ?? null) ? $_POST['statut'] : '';
        $error = $this->participations->updateStatus(
            $this->postId('id_participation'),
            $status
        );
        if ($error !== null) {
            flash('error', $error);
            redirect('/?page=gestion_participations');
        }
        flash('success', 'Le statut de la participation a été modifié.');
        redirect('/?page=gestion_participations');
    }

    public function exportCsvAdmin(): void
    {
        $volunteerId = $this->queryId('id_benevole');
        $rows = $this->participations->getHistory($volunteerId > 0 ? $volunteerId : null);
        $this->sendCsv($rows, 'participations_green_tunisia.csv');
    }

    public function exportCsvVolunteer(): void
    {
        $benevole = $this->currentVolunteer();
        $rows = $this->participations->getHistory((int) $benevole['id_benevole']);
        $this->sendCsv($rows, 'mes_participations_green_tunisia.csv');
    }

    private function currentVolunteer(): array
    {
        $volunteer = $this->benevoles->getByUserId((int) ($_SESSION['user_id'] ?? 0));
        if (!$volunteer) {
            flash('error', 'Aucun profil bénévole n’est lié à votre compte.');
            redirect('/?page=partenaires');
        }
        return $volunteer;
    }

    private function sendCsv(array $rows, string $filename): never
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        if ($output === false) {
            throw new RuntimeException('Impossible d’ouvrir le flux CSV.');
        }
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, [
            'ID participation',
            'Bénévole',
            'Email',
            'Campagne',
            'Date campagne',
            'Lieu',
            'Date inscription',
            'Statut',
            'Commentaire',
        ], ';');
        foreach ($rows as $row) {
            $cells = [
                $row['id_participation'],
                $row['prenom'] . ' ' . $row['nom'],
                $row['email'],
                $row['titre'],
                $row['date_campagne'],
                $row['lieu'],
                $row['date_inscription'],
                $row['statut'],
                $row['commentaire'],
            ];
            fputcsv($output, array_map([$this, 'spreadsheetSafe'], $cells), ';');
        }
        fclose($output);
        exit;
    }

    private function spreadsheetSafe(mixed $value): string
    {
        $cell = (string) ($value ?? '');
        if (preg_match('/^[\x00-\x20]*[=+\-@]/', $cell)) {
            return "'" . $cell;
        }
        return $cell;
    }

    private function postComment(): ?string
    {
        $comment = is_string($_POST['commentaire'] ?? null)
            ? trim($_POST['commentaire'])
            : '';
        return $comment !== '' ? $comment : null;
    }

    private function postId(string $key): int
    {
        $value = filter_var($_POST[$key] ?? 0, FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : 0;
    }

    private function queryId(string $key): int
    {
        $value = filter_var($_GET[$key] ?? 0, FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : 0;
    }

    private function campaignIsPast(string $campaignDate): bool
    {
        $today = (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
        return $campaignDate < $today;
    }
}

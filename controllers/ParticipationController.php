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
        $benevole = $this->benevoles->getByUserId((int) $_SESSION['user_id']);
        if (!$benevole) {
            flash('error', 'Aucun profil bénévole n’est lié à votre compte.');
            redirect('/?page=partenaires');
        }
        $volunteerId = (int) $benevole['id_benevole'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify()) {
                flash('error', 'Jeton CSRF invalide.');
                redirect('/?page=mes_participations');
            }

            $action = (string) ($_POST['action'] ?? '');
            if ($action === 'join') {
                $error = $this->participations->join(
                    $volunteerId,
                    (int) ($_POST['id_campagne'] ?? 0)
                );
            } elseif ($action === 'change') {
                $error = $this->participations->update(
                    (int) ($_POST['id_participation'] ?? 0),
                    (int) ($_POST['id_campagne'] ?? 0),
                    $volunteerId
                );
            } elseif ($action === 'cancel') {
                $error = $this->participations->cancel(
                    (int) ($_POST['id_participation'] ?? 0),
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
                flash('success', $successMessages[$action]);
            }
            redirect('/?page=mes_participations');
        }

        $participations = $this->participations->getByVolunteer($volunteerId);
        $availableCampaigns = $this->participations->getAvailableCampaigns($volunteerId);
        require __DIR__ . '/../views/benevoles/participations.php';
    }

    public function manage(): void
    {
        $filterVolunteerId = (int) ($_GET['id_benevole'] ?? 0);
        $participations = $filterVolunteerId > 0
            ? $this->participations->getHistory($filterVolunteerId)
            : $this->participations->getHistory();
        $benevoles = $this->benevoles->getAll();
        require __DIR__ . '/../views/participations/manage.php';
    }

    public function createForm(): void
    {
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

        $error = $this->participations->join(
            (int) ($_POST['id_benevole'] ?? 0),
            (int) ($_POST['id_campagne'] ?? 0)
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
        $campaigns = array_values(array_filter(
            $this->participations->getUpcomingCampaigns(),
            static fn (array $campaign): bool =>
                (int) $campaign['id_campagne'] !== (int) $participation['id_campagne']
        ));
        require __DIR__ . '/../views/participations/form.php';
    }

    public function updateAdmin(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=gestion_participations');
        }

        $error = $this->participations->update(
            (int) ($_POST['id_participation'] ?? 0),
            (int) ($_POST['id_campagne'] ?? 0),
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

        $error = $this->participations->cancel(
            (int) ($_POST['id_participation'] ?? 0),
            null
        );
        if ($error !== null) {
            flash('error', $error);
            redirect('/?page=gestion_participations');
        }

        flash('success', 'La participation a été supprimée.');
        redirect('/?page=gestion_participations');
    }

    private function campaignIsPast(string $campaignDate): bool
    {
        $today = (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
        return $campaignDate < $today;
    }
}

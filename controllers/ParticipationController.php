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
}

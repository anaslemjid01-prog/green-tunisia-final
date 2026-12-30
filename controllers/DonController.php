<?php

declare(strict_types=1);

class DonController
{
    private const TYPES = ['Financier', 'Matériel', 'Nature'];
    private const MAX_AMOUNT = 99999999.99;

    public function __construct(
        private PDO $pdo,
        private Don $dons,
        private Donateur $donateurs,
        private DonateurController $donateurController
    ) {}

    public function manageDonations(): void
    {
        $donateurs = $this->donateurs->getAll();
        $dons = $this->dons->getAll();
        $topDonors = $this->dons->getTopDonors();
        require __DIR__ . '/../views/dons/manage.php';
    }

    public function publicForm(): void
    {
        $topDonors = $this->dons->getTopDonors();
        require __DIR__ . '/../views/dons/public.php';
    }

    public static function getBadgeDonor(float $total): array
    {
        if ($total >= 500) {
            return ['label' => 'Gardien de la Forêt', 'class' => 'bg-success text-white'];
        }
        if ($total >= 100) {
            return ['label' => 'Jeune Pousse', 'class' => 'bg-info text-dark'];
        }
        return ['label' => 'Graine Verte', 'class' => 'bg-warning text-dark'];
    }

    public function createDonation(): void
    {
        if (!$this->validCsrf('/?page=gestion_dons')) {
            return;
        }
        $data = $this->validatedDonationData($_POST);
        if ($data === null) {
            redirect('/?page=gestion_dons');
        }
        if ($this->dons->create($data) <= 0) {
            flash('error', 'Le don n’a pas pu être enregistré.');
            redirect('/?page=gestion_dons');
        }
        flash('success', 'Don enregistré avec succès.');
        redirect('/?page=gestion_dons');
    }

    public function updateDonation(): void
    {
        if (!$this->validCsrf('/?page=gestion_dons')) {
            return;
        }
        $id = (int) ($_POST['id_don'] ?? 0);
        $data = $this->validatedDonationData($_POST);
        if ($id <= 0 || !$this->dons->getById($id) || $data === null) {
            flash('error', 'Les données du don sont invalides.');
            redirect('/?page=gestion_dons');
        }
        if (!$this->dons->update($id, $data)) {
            flash('error', 'Le don n’a pas pu être modifié.');
            redirect('/?page=gestion_dons');
        }
        flash('success', 'Don modifié avec succès.');
        redirect('/?page=gestion_dons');
    }

    public function deleteDonation(): void
    {
        if (!$this->validCsrf('/?page=gestion_dons')) {
            return;
        }
        $id = (int) ($_POST['id_don'] ?? 0);
        if ($id <= 0 || !$this->dons->getById($id)) {
            flash('error', 'Don introuvable.');
        } elseif (!$this->dons->delete($id)) {
            flash('error', 'Le don n’a pas pu être supprimé.');
        } else {
            flash('success', 'Don supprimé avec succès.');
        }
        redirect('/?page=gestion_dons');
    }

    public function storePublicDonation(): void
    {
        if (!$this->validCsrf('/?page=faire_don')) {
            return;
        }

        $donorData = $this->donateurController->validatedDonorData($_POST, true);
        $donationData = $this->validatedDonationData([
            'montant' => $_POST['montant'] ?? '',
            'type_don' => $_POST['type_don'] ?? '',
            'date_don' => (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d'),
            'id_donateur' => 0,
        ], false);
        if ($donorData === null || $donationData === null) {
            redirect('/?page=faire_don');
        }

        try {
            $this->pdo->beginTransaction();
            $donateur = $this->donateurs->getByEmail($donorData['email']);
            $idDonateur = $donateur
                ? (int) $donateur['id_donateur']
                : $this->donateurs->create($donorData);
            if ($idDonateur <= 0) {
                throw new RuntimeException('Impossible de créer le donateur.');
            }
            $donationData['id_donateur'] = $idDonateur;
            if ($this->dons->create($donationData) <= 0) {
                throw new RuntimeException('Impossible de créer le don.');
            }
            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                try {
                    $this->pdo->rollBack();
                } catch (Throwable $rollbackException) {
                    error_log('Public donation rollback failed: ' . $rollbackException->getMessage());
                }
            }
            error_log('Public donation transaction failed: ' . $exception->getMessage());
            flash('error', 'Votre don n’a pas pu être enregistré. Veuillez réessayer.');
            redirect('/?page=faire_don');
        }

        flash('success', 'Merci ' . $donorData['nom'] . ', votre don a bien été enregistré.');
        redirect('/?page=faire_don');
    }

    private function validatedDonationData(array $input, bool $requireExistingDonor = true): ?array
    {
        $amount = trim((string) ($input['montant'] ?? ''));
        $type = (string) ($input['type_don'] ?? '');
        $date = (string) ($input['date_don'] ?? '');
        $donorId = (int) ($input['id_donateur'] ?? 0);
        $errors = [];

        if (!preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/', $amount)
            || (float) $amount <= 0
            || (float) $amount > self::MAX_AMOUNT) {
            $errors[] = 'Le montant doit être supérieur à 0 et ne pas dépasser 99 999 999,99 TND.';
        }
        if (!in_array($type, self::TYPES, true)) {
            $errors[] = 'Veuillez choisir un type de don valide.';
        }
        if (!$this->validDate($date)) {
            $errors[] = 'Veuillez saisir une date réelle au format demandé.';
        }
        if ($requireExistingDonor && ($donorId <= 0 || !$this->donateurs->getById($donorId))) {
            $errors[] = 'Veuillez sélectionner un donateur existant.';
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            return null;
        }
        return [
            'montant' => number_format((float) $amount, 2, '.', ''),
            'date_don' => $date,
            'type_don' => $type,
            'id_donateur' => $donorId,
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
}

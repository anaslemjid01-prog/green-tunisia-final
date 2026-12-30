<?php

declare(strict_types=1);

class DonateurController
{
    public function __construct(
        private Donateur $donateurs,
        private Don $dons
    ) {}

    public function manageDonors(): void
    {
        $donateurs = $this->donateurs->getAll();
        $topDonors = $this->dons->getTopDonors();
        require __DIR__ . '/../views/donateurs/manage.php';
    }

    public function createDonor(): void
    {
        if (!$this->validCsrf('/?page=gestion_donateurs')) {
            return;
        }
        $data = $this->validatedDonorData($_POST, false);
        if ($data === null) {
            redirect('/?page=gestion_donateurs');
        }
        if ($this->donateurs->create($data) <= 0) {
            flash('error', 'Le donateur n’a pas pu être ajouté.');
            redirect('/?page=gestion_donateurs');
        }
        flash('success', 'Donateur ajouté avec succès.');
        redirect('/?page=gestion_donateurs');
    }

    public function updateDonor(): void
    {
        if (!$this->validCsrf('/?page=gestion_donateurs')) {
            return;
        }
        $id = (int) ($_POST['id_donateur'] ?? 0);
        $data = $this->validatedDonorData($_POST, false);
        if ($id <= 0 || !$this->donateurs->getById($id) || $data === null) {
            flash('error', 'Les données du donateur sont invalides.');
            redirect('/?page=gestion_donateurs');
        }
        if (!$this->donateurs->update($id, $data)) {
            flash('error', 'Le donateur n’a pas pu être modifié.');
            redirect('/?page=gestion_donateurs');
        }
        flash('success', 'Donateur modifié avec succès.');
        redirect('/?page=gestion_donateurs');
    }

    public function deleteDonor(): void
    {
        if (!$this->validCsrf('/?page=gestion_donateurs')) {
            return;
        }
        $id = (int) ($_POST['id_donateur'] ?? 0);
        if ($id <= 0 || !$this->donateurs->getById($id)) {
            flash('error', 'Donateur introuvable.');
        } elseif ($this->donateurs->getDonationCount($id) > 0) {
            flash('error', 'Ce donateur ne peut pas être supprimé, car il possède des dons.');
        } elseif (!$this->donateurs->delete($id)) {
            flash('error', 'Le donateur n’a pas pu être supprimé.');
        } else {
            flash('success', 'Donateur supprimé avec succès.');
        }
        redirect('/?page=gestion_donateurs');
    }

    public function validatedDonorData(array $input, bool $requireContact): ?array
    {
        $data = [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'email' => strtolower(trim((string) ($input['email'] ?? ''))),
            'telephone' => trim((string) ($input['telephone'] ?? '')),
        ];
        $errors = [];

        $nameLength = mb_strlen($data['nom']);
        if ($nameLength < 2 || $nameLength > 150) {
            $errors[] = 'Le nom doit contenir entre 2 et 150 caractères.';
        }
        if (($requireContact && $data['email'] === '')
            || ($data['email'] !== '' && (
                mb_strlen($data['email']) > 150
                || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
            ))) {
            $errors[] = 'Veuillez saisir une adresse email valide de 150 caractères maximum.';
        }
        if (($requireContact && $data['telephone'] === '')
            || ($data['telephone'] !== '' && !preg_match('/^[0-9]{8}$/', $data['telephone']))) {
            $errors[] = 'Le téléphone doit contenir exactement 8 chiffres.';
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            return null;
        }
        return $data;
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

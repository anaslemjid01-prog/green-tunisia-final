<?php

declare(strict_types=1);

class BenevoleController
{
    public function __construct(
        private PDO $pdo,
        private Utilisateur $utilisateurs,
        private Benevole $benevoles
    ) {}

    public function registerForm(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect(is_admin() ? '/?page=dashboard' : '/?page=partenaires');
        }
        require __DIR__ . '/../views/benevoles/register.php';
    }

    public function register(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Votre session a expiré. Veuillez réessayer.');
            redirect('/?page=register');
        }
        if (!empty($_SESSION['user_id'])) {
            redirect(is_admin() ? '/?page=dashboard' : '/?page=partenaires');
        }

        $data = $this->validatedData('register', true);
        if ($this->emailIsUsed($data['email'])) {
            flash('error', 'Cette adresse email est déjà utilisée.');
            redirect('/?page=register');
        }

        $roleId = $this->getVolunteerRoleId();
        if ($roleId === null) {
            flash('error', 'L’inscription est temporairement indisponible : le rôle bénévole est introuvable.');
            redirect('/?page=register');
        }

        try {
            $this->pdo->beginTransaction();
            $userId = $this->utilisateurs->create([
                'nom' => $data['prenom'] . ' ' . $data['nom'],
                'email' => $data['email'],
                'mot_de_passe' => $data['mot_de_passe'],
                'id_role' => $roleId,
            ]);
            $this->benevoles->create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'telephone' => $data['telephone'],
                'id_user' => $userId,
            ]);
            $this->pdo->commit();
        } catch (Throwable $exception) {
            $this->rollbackAndRedirect(
                $exception,
                'Impossible de créer le compte pour le moment. Veuillez réessayer.',
                '/?page=register'
            );
        }

        flash('success', 'Votre compte bénévole a été créé. Vous pouvez vous connecter.');
        redirect('/?page=login');
    }

    public function manage(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $benevoles = $this->benevoles->getAll($search);
        require __DIR__ . '/../views/benevoles/manage.php';
    }

    public function createForm(): void
    {
        $benevole = [];
        require __DIR__ . '/../views/benevoles/form.php';
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=benevole_create');
        }

        $data = $this->validatedData('benevole_create', true);
        if ($this->emailIsUsed($data['email'])) {
            flash('error', 'Cette adresse email est déjà utilisée.');
            redirect('/?page=benevole_create');
        }

        $roleId = $this->getVolunteerRoleId();
        if ($roleId === null) {
            flash('error', 'Impossible d’ajouter le bénévole : le rôle bénévole est introuvable.');
            redirect('/?page=benevole_create');
        }

        try {
            $this->pdo->beginTransaction();
            $userId = $this->utilisateurs->create([
                'nom' => $data['prenom'] . ' ' . $data['nom'],
                'email' => $data['email'],
                'mot_de_passe' => $data['mot_de_passe'],
                'id_role' => $roleId,
            ]);
            $this->benevoles->create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'telephone' => $data['telephone'],
                'id_user' => $userId,
            ]);
            $this->pdo->commit();
        } catch (Throwable $exception) {
            $this->rollbackAndRedirect(
                $exception,
                'Impossible d’ajouter le bénévole. Veuillez réessayer.',
                '/?page=benevole_create'
            );
        }

        flash('success', 'Le bénévole a été ajouté.');
        redirect('/?page=gestion_benevoles');
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $benevole = $this->benevoles->getById($id);
        if (!$benevole) {
            flash('error', 'Bénévole introuvable.');
            redirect('/?page=gestion_benevoles');
        }
        require __DIR__ . '/../views/benevoles/form.php';
    }

    public function update(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=gestion_benevoles');
        }

        $id = (int) ($_POST['id_benevole'] ?? 0);
        $benevole = $this->benevoles->getById($id);
        if (!$benevole) {
            flash('error', 'Bénévole introuvable.');
            redirect('/?page=gestion_benevoles');
        }

        $data = $this->validatedData('benevole_edit&id=' . $id, false);
        $linkedUserId = $benevole['id_user'] !== null ? (int) $benevole['id_user'] : null;
        if ($this->emailIsUsed($data['email'], $linkedUserId)) {
            flash('error', 'Cette adresse email est déjà utilisée par un autre compte.');
            redirect('/?page=benevole_edit&id=' . $id);
        }

        try {
            $this->pdo->beginTransaction();
            $user = $linkedUserId !== null
                ? $this->utilisateurs->getById($linkedUserId)
                : null;
            if ($linkedUserId !== null && !$user) {
                throw new RuntimeException('Le compte utilisateur lié est introuvable.');
            }
            if (!$this->benevoles->update($id, $data)) {
                throw new RuntimeException('La mise à jour du bénévole a échoué.');
            }
            if ($user && !$this->utilisateurs->update($linkedUserId, [
                'nom' => $data['prenom'] . ' ' . $data['nom'],
                'email' => $data['email'],
                'id_role' => (int) $user['id_role'],
            ])) {
                throw new RuntimeException('La mise à jour du compte utilisateur a échoué.');
            }
            $this->pdo->commit();
        } catch (Throwable $exception) {
            $this->rollbackAndRedirect(
                $exception,
                'Impossible de modifier le bénévole. Veuillez réessayer.',
                '/?page=benevole_edit&id=' . $id
            );
        }

        flash('success', 'Le bénévole a été modifié.');
        redirect('/?page=gestion_benevoles');
    }

    public function delete(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=gestion_benevoles');
        }

        $id = (int) ($_POST['id_benevole'] ?? 0);
        $benevole = $this->benevoles->getById($id);
        if (!$benevole) {
            flash('error', 'Bénévole introuvable.');
            redirect('/?page=gestion_benevoles');
        }

        try {
            $this->pdo->beginTransaction();
            if (!$this->benevoles->delete($id)) {
                throw new RuntimeException('La suppression du bénévole a échoué.');
            }
            if ($benevole['id_user'] !== null) {
                $userId = (int) $benevole['id_user'];
                $user = $this->utilisateurs->getById($userId);
                if ($user && strtolower((string) $user['nom_role']) === 'bénévole'
                    && !$this->utilisateurs->delete($userId)) {
                    throw new RuntimeException('La suppression du compte utilisateur a échoué.');
                }
            }
            $this->pdo->commit();
        } catch (Throwable $exception) {
            $this->rollbackAndRedirect(
                $exception,
                'Impossible de supprimer le bénévole. Veuillez réessayer.',
                '/?page=gestion_benevoles'
            );
        }

        flash('success', 'Le bénévole et ses participations ont été supprimés.');
        redirect('/?page=gestion_benevoles');
    }

    private function validatedData(string $redirectPage, bool $withPassword): array
    {
        $data = [
            'nom' => trim((string) ($_POST['nom'] ?? '')),
            'prenom' => trim((string) ($_POST['prenom'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'telephone' => trim((string) ($_POST['telephone'] ?? '')),
        ];
        $invalid = $data['nom'] === ''
            || $data['prenom'] === ''
            || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
            || strlen($data['email']) > 150
            || !preg_match('/^[2-9][0-9]{7}$/', $data['telephone'])
            || mb_strlen($data['nom']) > 100
            || mb_strlen($data['prenom']) > 100
            || mb_strlen($data['prenom'] . ' ' . $data['nom']) > 150;

        if ($withPassword) {
            $data['mot_de_passe'] = (string) ($_POST['mot_de_passe'] ?? '');
            $confirmation = (string) ($_POST['confirmation'] ?? '');
            $invalid = $invalid
                || strlen($data['mot_de_passe']) < 8
                || $data['mot_de_passe'] !== $confirmation;
        }

        if ($invalid) {
            flash('error', $withPassword
                ? 'Vérifiez les noms, l’email, le téléphone tunisien et le mot de passe (8 caractères minimum).'
                : 'Vérifiez les noms, l’email et le téléphone tunisien.');
            redirect('/?page=' . $redirectPage);
        }
        return $data;
    }

    private function emailIsUsed(string $email, ?int $exceptUserId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM Utilisateur WHERE LOWER(email) = :email';
        $params = ['email' => $email];
        if ($exceptUserId !== null) {
            $sql .= ' AND id_user <> :except_user_id';
            $params['except_user_id'] = $exceptUserId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function getVolunteerRoleId(): ?int
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_role FROM Role WHERE nom_role = :nom_role ORDER BY id_role LIMIT 1'
        );
        $stmt->execute(['nom_role' => 'Bénévole']);
        $role = $stmt->fetch();
        return $role ? (int) $role['id_role'] : null;
    }

    private function rollbackAndRedirect(
        Throwable $exception,
        string $message,
        string $url
    ): never {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        error_log('Volunteer administration failed: ' . $exception->getMessage());
        flash('error', $message);
        redirect($url);
    }
}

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

        $nom = trim((string) ($_POST['nom'] ?? ''));
        $prenom = trim((string) ($_POST['prenom'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $telephone = trim((string) ($_POST['telephone'] ?? ''));
        $password = (string) ($_POST['mot_de_passe'] ?? '');
        $confirmation = (string) ($_POST['confirmation'] ?? '');

        if (
            $nom === ''
            || $prenom === ''
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 150
            || !preg_match('/^[2-9][0-9]{7}$/', $telephone)
            || strlen($password) < 8
            || $password !== $confirmation
        ) {
            flash('error', 'Vérifiez les champs : nom, prénom, email, téléphone tunisien et mot de passe.');
            redirect('/?page=register');
        }

        if (
            mb_strlen($nom) > 100
            || mb_strlen($prenom) > 100
            || mb_strlen($prenom . ' ' . $nom) > 150
        ) {
            flash('error', 'Le nom ou le prénom est trop long.');
            redirect('/?page=register');
        }

        $stmt = $this->pdo->prepare(
            'SELECT id_user FROM Utilisateur WHERE LOWER(email) = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            flash('error', 'Cette adresse email est déjà utilisée.');
            redirect('/?page=register');
        }

        $stmt = $this->pdo->prepare(
            'SELECT id_role FROM Role WHERE nom_role = :nom_role ORDER BY id_role LIMIT 1'
        );
        $stmt->execute(['nom_role' => 'Bénévole']);
        $role = $stmt->fetch();
        if (!$role) {
            flash('error', 'L’inscription est temporairement indisponible : le rôle bénévole est introuvable.');
            redirect('/?page=register');
        }

        try {
            $this->pdo->beginTransaction();
            $userId = $this->utilisateurs->create([
                'nom' => $prenom . ' ' . $nom,
                'email' => $email,
                'mot_de_passe' => $password,
                'id_role' => (int) $role['id_role'],
            ]);
            $this->benevoles->create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'id_user' => $userId,
            ]);
            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('Volunteer registration failed: ' . $exception->getMessage());
            flash('error', 'Impossible de créer le compte pour le moment. Veuillez réessayer.');
            redirect('/?page=register');
        }

        flash('success', 'Votre compte bénévole a été créé. Vous pouvez vous connecter.');
        redirect('/?page=login');
    }
}

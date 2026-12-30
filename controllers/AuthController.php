<?php

declare(strict_types=1);

class AuthController
{
    public function __construct(
        private PDO $pdo,
        private Utilisateur $utilisateurs,
        private Benevole $benevoles,
        private Activite $activites
    ) {}

    public function loginForm(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect(is_admin() ? '/?page=dashboard' : '/?page=partenaires');
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        if (!csrf_verify()) {
            flash('error', 'Votre session a expiré. Veuillez réessayer.');
            redirect('/?page=login');
        }

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['mot_de_passe'] ?? '');
        $user = $this->utilisateurs->getByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            flash('error', 'Email ou mot de passe incorrect.');
            redirect('/?page=login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id_user'];
        $_SESSION['user_name'] = $user['nom'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['nom_role'];
        $_SESSION['role_id'] = (int) $user['id_role'];
        $this->activites->create((int) $user['id_user'], 'Connexion au système');
        redirect(is_admin() ? '/?page=dashboard' : '/?page=partenaires');
    }

    public function logout(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->activites->create((int) $_SESSION['user_id'], 'Déconnexion du système');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/?page=login');
    }

    public function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            redirect('/?page=login');
        }
    }

    public function requireAdmin(): void
    {
        $this->requireLogin();
        if (!is_admin()) {
            flash('error', "Accès réservé aux administrateurs.");
            redirect('/?page=partenaires');
        }
    }

    public function profile(): void
    {
        $this->requireLogin();
        $userId = (int) $_SESSION['user_id'];
        $user = $this->utilisateurs->getById($userId);
        if (!$user) {
            redirect('/?page=login');
        }
        $benevole = $this->benevoles->getByUserId($userId);
        require __DIR__ . '/../views/profile.php';
    }

    public function updateProfile(): void
    {
        $this->requireLogin();
        if (!csrf_verify()) {
            flash('error', 'Jeton CSRF invalide.');
            redirect('/?page=profil');
        }

        $id = (int) $_SESSION['user_id'];
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['mot_de_passe'] ?? '');
        $benevole = $this->benevoles->getByUserId($id);

        $current = $this->utilisateurs->getById($id);
        if (!$current) {
            flash('error', 'Compte utilisateur introuvable.');
            redirect('/?page=profil');
        }

        if ($benevole) {
            $nom = trim((string) ($_POST['nom'] ?? ''));
            $prenom = trim((string) ($_POST['prenom'] ?? ''));
            $telephone = trim((string) ($_POST['telephone'] ?? ''));
            $confirmation = (string) ($_POST['confirmation'] ?? '');
            $invalid = $nom === ''
                || $prenom === ''
                || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || strlen($email) > 150
                || !preg_match('/^[2-9][0-9]{7}$/', $telephone)
                || mb_strlen($nom) > 100
                || mb_strlen($prenom) > 100
                || mb_strlen($prenom . ' ' . $nom) > 150
                || ($password !== '' && (strlen($password) < 8 || $password !== $confirmation))
                || ($password === '' && $confirmation !== '');
            if ($invalid) {
                flash('error', 'Vérifiez les noms, l’email, le téléphone tunisien et le mot de passe.');
                redirect('/?page=profil');
            }

            $stmt = $this->pdo->prepare(
                'SELECT COUNT(*) FROM Utilisateur
                 WHERE LOWER(email) = :email AND id_user <> :id_user'
            );
            $stmt->execute(['email' => $email, 'id_user' => $id]);
            if ((int) $stmt->fetchColumn() > 0) {
                flash('error', 'Cette adresse email est déjà utilisée.');
                redirect('/?page=profil');
            }

            try {
                $this->pdo->beginTransaction();
                if (!$this->benevoles->update((int) $benevole['id_benevole'], [
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'telephone' => $telephone,
                ])) {
                    throw new RuntimeException('La mise à jour du profil bénévole a échoué.');
                }
                if (!$this->utilisateurs->update($id, [
                    'nom' => $prenom . ' ' . $nom,
                    'email' => $email,
                    'id_role' => (int) $current['id_role'],
                ])) {
                    throw new RuntimeException('La mise à jour du compte utilisateur a échoué.');
                }
                if ($password !== '' && !$this->utilisateurs->updatePassword($id, $password)) {
                    throw new RuntimeException('La mise à jour du mot de passe a échoué.');
                }
                $this->pdo->commit();
            } catch (Throwable $exception) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                error_log('Volunteer profile update failed: ' . $exception->getMessage());
                flash('error', 'Impossible d’enregistrer le profil. Veuillez réessayer.');
                redirect('/?page=profil');
            }
            $nomUtilisateur = $prenom . ' ' . $nom;
        } else {
            $nomUtilisateur = trim((string) ($_POST['nom'] ?? ''));
            if ($nomUtilisateur === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flash('error', 'Nom ou adresse email invalide.');
                redirect('/?page=profil');
            }
            if ($password !== '' && strlen($password) < 8) {
                flash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
                redirect('/?page=profil');
            }
            $existing = $this->utilisateurs->getByEmail($email);
            if ($existing && (int) $existing['id_user'] !== $id) {
                flash('error', 'Cette adresse email est déjà utilisée.');
                redirect('/?page=profil');
            }
            $this->utilisateurs->update($id, [
                'nom' => $nomUtilisateur,
                'email' => $email,
                'id_role' => (int) $current['id_role'],
            ]);
            if ($password !== '') {
                $this->utilisateurs->updatePassword($id, $password);
            }
        }
        $_SESSION['user_name'] = $nomUtilisateur;
        $_SESSION['user_email'] = $email;
        $this->activites->create($id, 'Modification du profil');
        flash('success', 'Profil enregistré avec succès.');
        redirect('/?page=profil');
    }
}

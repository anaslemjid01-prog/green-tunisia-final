<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';

$utilisateurs = new Utilisateur($pdo);
$benevoles = new Benevole($pdo);
$campagnes = new Campagne($pdo);
$participations = new Participation($pdo);
$roles = new Role($pdo);
$activites = new Activite($pdo);
$auth = new AuthController($pdo, $utilisateurs, $benevoles, $activites);
$benevoleController = new BenevoleController($pdo, $utilisateurs, $benevoles);
$participationController = new ParticipationController($participations, $benevoles);
$campagneController = new CampagneController($campagnes);
$benevoleStatistiqueController = new BenevoleStatistiqueController($pdo, $benevoles, $participations);
$utilisateurController = new UtilisateurController($pdo, $utilisateurs, $roles, $activites, $benevoles);
$roleController = new RoleController($pdo, $roles, $activites);
$statistiqueController = new StatistiqueController($pdo, $utilisateurs, $activites);
$partenaireController = new PartenaireController(new Partenaire($pdo), $activites);
$conventionController = new ConventionController(new Convention($pdo), new Partenaire($pdo), $activites);
$donModel = new Don($pdo);
$donateurModel = new Donateur($pdo);
$donateurController = new DonateurController($donateurModel, $donModel);
$donController = new DonController($pdo, $donModel, $donateurModel, $donateurController);
$articleModel = new Article($pdo);
$categorieModel = new Categorie($pdo);
$avisModel = new Avis($pdo);
$commentaireModel = new Commentaire($pdo);
$articleController = new ArticleController($articleModel, $categorieModel, $avisModel, $commentaireModel);
$categorieController = new CategorieController($categorieModel);
$commentaireController = new CommentaireController($commentaireModel, $articleModel);
$chatbotController = new ChatbotController(new ChatConversation($pdo));

$defaultPage = !empty($_SESSION['user_id']) && is_admin() ? 'dashboard' : 'partenaires';
$page = (string) ($_GET['page'] ?? $defaultPage);
$action = (string) ($_POST['action'] ?? '');

if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->login();
}
if ($page === 'logout') {
    $auth->logout();
}

$publicPages = ['login', 'register', 'partenaires', 'conventions', 'faire_don', 'articles', 'article', 'campagnes', 'campagne', 'chatbot', 'chatbot_api'];
if (!in_array($page, $publicPages, true)) {
    $auth->requireLogin();
}

$adminPages = [
    'dashboard', 'users', 'user_create', 'user_edit', 'user_show', 'roles', 'statistics',
    'gestion_partenaires', 'gestion_conventions', 'gestion_benevoles',
    'benevole_create', 'benevole_edit', 'gestion_participations',
    'participation_create', 'participation_edit', 'statistiques_benevoles',
    'export_participations_pdf', 'export_participations_csv', 'gestion_donateurs', 'gestion_dons',
    'gestion_campagnes', 'campagne_create', 'campagne_edit',
    'gestion_articles', 'article_create', 'article_edit', 'gestion_categories', 'gestion_commentaires',
];
if (in_array($page, $adminPages, true)) {
    $auth->requireAdmin();
}

switch ($page) {
    case 'chatbot':
        $chatbotController->index();
        break;
    case 'chatbot_api':
        $chatbotController->respond();
        break;
    case 'login':
        $auth->loginForm();
        break;
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $benevoleController->register();
        }
        $benevoleController->registerForm();
        break;
    case 'dashboard':
        $statistiqueController->dashboard();
        break;
    case 'users':
        if ($action === 'delete') {
            $utilisateurController->delete();
        }
        $utilisateurController->index();
        break;
    case 'user_create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $utilisateurController->store();
        }
        $utilisateurController->createForm();
        break;
    case 'user_edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $utilisateurController->update();
        }
        $utilisateurController->editForm();
        break;
    case 'user_show':
        $utilisateurController->show();
        break;
    case 'roles':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'update') {
                $roleController->update();
            } elseif ($action === 'delete') {
                $roleController->delete();
            } else {
                $roleController->store();
            }
        }
        $roleController->index();
        break;
    case 'statistics':
        $statistiqueController->statistics();
        break;
    case 'statistiques_benevoles':
        $benevoleStatistiqueController->index();
        break;
    case 'export_participations_pdf':
        $benevoleStatistiqueController->exportParticipationHistory();
        break;
    case 'partenaires':
        $partenaireController->index();
        break;
    case 'conventions':
        $conventionController->index();
        break;
    case 'campagnes':
        $campagneController->index();
        break;
    case 'campagne':
        $campagneController->show();
        break;
    case 'gestion_campagnes':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'delete') {
                $campagneController->delete();
            }
            flash('error', 'Action invalide.');
            redirect('/?page=gestion_campagnes');
        }
        $campagneController->manage();
        break;
    case 'campagne_create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $campagneController->store();
        }
        $campagneController->createForm();
        break;
    case 'campagne_edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $campagneController->update();
        }
        $campagneController->editForm();
        break;
    case 'export_participations_csv':
        $participationController->exportCsvAdmin();
        break;
    case 'export_mes_participations_csv':
        $participationController->exportCsvVolunteer();
        break;
    case 'articles':
        $articleController->index();
        break;
    case 'article':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'rate') {
                $articleController->rate();
            } elseif ($action === 'comment') {
                $commentaireController->storePublic();
            } else {
                flash('error', 'Action invalide.');
                redirect('/?page=articles');
            }
        }
        $articleController->show();
        break;
    case 'gestion_articles':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'delete') {
                $articleController->delete();
            }
            flash('error', 'Action invalide.');
            redirect('/?page=gestion_articles');
        }
        $articleController->manage();
        break;
    case 'article_create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $articleController->store();
        }
        $articleController->createForm();
        break;
    case 'article_edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $articleController->update();
        }
        $articleController->editForm();
        break;
    case 'gestion_categories':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'update') {
                $categorieController->update();
            } elseif ($action === 'delete') {
                $categorieController->delete();
            } elseif ($action === 'create') {
                $categorieController->create();
            } else {
                flash('error', 'Action invalide.');
                redirect('/?page=gestion_categories');
            }
        }
        $categorieController->manage();
        break;
    case 'gestion_commentaires':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $commentaireController->delete();
        }
        $commentaireController->manage();
        break;
    case 'faire_don':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $donController->storePublicDonation();
        }
        $donController->publicForm();
        break;
    case 'gestion_donateurs':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'update') {
                $donateurController->updateDonor();
            } elseif ($action === 'delete') {
                $donateurController->deleteDonor();
            } elseif ($action === 'create') {
                $donateurController->createDonor();
            } else {
                flash('error', 'Action invalide.');
                redirect('/?page=gestion_donateurs');
            }
        }
        $donateurController->manageDonors();
        break;
    case 'gestion_dons':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'update') {
                $donController->updateDonation();
            } elseif ($action === 'delete') {
                $donController->deleteDonation();
            } elseif ($action === 'create') {
                $donController->createDonation();
            } else {
                flash('error', 'Action invalide.');
                redirect('/?page=gestion_dons');
            }
        }
        $donController->manageDonations();
        break;
    case 'gestion_benevoles':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'delete') {
                $benevoleController->delete();
            }
            flash('error', 'Action invalide.');
            redirect('/?page=gestion_benevoles');
        }
        $benevoleController->manage();
        break;
    case 'benevole_create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $benevoleController->store();
        }
        $benevoleController->createForm();
        break;
    case 'benevole_edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $benevoleController->update();
        }
        $benevoleController->editForm();
        break;
    case 'gestion_participations':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'delete') {
                $participationController->deleteAdmin();
            } elseif ($action === 'status') {
                $participationController->updateStatusAdmin();
            }
            flash('error', 'Action invalide.');
            redirect('/?page=gestion_participations');
        }
        $participationController->manage();
        break;
    case 'participation_create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $participationController->store();
        }
        $participationController->createForm();
        break;
    case 'participation_edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $participationController->updateAdmin();
        }
        $participationController->editForm();
        break;
    case 'mes_participations':
        $participationController->index();
        break;
    case 'gestion_partenaires':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'update') {
                $partenaireController->update();
            } elseif ($action === 'delete') {
                $partenaireController->delete();
            } else {
                $partenaireController->store();
            }
        }
        $partenaireController->manage();
        break;
    case 'gestion_conventions':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'update') {
                $conventionController->update();
            } elseif ($action === 'delete') {
                $conventionController->delete();
            } else {
                $conventionController->store();
            }
        }
        $conventionController->manage();
        break;
    case 'profil':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->updateProfile();
        }
        $auth->profile();
        break;
    default:
        http_response_code(404);
        require __DIR__ . '/../views/404.php';
}

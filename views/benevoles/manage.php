<?php
$pageTitle = 'Gestion des bénévoles';
$activePage = 'gestion_benevoles';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1 class="page-title">Gestion des bénévoles</h1>
        <a class="btn btn-success" href="/?page=benevole_create"><i class="bi bi-person-plus me-1"></i>Ajouter un bénévole</a>
    </div>
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
    <div class="card mb-3">
        <div class="card-body">
            <form class="row g-2" method="get" action="/">
                <input type="hidden" name="page" value="gestion_benevoles">
                <div class="col-md-9">
                    <label class="visually-hidden" for="volunteer-search">Rechercher un bénévole</label>
                    <input id="volunteer-search" class="form-control" name="q" value="<?= e($search) ?>" placeholder="Nom, prénom, email ou téléphone">
                </div>
                <div class="col-md-3"><button class="btn btn-outline-success w-100" type="submit">Rechercher</button></div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Participations</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($benevoles as $benevole): ?>
                        <tr>
                            <td><?= e($benevole['nom']) ?></td>
                            <td><?= e($benevole['prenom']) ?></td>
                            <td><?= e($benevole['email']) ?></td>
                            <td><?= e($benevole['telephone'] ?? '') ?></td>
                            <td><?= (int) $benevole['nb_participations'] ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-sm btn-outline-primary" href="/?page=benevole_edit&amp;id=<?= (int) $benevole['id_benevole'] ?>">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                    <form method="post" action="/?page=gestion_benevoles" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id_benevole" value="<?= (int) $benevole['id_benevole'] ?>">
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer ce bénévole et ses participations ?">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$benevoles): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucun bénévole trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

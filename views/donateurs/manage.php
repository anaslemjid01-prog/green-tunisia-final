<?php
$pageTitle = 'Gestion des donateurs';
$activePage = 'gestion_donateurs';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div><h1 class="page-title">Gestion des donateurs</h1><p class="text-muted">Ajouter, modifier et consulter les donateurs.</p></div>
        <a class="btn btn-outline-success" href="/?page=faire_don" target="_blank">Voir le formulaire public</a>
    </div>
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>

    <?php require __DIR__ . '/../dons/_ranking.php'; ?>

    <section class="card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Ajouter un donateur</h2>
            <form method="post" action="/?page=gestion_donateurs" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="create">
                <div class="col-md-4">
                    <label class="form-label" for="new-donor-name">Nom</label>
                    <input class="form-control" id="new-donor-name" name="nom" minlength="2" maxlength="150" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="new-donor-email">Email (facultatif)</label>
                    <input class="form-control" id="new-donor-email" name="email" type="email" maxlength="150">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="new-donor-phone">Téléphone (facultatif)</label>
                    <input class="form-control" id="new-donor-phone" name="telephone" inputmode="numeric" maxlength="8" pattern="[0-9]{8}">
                </div>
                <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success w-100" type="submit" aria-label="Ajouter"><i class="bi bi-plus-lg"></i></button></div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Dons</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($donateurs as $donateur): ?>
                    <?php $id = (int) $donateur['id_donateur']; ?>
                    <tr>
                        <td><?= e($donateur['nom']) ?></td>
                        <td><?= e($donateur['email'] ?? '—') ?></td>
                        <td><?= e($donateur['telephone'] ?? '—') ?></td>
                        <td><span class="badge bg-secondary"><?= (int) $donateur['don_count'] ?></span></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-donor-<?= $id ?>" aria-label="Modifier <?= e($donateur['nom']) ?>"><i class="bi bi-pencil"></i></button>
                            <form method="post" action="/?page=gestion_donateurs" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id_donateur" value="<?= $id ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer ce donateur ? Un donateur ayant des dons ne peut pas être supprimé." aria-label="Supprimer <?= e($donateur['nom']) ?>"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-donor-<?= $id ?>"><td colspan="5">
                        <form method="post" action="/?page=gestion_donateurs" class="row g-2 p-2">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id_donateur" value="<?= $id ?>">
                            <div class="col-md-4"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?= e($donateur['nom']) ?>" minlength="2" maxlength="150" required></div>
                            <div class="col-md-4"><label class="form-label">Email (facultatif)</label><input class="form-control" type="email" name="email" value="<?= e($donateur['email'] ?? '') ?>" maxlength="150"></div>
                            <div class="col-md-3"><label class="form-label">Téléphone (facultatif)</label><input class="form-control" name="telephone" value="<?= e($donateur['telephone'] ?? '') ?>" inputmode="numeric" maxlength="8" pattern="[0-9]{8}"></div>
                            <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit" aria-label="Enregistrer"><i class="bi bi-check-lg"></i></button></div>
                        </form>
                    </td></tr>
                <?php endforeach; ?>
                <?php if (!$donateurs): ?><tr><td colspan="5" class="text-center text-muted py-4">Aucun donateur enregistré.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

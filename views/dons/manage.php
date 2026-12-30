<?php
$pageTitle = 'Gestion des dons';
$activePage = 'gestion_dons';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header"><h1 class="page-title">Gestion des dons</h1><p class="text-muted">Enregistrer et suivre les dons reçus.</p></div>
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>

    <?php require __DIR__ . '/_ranking.php'; ?>

    <section class="card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Ajouter un don</h2>
            <?php if (!$donateurs): ?>
                <p class="text-muted mb-0">Ajoutez d’abord un donateur ou utilisez le formulaire public.</p>
            <?php else: ?>
                <form method="post" action="/?page=gestion_dons" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="col-md-4">
                        <label class="form-label" for="new-donation-donor">Donateur</label>
                        <select class="form-select" id="new-donation-donor" name="id_donateur" required>
                            <option value="">Choisir un donateur</option>
                            <?php foreach ($donateurs as $donateur): ?>
                                <option value="<?= (int) $donateur['id_donateur'] ?>"><?= e($donateur['nom']) ?><?= !empty($donateur['email']) ? ' — ' . e($donateur['email']) : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2"><label class="form-label" for="new-donation-amount">Montant (TND)</label><input class="form-control" id="new-donation-amount" name="montant" type="number" min="0.01" max="99999999.99" step="0.01" required></div>
                    <div class="col-md-2"><label class="form-label" for="new-donation-type">Type</label><select class="form-select" id="new-donation-type" name="type_don" required><option value="Financier">Financier</option><option value="Matériel">Matériel</option><option value="Nature">Nature</option></select></div>
                    <div class="col-md-2"><label class="form-label" for="new-donation-date">Date</label><input class="form-control" id="new-donation-date" name="date_don" type="date" required></div>
                    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-success w-100" type="submit"><i class="bi bi-plus-lg me-1"></i>Ajouter</button></div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <section class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Donateur</th><th>Montant</th><th>Type</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($dons as $don): ?>
                    <?php $id = (int) $don['id_don']; ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($don['donateur_nom']) ?></div>
                            <small class="text-muted"><?= e($don['donateur_email'] ?? 'Email non renseigné') ?> · <?= e($don['donateur_telephone'] ?? 'Téléphone non renseigné') ?></small>
                        </td>
                        <td><?= e(number_format((float) $don['montant'], 2)) ?> TND</td>
                        <td><?= e($don['type_don'] ?? '') ?></td>
                        <td><?= e(date('d/m/Y', strtotime($don['date_don']))) ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-donation-<?= $id ?>" aria-label="Modifier le don"><i class="bi bi-pencil"></i></button>
                            <form method="post" action="/?page=gestion_dons" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id_don" value="<?= $id ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer ce don ?" aria-label="Supprimer le don"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <tr class="collapse" id="edit-donation-<?= $id ?>"><td colspan="5">
                        <form method="post" action="/?page=gestion_dons" class="row g-2 p-2">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id_don" value="<?= $id ?>">
                            <div class="col-md-4"><label class="form-label">Donateur</label><select class="form-select" name="id_donateur" required><?php foreach ($donateurs as $donateur): ?><option value="<?= (int) $donateur['id_donateur'] ?>" <?= (int) $don['id_donateur'] === (int) $donateur['id_donateur'] ? 'selected' : '' ?>><?= e($donateur['nom']) ?><?= !empty($donateur['email']) ? ' — ' . e($donateur['email']) : '' ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-2"><label class="form-label">Montant (TND)</label><input class="form-control" name="montant" type="number" min="0.01" max="99999999.99" step="0.01" value="<?= e($don['montant']) ?>" required></div>
                            <div class="col-md-2"><label class="form-label">Type</label><select class="form-select" name="type_don" required><?php foreach (['Financier', 'Matériel', 'Nature'] as $type): ?><option value="<?= e($type) ?>" <?= $don['type_don'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-2"><label class="form-label">Date</label><input class="form-control" name="date_don" type="date" value="<?= e($don['date_don']) ?>" required></div>
                            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Enregistrer</button></div>
                        </form>
                    </td></tr>
                <?php endforeach; ?>
                <?php if (!$dons): ?><tr><td colspan="5" class="text-center text-muted py-4">Aucun don enregistré.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

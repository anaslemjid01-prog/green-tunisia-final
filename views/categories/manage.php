<?php
$pageTitle = 'Gestion des catégories';
$activePage = 'gestion_categories';
$pageStylesheet = '/assets/css/articles.css';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="articles-feature">
        <div class="page-header"><h1 class="page-title">Gestion des catégories</h1></div>
        <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
        <section class="card mb-4">
            <div class="card-body p-4">
                <h2 class="h5">Ajouter une catégorie</h2>
                <form method="post" action="/?page=gestion_categories" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="col-md-4"><label class="form-label" for="new-category-name">Nom</label><input class="form-control" id="new-category-name" name="nom" maxlength="100" required></div>
                    <div class="col-md-6"><label class="form-label" for="new-category-description">Description</label><input class="form-control" id="new-category-description" name="description"></div>
                    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-success w-100" type="submit">Ajouter</button></div>
                </form>
            </div>
        </section>
        <section class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Catégorie</th><th>Articles</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($categories as $category): ?>
                        <?php $id = (int) $category['id_categorie']; $count = $articleCounts[$id] ?? 0; ?>
                        <tr>
                            <td><strong><?= e($category['nom']) ?></strong><?php if (!empty($category['description'])): ?><div class="small text-muted"><?= e($category['description']) ?></div><?php endif; ?></td>
                            <td><?= (int) $count ?></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-category-<?= $id ?>" aria-label="Modifier <?= e($category['nom']) ?>"><i class="bi bi-pencil"></i></button>
                                <?php if ($count === 0): ?>
                                    <form class="d-inline" method="post" action="/?page=gestion_categories">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id_categorie" value="<?= $id ?>">
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer cette catégorie ?">Supprimer</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Suppression bloquée</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr class="collapse" id="edit-category-<?= $id ?>"><td colspan="3">
                            <form method="post" action="/?page=gestion_categories" class="row g-2 p-2">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id_categorie" value="<?= $id ?>">
                                <div class="col-md-4"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?= e($category['nom']) ?>" maxlength="100" required></div>
                                <div class="col-md-6"><label class="form-label">Description</label><input class="form-control" name="description" value="<?= e($category['description'] ?? '') ?>"></div>
                                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Enregistrer</button></div>
                            </form>
                        </td></tr>
                    <?php endforeach; ?>
                    <?php if (!$categories): ?><tr><td colspan="3" class="text-center text-muted py-4">Aucune catégorie enregistrée.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

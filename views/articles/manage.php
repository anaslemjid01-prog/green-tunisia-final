<?php
$pageTitle = 'Gestion des articles';
$activePage = 'gestion_articles';
$pageStylesheet = '/assets/css/articles.css';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="articles-feature">
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div><h1 class="page-title">Gestion des articles</h1><p class="text-muted">Publier et organiser les articles.</p></div>
            <a class="btn btn-success" href="/?page=article_create"><i class="bi bi-plus-circle me-1"></i>Ajouter un article</a>
        </div>
        <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
        <form class="card card-body mb-3" method="get" action="/">
            <input type="hidden" name="page" value="gestion_articles">
            <label class="form-label" for="admin-article-category">Filtrer par catégorie</label>
            <div class="d-flex gap-2">
                <select class="form-select" id="admin-article-category" name="categorie">
                    <option value="0">Toutes les catégories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id_categorie'] ?>" <?= $filters['category'] === (int) $category['id_categorie'] ? 'selected' : '' ?>><?= e($category['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline-success" type="submit">Filtrer</button>
            </div>
        </form>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Titre</th><th>Catégorie</th><th>Date</th><th>Lectures</th><th>Note</th><th>Commentaires</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($articles as $item): ?>
                        <?php $timestamp = !empty($item['date_publication']) ? strtotime($item['date_publication']) : false; ?>
                        <tr>
                            <td><?= e($item['titre']) ?></td>
                            <td><?= e($item['nom_categorie']) ?></td>
                            <td><?= $timestamp !== false ? e(date('d/m/Y', $timestamp)) : '—' ?></td>
                            <td><?= (int) $item['vues'] ?></td>
                            <td><?= e(number_format((float) $item['moyenne'], 1)) ?>/5 (<?= (int) $item['nb_avis'] ?>)</td>
                            <td><?= (int) $item['nb_commentaires'] ?></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="/?page=article_edit&amp;id=<?= (int) $item['id_article'] ?>">Modifier</a>
                                <form class="d-inline" method="post" action="/?page=gestion_articles">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_article" value="<?= (int) $item['id_article'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer cet article et ses avis/commentaires ?">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$articles): ?><tr><td colspan="7" class="text-center text-muted py-4">Aucun article trouvé.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

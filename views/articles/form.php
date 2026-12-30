<?php
$editing = !empty($article['id_article']);
$pageTitle = $editing ? 'Modifier un article' : 'Ajouter un article';
$activePage = 'gestion_articles';
$pageStylesheet = '/assets/css/articles.css';
$formAction = $editing
    ? '/?page=article_edit&id=' . (int) $article['id_article']
    : '/?page=article_create';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="articles-feature">
        <div class="page-header"><h1 class="page-title"><?= $editing ? 'Modifier l’article' : 'Ajouter un article' ?></h1></div>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
        <?php if (!$categories): ?><div class="alert alert-warning">Créez d’abord une catégorie.</div><?php endif; ?>
        <section class="card">
            <div class="card-body p-4">
                <form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <?php if ($editing): ?><input type="hidden" name="id_article" value="<?= (int) $article['id_article'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label" for="article-title">Titre</label>
                        <input class="form-control" id="article-title" name="titre" maxlength="255" value="<?= e($article['titre'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="article-category">Catégorie</label>
                        <select class="form-select" id="article-category" name="id_categorie" required <?= !$categories ? 'disabled' : '' ?>>
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['id_categorie'] ?>" <?= (int) ($article['id_categorie'] ?? 0) === (int) $category['id_categorie'] ? 'selected' : '' ?>><?= e($category['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="article-date">Date de publication</label>
                        <input class="form-control" id="article-date" type="date" name="date_publication" value="<?= e(substr((string) ($article['date_publication'] ?? ''), 0, 10)) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="article-content">Contenu</label>
                        <textarea class="form-control" id="article-content" name="contenu" rows="10" required><?= e($article['contenu'] ?? '') ?></textarea>
                    </div>
                    <?php if (!empty($article['image'])): ?>
                        <?php $currentImage = basename((string) $article['image']); ?>
                        <div class="mb-3"><img class="article-admin-preview" src="<?= e('/uploads/articles/' . rawurlencode($currentImage)) ?>" alt="Image actuelle"><p class="text-muted small">Laissez le champ vide pour conserver l’image actuelle.</p></div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label" for="article-image">Image (JPEG, PNG, WebP ou GIF, 2 Mo maximum)</label>
                        <input class="form-control" id="article-image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                    </div>
                    <button class="btn btn-success" type="submit" <?= !$categories ? 'disabled' : '' ?>><?= $editing ? 'Enregistrer' : 'Publier' ?></button>
                    <a class="btn btn-link" href="/?page=gestion_articles">Annuler</a>
                </form>
            </div>
        </section>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

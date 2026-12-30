<?php
$pageTitle = 'Articles';
$activePage = 'articles';
$pageStylesheet = '/assets/css/articles.css';
require __DIR__ . '/../layout/front_header.php';
?>
<div class="articles-feature">
    <section class="front-hero mb-4">
        <span class="front-eyebrow">GREEN TUNISIA</span>
        <h1>Nos articles</h1>
        <p>Actualités, conseils et récits autour de nos actions pour l’environnement.</p>
    </section>

    <?php if ($featured): ?>
        <a class="articles-featured" href="/?page=article&amp;id=<?= (int) $featured['id_article'] ?>">
            <span>Le coup de cœur des lecteurs</span>
            <strong><?= e($featured['titre']) ?></strong>
            <span><?= e(number_format((float) $featured['moyenne'], 1)) ?>/5</span>
        </a>
    <?php endif; ?>

    <form method="get" action="/" class="card p-3 mb-4">
        <input type="hidden" name="page" value="articles">
        <div class="row g-2 align-items-end">
            <div class="col-lg-4">
                <label class="form-label" for="article-search">Recherche</label>
                <input class="form-control" id="article-search" type="search" name="q" maxlength="100" value="<?= e($filters['query']) ?>" placeholder="Titre ou contenu">
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="article-category">Catégorie</label>
                <select class="form-select" id="article-category" name="categorie">
                    <option value="0">Toutes</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id_categorie'] ?>" <?= $filters['category'] === (int) $category['id_categorie'] ? 'selected' : '' ?>><?= e($category['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="article-rating">Note minimale</label>
                <select class="form-select" id="article-rating" name="note">
                    <option value="0">Toutes</option>
                    <?php foreach ([4, 3, 2] as $rating): ?>
                        <option value="<?= $rating ?>" <?= $filters['rating'] === $rating ? 'selected' : '' ?>><?= $rating ?> étoiles et plus</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="article-period">Période</label>
                <select class="form-select" id="article-period" name="periode">
                    <option value="0">Toutes les dates</option>
                    <option value="7" <?= $filters['period'] === 7 ? 'selected' : '' ?>>7 derniers jours</option>
                    <option value="30" <?= $filters['period'] === 30 ? 'selected' : '' ?>>30 derniers jours</option>
                    <option value="365" <?= $filters['period'] === 365 ? 'selected' : '' ?>>12 derniers mois</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="article-sort">Trier par</label>
                <select class="form-select" id="article-sort" name="tri">
                    <option value="recent" <?= $filters['sort'] === 'recent' ? 'selected' : '' ?>>Plus récents</option>
                    <option value="oldest" <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Plus anciens</option>
                    <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Mieux notés</option>
                    <option value="views" <?= $filters['sort'] === 'views' ? 'selected' : '' ?>>Plus lus</option>
                    <option value="comments" <?= $filters['sort'] === 'comments' ? 'selected' : '' ?>>Plus commentés</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-success" type="submit">Rechercher</button>
                <a class="btn btn-outline-secondary" href="/?page=articles">Réinitialiser</a>
            </div>
        </div>
    </form>

    <p class="text-muted"><?= count($articles) ?> article(s) trouvé(s)</p>
    <?php if (!$articles): ?>
        <div class="alert alert-light">Aucun article ne correspond à votre recherche.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($articles as $item): ?>
                <?php
                $imageName = $item['image'] ? basename((string) $item['image']) : '';
                $imageUrl = $imageName !== '' ? '/uploads/articles/' . rawurlencode($imageName) : null;
                $timestamp = !empty($item['date_publication']) ? strtotime($item['date_publication']) : false;
                ?>
                <div class="col-md-6 col-xl-4">
                    <article class="card article-feature-card h-100">
                        <?php if ($imageUrl): ?>
                            <img class="article-feature-image" src="<?= e($imageUrl) ?>" alt="<?= e($item['titre']) ?>">
                        <?php else: ?>
                            <div class="article-feature-placeholder" aria-hidden="true"><i class="bi bi-leaf"></i></div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-success align-self-start mb-2"><?= e($item['nom_categorie']) ?></span>
                            <h2 class="h5"><?= e($item['titre']) ?></h2>
                            <p class="article-feature-meta">
                                <?= $timestamp !== false ? e(date('d/m/Y', $timestamp)) : 'Date non renseignée' ?>
                                · <?= ArticleController::readingTime((string) $item['contenu']) ?> min de lecture
                            </p>
                            <p><?= e(mb_strlen($item['contenu']) > 150 ? mb_substr($item['contenu'], 0, 150) . '…' : $item['contenu']) ?></p>
                            <p class="article-feature-meta mt-auto">
                                <?= e(number_format((float) $item['moyenne'], 1)) ?>/5 (<?= (int) $item['nb_avis'] ?> avis)
                                · <?= (int) $item['vues'] ?> vues
                                · <?= (int) $item['nb_commentaires'] ?> commentaires
                            </p>
                            <a class="btn btn-outline-success align-self-start" href="/?page=article&amp;id=<?= (int) $item['id_article'] ?>">Lire l’article</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/front_footer.php'; ?>

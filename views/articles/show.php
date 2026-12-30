<?php
$pageTitle = $article ? $article['titre'] : 'Article introuvable';
$activePage = 'article';
$pageStylesheet = '/assets/css/articles.css';
require __DIR__ . '/../layout/front_header.php';
?>
<div class="articles-feature">
    <?php if ($article === null): ?>
        <h1>Article introuvable</h1>
        <a class="btn btn-outline-success" href="/?page=articles">Retour aux articles</a>
    <?php else: ?>
        <?php
        $imageName = $article['image'] ? basename((string) $article['image']) : '';
        $imageUrl = $imageName !== '' ? '/uploads/articles/' . rawurlencode($imageName) : null;
        $timestamp = !empty($article['date_publication']) ? strtotime($article['date_publication']) : false;
        ?>
        <p><a href="/?page=articles"><i class="bi bi-arrow-left me-1"></i>Retour aux articles</a></p>
        <article class="card article-detail-card mb-4">
            <?php if ($imageUrl): ?><img class="article-detail-image" src="<?= e($imageUrl) ?>" alt="<?= e($article['titre']) ?>"><?php endif; ?>
            <div class="card-body p-4">
                <span class="badge text-bg-success mb-2"><?= e($article['nom_categorie']) ?></span>
                <h1><?= e($article['titre']) ?></h1>
                <p class="article-feature-meta">
                    Publié le <?= $timestamp !== false ? e(date('d/m/Y', $timestamp)) : 'Date non renseignée' ?>
                    · <?= ArticleController::readingTime((string) $article['contenu']) ?> min de lecture
                    · <?= (int) ($article['vues'] ?? 0) ?> vues
                </p>
                <div class="article-content"><?= nl2br(e($article['contenu'])) ?></div>
            </div>
        </article>

        <section class="card p-4 mb-4">
            <h2 class="h4">Votre avis</h2>
            <p class="mb-3">
                <span class="article-stars" aria-label="<?= e(number_format((float) $ratingSummary['moyenne'], 1)) ?> sur 5">★★★★★</span>
                <strong><?= e(number_format((float) $ratingSummary['moyenne'], 1)) ?>/5</strong>
                <span class="text-muted">(<?= (int) $ratingSummary['total'] ?> avis)</span>
            </p>
            <form method="post" action="/?page=article&amp;id=<?= (int) $article['id_article'] ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="rate">
                <input type="hidden" name="id_article" value="<?= (int) $article['id_article'] ?>">
                <label class="form-label" for="rating-note">Note de 1 à 5</label>
                <select class="form-select article-rating-select" id="rating-note" name="note" required>
                    <option value="">Choisir une note</option>
                    <?php for ($note = 5; $note >= 1; $note--): ?>
                        <option value="<?= $note ?>" <?= $visitorRating === $note ? 'selected' : '' ?>><?= $note ?> / 5</option>
                    <?php endfor; ?>
                </select>
                <button class="btn btn-success mt-3" type="submit"><?= $visitorRating > 0 ? 'Modifier ma note' : 'Envoyer ma note' ?></button>
            </form>
        </section>

        <section class="card p-4 mb-4">
            <h2 class="h4">Commentaires (<?= count($comments) ?>)</h2>
            <form method="post" action="/?page=article&amp;id=<?= (int) $article['id_article'] ?>" class="mb-4">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="comment">
                <input type="hidden" name="id_article" value="<?= (int) $article['id_article'] ?>">
                <div class="article-honeypot" aria-hidden="true">
                    <label for="site-web">Site web</label>
                    <input type="text" id="site-web" name="site_web" tabindex="-1" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="comment-author">Nom</label>
                    <input class="form-control" id="comment-author" name="auteur" minlength="2" maxlength="60" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="comment-content">Commentaire</label>
                    <textarea class="form-control" id="comment-content" name="contenu" rows="4" minlength="3" maxlength="1000" required></textarea>
                </div>
                <button class="btn btn-success" type="submit">Publier</button>
            </form>
            <?php if (!$comments): ?><p class="text-muted">Soyez le premier à commenter.</p><?php endif; ?>
            <?php foreach ($comments as $comment): ?>
                <article class="article-comment">
                    <div class="d-flex justify-content-between gap-2">
                        <strong><?= e($comment['auteur']) ?></strong>
                        <time class="text-muted" datetime="<?= e($comment['date_commentaire']) ?>"><?= e(date('d/m/Y H:i', strtotime($comment['date_commentaire']))) ?></time>
                    </div>
                    <p class="mb-0"><?= nl2br(e($comment['contenu'])) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <?php if ($relatedArticles): ?>
            <section class="mb-3">
                <h2 class="h4">Articles similaires</h2>
                <div class="row g-3">
                    <?php foreach ($relatedArticles as $related): ?>
                        <div class="col-md-4"><a class="card p-3 h-100" href="/?page=article&amp;id=<?= (int) $related['id_article'] ?>"><?= e($related['titre']) ?></a></div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/front_footer.php'; ?>

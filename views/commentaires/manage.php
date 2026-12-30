<?php
$pageTitle = 'Modération des commentaires';
$activePage = 'gestion_commentaires';
$pageStylesheet = '/assets/css/articles.css';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="articles-feature">
        <div class="page-header"><h1 class="page-title">Modération des commentaires</h1></div>
        <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
        <section class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Article</th><th>Auteur</th><th>Commentaire</th><th>Date</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($commentaires as $comment): ?>
                        <tr>
                            <td><a href="/?page=article&amp;id=<?= (int) $comment['id_article'] ?>"><?= e($comment['titre']) ?></a></td>
                            <td><?= e($comment['auteur']) ?></td>
                            <td><?= nl2br(e($comment['contenu'])) ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($comment['date_commentaire']))) ?></td>
                            <td class="text-end">
                                <form method="post" action="/?page=gestion_commentaires">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id_commentaire" value="<?= (int) $comment['id_commentaire'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer ce commentaire ?">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$commentaires): ?><tr><td colspan="5" class="text-center text-muted py-4">Aucun commentaire.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

<?php
$pageTitle = $campagne ? $campagne['titre'] : 'Campagne introuvable';
$activePage = 'campagne';
$pageStylesheet = '/assets/css/campaigns.css';
require __DIR__ . '/../layout/front_header.php';
?>
<div class="campaigns-feature">
    <?php if ($campagne === null): ?>
        <h1>Campagne introuvable</h1>
        <a class="btn btn-outline-success" href="/?page=campagnes">Retour aux campagnes</a>
    <?php else: ?>
        <p><a href="/?page=campagnes">Retour aux campagnes</a></p>
        <article class="card campaign-detail-card">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <span class="badge text-bg-success"><?= e($campagne['type_campagne'] ?? 'Autre') ?></span>
                    <span class="badge text-bg-secondary"><?= e($campagne['statut']) ?></span>
                </div>
                <h1 class="mt-3"><?= e($campagne['titre']) ?></h1>
                <dl class="campaign-facts campaign-facts-inline">
                    <dt>Date</dt><dd><?= e(date('d/m/Y', strtotime($campagne['date']))) ?></dd>
                    <dt>Lieu</dt><dd><?= e($campagne['lieu'] ?? 'Non précisé') ?></dd>
                    <dt>Objectif</dt><dd><?= e($campagne['objectif'] ?? '—') ?></dd>
                </dl>
                <h2 class="h5">Description</h2>
                <p class="campaign-description"><?= nl2br(e($campagne['description'] ?? '')) ?></p>
                <section class="campaign-capacity p-3 mb-4">
                    <h2 class="h5">Places disponibles</h2>
                    <?php if ($campagne['capacite_max'] === null): ?>
                        <p class="mb-0"><?= (int) $campagne['nb_participants'] ?> participation(s) active(s) · capacité illimitée</p>
                    <?php else: ?>
                        <p><?= (int) $campagne['nb_participants'] ?> / <?= (int) $campagne['capacite_max'] ?> participant(s) · <?= (int) $campagne['places_restantes'] ?> place(s) restante(s)</p>
                        <div class="progress" role="progressbar" aria-valuenow="<?= $capacityPercent ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: <?= $capacityPercent ?>%"></div>
                        </div>
                    <?php endif; ?>
                </section>
                <?php if ($canJoin): ?>
                    <?php if (!empty($_SESSION['user_id']) && mb_strtolower((string) ($_SESSION['role'] ?? ''), 'UTF-8') === 'bénévole'): ?>
                        <a class="btn btn-success" href="/?page=mes_participations">Rejoindre depuis mon espace bénévole</a>
                    <?php elseif (empty($_SESSION['user_id'])): ?>
                        <a class="btn btn-success" href="/?page=login">Connectez-vous pour participer</a>
                        <a class="btn btn-outline-success" href="/?page=register">Créer un compte bénévole</a>
                    <?php else: ?>
                        <p class="text-muted mb-0">La participation est réservée aux comptes bénévoles.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="alert alert-secondary mb-0"><?= e($availabilityMessage) ?></p>
                <?php endif; ?>
            </div>
        </article>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/front_footer.php'; ?>

<?php
$pageTitle = 'Campagnes écologiques';
$activePage = 'campagnes';
$pageStylesheet = '/assets/css/campaigns.css';
require __DIR__ . '/../layout/front_header.php';
?>
<div class="campaigns-feature">
    <section class="front-hero mb-4">
        <span class="front-eyebrow">GREEN TUNISIA</span>
        <h1>Campagnes écologiques</h1>
        <p>Découvrez les actions locales et rejoignez les campagnes ouvertes.</p>
        <p class="mb-0"><?= (int) $stats['active'] ?> campagne(s) à venir ou en cours</p>
    </section>

    <form class="card card-body mb-4" method="get" action="/">
        <input type="hidden" name="page" value="campagnes">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="campaign-query">Recherche</label>
                <input class="form-control" id="campaign-query" name="q" value="<?= e($filters['query']) ?>" maxlength="100" placeholder="Titre, lieu ou objectif">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="campaign-type">Type</label>
                <select class="form-select" id="campaign-type" name="type">
                    <option value="">Tous les types</option>
                    <?php foreach (Campagne::TYPES as $type): ?>
                        <option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="campaign-upcoming" name="disponibles" value="1" <?= $filters['upcoming'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="campaign-upcoming">À venir et ouvertes</label>
                </div>
                <button class="btn btn-success w-100" type="submit">Filtrer</button>
            </div>
        </div>
    </form>

    <?php if (!$campagnes): ?>
        <div class="alert alert-light">Aucune campagne ne correspond à ces critères.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($campagnes as $campagne): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="card campaign-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between gap-2 mb-2">
                                <span class="badge text-bg-success"><?= e($campagne['type_campagne'] ?? 'Autre') ?></span>
                                <span class="badge text-bg-secondary"><?= e($campagne['statut']) ?></span>
                            </div>
                            <h2 class="h5"><?= e($campagne['titre']) ?></h2>
                            <p><?= e(mb_strimwidth((string) $campagne['description'], 0, 150, '…')) ?></p>
                            <dl class="campaign-facts mt-auto">
                                <dt>Date</dt><dd><?= e(date('d/m/Y', strtotime($campagne['date']))) ?></dd>
                                <dt>Lieu</dt><dd><?= e($campagne['lieu'] ?? 'Non précisé') ?></dd>
                                <dt>Participants actifs</dt><dd><?= (int) $campagne['nb_participants'] ?></dd>
                                <dt>Places restantes</dt>
                                <dd><?= $campagne['places_restantes'] === null ? 'Illimitées' : (int) $campagne['places_restantes'] ?></dd>
                            </dl>
                            <a class="btn btn-outline-success" href="/?page=campagne&amp;id=<?= (int) $campagne['id_campagne'] ?>">Voir les détails</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/front_footer.php'; ?>

<?php
$pageTitle = 'Gestion des campagnes';
$activePage = 'gestion_campagnes';
$pageStylesheet = '/assets/css/campaigns.css';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="campaigns-feature">
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div><h1 class="page-title">Gestion des campagnes</h1><p class="text-muted">Créer et suivre les campagnes et leurs participations.</p></div>
            <a class="btn btn-success" href="/?page=campagne_create">Nouvelle campagne</a>
        </div>
        <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="card card-body"><span>Total campagnes</span><strong class="fs-3"><?= (int) $stats['total'] ?></strong></div></div>
            <div class="col-sm-6 col-xl-3"><div class="card card-body"><span>À venir / en cours</span><strong class="fs-3"><?= (int) $stats['active'] ?></strong></div></div>
            <div class="col-sm-6 col-xl-3"><div class="card card-body"><span>Participations actives</span><strong class="fs-3"><?= (int) $stats['participations'] ?></strong><small><?= (int) $stats['pending'] ?> en attente</small></div></div>
            <div class="col-sm-6 col-xl-3"><div class="card card-body"><span>Remplissage des capacités définies</span><strong class="fs-3"><?= (int) $stats['fill_rate'] ?>%</strong></div></div>
        </div>

        <?php if ($stats['by_type']): ?>
            <div class="card card-body mb-4">
                <h2 class="h5">Résumé par type</h2>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach ($stats['by_type'] as $typeStats): ?>
                        <span><?= e($typeStats['type_campagne']) ?>: <?= (int) $typeStats['campaigns'] ?> campagne(s), <?= (int) $typeStats['participants'] ?> participation(s) active(s)</span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form class="card card-body mb-3" method="get" action="/">
            <input type="hidden" name="page" value="gestion_campagnes">
            <div class="row g-2 align-items-end">
                <div class="col-md-6"><label class="form-label" for="campaign-search">Recherche</label><input class="form-control" id="campaign-search" name="q" value="<?= e($filters['query']) ?>" maxlength="100"></div>
                <div class="col-md-2">
                    <label class="form-label" for="campaign-filter-type">Type</label>
                    <select class="form-select" id="campaign-filter-type" name="type">
                        <option value="">Tous</option>
                        <?php foreach (Campagne::TYPES as $type): ?><option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="campaign-filter-status">Statut</label>
                    <select class="form-select" id="campaign-filter-status" name="statut">
                        <option value="">Tous</option>
                        <?php foreach (Campagne::STATUSES as $status): ?><option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-outline-success w-100" type="submit">Filtrer</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Campagne</th><th>Type</th><th>Date</th><th>Participants</th><th>Capacité</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($campagnes as $campagne): ?>
                        <tr>
                            <td><a href="/?page=campagne&amp;id=<?= (int) $campagne['id_campagne'] ?>"><?= e($campagne['titre']) ?></a><div class="small text-muted"><?= e($campagne['lieu'] ?? '') ?></div></td>
                            <td><?= e($campagne['type_campagne'] ?? 'Autre') ?></td>
                            <td><?= e(date('d/m/Y', strtotime($campagne['date']))) ?></td>
                            <td><?= (int) $campagne['nb_participants'] ?> <small>(<?= (int) $campagne['nb_en_attente'] ?> en attente)</small></td>
                            <td><?= $campagne['capacite_max'] === null ? 'Illimitée' : (int) $campagne['capacite_max'] ?></td>
                            <td><?= e($campagne['statut']) ?></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="/?page=campagne_edit&amp;id=<?= (int) $campagne['id_campagne'] ?>">Modifier</a>
                                <form class="d-inline" method="post" action="/?page=gestion_campagnes">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_campagne" value="<?= (int) $campagne['id_campagne'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer cette campagne et ses participations ?">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$campagnes): ?><tr><td colspan="7" class="text-center text-muted py-4">Aucune campagne trouvée.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

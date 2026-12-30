<?php
$pageTitle = 'Gestion des participations';
$activePage = 'gestion_participations';
$today = (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
$pdfUrl = '/?page=export_participations_pdf';
$csvUrl = '/?page=export_participations_csv';
if ($filterVolunteerId > 0) {
    $pdfUrl .= '&id_benevole=' . $filterVolunteerId;
    $csvUrl .= '&id_benevole=' . $filterVolunteerId;
}
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1 class="page-title">Gestion des participations</h1>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-danger" href="<?= e($pdfUrl) ?>"><i class="bi bi-file-earmark-pdf me-1"></i>Exporter en PDF</a>
            <a class="btn btn-outline-success" href="<?= e($csvUrl) ?>"><i class="bi bi-filetype-csv me-1"></i>Exporter en CSV</a>
            <a class="btn btn-success" href="/?page=participation_create"><i class="bi bi-plus-circle me-1"></i>Ajouter une participation</a>
        </div>
    </div>
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
    <div class="card mb-3">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="get" action="/">
                <input type="hidden" name="page" value="gestion_participations">
                <div class="col-md-9">
                    <label class="form-label" for="volunteer-filter">Filtrer par bénévole</label>
                    <select class="form-select" id="volunteer-filter" name="id_benevole">
                        <option value="0">Tous les bénévoles</option>
                        <?php foreach ($benevoles as $benevole): ?>
                            <option value="<?= (int) $benevole['id_benevole'] ?>" <?= $filterVolunteerId === (int) $benevole['id_benevole'] ? 'selected' : '' ?>>
                                <?= e($benevole['prenom'] . ' ' . $benevole['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3"><button class="btn btn-outline-success w-100" type="submit">Filtrer</button></div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Bénévole</th>
                        <th>Campagne</th>
                        <th>Date de campagne</th>
                        <th>Inscription</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participations as $participation): ?>
                        <?php $isPast = $participation['date_campagne'] < $today; ?>
                        <tr>
                            <td><?= e($participation['prenom'] . ' ' . $participation['nom']) ?></td>
                            <td><?= e($participation['titre']) ?></td>
                            <td><?= e(date('d/m/Y', strtotime($participation['date_campagne']))) ?></td>
                            <td><?= e($participation['date_inscription'] ?? '') ?></td>
                            <td><?= e($participation['statut']) ?></td>
                            <td class="text-end">
                                <?php if ($isPast): ?>
                                    <span class="text-muted">Campagne passée — historique verrouillé</span>
                                <?php else: ?>
                                    <div class="d-inline-flex gap-1">
                                        <form method="post" action="/?page=gestion_participations" class="d-inline-flex gap-1">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="id_participation" value="<?= (int) $participation['id_participation'] ?>">
                                            <select class="form-select form-select-sm" name="statut" aria-label="Statut">
                                                <?php foreach (Participation::STATUSES as $status): ?>
                                                    <option value="<?= e($status) ?>" <?= $participation['statut'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button class="btn btn-sm btn-outline-success" type="submit">Statut</button>
                                        </form>
                                        <a class="btn btn-sm btn-outline-primary" href="/?page=participation_edit&amp;id=<?= (int) $participation['id_participation'] ?>">
                                            <i class="bi bi-pencil"></i> Modifier
                                        </a>
                                        <form method="post" action="/?page=gestion_participations" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_participation" value="<?= (int) $participation['id_participation'] ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Supprimer cette participation ?">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$participations): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucune participation trouvée.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

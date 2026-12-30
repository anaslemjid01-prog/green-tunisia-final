<?php
$pageTitle = $editing ? 'Modifier une campagne' : 'Créer une campagne';
$activePage = 'gestion_campagnes';
$pageStylesheet = '/assets/css/campaigns.css';
$formAction = $editing
    ? '/?page=campagne_edit&id=' . (int) $campagne['id_campagne']
    : '/?page=campagne_create';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="campaigns-feature">
        <h1 class="page-title"><?= $editing ? 'Modifier la campagne' : 'Créer une campagne' ?></h1>
        <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
        <section class="card">
            <div class="card-body p-4">
                <form method="post" action="<?= e($formAction) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <?php if ($editing): ?><input type="hidden" name="id_campagne" value="<?= (int) $campagne['id_campagne'] ?>"><?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label" for="campaign-title">Titre</label><input class="form-control" id="campaign-title" name="titre" maxlength="150" value="<?= e($campagne['titre']) ?>" required></div>
                        <div class="col-md-4">
                            <label class="form-label" for="campaign-type">Type</label>
                            <select class="form-select" id="campaign-type" name="type_campagne">
                                <option value="">Non précisé</option>
                                <?php foreach (Campagne::TYPES as $type): ?><option value="<?= e($type) ?>" <?= ($campagne['type_campagne'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label" for="campaign-date">Date</label><input class="form-control" id="campaign-date" type="date" name="date" value="<?= e(substr((string) $campagne['date'], 0, 10)) ?>" required></div>
                        <div class="col-md-4"><label class="form-label" for="campaign-capacity">Capacité (vide = illimitée)</label><input class="form-control" id="campaign-capacity" type="number" min="1" max="5000" name="capacite_max" value="<?= e($campagne['capacite_max'] ?? '') ?>"></div>
                        <div class="col-md-4">
                            <label class="form-label" for="campaign-status">Statut</label>
                            <select class="form-select" id="campaign-status" name="statut" required>
                                <?php foreach (Campagne::STATUSES as $status): ?><option value="<?= e($status) ?>" <?= $campagne['statut'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label" for="campaign-location">Lieu</label><input class="form-control" id="campaign-location" name="lieu" maxlength="150" value="<?= e($campagne['lieu'] ?? '') ?>" required></div>
                        <div class="col-md-6"><label class="form-label" for="campaign-objective">Objectif</label><input class="form-control" id="campaign-objective" name="objectif" maxlength="255" value="<?= e($campagne['objectif'] ?? '') ?>" required></div>
                        <div class="col-12"><label class="form-label" for="campaign-description">Description</label><textarea class="form-control" id="campaign-description" name="description" rows="6" required><?= e($campagne['description'] ?? '') ?></textarea></div>
                        <div class="col-12">
                            <button class="btn btn-success" type="submit"><?= $editing ? 'Enregistrer' : 'Créer' ?></button>
                            <a class="btn btn-link" href="/?page=gestion_campagnes">Annuler</a>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

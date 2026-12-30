<?php
$editing = isset($participation['id_participation']);
$pageTitle = $editing ? 'Modifier une participation' : 'Ajouter une participation';
$activePage = 'gestion_participations';
$formAction = $editing
    ? '/?page=participation_edit&id=' . (int) $participation['id_participation']
    : '/?page=participation_create';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header"><h1 class="page-title"><?= $editing ? 'Modifier une participation' : 'Ajouter une participation' ?></h1></div>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
    <div class="card">
        <div class="card-body">
            <form method="post" action="<?= e($formAction) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <?php if ($editing): ?>
                    <input type="hidden" name="id_participation" value="<?= (int) $participation['id_participation'] ?>">
                    <p class="text-muted">
                        Bénévole : <?= e($participation['prenom'] . ' ' . $participation['nom']) ?>
                    </p>
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label" for="volunteer">Bénévole</label>
                        <select class="form-select" id="volunteer" name="id_benevole" required>
                            <option value="">Choisir un bénévole</option>
                            <?php foreach ($benevoles as $benevole): ?>
                                <option value="<?= (int) $benevole['id_benevole'] ?>" <?= $selectedVolunteerId === (int) $benevole['id_benevole'] ? 'selected' : '' ?>>
                                    <?= e($benevole['prenom'] . ' ' . $benevole['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <?php if (!$editing): ?>
                    <div class="mb-3">
                        <label class="form-label" for="initial-status">Statut initial</label>
                        <select class="form-select" id="initial-status" name="statut">
                            <option value="En attente">En attente</option>
                            <option value="Confirmee">Confirmée</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="participation-comment">Commentaire (facultatif)</label>
                        <textarea class="form-control" id="participation-comment" name="commentaire" maxlength="255" rows="3"></textarea>
                    </div>
                <?php elseif (!empty($participation['commentaire'])): ?>
                    <p class="text-muted">Commentaire : <?= e($participation['commentaire']) ?></p>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label" for="campaign">Campagne</label>
                    <select class="form-select" id="campaign" name="id_campagne" required>
                        <option value="">Choisir une campagne à venir</option>
                        <?php foreach ($campaigns as $campaign): ?>
                            <option value="<?= (int) $campaign['id_campagne'] ?>" <?= $editing && (int) $participation['id_campagne'] === (int) $campaign['id_campagne'] ? 'selected' : '' ?>>
                                <?= e($campaign['titre']) ?> — <?= e(date('d/m/Y', strtotime($campaign['date']))) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!$campaigns): ?>
                        <div class="form-text">Aucune autre campagne à venir n’est disponible.</div>
                    <?php endif; ?>
                </div>
                <button class="btn btn-success" type="submit"><?= $editing ? 'Enregistrer' : 'Ajouter la participation' ?></button>
                <a class="btn btn-link" href="/?page=gestion_participations">Annuler</a>
            </form>
        </div>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

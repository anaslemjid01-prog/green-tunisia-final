<?php
$editing = isset($benevole['id_benevole']);
$pageTitle = $editing ? 'Modifier un bénévole' : 'Ajouter un bénévole';
$activePage = 'gestion_benevoles';
$formAction = $editing
    ? '/?page=benevole_edit&id=' . (int) $benevole['id_benevole']
    : '/?page=benevole_create';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header"><h1 class="page-title"><?= $editing ? 'Modifier le bénévole' : 'Ajouter un bénévole' ?></h1></div>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
    <div class="card">
        <div class="card-body">
            <form method="post" action="<?= e($formAction) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <?php if ($editing): ?>
                    <input type="hidden" name="id_benevole" value="<?= (int) $benevole['id_benevole'] ?>">
                    <?php if ($benevole['id_user'] !== null): ?>
                        <p class="text-muted">Le nom et l’email du compte utilisateur associé seront également mis à jour.</p>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="prenom">Prénom</label>
                        <input class="form-control" id="prenom" name="prenom" value="<?= e($benevole['prenom'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nom">Nom</label>
                        <input class="form-control" id="nom" name="nom" value="<?= e($benevole['nom'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="150" value="<?= e($benevole['email'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="telephone">Téléphone tunisien</label>
                        <input class="form-control" id="telephone" name="telephone" type="tel" pattern="[2-9][0-9]{7}" maxlength="8" inputmode="numeric" value="<?= e($benevole['telephone'] ?? '') ?>" required>
                    </div>
                    <?php if (!$editing): ?>
                        <div class="col-md-6">
                            <label class="form-label" for="mot_de_passe">Mot de passe</label>
                            <input class="form-control" id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" autocomplete="new-password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="confirmation">Confirmer le mot de passe</label>
                            <input class="form-control" id="confirmation" name="confirmation" type="password" minlength="8" autocomplete="new-password" required>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mt-4">
                    <button class="btn btn-success" type="submit"><?= $editing ? 'Enregistrer' : 'Ajouter le bénévole' ?></button>
                    <a class="btn btn-link" href="/?page=gestion_benevoles">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</main>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

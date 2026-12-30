<?php
$pageTitle = 'Faire un don';
$activePage = 'faire_don';
require __DIR__ . '/../layout/front_header.php';
?>
<section class="front-hero mb-4">
    <span class="front-eyebrow">GREEN TUNISIA</span>
    <h1>Soutenir nos actions</h1>
    <p>Votre contribution aide à financer nos actions pour l’environnement.</p>
</section>

<?php require __DIR__ . '/_ranking.php'; ?>

<section class="card border-light shadow-sm p-4">
    <h2 class="h4 mb-3">Faire un don</h2>
    <form method="post" action="/?page=faire_don" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="col-md-6">
            <label class="form-label" for="donor-name">Nom complet</label>
            <input class="form-control" id="donor-name" name="nom" minlength="2" maxlength="150" autocomplete="name" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="donor-email">Email</label>
            <input class="form-control" id="donor-email" name="email" type="email" maxlength="150" autocomplete="email" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="donor-phone">Téléphone (8 chiffres)</label>
            <input class="form-control" id="donor-phone" name="telephone" type="tel" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" autocomplete="tel" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="donation-type">Type de don</label>
            <select class="form-select" id="donation-type" name="type_don" required>
                <option value="Financier">Financier</option>
                <option value="Matériel">Matériel</option>
                <option value="Nature">Nature</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="donation-amount">Montant (TND)</label>
            <input class="form-control" id="donation-amount" name="montant" type="number" min="0.01" max="99999999.99" step="0.01" required>
        </div>
        <div class="col-12"><button class="btn btn-success" type="submit"><i class="bi bi-heart-fill me-1"></i>Valider mon don</button></div>
    </form>
</section>
<?php require __DIR__ . '/../layout/front_footer.php'; ?>

<?php
$pageTitle = 'Mes participations';
$activePage = 'mes_participations';
$today = (new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
require __DIR__ . '/../layout/front_header.php';
?>
<section class="front-hero mb-5">
    <span class="front-eyebrow">ESPACE BÉNÉVOLE</span>
    <h1>Mes participations</h1>
    <p>Consultez vos inscriptions aux campagnes et gérez vos prochaines participations.</p>
</section>
<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-outline-success" href="/?page=export_mes_participations_csv">Télécharger mon historique CSV</a>
</div>

<section class="mb-5">
    <h2 class="h4 mb-3">Campagnes disponibles</h2>
    <?php if ($availableCampaigns): ?>
        <form method="post" action="/?page=mes_participations" class="card card-body">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="join">
            <label for="join-campaign" class="form-label">Choisir une campagne à rejoindre</label>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <select id="join-campaign" name="id_campagne" class="form-select" required>
                    <option value="">Choisir une campagne</option>
                    <?php foreach ($availableCampaigns as $campaign): ?>
                        <option value="<?= (int) $campaign['id_campagne'] ?>">
                            <?= e($campaign['titre']) ?> — <?= e(date('d/m/Y', strtotime($campaign['date']))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-success text-nowrap" type="submit">Rejoindre</button>
            </div>
            <label class="form-label mt-3" for="join-comment">Commentaire (facultatif)</label>
            <input class="form-control" id="join-comment" name="commentaire" maxlength="255">
        </form>
    <?php else: ?>
        <p class="text-muted">Aucune campagne à rejoindre pour le moment.</p>
    <?php endif; ?>
</section>

<section>
    <h2 class="h4 mb-3">Mes inscriptions</h2>
    <?php if ($participations): ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Campagne</th>
                        <th scope="col">Date</th>
                        <th scope="col">Lieu</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participations as $participation): ?>
                        <?php $isPast = $participation['date_campagne'] < $today; ?>
                        <tr>
                            <td><?= e($participation['titre']) ?></td>
                            <td><?= e(date('d/m/Y', strtotime($participation['date_campagne']))) ?></td>
                            <td><?= e($participation['lieu'] ?? 'Non précisé') ?></td>
                            <td><?= e($participation['statut']) ?></td>
                            <td>
                                <?php if ($isPast): ?>
                                    <span class="text-muted">Campagne passée</span>
                                <?php elseif ($participation['statut'] === 'Annulee'): ?>
                                    <span class="text-muted">Participation annulée</span>
                                <?php else: ?>
                                    <div class="d-flex flex-column flex-lg-row gap-2">
                                        <?php if ($availableCampaigns): ?>
                                            <form method="post" action="/?page=mes_participations" class="d-flex gap-2">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="change">
                                                <input type="hidden" name="id_participation" value="<?= (int) $participation['id_participation'] ?>">
                                                <select name="id_campagne" class="form-select form-select-sm" required aria-label="Nouvelle campagne">
                                                    <option value="">Changer de campagne</option>
                                                    <?php foreach ($availableCampaigns as $campaign): ?>
                                                        <option value="<?= (int) $campaign['id_campagne'] ?>">
                                                            <?= e($campaign['titre']) ?> — <?= e(date('d/m/Y', strtotime($campaign['date']))) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button class="btn btn-outline-success btn-sm" type="submit">Modifier</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="post" action="/?page=mes_participations">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="cancel">
                                            <input type="hidden" name="id_participation" value="<?= (int) $participation['id_participation'] ?>">
                                            <button class="btn btn-outline-danger btn-sm" type="submit">Annuler</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted">Vous n’êtes inscrit à aucune campagne.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/front_footer.php'; ?>

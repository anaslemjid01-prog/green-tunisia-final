<section class="card border-light shadow-sm p-4 mb-4" aria-labelledby="top-donors-title">
    <h2 class="h5 mb-3" id="top-donors-title">Meilleurs donateurs</h2>
    <?php if (!$topDonors): ?>
        <p class="text-muted mb-0">Aucun don enregistré pour le moment.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Rang</th><th>Donateur</th><th>Badge</th><th class="text-end">Total donné</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($topDonors as $index => $topDonor): ?>
                        <?php $badge = DonController::getBadgeDonor((float) $topDonor['total_montant']); ?>
                        <tr>
                            <td>#<?= $index + 1 ?></td>
                            <td><?= e($topDonor['nom']) ?></td>
                            <td><span class="badge <?= e($badge['class']) ?>"><?= e($badge['label']) ?></span></td>
                            <td class="text-end"><?= e(number_format((float) $topDonor['total_montant'], 2)) ?> TND</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

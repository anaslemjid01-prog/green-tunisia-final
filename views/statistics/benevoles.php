<?php
$pageTitle = 'Statistiques des bénévoles';
$activePage = 'statistics_benevoles';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/sidebar.php';
$chartData = [
    'labels' => array_column($campaignStats, 'titre'),
    'values' => array_map(static fn (array $row): int => (int) $row['participation_count'], $campaignStats),
];
?>
<div class="main-wrapper">
<?php require __DIR__ . '/../layout/navbar.php'; ?>
<main class="content-wrapper">
    <div class="page-header"><h1 class="page-title">Statistiques des bénévoles</h1></div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">Bénévoles</div>
                <div class="h3 mb-0"><?= (int) $benevoleCount ?></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">Participations</div>
                <div class="h3 mb-0"><?= (int) $participationCount ?></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">Bénévoles actifs</div>
                <div class="h3 mb-0"><?= (int) $activeVolunteerCount ?></div>
                <div class="small text-muted">Inscrits à au moins une campagne</div>
            </div></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header bg-white"><h2 class="h5 mb-0">Participations par campagne</h2></div>
        <div class="card-body">
            <?php if ($campaignStats): ?>
                <canvas id="campaign-participations-chart" aria-label="Nombre de participations par campagne" role="img"></canvas>
                <script type="application/json" id="campaign-participations-data"><?= json_encode(
                    $chartData,
                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ) ?></script>
            <?php else: ?>
                <p class="text-muted mb-0">Aucune campagne enregistrée.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
</div>
<?php if ($campaignStats): ?>
<script src="/assets/libs/chartjs/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const data = JSON.parse(document.getElementById('campaign-participations-data').textContent);
    new Chart(document.getElementById('campaign-participations-chart'), {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Participations',
                data: data.values,
                backgroundColor: '#198754'
            }]
        },
        options: {
            responsive: true,
            scales: {y: {beginAtZero: true, ticks: {precision: 0}}}
        }
    });
});
</script>
<?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>

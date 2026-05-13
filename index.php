<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/header.php';

// İstatistikleri çek
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM requests GROUP BY status");
$stats = $stmt->fetchAll();

$counts = ['Açık' => 0, 'İşlemde' => 0, 'Kapandı' => 0];
foreach ($stats as $row) {
    $counts[$row['status']] = $row['count'];
}

$total_requests = array_sum($counts);
?>

<header>
    <h1>📊 Özet Raporlama Paneli</h1>
    <p>Sistem genelindeki taleplerin anlık durum özeti.</p>
</header>

<div class="stats-container">
    <div class="stat-card">
        <h3>Toplam Talep</h3>
        <div class="value"><?= $total_requests ?></div>
    </div>
    <div class="stat-card" style="border-left-color: var(--danger);">
        <h3>Açık</h3>
        <div class="value"><?= $counts['Açık'] ?></div>
    </div>
    <div class="stat-card" style="border-left-color: var(--warning);">
        <h3>İşlemde</h3>
        <div class="value"><?= $counts['İşlemde'] ?></div>
    </div>
    <div class="stat-card" style="border-left-color: var(--success);">
        <h3>Kapandı</h3>
        <div class="value"><?= $counts['Kapandı'] ?></div>
    </div>
</div>

<div class="table-container" style="padding: 2rem; max-width: 600px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 1rem;">Talep Dağılım Grafiği</h2>
    <canvas id="statusChart"></canvas>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Açık', 'İşlemde', 'Kapandı'],
            datasets: [{
                label: 'Talep Durumları',
                data: [<?= $counts['Açık'] ?>, <?= $counts['İşlemde'] ?>, <?= $counts['Kapandı'] ?>],
                backgroundColor: ['#ef4444', '#f59e0b', '#22c55e'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

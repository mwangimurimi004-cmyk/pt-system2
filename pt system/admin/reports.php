<?php
/**
 * Engagement Reports - Admin analytics with bar chart
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('admin');

$user = getCurrentUser();
$pdo = getDbConnection();

// Engagement by class - announcements per class
$stmt = $pdo->query("SELECT class_name, COUNT(*) as count FROM announcements GROUP BY class_name ORDER BY count DESC");
$classEngagement = $stmt->fetchAll();

$chartLabels = [];
$chartData = [];
foreach ($classEngagement as $r) {
    $chartLabels[] = $r['class_name'];
    $chartData[] = (int)$r['count'];
}
if (empty($chartLabels)) {
    $chartLabels = ['No data'];
    $chartData = [0];
}

$pageTitle = 'Reports';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Engagement Reports</h1>
        <p>Communication analytics - which class communicates most</p>
    </div>

    <div class="chart-container">
        <h3>Announcements per Class (Engagement Chart)</h3>
        <div class="chart-wrapper" style="height: 300px;">
            <canvas id="engagementChart"></canvas>
        </div>
    </div>

    <div class="table-container">
        <h3>Communication Summary</h3>
        <table class="data-table">
            <thead>
                <tr><th>Class</th><th>Announcements</th></tr>
            </thead>
            <tbody>
                <?php foreach ($classEngagement as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['class_name']); ?></td>
                    <td><?php echo $r['count']; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($classEngagement)): ?>
                <tr><td colspan="2" class="empty-state">No data yet. Teachers need to broadcast announcements.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('engagementChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Announcements',
                    data: <?php echo json_encode($chartData); ?>,
                    backgroundColor: 'rgba(26, 95, 122, 0.7)',
                    borderColor: 'rgb(26, 95, 122)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

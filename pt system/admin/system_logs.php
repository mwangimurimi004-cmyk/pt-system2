<?php
/**
 * System Logs - Communication and activity logs
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('admin');

$user = getCurrentUser();
$pdo = getDbConnection();

$filter = $_GET['filter'] ?? '';
$sql = "SELECT l.*, u.name as user_name FROM logs l LEFT JOIN users u ON l.user_id = u.id WHERE 1=1";
if ($filter === 'login') {
    $sql .= " AND l.activity = 'User login'";
} elseif ($filter === 'message') {
    $sql .= " AND (l.activity LIKE '%message%' OR l.activity LIKE '%Message%')";
} elseif ($filter === 'complaint') {
    $sql .= " AND l.activity LIKE '%Complaint%'";
}
$sql .= " ORDER BY l.created_at DESC LIMIT 200";
$stmt = $pdo->query($sql);
$logs = $stmt->fetchAll();

$pageTitle = 'System Logs';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">System Logs</h1>
        <p>Activity and communication audit trail</p>
    </div>

    <div class="mb-2">
        <form method="GET" style="display: flex; gap: 0.5rem;">
            <select name="filter">
                <option value="">All Activities</option>
                <option value="login" <?php echo $filter === 'login' ? 'selected' : ''; ?>>Logins</option>
                <option value="message" <?php echo $filter === 'message' ? 'selected' : ''; ?>>Messages</option>
                <option value="complaint" <?php echo $filter === 'complaint' ? 'selected' : ''; ?>>Complaints</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>Time</th><th>Activity</th><th>User</th><th>Details</th></tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                <tr>
                    <td><?php echo date('M j, Y g:i A', strtotime($l['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($l['activity']); ?></td>
                    <td><?php echo htmlspecialchars($l['user_name'] ?? $l['user_role'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($l['details'] ?? '-'); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($logs)): ?>
                <tr><td colspan="4" class="empty-state">No logs yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

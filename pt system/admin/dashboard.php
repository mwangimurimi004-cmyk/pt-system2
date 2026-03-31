<?php
/**
 * Admin Dashboard
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('admin');

$user = getCurrentUser();
$pdo = getDbConnection();

// Stats
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher' AND is_active = 1");
$teacherCount = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'parent' AND is_active = 1");
$parentCount = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM students");
$studentCount = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM messages");
$messageCount = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Pending'");
$pendingComplaints = $stmt->fetchColumn();

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Admin Dashboard</h1>
        <p>System overview and quick access</p>
    </div>

    <div class="dashboard-cards">
        <div class="stat-card">
            <h3><?php echo $teacherCount; ?></h3>
            <p>Teachers</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $parentCount; ?></h3>
            <p>Parents</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $studentCount; ?></h3>
            <p>Students</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $messageCount; ?></h3>
            <p>Total Messages</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $pendingComplaints; ?></h3>
            <p>Pending Complaints</p>
        </div>
    </div>

    <div class="table-container mb-2">
        <h3>Quick Actions</h3>
        <p style="padding: 1rem;">
            <a href="<?php echo url('admin/manage_users.php'); ?>" class="btn btn-primary">Manage Users</a>
            <a href="<?php echo url('admin/reports.php'); ?>" class="btn btn-secondary">View Reports</a>
            <a href="<?php echo url('admin/system_logs.php'); ?>" class="btn btn-secondary">System Logs</a>
            <a href="<?php echo url('admin/complaints.php'); ?>" class="btn btn-secondary">Complaints</a>
            <a href="<?php echo url('admin/settings.php'); ?>" class="btn btn-secondary">Settings</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

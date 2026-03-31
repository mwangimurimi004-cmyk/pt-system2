<?php
/**
 * Shared Header Component
 * Parent-Teacher Communication System - NIBS Technical College
 * 
 * Displays navigation sidebar based on user role
 * Include this at the top of each authenticated page
 */
if (!defined('PT_SYSTEM') && !isset($pageTitle)) {
    $pageTitle = 'Parent-Teacher Communication System';
}
$user = getCurrentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
if ($user && $user['role'] === 'parent' && !isset($unreadCount)) {
    $pdo = getDbConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
        $stmt->execute([$user['id']]);
        $unreadCount = $stmt->fetchColumn();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?> - NIBS Technical College</title>
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
</head>
<body class="dashboard-body">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>NIBS Technical College</h2>
            <p class="sidebar-subtitle">Parent-Teacher Portal</p>
        </div>
        
        <nav class="sidebar-nav">
            <?php if ($user['role'] === 'teacher'): ?>
            <a href="<?php echo url('teacher/dashboard.php'); ?>" class="nav-item <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            <a href="<?php echo url('teacher/send_message.php'); ?>" class="nav-item <?php echo $currentPage === 'send_message.php' ? 'active' : ''; ?>">
                <span class="nav-icon">✉️</span> Send Message
            </a>
            <a href="<?php echo url('teacher/messages.php'); ?>" class="nav-item <?php echo $currentPage === 'messages.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📬</span> View Feedback
            </a>
            <a href="<?php echo url('teacher/broadcast.php'); ?>" class="nav-item <?php echo $currentPage === 'broadcast.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📢</span> Broadcast
            </a>
            <a href="<?php echo url('teacher/upload_grades.php'); ?>" class="nav-item <?php echo $currentPage === 'upload_grades.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📝</span> Upload Grades
            </a>
            <a href="<?php echo url('teacher/portfolio.php'); ?>" class="nav-item <?php echo $currentPage === 'portfolio.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📁</span> Portfolio Notes
            </a>
            <a href="<?php echo url('teacher/calendar.php'); ?>" class="nav-item <?php echo $currentPage === 'calendar.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📅</span> Calendar
            </a>
            
            <?php elseif ($user['role'] === 'parent'): ?>
            <a href="<?php echo url('parent/dashboard.php'); ?>" class="nav-item <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            <a href="<?php echo url('parent/view_grades.php'); ?>" class="nav-item <?php echo $currentPage === 'view_grades.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📝</span> View Grades
            </a>
            <a href="<?php echo url('parent/portfolio.php'); ?>" class="nav-item <?php echo $currentPage === 'portfolio.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📁</span> Digital Portfolio
            </a>
            <a href="<?php echo url('parent/messages.php'); ?>" class="nav-item <?php echo $currentPage === 'messages.php' ? 'active' : ''; ?>">
                <span class="nav-icon">✉️</span> Messages
                <?php if (isset($unreadCount) && $unreadCount > 0): ?>
                <span class="badge"><?php echo $unreadCount; ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo url('parent/announcements.php'); ?>" class="nav-item <?php echo $currentPage === 'announcements.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📢</span> Announcements
            </a>
            <a href="<?php echo url('parent/submit_complaint.php'); ?>" class="nav-item <?php echo $currentPage === 'submit_complaint.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📋</span> Submit Concern
            </a>
            
            <?php elseif ($user['role'] === 'admin'): ?>
            <a href="<?php echo url('admin/dashboard.php'); ?>" class="nav-item <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            <a href="<?php echo url('admin/manage_users.php'); ?>" class="nav-item <?php echo $currentPage === 'manage_users.php' ? 'active' : ''; ?>">
                <span class="nav-icon">👥</span> Manage Users
            </a>
            <a href="<?php echo url('admin/reports.php'); ?>" class="nav-item <?php echo $currentPage === 'reports.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📈</span> Reports
            </a>
            <a href="<?php echo url('admin/system_logs.php'); ?>" class="nav-item <?php echo $currentPage === 'system_logs.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📋</span> System Logs
            </a>
            <a href="<?php echo url('admin/complaints.php'); ?>" class="nav-item <?php echo $currentPage === 'complaints.php' ? 'active' : ''; ?>">
                <span class="nav-icon">📩</span> Complaints
            </a>
            <a href="<?php echo url('admin/settings.php'); ?>" class="nav-item <?php echo $currentPage === 'settings.php' ? 'active' : ''; ?>">
                <span class="nav-icon">⚙️</span> Settings
            </a>
            <?php endif; ?>
        </nav>
        
        <div class="sidebar-footer">
            <p class="user-info"><?php echo htmlspecialchars($user['name']); ?></p>
            <p class="user-role"><?php echo ucfirst($user['role']); ?></p>
            <a href="<?php echo url('logout.php'); ?>" class="btn-logout">Logout</a>
        </div>
    </aside>

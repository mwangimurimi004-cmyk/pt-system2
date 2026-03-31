<?php
/**
 * Teacher Dashboard
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();

// Fetch dashboard statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->execute([$user['id']]);
$unreadMessages = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM teacher_classes WHERE teacher_id = ?");
$stmt->execute([$user['id']]);
$myClasses = $stmt->fetchColumn();

// Recent announcements I sent
$stmt = $pdo->prepare("SELECT * FROM announcements WHERE teacher_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user['id']]);
$recentAnnouncements = $stmt->fetchAll();

// Recent messages
$stmt = $pdo->prepare("SELECT m.*, u.name as sender_name FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE m.receiver_id = ? ORDER BY m.created_at DESC LIMIT 5");
$stmt->execute([$user['id']]);
$recentMessages = $stmt->fetchAll();

$pageTitle = 'Teacher Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
        <p>Manage your classes and communicate with parents</p>
    </div>

    <div class="dashboard-cards">
        <div class="stat-card">
            <h3><?php echo $unreadMessages; ?></h3>
            <p>Unread Messages</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $myClasses; ?></h3>
            <p>My Classes</p>
        </div>
    </div>

    <div class="table-container mb-2">
        <h3 style="padding: 1rem 1rem 0;">Recent Messages</h3>
        <?php if (empty($recentMessages)): ?>
        <div class="empty-state">
            <p>No messages yet</p>
            <a href="<?php echo url('teacher/send_message.php'); ?>" class="btn btn-primary">Send a Message</a>
        </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>From</th><th>Subject</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentMessages as $msg): ?>
                <tr class="<?php echo $msg['is_read'] ? '' : 'unread'; ?>">
                    <td><?php echo htmlspecialchars($msg['sender_name']); ?></td>
                    <td><?php echo htmlspecialchars($msg['subject'] ?? substr($msg['message'], 0, 50)); ?></td>
                    <td><?php echo date('M j, g:i A', strtotime($msg['created_at'])); ?></td>
                    <td><?php echo $msg['is_read'] ? 'Read' : 'Unread'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <div class="table-container">
        <h3 style="padding: 1rem 1rem 0;">My Recent Announcements</h3>
        <?php if (empty($recentAnnouncements)): ?>
        <div class="empty-state">
            <p>No announcements yet</p>
            <a href="<?php echo url('teacher/broadcast.php'); ?>" class="btn btn-primary">Broadcast Message</a>
        </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>Title</th><th>Class</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentAnnouncements as $ann): ?>
                <tr>
                    <td><?php echo htmlspecialchars($ann['title']); ?></td>
                    <td><?php echo htmlspecialchars($ann['class_name']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($ann['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

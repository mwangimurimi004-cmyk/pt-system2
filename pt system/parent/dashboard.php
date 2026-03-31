<?php
/**
 * Parent Dashboard
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('parent');

$user = getCurrentUser();
$pdo = getDbConnection();

// Get parent's children
$stmt = $pdo->prepare("SELECT * FROM students WHERE parent_id = ?");
$stmt->execute([$user['id']]);
$students = $stmt->fetchAll();

// Unread messages count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->execute([$user['id']]);
$unreadCount = $stmt->fetchColumn();

// Recent announcements for parent's children's classes
$classList = array_column($students, 'class');
$placeholders = implode(',', array_fill(0, count($classList) ?: 1, '?'));
if (empty($classList)) $classList = ['SS1'];
$stmt = $pdo->prepare("SELECT * FROM announcements WHERE class_name IN ($placeholders) ORDER BY created_at DESC LIMIT 5");
$stmt->execute($classList);
$announcements = $stmt->fetchAll();

// Recent messages
$stmt = $pdo->prepare("SELECT m.*, u.name as sender_name FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE m.receiver_id = ? ORDER BY m.created_at DESC LIMIT 5");
$stmt->execute([$user['id']]);
$recentMessages = $stmt->fetchAll();

$pageTitle = 'Parent Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
        <p>Monitor your child's progress and stay connected with teachers</p>
    </div>

    <div class="dashboard-cards">
        <div class="stat-card">
            <h3><?php echo count($students); ?></h3>
            <p>Child(ren) Enrolled</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $unreadCount; ?></h3>
            <p>Unread Messages</p>
        </div>
    </div>

    <div class="table-container mb-2">
        <h3 style="padding: 1rem 1rem 0;">Recent Announcements</h3>
        <?php if (empty($announcements)): ?>
        <div class="empty-state">
            <p>No announcements yet</p>
        </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>Title</th><th>Class</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($announcements as $a): ?>
                <tr>
                    <td><?php echo htmlspecialchars($a['title']); ?></td>
                    <td><?php echo htmlspecialchars($a['class_name']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($a['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="padding: 0.5rem 1rem;"><a href="<?php echo url('parent/announcements.php'); ?>">View all announcements →</a></p>
        <?php endif; ?>
    </div>

    <div class="table-container">
        <h3 style="padding: 1rem 1rem 0;">Recent Messages</h3>
        <?php if (empty($recentMessages)): ?>
        <div class="empty-state">
            <p>No messages yet</p>
            <a href="<?php echo url('parent/messages.php'); ?>" class="btn btn-primary">Go to Messages</a>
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
                    <td><?php echo htmlspecialchars($msg['subject'] ?? substr($msg['message'], 0, 40)); ?></td>
                    <td><?php echo date('M j, g:i A', strtotime($msg['created_at'])); ?></td>
                    <td><?php echo $msg['is_read'] ? 'Read' : 'Unread'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="padding: 0.5rem 1rem;"><a href="<?php echo url('parent/messages.php'); ?>">View all messages →</a></p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

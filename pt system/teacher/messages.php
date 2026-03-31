<?php
/**
 * Teacher Messages - View feedback from parents
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->execute([$user['id']]);
$unreadCount = $stmt->fetchColumn();

$viewId = (int)($_GET['view'] ?? 0);
if ($viewId) {
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->execute([$viewId, $user['id']]);
}

$search = trim($_GET['search'] ?? '');
$sql = "SELECT m.*, 
    (SELECT name FROM users WHERE id = m.sender_id) as sender_name,
    (SELECT name FROM users WHERE id = m.receiver_id) as receiver_name
    FROM messages m WHERE m.sender_id = ? OR m.receiver_id = ?";
$params = [$user['id'], $user['id']];
if ($search) {
    $sql .= " AND (m.message LIKE ? OR m.subject LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY m.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

$pageTitle = 'Messages';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Messages & Feedback</h1>
        <p>View messages from parents</p>
    </div>

    <div class="search-box mb-2">
        <form method="GET">
            <input type="text" name="search" placeholder="Search messages..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>

    <div class="table-container">
        <?php if (empty($messages)): ?>
        <div class="empty-state"><p>No messages yet.</p><a href="<?php echo url('teacher/send_message.php'); ?>" class="btn btn-primary">Send Message</a></div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>From/To</th><th>Subject</th><th>Date</th><th>Status</th><th>View</th></tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $m): 
                    $other = $m['sender_id'] == $user['id'] ? $m['receiver_name'] : $m['sender_name'];
                    $isInbox = $m['receiver_id'] == $user['id'];
                ?>
                <tr class="<?php echo ($isInbox && !$m['is_read']) ? 'unread' : ''; ?>">
                    <td><?php echo $isInbox ? 'From: ' : 'To: '; ?><?php echo htmlspecialchars($other); ?></td>
                    <td><?php echo htmlspecialchars($m['subject'] ?? substr($m['message'], 0, 40)); ?></td>
                    <td><?php echo date('M j, g:i A', strtotime($m['created_at'])); ?></td>
                    <td><?php echo $m['is_read'] ? 'Read' : 'Unread'; ?></td>
                    <td><a href="?view=<?php echo $m['id']; ?>#msg-<?php echo $m['id']; ?>" class="btn btn-sm btn-primary">View</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <?php if ($viewId): 
        $stmt = $pdo->prepare("SELECT m.*, u.name as sender_name FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.id = ?");
        $stmt->execute([$viewId]);
        $viewMsg = $stmt->fetch();
        if ($viewMsg && ($viewMsg['sender_id'] == $user['id'] || $viewMsg['receiver_id'] == $user['id'])):
    ?>
    <div class="table-container mt-2" id="msg-<?php echo $viewMsg['id']; ?>">
        <h3>Message</h3>
        <p><strong>From:</strong> <?php echo htmlspecialchars($viewMsg['sender_name']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($viewMsg['subject'] ?? '(No subject)'); ?></p>
        <p><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($viewMsg['created_at'])); ?></p>
        <p><?php echo nl2br(htmlspecialchars($viewMsg['message'])); ?></p>
    </div>
    <?php endif; endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

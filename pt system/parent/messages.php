<?php
/**
 * Parent Messages - View and send private messages
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('parent');

$user = getCurrentUser();
$pdo = getDbConnection();

// Unread count for badge
$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->execute([$user['id']]);
$unreadCount = $stmt->fetchColumn();

$success = '';
$error = '';

// Handle send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send') {
    $receiverId = (int)($_POST['receiver_id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!$receiverId || !$message) {
        $error = 'Please select a teacher and enter a message.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user['id'], $receiverId, $subject, $message])) {
            $success = 'Message sent successfully!';
            // Push-style notification simulation
            echo "<script>alert('Message sent! You will be notified when the teacher responds.');</script>";
        } else {
            $error = 'Failed to send message.';
        }
    }
}

// Mark as read when viewing
$viewId = (int)($_GET['view'] ?? 0);
if ($viewId) {
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->execute([$viewId, $user['id']]);
}

// Search filter
$search = trim($_GET['search'] ?? '');
$sql = "SELECT m.*, 
    (SELECT name FROM users WHERE id = m.sender_id) as sender_name,
    (SELECT name FROM users WHERE id = m.receiver_id) as receiver_name
    FROM messages m 
    WHERE m.sender_id = ? OR m.receiver_id = ?
    ";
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

// Get teachers for compose
$stmt = $pdo->query("SELECT id, name FROM users WHERE role = 'teacher' AND is_active = 1");
$teachers = $stmt->fetchAll();

$pageTitle = 'Messages';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Messages</h1>
        <p>Private messaging with teachers</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="search-box mb-2">
        <form method="GET" style="display: flex; gap: 0.5rem;">
            <input type="text" name="search" placeholder="Search messages..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>

    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <div class="table-container" style="flex: 1; min-width: 300px;">
            <h3>All Messages</h3>
            <?php if (empty($messages)): ?>
            <div class="empty-state"><p>No messages yet</p></div>
            <?php else: ?>
            <ul class="message-list">
                <?php foreach ($messages as $m): 
                    $other = $m['sender_id'] == $user['id'] ? $m['receiver_name'] : $m['sender_name'];
                    $isInbox = $m['receiver_id'] == $user['id'];
                ?>
                <li class="message-item <?php echo ($m['receiver_id'] == $user['id'] && !$m['is_read']) ? 'unread' : ''; ?>"
                    onclick="window.location='?view=<?php echo $m['id']; ?>#msg-<?php echo $m['id']; ?>'">
                    <span class="message-sender"><?php echo $isInbox ? 'From: ' : 'To: '; ?><?php echo htmlspecialchars($other); ?></span>
                    <span class="message-time"><?php echo date('M j, g:i A', strtotime($m['created_at'])); ?></span>
                    <div class="message-preview"><?php echo htmlspecialchars($m['subject'] ?: substr($m['message'], 0, 50)); ?></div>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <div class="table-container" style="flex: 1; min-width: 300px;">
            <h3>Compose New Message</h3>
            <form method="POST" style="padding: 1rem;">
                <input type="hidden" name="action" value="send">
                <div class="form-group">
                    <label>To (Teacher)</label>
                    <select name="receiver_id" required>
                        <option value="">-- Select Teacher --</option>
                        <?php foreach ($teachers as $t): ?>
                        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send</button>
            </form>
        </div>
    </div>

    <?php if ($viewId): 
        $stmt = $pdo->prepare("SELECT m.*, u.name as sender_name FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.id = ?");
        $stmt->execute([$viewId]);
        $viewMsg = $stmt->fetch();
        if ($viewMsg && ($viewMsg['sender_id'] == $user['id'] || $viewMsg['receiver_id'] == $user['id'])):
    ?>
    <div class="table-container mt-2" id="msg-<?php echo $viewMsg['id']; ?>">
        <h3>Message Details</h3>
        <p><strong>From:</strong> <?php echo htmlspecialchars($viewMsg['sender_name']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($viewMsg['subject'] ?? '(No subject)'); ?></p>
        <p><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($viewMsg['created_at'])); ?></p>
        <p><strong>Message:</strong></p>
        <p><?php echo nl2br(htmlspecialchars($viewMsg['message'])); ?></p>
    </div>
    <?php endif; endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

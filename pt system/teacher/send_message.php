<?php
/**
 * Send Private Message - Teacher to Parent
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

// Get list of parents for dropdown
$stmt = $pdo->query("SELECT id, name, email FROM users WHERE role = 'parent' AND is_active = 1 ORDER BY name");
$parents = $stmt->fetchAll();

// Get teacher's classes to filter parents by student class
$stmt = $pdo->prepare("SELECT class_name FROM teacher_classes WHERE teacher_id = ?");
$stmt->execute([$user['id']]);
$myClasses = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiverId = (int)($_POST['receiver_id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!$receiverId || !$message) {
        $error = 'Please select a parent and enter a message.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user['id'], $receiverId, $subject, $message])) {
            $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                ->execute(['Private message sent', $user['id'], 'teacher', "To user ID: $receiverId"]);
            $success = 'Message sent successfully!';
            $_POST = [];
        } else {
            $error = 'Failed to send message.';
        }
    }
}

$pageTitle = 'Send Message';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Send Private Message</h1>
        <p>Send a direct message to a parent</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 600px;">
        <form method="POST" id="messageForm">
            <div class="modal-body">
                <div class="form-group">
                    <label for="receiver_id">Select Parent *</label>
                    <select name="receiver_id" id="receiver_id" required>
                        <option value="">-- Choose Parent --</option>
                        <?php foreach ($parents as $p): ?>
                        <option value="<?php echo $p['id']; ?>" <?php echo (($_POST['receiver_id'] ?? '') == $p['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['name'] . ' (' . $p['email'] . ')'); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" placeholder="Message subject (optional)" 
                           value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea name="message" id="message" required placeholder="Type your message..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 1rem 0;">
                <button type="submit" class="btn btn-primary">Send Message</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

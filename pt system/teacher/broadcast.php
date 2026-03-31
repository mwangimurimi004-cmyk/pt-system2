<?php
/**
 * Broadcast Announcement - Teacher to Class
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

// Get teacher's classes
$stmt = $pdo->prepare("SELECT class_name FROM teacher_classes WHERE teacher_id = ?");
$stmt->execute([$user['id']]);
$myClasses = $stmt->fetchAll(PDO::FETCH_COLUMN);

// If teacher has no classes, get all unique classes from students
if (empty($myClasses)) {
    $stmt = $pdo->query("SELECT DISTINCT class FROM students ORDER BY class");
    $myClasses = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
if (empty($myClasses)) {
    $myClasses = ['SS1', 'SS2', 'SS3', 'JSS1', 'JSS2', 'JSS3'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class = trim($_POST['class_name'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!$class || !$title || !$message) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO announcements (teacher_id, class_name, title, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user['id'], $class, $title, $message])) {
            $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                ->execute(['Broadcast announcement', $user['id'], 'teacher', "Class: $class"]);
            $success = 'Announcement broadcast successfully!';
            $_POST = [];
        } else {
            $error = 'Failed to broadcast.';
        }
    }
}

$pageTitle = 'Broadcast';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Broadcast to Class</h1>
        <p>Send an announcement to all parents of a class</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 600px;">
        <form method="POST" id="broadcastForm">
            <div class="modal-body">
                <div class="form-group">
                    <label for="class_name">Class *</label>
                    <select name="class_name" id="class_name" required>
                        <option value="">-- Select Class --</option>
                        <?php foreach ($myClasses as $c): ?>
                        <option value="<?php echo htmlspecialchars($c); ?>" <?php echo (($_POST['class_name'] ?? '') === $c) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" name="title" id="title" required placeholder="Announcement title" 
                           value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea name="message" id="message" required placeholder="Your announcement..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 1rem 0;">
                <button type="submit" class="btn btn-primary">Broadcast</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

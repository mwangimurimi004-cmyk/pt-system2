<?php
/**
 * Digital Portfolio Notes - Teacher uploads notes about students
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

$stmt = $pdo->query("SELECT id, name, class FROM students ORDER BY class, name");
$students = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)($_POST['student_id'] ?? 0);
    $note = trim($_POST['note'] ?? '');
    $category = trim($_POST['category'] ?? 'General');
    
    if (!$studentId || !$note) {
        $error = 'Please select a student and enter a note.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO portfolio_notes (student_id, teacher_id, note, category) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$studentId, $user['id'], $note, $category])) {
            $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                ->execute(['Portfolio note added', $user['id'], 'teacher', "Student ID: $studentId"]);
            $success = 'Portfolio note added successfully!';
            $_POST = [];
        } else {
            $error = 'Failed to add note.';
        }
    }
}

// Get my recent portfolio notes
$stmt = $pdo->prepare("SELECT pn.*, s.name as student_name FROM portfolio_notes pn 
    JOIN students s ON pn.student_id = s.id 
    WHERE pn.teacher_id = ? ORDER BY pn.created_at DESC LIMIT 20");
$stmt->execute([$user['id']]);
$myNotes = $stmt->fetchAll();

$pageTitle = 'Portfolio Notes';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Digital Portfolio Notes</h1>
        <p>Add notes about student progress and achievements</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 500px; margin-bottom: 2rem;">
        <h3 style="padding: 1rem 1rem 0;">Add New Note</h3>
        <form method="POST" style="padding: 1rem;">
            <div class="form-group">
                <label for="student_id">Student *</label>
                <select name="student_id" id="student_id" required>
                    <option value="">-- Select Student --</option>
                    <?php foreach ($students as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name'] . ' (' . $s['class'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category">
                    <option value="General">General</option>
                    <option value="Academic">Academic</option>
                    <option value="Behavior">Behavior</option>
                    <option value="Achievement">Achievement</option>
                    <option value="Concern">Concern</option>
                </select>
            </div>
            <div class="form-group">
                <label for="note">Note *</label>
                <textarea name="note" id="note" required placeholder="Write your observation..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Note</button>
        </form>
    </div>

    <div class="table-container">
        <h3 style="padding: 1rem 1rem 0;">My Recent Notes</h3>
        <?php if (empty($myNotes)): ?>
        <div class="empty-state"><p>No portfolio notes yet</p></div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>Student</th><th>Category</th><th>Note</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($myNotes as $n): ?>
                <tr>
                    <td><?php echo htmlspecialchars($n['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($n['category']); ?></td>
                    <td><?php echo htmlspecialchars(substr($n['note'], 0, 80)) . (strlen($n['note']) > 80 ? '...' : ''); ?></td>
                    <td><?php echo date('M j, Y', strtotime($n['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

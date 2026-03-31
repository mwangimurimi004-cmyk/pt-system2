<?php
/**
 * Digital Portfolio - Parent views teacher notes about their children
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('parent');

$user = getCurrentUser();
$pdo = getDbConnection();

$stmt = $pdo->prepare("SELECT * FROM students WHERE parent_id = ?");
$stmt->execute([$user['id']]);
$students = $stmt->fetchAll();

$selectedStudent = (int)($_GET['student_id'] ?? ($students[0]['id'] ?? 0));
$notes = [];
if ($selectedStudent) {
    $stmt = $pdo->prepare("SELECT pn.*, u.name as teacher_name FROM portfolio_notes pn 
        JOIN users u ON pn.teacher_id = u.id 
        WHERE pn.student_id = ? ORDER BY pn.created_at DESC");
    $stmt->execute([$selectedStudent]);
    $notes = $stmt->fetchAll();
}

$pageTitle = 'Digital Portfolio';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Digital Portfolio</h1>
        <p>Teacher observations and notes about your child</p>
    </div>

    <?php if (empty($students)): ?>
    <div class="alert alert-info">No students linked to your account.</div>
    <?php else: ?>
    <div class="mb-2">
        <form method="GET">
            <label>Select Child:</label>
            <select name="student_id" onchange="this.form.submit()">
                <?php foreach ($students as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo $selectedStudent == $s['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($s['name'] . ' (' . $s['class'] . ')'); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <?php if (empty($notes)): ?>
    <div class="table-container"><div class="empty-state"><p>No portfolio notes yet.</p></div></div>
    <?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>Date</th><th>Category</th><th>Note</th><th>By</th></tr>
            </thead>
            <tbody>
                <?php foreach ($notes as $n): ?>
                <tr>
                    <td><?php echo date('M j, Y', strtotime($n['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($n['category']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($n['note'])); ?></td>
                    <td><?php echo htmlspecialchars($n['teacher_name']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

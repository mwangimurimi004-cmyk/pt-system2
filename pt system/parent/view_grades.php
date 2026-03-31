<?php
/**
 * View Student Grades - Parent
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
$grades = [];
if ($selectedStudent) {
    $stmt = $pdo->prepare("SELECT g.* FROM grades g WHERE g.student_id = ? ORDER BY g.term, g.subject");
    $stmt->execute([$selectedStudent]);
    $grades = $stmt->fetchAll();
}

$byTerm = [];
foreach ($grades as $g) {
    $t = $g['term'];
    if (!isset($byTerm[$t])) $byTerm[$t] = ['total' => 0, 'count' => 0];
    $byTerm[$t]['total'] += $g['score'];
    $byTerm[$t]['count']++;
}

$pageTitle = 'View Grades';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Student Grades</h1>
        <p>Monitor your child's academic performance</p>
    </div>

    <?php if (empty($students)): ?>
    <div class="alert alert-info">No students linked to your account. Please contact the administrator.</div>
    <?php else: ?>
    <div class="mb-2">
        <form method="GET" style="display: flex; gap: 0.5rem; align-items: center;">
            <label>Select Student:</label>
            <select name="student_id" onchange="this.form.submit()">
                <?php foreach ($students as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo $selectedStudent == $s['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($s['name'] . ' (' . $s['class'] . ')'); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if (empty($grades)): ?>
    <div class="table-container">
        <div class="empty-state"><p>No grades recorded yet for this student.</p></div>
    </div>
    <?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>Subject</th><th>Term</th><th>Score</th><th>Year</th></tr>
            </thead>
            <tbody>
                <?php foreach ($grades as $g): ?>
                <tr>
                    <td><?php echo htmlspecialchars($g['subject']); ?></td>
                    <td><?php echo htmlspecialchars($g['term']); ?></td>
                    <td><strong><?php echo number_format($g['score'], 1); ?>%</strong></td>
                    <td><?php echo htmlspecialchars($g['academic_year'] ?? '-'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="padding: 1rem;">
            <h4>Term Averages</h4>
            <?php foreach ($byTerm as $term => $data): ?>
            <p><?php echo htmlspecialchars($term); ?>: <strong><?php echo number_format($data['total'] / $data['count'], 1); ?>%</strong></p>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * View Announcements - Parent
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('parent');

$user = getCurrentUser();
$pdo = getDbConnection();

$stmt = $pdo->prepare("SELECT class FROM students WHERE parent_id = ?");
$stmt->execute([$user['id']]);
$classes = $stmt->fetchAll(PDO::FETCH_COLUMN);
if (empty($classes)) $classes = ['SS1', 'SS2', 'SS3', 'JSS1', 'JSS2', 'JSS3'];

$placeholders = implode(',', array_fill(0, count($classes), '?'));
$stmt = $pdo->prepare("SELECT a.*, u.name as teacher_name FROM announcements a JOIN users u ON a.teacher_id = u.id WHERE a.class_name IN ($placeholders) ORDER BY a.created_at DESC");
$stmt->execute($classes);
$announcements = $stmt->fetchAll();

$pageTitle = 'Announcements';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Announcements</h1>
        <p>Class-wide updates from teachers</p>
    </div>

    <?php if (empty($announcements)): ?>
    <div class="table-container">
        <div class="empty-state"><p>No announcements yet for your child's classes.</p></div>
    </div>
    <?php else: ?>
    <?php foreach ($announcements as $a): ?>
    <div class="table-container mb-2">
        <h3><?php echo htmlspecialchars($a['title']); ?></h3>
        <p style="color: var(--text-muted); font-size: 0.9rem;">By <?php echo htmlspecialchars($a['teacher_name']); ?> - <?php echo $a['class_name']; ?> - <?php echo date('M j, Y g:i A', strtotime($a['created_at'])); ?></p>
        <p><?php echo nl2br(htmlspecialchars($a['message'])); ?></p>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * Upload Student Grades
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('teacher');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

$stmt = $pdo->query("SELECT s.id, s.name, s.class FROM students s ORDER BY s.class, s.name");
$students = $stmt->fetchAll();

$terms = ['First Term', 'Second Term', 'Third Term'];
$subjects = ['Mathematics', 'English', 'Physics', 'Chemistry', 'Biology', 'Economics', 'Government', 'Literature', 'Computer Science'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)($_POST['student_id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $score = (float)($_POST['score'] ?? 0);
    $term = trim($_POST['term'] ?? '');
    
    if (!$studentId || !$subject || $term === '') {
        $error = 'Please fill in all required fields.';
    } elseif ($score < 0 || $score > 100) {
        $error = 'Score must be between 0 and 100.';
    } else {
        $year = date('Y') . '/' . (date('Y') + 1);
        $stmt = $pdo->prepare("INSERT INTO grades (student_id, subject, score, term, academic_year, uploaded_by) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$studentId, $subject, $score, $term, $year, $user['id']])) {
            $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                ->execute(['Grade uploaded', $user['id'], 'teacher', "Student ID: $studentId, $subject"]);
            $success = 'Grade uploaded successfully!';
        } else {
            $error = 'Failed to upload grade.';
        }
    }
}

$pageTitle = 'Upload Grades';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Upload Student Grades</h1>
        <p>Add or update student academic performance</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 500px;">
        <form method="POST" id="gradeForm">
            <div class="modal-body">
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
                    <label for="subject">Subject *</label>
                    <select name="subject" id="subject" required>
                        <option value="">-- Select Subject --</option>
                        <?php foreach ($subjects as $subj): ?>
                        <option value="<?php echo htmlspecialchars($subj); ?>"><?php echo htmlspecialchars($subj); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="score">Score (0-100) *</label>
                    <input type="number" name="score" id="score" required min="0" max="100" step="0.01" placeholder="e.g. 75.5">
                </div>
                <div class="form-group">
                    <label for="term">Term *</label>
                    <select name="term" id="term" required>
                        <option value="">-- Select Term --</option>
                        <?php foreach ($terms as $t): ?>
                        <option value="<?php echo htmlspecialchars($t); ?>"><?php echo htmlspecialchars($t); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 1rem 0;">
                <button type="submit" class="btn btn-primary">Upload Grade</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

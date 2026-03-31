<?php
/**
 * Submit Complaint/Concern - Parent
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('parent');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!$subject || !$message) {
        $error = 'Please fill in subject and message.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO complaints (parent_id, subject, message, status) VALUES (?, ?, ?, 'Pending')");
        if ($stmt->execute([$user['id'], $subject, $message])) {
            $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                ->execute(['Complaint submitted', $user['id'], 'parent', "Subject: $subject"]);
            $success = 'Your concern has been submitted. We will address it shortly.';
            // Push-style notification
            echo "<script>alert('Concern submitted successfully! You will be notified when it is addressed.');</script>";
            $_POST = [];
        } else {
            $error = 'Failed to submit.';
        }
    }
}

// Get my complaints with status
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE parent_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$myComplaints = $stmt->fetchAll();

$pageTitle = 'Submit Concern';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Submit Complaint / Concern</h1>
        <p>Report issues or share concerns with the administration</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="table-container" style="max-width: 600px; margin-bottom: 2rem;">
        <h3>New Concern</h3>
        <form method="POST" style="padding: 1rem;">
            <div class="form-group">
                <label for="subject">Subject *</label>
                <input type="text" name="subject" id="subject" required placeholder="Brief subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="message">Message *</label>
                <textarea name="message" id="message" required placeholder="Describe your concern..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <div class="table-container">
        <h3>My Submissions (Status Tracking)</h3>
        <?php if (empty($myComplaints)): ?>
        <div class="empty-state"><p>No complaints submitted yet.</p></div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>Subject</th><th>Status</th><th>Date</th><th>Response</th></tr>
            </thead>
            <tbody>
                <?php foreach ($myComplaints as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['subject']); ?></td>
                    <td><span class="status-badge status-<?php echo ($c['status'] === 'Pending' ? 'pending' : ($c['status'] === 'Resolved' ? 'resolved' : 'progress')); ?>"><?php echo htmlspecialchars($c['status']); ?></span></td>
                    <td><?php echo date('M j, Y', strtotime($c['created_at'])); ?></td>
                    <td><?php echo $c['response'] ? nl2br(htmlspecialchars($c['response'])) : '-'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

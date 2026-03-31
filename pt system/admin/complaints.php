<?php
/**
 * Manage Complaints - Admin updates status and response
 * Parent-Teacher Communication System - NIBS Technical College
 */
require_once __DIR__ . '/../config/config.php';
requireRole('admin');

$user = getCurrentUser();
$pdo = getDbConnection();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $cid = (int)($_POST['complaint_id'] ?? 0);
    if ($_POST['action'] === 'update' && $cid) {
        $status = $_POST['status'] ?? '';
        $response = trim($_POST['response'] ?? '');
        if (in_array($status, ['Pending', 'In Progress', 'Resolved'])) {
            $stmt = $pdo->prepare("UPDATE complaints SET status = ?, response = ?, assigned_to = ? WHERE id = ?");
            $stmt->execute([$status, $response ?: null, $user['id'], $cid]);
            $pdo->prepare("INSERT INTO logs (activity, user_id, user_role, details) VALUES (?, ?, ?, ?)")
                ->execute(['Complaint updated', $user['id'], 'admin', "ID: $cid, Status: $status"]);
            $success = 'Complaint updated.';
        }
    }
}

$stmt = $pdo->query("SELECT c.*, u.name as parent_name FROM complaints c JOIN users u ON c.parent_id = u.id ORDER BY c.created_at DESC");
$complaints = $stmt->fetchAll();

$pageTitle = 'Manage Complaints';
include __DIR__ . '/../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Manage Complaints</h1>
        <p>Update status and respond to parent concerns</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>Parent</th><th>Subject</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($complaints as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['parent_name']); ?></td>
                    <td><?php echo htmlspecialchars($c['subject']); ?></td>
                    <td><?php echo htmlspecialchars(substr($c['message'], 0, 50)) . (strlen($c['message']) > 50 ? '...' : ''); ?></td>
                    <td><span class="status-badge status-<?php echo ($c['status'] === 'Pending' ? 'pending' : ($c['status'] === 'Resolved' ? 'resolved' : 'progress')); ?>"><?php echo htmlspecialchars($c['status']); ?></span></td>
                    <td><?php echo date('M j, Y', strtotime($c['created_at'])); ?></td>
                    <td>
                        <button onclick="openModal('modal-<?php echo $c['id']; ?>')" class="btn btn-sm btn-primary">Update</button>
                    </td>
                </tr>
                <div class="modal-overlay" id="modal-<?php echo $c['id']; ?>">
                    <div class="modal">
                        <div class="modal-header">
                            <h3>Update Complaint</h3>
                            <button class="modal-close" onclick="closeModal('modal-<?php echo $c['id']; ?>')">&times;</button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="complaint_id" value="<?php echo $c['id']; ?>">
                                <p><strong><?php echo htmlspecialchars($c['subject']); ?></strong></p>
                                <p><?php echo nl2br(htmlspecialchars($c['message'])); ?></p>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status">
                                        <option value="Pending" <?php echo $c['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="In Progress" <?php echo $c['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="Resolved" <?php echo $c['status'] === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Response to Parent</label>
                                    <textarea name="response" rows="4"><?php echo htmlspecialchars($c['response'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-<?php echo $c['id']; ?>')">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($complaints)): ?>
                <tr><td colspan="6" class="empty-state">No complaints</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

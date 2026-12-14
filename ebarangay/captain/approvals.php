<?php
require '../config/auth.php';
require_role('captain');
require '../config/db.php';
require '../config/layout.php';
require '../config/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['request_id'];
    $action = $_POST['action'];
    $status = $action === 'approve' ? 'Approved' : 'Rejected';
    $remark = $action === 'reject' ? sanitize_input($_POST['reason']) : null;

    $pdo->prepare("UPDATE requests SET status=?, remark=? WHERE request_id=?")->execute([$status, $remark, $id]);
    $pdo->prepare("INSERT INTO request_status_log (request_id, status, changed_by) VALUES (?,?,?)")
        ->execute([$id, $status, $_SESSION['user_id']]);
    header('Location: approvals.php');
    exit;
}

$rows = $pdo->query("SELECT r.*, d.name AS doc_name, u.first_name, u.last_name FROM requests r
                     JOIN document_types d ON d.type_id=r.type_id
                     JOIN users u ON u.user_id=r.resident_id
                     WHERE r.status='For Approval'")->fetchAll();

head('Approval Queue');
?>
<h1>Requests For Approval</h1>
<table>
<tr><th>Reference</th><th>Resident</th><th>Document</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['reference_no']) ?></td>
    <td><?= e($r['first_name'].' '.$r['last_name']) ?></td>
    <td><?= e($r['doc_name']) ?></td>
    <td>
        <form method="post" style="display:inline">
            <input type="hidden" name="request_id" value="<?= e($r['request_id']) ?>">
            <input type="hidden" name="action" value="approve">
            <button class="btn btn-primary">Approve</button>
        </form>
        <form method="post" style="display:inline">
            <input type="hidden" name="request_id" value="<?= e($r['request_id']) ?>">
            <input type="hidden" name="action" value="reject">
            <input type="text" name="reason" placeholder="Reason" style="width:140px;display:inline;margin:0 4px;" required>
            <button class="btn btn-outline">Reject</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php foot();

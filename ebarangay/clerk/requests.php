<?php
require '../config/auth.php';
require_role('clerk');
require '../config/db.php';
require '../config/layout.php';
require '../config/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['request_id'];
    $action = $_POST['action'];
    $new_status = $action === 'forward' ? 'For Approval' : 'Returned';
    $remark = $action === 'return' ? sanitize_input($_POST['remark']) : null;

    $pdo->prepare("UPDATE requests SET status=?, remark=? WHERE request_id=?")
        ->execute([$new_status, $remark, $id]);
    $pdo->prepare("INSERT INTO request_status_log (request_id, status, changed_by) VALUES (?,?,?)")
        ->execute([$id, $new_status, $_SESSION['user_id']]);
    header('Location: requests.php');
    exit;
}

$rows = $pdo->query("SELECT r.*, d.name AS doc_name, u.first_name, u.last_name FROM requests r
                     JOIN document_types d ON d.type_id=r.type_id
                     JOIN users u ON u.user_id=r.resident_id
                     WHERE r.status='Pending' ORDER BY r.request_id")->fetchAll();

head('Review Requests');
?>
<h1>Pending Requests</h1>
<table>
<tr><th>Reference</th><th>Resident</th><th>Document</th><th>Purpose</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= e($r['reference_no']) ?></td>
    <td><?= e($r['first_name'].' '.$r['last_name']) ?></td>
    <td><?= e($r['doc_name']) ?></td>
    <td><?= e($r['purpose']) ?></td>
    <td>
        <form method="post" style="display:inline">
            <input type="hidden" name="request_id" value="<?= e($r['request_id']) ?>">
            <input type="hidden" name="action" value="forward">
            <button class="btn btn-primary">Forward to Captain</button>
        </form>
        <form method="post" style="display:inline">
            <input type="hidden" name="request_id" value="<?= e($r['request_id']) ?>">
            <input type="hidden" name="action" value="return">
            <input type="text" name="remark" placeholder="Reason" style="width:140px;display:inline;margin:0 4px;">
            <button class="btn btn-outline">Return</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php foot();

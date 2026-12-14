<?php
require '../config/auth.php';
require_role('admin');
require '../config/db.php';
require '../config/layout.php';
require '../config/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("INSERT INTO document_types (name, fee, required_files) VALUES (?,?,?)")
        ->execute([sanitize_input($_POST['name']), (float)$_POST['fee'], sanitize_input($_POST['required_files'])]);
    header('Location: document_types.php');
    exit;
}
$types = $pdo->query("SELECT * FROM document_types ORDER BY type_id")->fetchAll();
head('Document Types & Fees');
?>
<h1>Document Types &amp; Fees</h1>
<form method="post" style="margin-bottom:20px;">
    <label>Name</label><input name="name" required>
    <label>Fee</label><input name="fee" type="number" step="0.01" required>
    <label>Required files</label><input name="required_files" required>
    <button class="btn btn-primary">Add Document Type</button>
</form>
<table>
<tr><th>Name</th><th>Fee</th><th>Required Files</th><th>Active</th></tr>
<?php foreach ($types as $t): ?>
<tr><td><?= e($t['name']) ?></td><td>&#8369;<?= number_format($t['fee'],2) ?></td><td><?= e($t['required_files']) ?></td><td><?= $t['is_active'] ? 'Yes' : 'No' ?></td></tr>
<?php endforeach; ?>
</table>
<?php foot();

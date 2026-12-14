<?php
require '../config/auth.php';
require_role('admin');
require '../config/db.php';
require '../config/layout.php';

$rows = $pdo->query("SELECT a.*, u.username FROM audit_log a
                     LEFT JOIN users u ON u.user_id=a.user_id
                     ORDER BY a.log_id DESC LIMIT 100")->fetchAll();
head('Audit Log');
?>
<h1>Audit Log</h1>
<table>
<tr><th>User</th><th>Action</th><th>When</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['username'] ?? 'system') ?></td><td><?= e($r['action']) ?></td><td><?= e($r['created_at']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php foot();

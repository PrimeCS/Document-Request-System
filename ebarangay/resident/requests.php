
<?php
require '../config/auth.php';
require_role('resident');
require '../config/db.php';
require '../config/layout.php';

$stmt = $pdo->prepare("SELECT r.*, d.name AS doc_name FROM requests r
                       JOIN document_types d ON d.type_id = r.type_id
                       WHERE r.resident_id=? ORDER BY r.request_id DESC");
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll();

head('My Requests');
if (isset($_GET['sent'])): ?>
    <p class="ok">Request submitted. Reference: <?= e($_GET['sent']) ?></p>
<?php endif; ?>

<h1>My Requests</h1>

<table style="width:100%; table-layout:fixed; border-collapse:collapse;">
    <tr>
        <th style="width:15%; text-align:left;">Reference</th>
        <th style="width:20%; text-align:left;">Document</th>
        <th style="width:30%; text-align:left;">Purpose</th>
        <th style="width:15%; text-align:center;">Status</th>
        <th style="width:20%; text-align:left;">Date</th>
    </tr>

    <?php foreach ($rows as $r):
        $badge = 'badge-' . strtolower(str_replace(' ', '-', $r['status']));
    ?>
    <tr>
        <td style="text-align:left; vertical-align:middle;"><?= e($r['reference_no']) ?></td>
        <td style="text-align:left; vertical-align:middle;"><?= e($r['doc_name']) ?></td>
        <td style="text-align:left; vertical-align:middle;"><?= e($r['purpose']) ?></td>
        <td style="text-align:center; vertical-align:middle;">
            <span class="badge <?= $badge ?>"><?= e($r['status']) ?></span>
        </td>
        <td style="text-align:left; vertical-align:middle;"><?= e($r['created_at']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php foot(); ?>

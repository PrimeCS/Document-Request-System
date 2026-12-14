<?php
require '../config/auth.php';
require_role('resident');
require '../config/db.php';
require '../config/layout.php';
require '../config/security.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_id = (int)$_POST['type_id'];
    $purpose = sanitize_input($_POST['purpose']);
    $file_path = null;

    if (!empty($_FILES['file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf','jpg','jpeg','png'], true)) {
            $error = 'File must be PDF, JPG, or PNG.';
        } elseif ($_FILES['file']['size'] > 5 * 1024 * 1024) {
            $error = 'File must be 5MB or smaller.';
        } else {
            $file_path = 'uploads/requests/req_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
            move_uploaded_file($_FILES['file']['tmp_name'], '../' . $file_path);
        }
    }

    if ($error === '' && $purpose !== '') {
        $ref = 'REQ-' . date('Ymd') . '-' . str_pad((string)mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $stmt = $pdo->prepare("INSERT INTO requests (reference_no, resident_id, type_id, purpose, file_path)
                               VALUES (?,?,?,?,?)");
        $stmt->execute([$ref, $_SESSION['user_id'], $type_id, $purpose, $file_path]);
        $rid = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO request_status_log (request_id, status, changed_by) VALUES (?, 'Pending', ?)")
            ->execute([$rid, $_SESSION['user_id']]);
        header('Location: requests.php?sent=' . $ref);
        exit;
    }
}

$types = $pdo->query("SELECT * FROM document_types WHERE is_active=1")->fetchAll();
head('Request a Document');
?>
<div style="display:flex; justify-content:center;">
<div class="card" style="max-width:420px; width:100%;">
    <h1 style="font-size:20px; margin-top:0; text-align:center;">Request a Document</h1>

    <?php if ($error): ?><p class="error" style="max-width:none;"><?= e($error) ?></p><?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="reqForm">
        <label>Document Type</label>
        <select name="type_id" id="type_id" required style="max-width:none;">
            <option value="">-- choose --</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= e($t['type_id']) ?>"><?= e($t['name']) ?> (&#8369;<?= number_format($t['fee'],2) ?>)</option>
            <?php endforeach; ?>
        </select>

        <label>Purpose</label>
        <textarea name="purpose" id="purpose" rows="3" required style="max-width:none;"></textarea>

        <label>Supporting file (PDF/JPG/PNG, max 5MB)</label>
        <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png" style="max-width:none;">

        <p id="clientError" class="error" style="display:none; max-width:none;"></p>

        <button class="btn btn-primary" style="width:100%; text-align:center;">Submit Request</button>
    </form>
</div>
</div>

<script>
// CLIENT SIDE: quick checks before the form is even sent to the server
document.getElementById('reqForm').addEventListener('submit', function (e) {
    const type = document.getElementById('type_id').value;
    const purpose = document.getElementById('purpose').value.trim();
    const file = document.getElementById('file').files[0];
    const errBox = document.getElementById('clientError');
    let msg = '';

    if (!type) msg = 'Please choose a document type.';
    else if (!purpose) msg = 'Please state your purpose.';
    else if (file) {
        const okExt = ['pdf','jpg','jpeg','png'].includes(file.name.split('.').pop().toLowerCase());
        if (!okExt) msg = 'File must be PDF, JPG, or PNG.';
        else if (file.size > 5 * 1024 * 1024) msg = 'File must be 5MB or smaller.';
    }

    if (msg) {
        e.preventDefault();
        errBox.textContent = msg;
        errBox.style.display = 'block';
    }
});
</script>
<?php foot();
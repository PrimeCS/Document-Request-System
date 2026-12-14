<?php
require '../config/auth.php';
require_role('resident');
require '../config/db.php';
require '../config/layout.php';
require '../config/security.php';

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

$uid = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->execute([$uid]);
$u = $stmt->fetch();

$errors = [];
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors[] = 'Session check failed. Please try again.';
    } elseif (($_POST['form'] ?? '') === 'details') {
        $email   = trim($_POST['email'] ?? '');
        $mobile  = trim($_POST['mobile_number'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $purok   = trim($_POST['purok'] ?? '');
        $birth   = trim($_POST['birthdate'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $errors[] = 'Enter a valid email address.';
        if ($mobile !== '' && !preg_match('/^(09|\+639)\d{9}$/', $mobile)) $errors[] = 'Mobile number must look like 09123456789.';
        if (strlen($address) > 255) $errors[] = 'Address is too long.';
        if (strlen($purok) > 50) $errors[] = 'Purok is too long.';

        // Birthdate can be set once; after that only the Clerk may change it
        $new_birth = $u['birthdate'];
        if (empty($u['birthdate']) && $birth !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $birth);
            if (!$d || $d->format('Y-m-d') !== $birth || $birth > date('Y-m-d')) $errors[] = 'Enter a valid birthdate.';
            else $new_birth = $birth;
        }

        if (!$errors) {
            $chk = $pdo->prepare("SELECT user_id FROM users WHERE email=? AND user_id<>?");
            $chk->execute([$email, $uid]);
            if ($chk->fetch()) $errors[] = 'That email is already used by another account.';
        }
        if (!$errors) {
            $pdo->prepare("UPDATE users SET email=?, mobile_number=?, address=?, purok=?, birthdate=? WHERE user_id=?")
                ->execute([$email, $mobile ?: null, $address ?: null, $purok ?: null, $new_birth ?: null, $uid]);
            log_action($pdo, $uid, 'Resident updated own profile');
            $ok = 'Your profile has been updated.';
            $stmt->execute([$uid]);
            $u = $stmt->fetch();
        }
    } elseif (($_POST['form'] ?? '') === 'password') {
        $cur = $_POST['current'] ?? '';
        $new = $_POST['new'] ?? '';
        if (!password_verify($cur, $u['password_hash'])) $errors[] = 'Current password is incorrect.';
        elseif ($new !== ($_POST['confirm'] ?? '')) $errors[] = 'New passwords do not match.';
        elseif (($pe = password_error($new)) !== '') $errors[] = $pe;
        else {
            $pdo->prepare("UPDATE users SET password_hash=? WHERE user_id=?")
                ->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
            log_action($pdo, $uid, 'Resident changed own password');
            $ok = 'Your password has been changed.';
        }
    }
}

head('My Profile');
home_hero('Resident Portal', 'My Profile', 'Keep your contact details up to date. Your name cannot be changed here; ask the Barangay Clerk if it needs correcting.');
?>
<div class="panel">
    <h2>Personal details</h2>
    <?php foreach ($errors as $er): ?><p class="error" style="max-width:none;"><?= e($er) ?></p><?php endforeach; ?>
    <?php if ($ok): ?><p class="ok" style="max-width:none;"><?= e($ok) ?></p><?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="form" value="details">

        <label>Full name</label>
        <input value="<?= e($u['first_name'] . ' ' . $u['last_name']) ?>" disabled>

        <label>Birthdate</label>
        <?php if (empty($u['birthdate'])): ?>
            <input type="date" name="birthdate" max="<?= date('Y-m-d') ?>">
        <?php else: ?>
            <input value="<?= e($u['birthdate']) ?>" disabled>
        <?php endif; ?>

        <label>Email address</label>
        <input type="email" name="email" value="<?= e($u['email']) ?>" required maxlength="100">

        <label>Mobile number</label>
        <input name="mobile_number" value="<?= e($u['mobile_number']) ?>" placeholder="09123456789" maxlength="20">

        <label>Address</label>
        <input name="address" value="<?= e($u['address']) ?>" maxlength="255">

        <label>Purok</label>
        <input name="purok" value="<?= e($u['purok']) ?>" maxlength="50">

        <button class="btn btn-primary">Save changes</button>
    </form>
</div>

<div class="panel">
    <h2>Change password</h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="form" value="password">
        <label>Current password</label>
        <input type="password" name="current" required>
        <label>New password</label>
        <input type="password" name="new" required>
        <label>Confirm new password</label>
        <input type="password" name="confirm" required>
        <p style="font-size:12px;color:#565c65;margin:-6px 0 14px;">8+ characters, with an uppercase letter, lowercase letter, and number.</p>
        <button class="btn btn-primary">Change password</button>
    </form>
</div>
<?php foot();

<?php
require 'config/db.php';
require 'config/layout.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $u = $stmt->fetch();

    if ($u && $u['locked_until'] && strtotime($u['locked_until']) > time()) {
        $error = 'Account locked. Try again after 15 minutes.';
    } elseif ($u && password_verify($_POST['password'], $u['password_hash'])) {
        $pdo->prepare("UPDATE users SET failed_attempts=0, locked_until=NULL WHERE user_id=?")->execute([$u['user_id']]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['user_id'];
        $_SESSION['first_name'] = $u['first_name'];
        $_SESSION['role'] = $u['role'];
        header('Location: ' . $u['role'] . '/index.php');
        exit;
    } elseif ($u) {
        $attempts = $u['failed_attempts'] + 1;
        $locked = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null; // 15-min lockout
        $pdo->prepare("UPDATE users SET failed_attempts=?, locked_until=? WHERE user_id=?")
            ->execute([$attempts >= 5 ? 0 : $attempts, $locked, $u['user_id']]);
        $error = $locked ? 'Too many failed attempts. Account locked for 15 minutes.' : 'Wrong username or password.';
    } else {
        $error = 'Wrong username or password.';
    }
}

auth_head('Login');
if (isset($_GET['registered'])): ?><p class="ok">Account created. You can log in now.</p><?php endif; ?>
<?php if (isset($_GET['timeout'])): ?><p class="error">Session expired due to inactivity.</p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <input name="username" placeholder="Enter your username" required>
    <input name="password" type="password" placeholder="Enter your password" required>
    <a href="#" class="forgot">Forgot password?</a>
    <button>Login</button>
    <p class="switch">Don't have an account? <a href="register.php">Signup</a></p>
</form>
<?php auth_foot();
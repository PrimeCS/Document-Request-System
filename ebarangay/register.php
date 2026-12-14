<?php
require 'config/db.php';
require 'config/layout.php';
require 'config/security.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = sanitize_input($_POST['first_name']);
    $last  = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $user  = sanitize_input($_POST['username']);
    $pw_error = password_error($_POST['password']);

    if ($_POST['password'] !== $_POST['confirm']) {
        $error = 'Passwords do not match.';
    } elseif ($pw_error !== '') {
        $error = $pw_error;
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE username=? OR email=?");
        $check->execute([$user, $email]);
        if ($check->fetch()) {
            $error = 'Username or email already taken.';
        } else {
            // is_verified = 0: resident must be verified by the Clerk before requesting documents
            $stmt = $pdo->prepare("INSERT INTO users (first_name,last_name,email,username,password_hash,role,is_verified)
                                   VALUES (?,?,?,?,?,'resident',0)");
            $stmt->execute([$first, $last, $email, $user, password_hash($_POST['password'], PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

auth_head('Signup');
if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <input name="first_name" placeholder="First name" required>
    <input name="last_name" placeholder="Last name" required>
    <input name="email" type="email" placeholder="Enter your email" required>
    <input name="username" placeholder="Choose a username" required>
    <input name="password" type="password" placeholder="Create a password" required>
    <small>8+ characters, with an uppercase letter, lowercase letter, and number.</small>
    <input name="confirm" type="password" placeholder="Confirm your password" required>
    <button>Signup</button>
    <p class="switch">Already have an account? <a href="login.php">Login</a></p>
</form>
<?php auth_foot();
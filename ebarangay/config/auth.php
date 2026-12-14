<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    session_start();
}

// 30-minute inactivity timeout
if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])
    && (time() - $_SESSION['last_activity'] > 1800)) {
    $_SESSION = [];
    session_destroy();
    header('Location: /ebarangay/login.php?timeout=1');
    exit;
}
$_SESSION['last_activity'] = time();

function is_logged_in() { return isset($_SESSION['user_id']); }
function current_role() { return $_SESSION['role'] ?? null; }

function require_role($role) {
    if (!is_logged_in() || current_role() !== $role) {
        header('Location: /ebarangay/login.php');
        exit;
    }
}

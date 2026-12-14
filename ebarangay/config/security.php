<?php
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

// 8+ chars, upper, lower, number
function password_error($pw) {
    if (strlen($pw) < 8) return 'Password must be at least 8 characters long.';
    if (!preg_match('/[A-Z]/', $pw)) return 'Password must contain an uppercase letter.';
    if (!preg_match('/[a-z]/', $pw)) return 'Password must contain a lowercase letter.';
    if (!preg_match('/[0-9]/', $pw)) return 'Password must contain a number.';
    return '';
}

function log_action($pdo, $user_id, $action) {
    $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, action) VALUES (?, ?)");
    $stmt->execute([$user_id, $action]);
}

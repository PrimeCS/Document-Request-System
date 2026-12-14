<?php
require_once __DIR__ . '/auth.php';
date_default_timezone_set('Asia/Manila');

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Shared look: Philippine government palette (blue / red / gold)
function gov_css() {
?>
<style>
    :root {
        --blue: #0038a8;
        --navy: #0b2a5b;
        --red: #ce1126;
        --gold: #fcd116;
        --ink: #1b1b1b;
        --muted: #565c65;
        --line: #dfe1e2;
        --bg: #f3f5f9;
    }
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; color: var(--ink); background: var(--bg); line-height: 1.5; }
    a { color: var(--blue); }

    /* Top strip */
    .gov-banner { background: #f0f0f0; border-bottom: 1px solid var(--line); font-size: 12px; padding: 6px 20px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; color: #333; }
    .gov-banner strong { color: var(--navy); }
    .flag-bar { height: 6px; background: linear-gradient(to right, var(--blue) 50%, var(--red) 50%); }

    /* Header */
    .header { background: var(--navy); color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; border-bottom: 4px solid var(--gold); }
    .brand { display: flex; align-items: center; gap: 14px; text-decoration: none; color: #fff; }
    .seal { width: 54px; height: 54px; border-radius: 50%; background: var(--blue); border: 3px solid var(--gold); display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--gold); font-size: 18px; letter-spacing: 1px; flex-shrink: 0; }
    .brand small { display: block; font-size: 12px; letter-spacing: .6px; text-transform: uppercase; color: #cfd8ea; }
    .brand span { display: block; font-size: 20px; font-weight: 700; line-height: 1.2; }
    .who { font-size: 13px; text-align: right; }
    .who .role-chip { display: inline-block; background: var(--gold); color: var(--navy); font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; padding: 2px 8px; border-radius: 3px; margin-left: 6px; }
    .who a { color: #fff; margin-left: 14px; font-weight: 600; }
    .who a.cog { margin-left: 6px; display: inline-block; vertical-align: middle; line-height: 0; padding: 4px; border-radius: 50%; }
    .who a.cog:hover, .who a.cog:focus { background: rgba(255,255,255,.18); }

    /* Navigation */
    .nav { background: #fff; border-bottom: 1px solid var(--line); padding: 0 20px; display: flex; gap: 6px; flex-wrap: wrap; }
    .nav a { color: var(--ink); text-decoration: none; font-size: 14px; font-weight: 600; padding: 14px 14px; border-bottom: 3px solid transparent; }
    .nav a:hover { color: var(--blue); border-bottom-color: var(--gold); }
    .nav a.active { color: var(--blue); border-bottom-color: var(--blue); }

    .wrap { max-width: 1100px; margin: 0 auto; padding: 30px 20px 40px; }
    h1 { color: var(--navy); font-size: 26px; margin: 0 0 8px; }
    h2 { color: var(--navy); font-size: 18px; margin: 0 0 10px; }

    /* Homepage banner + panels */
    .hero { background: #fff; border: 1px solid var(--line); border-left: 6px solid var(--blue); border-radius: 4px; padding: 24px 26px; }
    .hero .eyebrow { font-size: 12px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--red); margin-bottom: 4px; }
    .hero p { margin: 4px 0 0; color: var(--muted); max-width: 760px; }
    .hero .date { font-size: 12px; color: var(--muted); margin-top: 10px; }
    .panel { background: #fff; border: 1px solid var(--line); border-top: 4px solid var(--gold); border-radius: 4px; padding: 22px 26px; margin-top: 24px; }
    .panel p { margin: 0 0 10px; color: #33373d; }
    .panel ul { margin: 6px 0 0; padding-left: 20px; }
    .panel li { margin-bottom: 6px; }
    .notice { background: #e8eefb; border-left: 4px solid var(--blue); padding: 10px 14px; border-radius: 3px; font-size: 13px; margin-top: 14px; }
    .flow { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; margin-top: 10px; font-size: 12px; }
    .flow .step { background: var(--bg); border: 1px solid var(--line); padding: 4px 10px; border-radius: 12px; font-weight: 600; color: var(--navy); }
    .flow .arrow { color: var(--muted); }

    .btn { display: inline-block; padding: 10px 18px; border-radius: 3px; text-decoration: none; font-weight: 600; font-size: 14px; margin-right: 10px; border: none; cursor: pointer; }
    .btn-primary { background: var(--blue); color: #fff; }
    .btn-primary:hover { background: var(--navy); }
    .btn-outline { background: #fff; color: var(--navy); border: 2px solid var(--navy); }
    .btn-outline:hover { background: var(--bg); }

    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin: 24px 0 0; }
    .card { background: #fff; border: 1px solid var(--line); border-bottom: 4px solid var(--blue); border-radius: 4px; padding: 20px; }
    .card .icon { width: 44px; height: 44px; border-radius: 50%; background: var(--navy); color: var(--gold); display: flex; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px; }
    .card h3 { margin: 6px 0; font-size: 16px; color: var(--navy); }
    .card p { font-size: 14px; color: var(--muted); margin: 4px 0 8px; }
    .card a { color: var(--blue); font-size: 13px; font-weight: 700; text-decoration: none; }
    .card a:hover { text-decoration: underline; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; border: 1px solid var(--line); }
    th, td { border-bottom: 1px solid var(--line); padding: 10px 8px; font-size: 13px; text-align: left; }
    th { background: var(--navy); color: #fff; }

    .badge { padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .badge-pending { background: #fff1d2; color: #936316; }
    .badge-approved, .badge-released { background: #ecf3ec; color: #2e7d32; }
    .badge-rejected, .badge-returned { background: #f4e3e3; color: #b31942; }
    .badge-for-approval, .badge-ready-for-release { background: #e1f3f8; color: #005ea2; }

    form input, form select, form textarea { padding: 9px; width: 100%; max-width: 360px; margin: 4px 0 14px; border: 1px solid #a9aeb1; border-radius: 3px; font-family: inherit; }
    form input:focus, form select:focus, form textarea:focus { outline: 3px solid #9db8ee; border-color: var(--blue); }
    label { font-weight: 600; font-size: 14px; display: block; }
    .error { background: #f4e3e3; color: #b31942; padding: 10px; border-radius: 3px; margin-bottom: 14px; max-width: 360px; font-size: 13px; }
    .ok { background: #ecf3ec; color: #2e7d32; padding: 10px; border-radius: 3px; margin-bottom: 14px; max-width: 360px; font-size: 13px; }

    /* Footer */
    .footer { background: var(--navy); color: #cfd8ea; border-top: 4px solid var(--gold); padding: 22px 20px; font-size: 12px; }
    .footer .inner { max-width: 1100px; margin: 0 auto; display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .footer .inner > div { flex: 1 1 240px; }
    .footer strong { color: #fff; display: block; margin-bottom: 4px; font-size: 13px; }

    @media (max-width: 640px) {
        .who { text-align: left; }
        .brand span { font-size: 17px; }
        .hero, .panel { padding: 18px; }
    }
</style>
<?php
}

// Standalone centered-card layout, used only by login.php and register.php
function auth_head($title) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - e-Barangay</title>
<?php gov_css(); ?>
<style>
    body { min-height: 100vh; background: var(--navy); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; }
    .auth-top { text-align: center; color: #fff; margin-bottom: 18px; }
    .auth-top .seal { margin: 0 auto 10px; width: 64px; height: 64px; }
    .auth-top small { display: block; font-size: 12px; letter-spacing: .8px; text-transform: uppercase; color: #cfd8ea; }
    .auth-top strong { font-size: 20px; }
    .auth-card { background: #fff; border-radius: 6px; border-top: 5px solid var(--gold); padding: 34px 32px; width: 100%; max-width: 380px; box-shadow: 0 10px 30px rgba(0,0,0,0.25); }
    .auth-card h1 { text-align: center; font-size: 22px; margin: 0 0 22px; }
    .auth-card input { width: 100%; max-width: none; padding: 12px 14px; margin-bottom: 16px; border: 1px solid #a9aeb1; border-radius: 3px; font-size: 14px; }
    .auth-card small { display: block; margin: -10px 0 16px; color: #666; font-size: 12px; }
    .auth-card .forgot { display: block; text-align: right; font-size: 13px; color: var(--blue); text-decoration: none; margin: -8px 0 18px; }
    .auth-card button { width: 100%; padding: 13px; background: var(--blue); color: #fff; border: none; border-radius: 3px; font-size: 15px; font-weight: 600; cursor: pointer; }
    .auth-card button:hover { background: var(--navy); }
    .auth-card .switch { text-align: center; font-size: 13px; margin-top: 18px; color: #444; }
    .auth-card .switch a { font-weight: 600; text-decoration: none; }
    .auth-card .error, .auth-card .ok { max-width: none; }
    .auth-note { color: #cfd8ea; font-size: 11px; text-align: center; margin-top: 16px; max-width: 380px; }
</style>
</head>
<body>
<div class="auth-top">
    <div class="seal">BM</div>
    <small>Republic of the Philippines &middot; Application Development</small>
    <strong>e-Barangay</strong>
</div>
<div class="auth-card">
<h1><?= e($title) ?></h1>
<?php
}
function auth_foot() {
    echo '</div><p class="auth-note">Your personal information is protected under the Data Privacy Act of 2012 (RA 10173).</p></body></html>';
}

function head($title) {
    $role = current_role();
    $page = basename($_SERVER['SCRIPT_NAME']);
    $nav = [];
    if ($role === 'resident') $nav = ['index.php' => 'Home', 'request.php' => 'Request a Document', 'requests.php' => 'My Requests'];
    elseif ($role === 'clerk') $nav = ['index.php' => 'Home', 'requests.php' => 'Review Requests'];
    elseif ($role === 'captain') $nav = ['index.php' => 'Home', 'approvals.php' => 'Approval Queue'];
    elseif ($role === 'admin') $nav = ['index.php' => 'Home', 'document_types.php' => 'Document Types &amp; Fees', 'audit_log.php' => 'Audit Log'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - e-Barangay</title>
<?php gov_css(); ?>
</head>
<body>
<div class="flag-bar"></div>
<div class="gov-banner">
    <span><strong>Republic of the Philippines</strong> &middot; Application Development</span>
    <span>Web-Based Document Request and Resident Record Management</span>
</div>
<div class="header">
    <a class="brand" href="/ebarangay/<?= $role ? $role . '/index.php' : 'login.php' ?>">
        <div class="seal">BM</div>
        <div><small>Document Request &amp; Resident Records</small><span>e-Barangay</span></div>
    </a>
    <div class="who">
<?php if (is_logged_in()): ?>
        <?= e($_SESSION['first_name']) ?>
<?php if ($role === 'resident'): ?>
        <a class="cog" href="/ebarangay/resident/profile.php" title="Edit my profile" aria-label="Edit my profile"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></a>
<?php endif; ?>
        <span class="role-chip"><?= e($role === 'admin' ? 'System Administrator' : ucfirst($role)) ?></span>
        <a href="/ebarangay/logout.php">Logout</a>
<?php else: ?>
        <a href="/ebarangay/login.php">Login</a>
<?php endif; ?>
    </div>
</div>
<?php if ($role): ?>
<div class="nav">
<?php foreach ($nav as $file => $label): ?>
    <a href="/ebarangay/<?= $role ?>/<?= $file ?>"<?= $file === $page ? ' class="active"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="wrap">
<?php
}

function foot() {
?>
</div>
<div class="footer">
    <div class="inner">
        <div><strong>e-Barangay</strong>Web-Based Document Request and Resident Record Management</div>
        <div><strong>About this service</strong>Online document requests aligned with RA 11032 (Ease of Doing Business and Efficient Government Service Delivery Act).</div>
        <div><strong>Privacy</strong>Personal data is processed under RA 10173 (Data Privacy Act of 2012).</div>
    </div>
</div>
</body></html>
<?php
}

// Homepage banner shared by every role's index.php
function home_hero($eyebrow, $title, $lead) {
?>
<div class="hero">
    <div class="eyebrow"><?= e($eyebrow) ?></div>
    <h1><?= e($title) ?></h1>
    <p><?= e($lead) ?></p>
    <div class="date"><?= date('l, F j, Y') ?></div>
</div>
<?php
}

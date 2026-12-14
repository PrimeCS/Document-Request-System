<?php
require '../config/auth.php';
require_role('admin');
require '../config/db.php';
require '../config/layout.php';

$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$types = $pdo->query("SELECT COUNT(*) FROM document_types WHERE is_active=1")->fetchColumn();

head('Admin Home');
home_hero('System Administration', 'Welcome, ' . $_SESSION['first_name'],
          'Manage accounts, document types, and system settings.');
?>
<div class="cards">
    <div class="card"><div class="icon">U</div><h3>User Accounts</h3><p><?= $users ?> total</p></div>
    <div class="card"><div class="icon">D</div><h3>Document Types</h3><p><?= $types ?> active</p><a href="document_types.php">Manage &rarr;</a></div>
    <div class="card"><div class="icon">L</div><h3>Audit Log</h3><p>All system activity</p><a href="audit_log.php">View &rarr;</a></div>
</div>

<div class="panel">
    <h2>About the Administrator homepage</h2>
    <p>This is the control page of the System Administrator, the person who maintains e-Barangay. It gives a quick count of registered user accounts and active document types, and links to the tools used to keep the system accurate and accountable.</p>
    <ul>
        <li><strong>Document Types &amp; Fees</strong> &ndash; add the documents residents may request (such as Barangay Clearance, Certificate of Residency, and Certificate of Indigency), set each fee, and list the supporting files required.</li>
        <li><strong>Audit Log</strong> &ndash; view the most recent system activity, showing which user did what and when. Only the Administrator can open this page.</li>
    </ul>
    <div class="notice">Access is role-based: each user sees only the pages allowed for their role, which helps protect residents' personal information under the Data Privacy Act of 2012.</div>
</div>
<?php foot();

<?php
require '../config/auth.php';
require_role('clerk');
require '../config/db.php';
require '../config/layout.php';

$pending = $pdo->query("SELECT COUNT(*) FROM requests WHERE status='Pending'")->fetchColumn();
$unverified = $pdo->query("SELECT COUNT(*) FROM users WHERE role='resident' AND is_verified=0")->fetchColumn();

head('Clerk Home');
home_hero('Barangay Clerk Desk', 'Welcome, ' . $_SESSION['first_name'],
          'Review incoming requests and manage resident records.');
?>
<div class="cards">
    <div class="card"><div class="icon">N</div><h3>New Requests</h3><p><?= $pending ?> waiting</p><a href="requests.php">Review &rarr;</a></div>
    <div class="card"><div class="icon">V</div><h3>Unverified Residents</h3><p><?= $unverified ?> account(s)</p></div>
</div>

<div class="panel">
    <h2>About the Clerk homepage</h2>
    <p>This is the working desk of the Barangay Clerk, the staff member who handles day-to-day transactions. It shows how many new document requests are waiting for review and how many resident accounts are still unverified.</p>
    <ul>
        <li><strong>Review Requests</strong> &ndash; open each Pending request, check the resident, document type, and purpose, then either <em>forward it to the Barangay Captain</em> for approval or <em>return it to the resident</em> with a remark when something is missing.</li>
        <li><strong>Unverified Residents</strong> &ndash; shows the number of newly registered accounts that have not yet been verified, since residents can only request documents after verification.</li>
    </ul>
    <div class="flow">
        <span class="step">Pending</span><span class="arrow">&rarr;</span>
        <span class="step">For Approval</span><span class="arrow">or</span>
        <span class="step">Returned</span>
    </div>
    <div class="notice">Every status change you make is recorded with the date, time, and your user account.</div>
</div>
<?php foot();

<?php
require '../config/auth.php';
require_role('captain');
require '../config/db.php';
require '../config/layout.php';

$for_approval = $pdo->query("SELECT COUNT(*) FROM requests WHERE status='For Approval'")->fetchColumn();

head('Captain Home');
home_hero('Office of the Punong Barangay', 'Welcome, ' . $_SESSION['first_name'],
          'Review and decide on requests forwarded by the Clerk.');
?>
<div class="cards">
    <div class="card"><div class="icon">!</div><h3>For Approval</h3><p><?= $for_approval ?> request(s)</p><a href="approvals.php">Review &rarr;</a></div>
</div>

<div class="panel">
    <h2>About the Captain homepage</h2>
    <p>This is the page of the Punong Barangay, who approves and signs barangay documents. It shows how many requests the Clerk has already checked and forwarded, so you can see at a glance what is waiting for your decision.</p>
    <ul>
        <li><strong>Approval Queue</strong> &ndash; lists every request marked <em>For Approval</em> with its reference number, resident, and document type.</li>
        <li><strong>Approve</strong> a request to move it forward for issuance, or <strong>Reject</strong> it by giving a reason that is saved with the request.</li>
    </ul>
    <div class="flow">
        <span class="step">For Approval</span><span class="arrow">&rarr;</span>
        <span class="step">Approved</span><span class="arrow">or</span>
        <span class="step">Rejected</span>
    </div>
    <div class="notice">Only the Barangay Captain can approve or reject a request. Each decision is logged with the date, time, and your user account.</div>
</div>
<?php foot();

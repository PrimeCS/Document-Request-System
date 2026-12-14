<?php
require '../config/auth.php';
require_role('resident');
require '../config/db.php';
require '../config/layout.php';

$stmt = $pdo->prepare("SELECT status, COUNT(*) c FROM requests WHERE resident_id=? GROUP BY status");
$stmt->execute([$_SESSION['user_id']]);
$counts = array_column($stmt->fetchAll(), 'c', 'status');

head('Resident Home');
home_hero('Resident Portal', 'Welcome, ' . $_SESSION['first_name'],
          'Request barangay documents online and track their status here, without lining up at the barangay hall.');
?>
<div class="cards">
    <div class="card"><div class="icon">P</div><h3>Pending</h3><p><?= $counts['Pending'] ?? 0 ?> request(s)</p><a href="requests.php">View &rarr;</a></div>
    <div class="card"><div class="icon">A</div><h3>Approved</h3><p><?= $counts['Approved'] ?? 0 ?> request(s)</p><a href="requests.php">View &rarr;</a></div>
    <div class="card"><div class="icon">R</div><h3>Ready for Release</h3><p><?= $counts['Ready for Release'] ?? 0 ?> request(s)</p><a href="requests.php">View &rarr;</a></div>
    <div class="card"><div class="icon">+</div><h3>New Request</h3><p>Apply for a document.</p><a href="request.php">Request now &rarr;</a></div>
</div>

<div class="panel">
    <h2>About the Resident homepage</h2>
    <p>This is the starting page for residents. It summarizes how many of your requests are Pending, Approved, or Ready for Release, and gives you quick access to the things residents do most: applying for a document and checking on a request.</p>
    <ul>
        <li><strong>Request a Document</strong> &ndash; choose a Barangay Clearance, Certificate of Residency, or Certificate of Indigency, state your purpose, and attach a supporting file (PDF, JPG, or PNG, up to 5 MB).</li>
        <li><strong>My Requests</strong> &ndash; see the reference number and current status of each request you have filed.</li>
        <li><strong>My Profile</strong> &ndash; click the cog icon beside your name to update your email, mobile number, address, and purok, or change your password.</li>
    </ul>
    <div class="flow">
        <span class="step">Pending</span><span class="arrow">&rarr;</span>
        <span class="step">For Approval</span><span class="arrow">&rarr;</span>
        <span class="step">Approved</span><span class="arrow">&rarr;</span>
        <span class="step">Ready for Release</span><span class="arrow">&rarr;</span>
        <span class="step">Released</span>
    </div>
    <div class="notice">Only accounts verified by the Barangay Clerk may submit requests. You only ever see your own requests.</div>
</div>
<?php foot();

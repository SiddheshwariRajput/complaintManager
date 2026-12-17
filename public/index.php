
<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Complaint Management System</title>
    <link rel="stylesheet" href="/online-complaint-management/public/assets.css?v=2">
    
</head>
<body>

<header class="topbar">
    <a class="brand" href="#">Complaint Portal</a>

    <nav>
        <?php if ($user): ?>
            <span>Welcome, <?= htmlspecialchars($user['name']) ?></span>
            <button id="logout" class="ghost">Logout</button>
        <?php else: ?>
            <button id="openLogin" class="ghost">Login</button>
            <button id="openRegister" class="primary">Register</button>
        <?php endif; ?>
    </nav>
</header>

<main>
<section class="hero">
    <div>
        <h1>Online Complaint Management System</h1>
        <p>Submit complaints and track their progress online.</p>

        <?php if (!$user): ?>
            <button id="heroRegister" class="primary">
                Get Started
            </button>
        <?php else: ?>
            <a href="#portal" class="primary buttonlink">
                Open Dashboard
            </a>
        <?php endif; ?>
    </div>

    <div class="hero-card">
        <h2>How it works</h2>
        <p>1. Register your account</p>
        <p>2. Submit your complaint</p>
        <p>3. Track complaint status</p>
        <p>4. Receive resolution updates</p>
    </div>
</section>

<?php if ($user): ?>
<section id="portal" class="portal">
    <div class="section-title">
        <h2>Complaint Dashboard</h2>
        <button id="newComplaint" class="primary">
            + New Complaint
        </button>
    </div>

    <div class="stats">
        <article>
            <small>Total Complaints</small>
            <strong id="total">0</strong>
        </article>
        <article>
            <small>In Progress</small>
            <strong id="inprogress">0</strong>
        </article>
        <article>
            <small>Resolved</small>
            <strong id="resolved">0</strong>
        </article>
    </div>

    <div class="panel">
        <h3>My Complaints</h3>

        <select id="statusFilter">
            <option value="">All Statuses</option>
            <option>Submitted</option>
            <option>In Review</option>
            <option>In Progress</option>
            <option>Resolved</option>
            <option>Rejected</option>
        </select>

        <div id="complaints">Loading...</div>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
    <div class="panel admin">
        <h2>Admin Panel</h2>
        <p>Manage and update submitted complaints.</p>
        <div id="adminComplaints">Loading admin queue...</div>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="how">
    <h2>Our Services</h2>
    <div class="steps">
        <article>
            <h3>Submit Complaint</h3>
            <p>Register and submit your issue.</p>
        </article>
        <article>
            <h3>Track Status</h3>
            <p>Check the current complaint status.</p>
        </article>
        <article>
            <h3>Get Resolution</h3>
            <p>Administrators review and resolve complaints.</p>
        </article>
    </div>
</section>
</main>

<footer>
    Online Complaint Management System
    &copy; <?= date('Y') ?>
</footer>

<div id="modal" class="modal hidden">
    <div class="modal-card">
        <button id="closeModal" class="close">×</button>
        <div id="modalContent"></div>
    </div>
</div>

<div id="toast" class="toast"></div>

<script>
window.APP_USER = <?= json_encode(
    $user,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;
</script>

<script src="app.js"></script>
</body>
</html>

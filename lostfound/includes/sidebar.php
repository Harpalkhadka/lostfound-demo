<div class="sidebar">

<h2>Lost & Found</h2>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="profile.php">👤 My Profile</a>

<a href="report_lost.php">📌 Report Lost Item</a>

<a href="report_found.php">📦 Report Found Item</a>

<a href="browse.php">🔍 Browse Items</a>

<a href="my_reports.php">📝 My Reports</a>

<a href="my_claims.php">📨 My Claims</a>

<?php if($_SESSION['role']=="admin"){ ?>

<a href="admin/add_admin.php">👨‍🏫 Add Teacher</a>

<a href="admin/manage_users.php">👥 Manage Users</a>

<a href="admin/manage_items.php">📦 Manage Items</a>

<a href="admin/manage_claims.php">📨 Manage Claims</a>

<a href="admin/reports.php">📊 Reports</a>

<?php } ?>

<a href="logout.php">🚪 Logout</a>

</div>
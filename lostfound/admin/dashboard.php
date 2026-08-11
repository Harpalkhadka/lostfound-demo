<?php

include("auth.php");
include("../config/db.php");

/* Counts */

$users = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users"));

$items = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM items"));

$claims = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM claims"));

$lost = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM items WHERE item_type='lost'"));

$found = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM items WHERE item_type='found'"));

$recovered = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM items WHERE status='recovered'"));

?>

<!DOCTYPE html>

<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="reports.php">📊 Reports</a>
<a href="manage_users.php">👥 Manage Users</a>

<a href="manage_items.php">📦 Manage Items</a>

<a href="manage_claims.php">📨 Manage Claims</a>

<a href="../logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="topbar">

<h2>Welcome, <?php echo $_SESSION['fullname']; ?></h2>

</div>

<div class="cards">

<div class="card">
<h2>Total Users</h2>
<p><?php echo $users; ?></p>
</div>

<div class="card">
<h2>Total Items</h2>
<p><?php echo $items; ?></p>
</div>

<div class="card">
<h2>Total Claims</h2>
<p><?php echo $claims; ?></p>
</div>

<div class="card">
<h2>Lost Items</h2>
<p><?php echo $lost; ?></p>
</div>

<div class="card">
<h2>Found Items</h2>
<p><?php echo $found; ?></p>
</div>

<div class="card">
<h2>Recovered</h2>
<p><?php echo $recovered; ?></p>
</div>

</div>

<?php include("../includes/footer.php"); ?>
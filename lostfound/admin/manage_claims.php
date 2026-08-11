<?php
include("auth.php");
include("../config/db.php");

if($_SESSION['role']!="admin"){
    header("Location:../dashboard.php");
    exit();
}

/* Approve Claim */

if(isset($_GET['approve'])){

    $claim_id=(int)$_GET['approve'];

    $claim=mysqli_fetch_assoc(mysqli_query($conn,

    "SELECT * FROM claims
    WHERE id='$claim_id'"));

    mysqli_query($conn,

    "UPDATE claims
    SET claim_status='approved'
    WHERE id='$claim_id'");

    mysqli_query($conn,

    "UPDATE items
    SET status='recovered'
    WHERE id='".$claim['item_id']."'");

    header("Location:manage_claims.php");
    exit();
}

/* Reject Claim */

if(isset($_GET['reject'])){

    $claim_id=(int)$_GET['reject'];

    mysqli_query($conn,

    "UPDATE claims
    SET claim_status='rejected'
    WHERE id='$claim_id'");

    header("Location:manage_claims.php");
    exit();
}

/* Load Claims */

$result=mysqli_query($conn,

"SELECT
claims.*,
items.item_name,
users.fullname

FROM claims

JOIN items
ON claims.item_id=items.id

JOIN users
ON claims.user_id=users.id

ORDER BY claims.created_at DESC");
?>

<!DOCTYPE html>

<html>

<head>

<title>Manage Claims</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="manage_users.php">👥 Manage Users</a>

<a href="manage_items.php">📦 Manage Items</a>

<a href="manage_claims.php">📨 Manage Claims</a>

<a href="../logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="topbar">

<h2>Manage Claims</h2>

</div>

<table>

<tr>

<th>ID</th>

<th>Item</th>

<th>Claimed By</th>

<th>Message</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['item_name']); ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo htmlspecialchars($row['message']); ?></td>

<td><?php echo ucfirst($row['claim_status']); ?></td>

<td>

<?php
if($row['claim_status']=="pending"){
?>

<a class="btn"

href="?approve=<?php echo $row['id']; ?>">

Approve

</a>

<a class="btn"

href="?reject=<?php echo $row['id']; ?>">

Reject

</a>

<?php
}else{

echo "-";

}
?>

</td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>
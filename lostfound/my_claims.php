<?php
include("includes/auth.php");
include("config/db.php");

$user=$_SESSION['user_id'];

$sql="SELECT claims.*,items.item_name

FROM claims

JOIN items
ON claims.item_id=items.id

WHERE claims.user_id='$user'

ORDER BY claims.created_at DESC";

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>My Claims</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="main">

<?php include("includes/header.php"); ?>

<h2>My Claims</h2>

<table>

<tr>

<th>Item</th>

<th>Message</th>

<th>Status</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo htmlspecialchars($row['item_name']); ?></td>

<td><?php echo htmlspecialchars($row['message']); ?></td>

<td><?php echo ucfirst($row['claim_status']); ?></td>

</tr>

<?php } ?>

</table>

<?php include("includes/footer.php"); ?>
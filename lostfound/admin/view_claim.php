<?php

include("auth.php");
include("../config/db.php");

$id=(int)$_GET['id'];

$sql="SELECT

claims.*,
items.item_name,
users.fullname

FROM claims

JOIN items
ON claims.item_id=items.id

JOIN users
ON claims.user_id=users.id

WHERE claims.id='$id'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Claim Details</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="dashboard.php">Dashboard</a>
<a href="manage_items.php">Manage Items</a>
<a href="manage_claims.php">Manage Claims</a>

</div>

<div class="main">

<h2>Claim Details</h2>

<div class="item-form">

<p><b>Student:</b> <?php echo htmlspecialchars($row['fullname']); ?></p>

<p><b>Item:</b> <?php echo htmlspecialchars($row['item_name']); ?></p>

<p><b>Phone:</b> <?php echo htmlspecialchars($row['phone']); ?></p>

<p><b>Lost Location:</b> <?php echo htmlspecialchars($row['lost_location']); ?></p>

<p><b>Lost Date:</b> <?php echo htmlspecialchars($row['lost_date']); ?></p>

<p><b>Item Color:</b> <?php echo htmlspecialchars($row['item_color']); ?></p>

<p><b>Brand:</b> <?php echo htmlspecialchars($row['brand']); ?></p>

<p><b>Unique Marks:</b></p>

<p><?php echo nl2br(htmlspecialchars($row['unique_marks'])); ?></p>

<p><b>Items Inside:</b></p>

<p><?php echo nl2br(htmlspecialchars($row['items_inside'])); ?></p>

<p><b>Additional Details:</b></p>

<p><?php echo nl2br(htmlspecialchars($row['additional_details'])); ?></p>

<?php

if($row['proof_image']!="")
{

?>

<p><b>Proof Image</b></p>

<img src="../assets/uploads/<?php echo htmlspecialchars($row['image']); ?>">

<?php

}

?>

<br><br>

<a class="btn"
href="approve_claim.php?id=<?php echo $row['id']; ?>">
Approve
</a>

<a class="btn"
href="reject_claim.php?id=<?php echo $row['id']; ?>">
Reject
</a>

</div>

<?php include("../includes/footer.php"); ?>
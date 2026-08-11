<?php
include("includes/auth.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="main">

<?php include("includes/header.php"); ?>

<h1>Student Dashboard</h1>

<div class="cards">

<div class="card">

<h2>Lost Items</h2>

<p>0</p>

</div>

<div class="card">

<h2>Found Items</h2>

<p>0</p>

</div>

<div class="card">

<h2>Claims</h2>

<p>0</p>

</div>

</div>

<?php include("includes/footer.php"); ?>
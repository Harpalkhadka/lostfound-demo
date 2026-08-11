<?php
include("includes/auth.php");
include("config/db.php");

$id = $_SESSION['user_id'];
$message = "";

// Get current user data
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if another user already uses this email
    $check = mysqli_query($conn,
    "SELECT * FROM users
     WHERE email='$email'
     AND id!='$id'");

    if(mysqli_num_rows($check) > 0){

        $message = "Email already exists!";

    }else{

        mysqli_query($conn,

        "UPDATE users

        SET fullname='$fullname',

        email='$email'

        WHERE id='$id'");

        $message = "Profile updated successfully!";

        // Reload updated data
        $result = mysqli_query($conn,
        "SELECT * FROM users WHERE id='$id'");
        $user = mysqli_fetch_assoc($result);

        $_SESSION['fullname'] = $user['fullname'];
    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Profile</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="main">

<?php include("includes/header.php"); ?>

<h2>Edit Profile</h2>

<?php
if($message!=""){
?>
<p class="msg success">
<?php echo $message; ?>
</p>
<?php
}
?>

<div class="profile-card">

<form method="POST">

<label>Full Name</label>

<input
type="text"
name="fullname"
value="<?php echo htmlspecialchars($user['fullname']); ?>"
required>

<label>Student ID</label>

<input
type="text"
value="<?php echo htmlspecialchars($user['student_id']); ?>"
disabled>

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user['email']); ?>"
required>

<label>Role</label>

<input
type="text"
value="<?php echo ucfirst($user['role']); ?>"
disabled>

<button
type="submit"
name="update">

Update Profile

</button>

</form>

</div>

<?php include("includes/footer.php"); ?>
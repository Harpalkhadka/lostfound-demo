<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find user by email only
    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query) == 1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // Redirect according to role
            if($user['role'] == "admin"){

                header("Location: admin/dashboard.php");

            }else{

                header("Location: dashboard.php");

            }

            exit();

        }else{

            $message = "Incorrect Password.";

        }

    }else{

        $message = "User not found.";

    }

}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="auth-page">

<div class="auth-box">

    <h2>Login</h2>

    <?php if($message != ""){ ?>

        <p class="msg"><?php echo $message; ?></p>

    <?php } ?>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Gmail Address"
            required>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required>

        <button
            type="submit"
            name="login">

            Login

        </button>

    </form>

    <p>

        Don't have an account?

        <a href="register.php">

            Register

        </a>

    </p>

</div>

<?php include("includes/footer.php"); ?>
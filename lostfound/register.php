<?php
include("config/db.php");

$message = "";
$class = "msg";

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname']);
    $student_id = trim($_POST['student_id']);
    $email = trim($_POST['email']);
    
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Gmail validation
    if(!preg_match('/^[A-Za-z0-9._%+-]+@gmail\.com$/i', $email)){

        $message = "Please use a valid Gmail address.";

    }else{

        // Check if email already exists
        $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");

        if(mysqli_num_rows($check)>0){

            $message = "Email already exists.";

        }else{

            // Insert new user
          $sql = "INSERT INTO users(fullname,student_id,email,password,role)
VALUES('$fullname','$student_id','$email','$password','student')";
            if(mysqli_query($conn,$sql)){

                $message = "Registration Successful!";
                $class = "msg success";

            }else{

                $message = "Registration Failed!";

            }

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="auth-page">

<div class="auth-box">

<h2>Create Account</h2>

<p class="<?php echo $class; ?>">
<?php echo $message; ?>
</p>

<form method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="text"
name="student_id"
placeholder="Student ID"
required>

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
name="register">

Register

</button>

</form>

<p>
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

<?php include("includes/footer.php"); ?>

</body>
</html>
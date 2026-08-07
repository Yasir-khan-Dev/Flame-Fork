<?php
session_start();
include("includes/config.php");

$message = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query)==1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();

        }else{

            $message="<div class='alert alert-danger'>Invalid Password!</div>";

        }

    }else{

        $message="<div class='alert alert-danger'>Email Not Found!</div>";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Login | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-5">

<div class="card shadow p-4 mt-5">

<h2 class="text-center mb-4">
Login
</h2>

<?php echo $message; ?>

<form method="POST">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input
type="password"
name="password"
class="form-control mb-4"
placeholder="Password"
required>

<button
type="submit"
name="login"
class="btn btn-warning w-100">

Login

</button>

</form>

<br>

<p class="text-center">
Don't have an account?
<a href="register.php">
Register
</a>
</p>

</div>

</div>

</div>

</div>

</body>

</html>
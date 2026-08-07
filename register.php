<?php
include("includes/config.php");

$message = "";

if(isset($_POST['register'])){

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $message = "<div class='alert alert-danger'>Email already exists!</div>";
    }else{

        $sql = "INSERT INTO users(full_name,email,phone,password)
                VALUES('$fullname','$email','$phone','$password')";

        if(mysqli_query($conn,$sql)){
            $message = "<div class='alert alert-success'>
            Registration Successful!
            </div>";
        }else{
            $message = "<div class='alert alert-danger'>
            Registration Failed!
            </div>";
        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Register | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-5">

<div class="card shadow p-4 mt-5">

<h2 class="text-center mb-4">
Create Account
</h2>

<?php echo $message; ?>

<form method="POST">

<input
type="text"
name="fullname"
class="form-control mb-3"
placeholder="Full Name"
required>

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input
type="text"
name="phone"
class="form-control mb-3"
placeholder="Phone Number"
required>

<input
type="password"
name="password"
class="form-control mb-4"
placeholder="Password"
required>

<button
type="submit"
name="register"
class="btn btn-warning w-100">

Register

</button>

</form>

<br>

<p class="text-center">
Already have an account?
<a href="login.php">
Login
</a>
</p>

</div>

</div>

</div>

</div>

</body>

</html>
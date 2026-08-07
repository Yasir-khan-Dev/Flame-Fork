<?php
session_start();
include("../includes/config.php");

$message = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='admin'");

    if(mysqli_num_rows($query) == 1){

        $admin = mysqli_fetch_assoc($query);

        if(password_verify($password, $admin['password'])){

            $_SESSION['admin'] = $admin['full_name'];
            $_SESSION['admin_id'] = $admin['id'];

           header("Location: dashboard.php");
         exit();

        } else {

            $message = "<div class='alert alert-danger'>Invalid Password!</div>";

        }

    } else {

        $message = "<div class='alert alert-danger'>Admin Account Not Found!</div>";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<h2 class="text-center mb-4">🔥 Admin Login</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-warning w-100">
Login
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>
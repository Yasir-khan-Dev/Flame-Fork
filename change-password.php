<?php
session_start();
include("includes/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['change_password'])){

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $user = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT * FROM users
    WHERE id='$user_id'
    "));

    if(password_verify($current_password,$user['password'])){

        if($new_password == $confirm_password){

            $newHash = password_hash($new_password,PASSWORD_DEFAULT);

            $update = mysqli_query($conn,"
            UPDATE users
            SET password='$newHash'
            WHERE id='$user_id'
            ");

            if($update){

                $message = "<div class='alert alert-success'>
                Password Changed Successfully!
                </div>";

            }else{

                $message = "<div class='alert alert-danger'>".
                mysqli_error($conn).
                "</div>";

            }

        }else{

            $message = "<div class='alert alert-danger'>
            New Password and Confirm Password do not match.
            </div>";

        }

    }else{

        $message = "<div class='alert alert-danger'>
        Current Password is incorrect.
        </div>";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="dashboard.php" class="navbar-brand text-warning">
🔥 Flame & Fork
</a>

<div>

<a href="profile.php" class="btn btn-warning me-2">
👤 Profile
</a>

<a href="menu.php" class="btn btn-success">
🍔 Menu
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4">
🔑 Change Password
</h2>

<?php echo $message; ?>

<div class="card shadow p-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Current Password
</label>

<input
type="password"
name="current_password"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
New Password
</label>

<input
type="password"
name="new_password"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Confirm Password
</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<div class="d-grid">

<button
type="submit"
name="change_password"
class="btn btn-primary">

🔒 Change Password

</button>

</div>

</form>

</div>

</div>

</body>

</html>
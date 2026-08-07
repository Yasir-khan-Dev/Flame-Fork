<?php
session_start();
include("includes/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$message = "";

if(isset($_POST['update_profile'])){

    $full_name = mysqli_real_escape_string($conn,$_POST['full_name']);

    $update = mysqli_query($conn,"
    UPDATE users
    SET full_name='$full_name'
    WHERE id='$user_id'
    ");

    if($update){

        $message = "<div class='alert alert-success'>
        Profile Updated Successfully!
        </div>";

    }else{

        $message = "<div class='alert alert-danger'>".
        mysqli_error($conn).
        "</div>";

    }

}

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users
WHERE id='$user_id'
"));
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="dashboard.php" class="navbar-brand text-warning">
🔥 Flame & Fork
</a>

<div>

<a href="menu.php" class="btn btn-warning me-2">
🍔 Menu
</a>

<a href="my-orders.php" class="btn btn-success">
📦 My Orders
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4">
👤 My Profile
</h2>

<?php echo $message; ?>

<div class="card shadow p-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Full Name
</label>

<input
type="text"
name="full_name"
class="form-control"
value="<?php echo $user['full_name']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
class="form-control"
value="<?php echo $user['email']; ?>"
readonly>

</div>

<div class="d-grid">

<button
type="submit"
name="update_profile"
class="btn btn-warning">

💾 Update Profile

</button>

</div>

</form>

</div>

</div>

</body>

</html>
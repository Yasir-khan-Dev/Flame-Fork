<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-5 shadow">

<h2>Welcome,
<?php echo $_SESSION['user_name']; ?>
👋</h2>

<p>You have successfully logged in to <b>Flame & Fork</b>.</p>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

</body>
</html>
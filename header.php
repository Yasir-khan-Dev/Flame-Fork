<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Flame & Fork Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{
    background:#f8f9fa;
}


/* Sidebar */

.sidebar{

    width:250px;
    height:100vh;
    position:fixed;
    background:#111;
    top:0;
    left:0;
    padding-top:20px;

}


.sidebar h3{

    color:#ff9800;
    text-align:center;
    margin-bottom:30px;

}


.sidebar a{

    display:block;
    color:white;
    padding:12px 25px;
    text-decoration:none;
    font-size:16px;

}


.sidebar a:hover{

    background:#ff9800;
    color:#111;

}


/* Main Content */

.main-content{

    margin-left:250px;
    padding:30px;

}


</style>


</head>


<body>


<div class="sidebar">


<h3>
🔥 Flame & Fork
</h3>


<a href="dashboard.php">
🏠 Dashboard
</a>


<a href="add-food.php">
🍔 Add Food
</a>


<a href="manage-food.php">
📋 Manage Foods
</a>


<a href="categories.php">
📂 Categories
</a>


<a href="orders.php">
📦 Orders
</a>


<a href="customers.php">
👥 Customers
</a>


<a href="logout.php">
🚪 Logout
</a>


</div>



<div class="main-content">
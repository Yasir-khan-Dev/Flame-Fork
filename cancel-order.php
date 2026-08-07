<?php
session_start();
include("includes/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: my-orders.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT * FROM orders
WHERE id='$order_id'
AND user_id='$user_id'
");

if(mysqli_num_rows($result)==1){

    $order = mysqli_fetch_assoc($result);

    if($order['order_status']=="Pending"){

        mysqli_query($conn,"
        UPDATE orders
        SET order_status='Cancelled'
        WHERE id='$order_id'
        ");

    }

}

header("Location: my-orders.php");
exit();
?>
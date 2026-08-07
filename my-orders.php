<?php
session_start();
include("includes/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT * FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="dashboard.php" class="navbar-brand text-warning">
🔥 Flame & Fork
</a>

<a href="menu.php" class="btn btn-warning">
🍔 Menu
</a>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4">📦 My Orders</h2>

<div class="card shadow p-4">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>Total</th>
<th>Address</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>$<?php echo number_format($row['total'],2); ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td>

<?php

$status = $row['order_status'];

if($status=="Pending"){
    echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($status=="Preparing"){
    echo "<span class='badge bg-info'>Preparing</span>";
}
elseif($status=="On the Way"){
    echo "<span class='badge bg-primary'>On the Way</span>";
}
elseif($status=="Delivered"){
    echo "<span class='badge bg-success'>Delivered</span>";
}
else{
    echo "<span class='badge bg-danger'>Cancelled</span>";
}

?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="order-details.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-primary">

View

</a>

<?php if($row['order_status']=="Pending"){ ?>

<a href="cancel-order.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure you want to cancel this order?')">

Cancel

</a>

<?php } ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="7" class="text-center">

No Orders Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</body>

</html>
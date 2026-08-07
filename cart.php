<?php
session_start();
include("includes/config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Cart | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="menu.php" class="navbar-brand text-warning fw-bold">
🔥 Flame & Fork
</a>

<a href="menu.php" class="btn btn-warning">
← Continue Shopping
</a>

</div>

</nav>


<div class="container mt-5">

<h2 class="mb-4">🛒 Shopping Cart</h2>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>Image</th>
<th>Food</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>

</tr>

</thead>

<tbody>

<?php

$grandTotal = 0;

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

foreach($_SESSION['cart'] as $id => $qty){

$result = mysqli_query($conn,"SELECT * FROM foods WHERE id='$id'");

$food = mysqli_fetch_assoc($result);

$total = $food['price'] * $qty;

$grandTotal += $total;

?>

<tr>

<td>

<img src="images/foods/<?php echo $food['image']; ?>"
width="80"
height="60"
style="object-fit:cover;">

</td>

<td>
<?php echo $food['food_name']; ?>
</td>

<td>
$<?php echo $food['price']; ?>
</td>

<td>
<?php echo $qty; ?>
</td>

<td>
$<?php echo number_format($total,2); ?>
</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">
Your cart is empty.
</td>

</tr>

<?php

}

?>

</tbody>

</table>

<h3 class="text-end">
Grand Total :
$<?php echo number_format($grandTotal,2); ?>
</h3>

<div class="text-end">

<a href="checkout.php" class="btn btn-success">
Proceed to Checkout
</a>

</div>

</div>

</body>

</html>
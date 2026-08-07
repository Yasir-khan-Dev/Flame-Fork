<?php
include("header.php");
include("../includes/config.php");

if(!isset($_GET['id'])){
    header("Location: manage-orders.php");
    exit();
}

$order_id = $_GET['id'];

// Order Information
$order = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT orders.*, users.full_name
FROM orders
JOIN users ON orders.user_id = users.id
WHERE orders.id='$order_id'
"));

if(!$order){
    echo "<div class='alert alert-danger'>Order Not Found!</div>";
    include("footer.php");
    exit();
}

// Order Items
$items = mysqli_query($conn,"
SELECT order_items.*, foods.food_name, foods.image
FROM order_items
JOIN foods ON order_items.food_id = foods.id
WHERE order_items.order_id='$order_id'
");
?>

<h2 class="mb-4">📦 Order Details</h2>

<div class="card shadow p-4 mb-4">

<h5>Order ID: #<?php echo $order['id']; ?></h5>
<p><strong>Customer:</strong> <?php echo $order['full_name']; ?></p>
<p><strong>Address:</strong> <?php echo $order['address']; ?></p>
<p><strong>Payment:</strong> <?php echo $order['payment_method']; ?></p>
<p><strong>Status:</strong> <?php echo $order['order_status']; ?></p>
<p><strong>Total:</strong> $<?php echo number_format($order['total'],2); ?></p>
<p><strong>Date:</strong> <?php echo $order['created_at']; ?></p>

</div>

<div class="card shadow p-4">

<table class="table table-bordered">

<thead class="table-dark">
<tr>
<th>Image</th>
<th>Food</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($items)){ ?>

<tr>

<td>
<img src="../images/foods/<?php echo $row['image']; ?>"
width="80"
height="60"
style="object-fit:cover;">
</td>

<td><?php echo $row['food_name']; ?></td>

<td>$<?php echo number_format($row['price'],2); ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>
$<?php echo number_format($row['price'] * $row['quantity'],2); ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="manage-orders.php" class="btn btn-secondary">
← Back
</a>

</div>

<?php include("footer.php"); ?>
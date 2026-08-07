<?php
include("header.php");
include("../includes/config.php");

// Total Foods
$foods = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM foods
"));

// Total Categories
$categories = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM categories
"));

// Total Orders
$orders = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM orders
"));

// Total Customers
$customers = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM users
WHERE role='customer'
"));

// Total Revenue
$revenue = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total) AS total_revenue
FROM orders
WHERE order_status='Delivered'
"));

$totalRevenue = $revenue['total_revenue'];

if($totalRevenue == NULL){
    $totalRevenue = 0;
}
?>

<h2 class="mb-4">
Welcome, <?php echo $_SESSION['admin']; ?> 👋
</h2>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card text-white bg-primary shadow">

<div class="card-body text-center">

<h5>Total Foods</h5>

<h2>
<?php echo $foods['total']; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card text-white bg-success shadow">

<div class="card-body text-center">

<h5>Total Categories</h5>

<h2>
<?php echo $categories['total']; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card text-white bg-warning shadow">

<div class="card-body text-center">

<h5>Total Orders</h5>

<h2>
<?php echo $orders['total']; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card text-white bg-info shadow">

<div class="card-body text-center">

<h5>Total Customers</h5>

<h2>
<?php echo $customers['total']; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card text-white bg-danger shadow">

<div class="card-body text-center">

<h5>Total Revenue</h5>

<h2>
$<?php echo number_format($totalRevenue,2); ?>
</h2>

</div>

</div>

</div>

</div>

<?php
include("footer.php");
?>
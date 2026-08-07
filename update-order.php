<?php
include("header.php");
include("../includes/config.php");

if(!isset($_GET['id'])){
    header("Location: manage-orders.php");
    exit();
}

$order_id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM orders WHERE id='$order_id'");
$order = mysqli_fetch_assoc($result);

if(!$order){
    echo "<div class='alert alert-danger'>Order Not Found!</div>";
    include("footer.php");
    exit();
}

$message = "";

if(isset($_POST['update_status'])){

    $status = mysqli_real_escape_string($conn,$_POST['order_status']);

    $update = mysqli_query($conn,"
    UPDATE orders
    SET order_status='$status'
    WHERE id='$order_id'
    ");

    if($update){

        $message = "<div class='alert alert-success'>
        ✅ Order Status Updated Successfully!
        </div>";

        $result = mysqli_query($conn,"SELECT * FROM orders WHERE id='$order_id'");
        $order = mysqli_fetch_assoc($result);

    }else{

        $message = "<div class='alert alert-danger'>"
        . mysqli_error($conn) .
        "</div>";

    }
}
?>

<h2 class="mb-4">🔄 Update Order Status</h2>

<?php echo $message; ?>

<div class="card shadow p-4">

<p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>

<p><strong>Current Status:</strong> <?php echo $order['order_status']; ?></p>

<form method="POST">

<div class="mb-3">

<label class="form-label">Order Status</label>

<select name="order_status" class="form-select">

<option value="Pending" <?php if($order['order_status']=="Pending") echo "selected"; ?>>Pending</option>

<option value="Preparing" <?php if($order['order_status']=="Preparing") echo "selected"; ?>>Preparing</option>

<option value="On the Way" <?php if($order['order_status']=="On the Way") echo "selected"; ?>>On the Way</option>

<option value="Delivered" <?php if($order['order_status']=="Delivered") echo "selected"; ?>>Delivered</option>

<option value="Cancelled" <?php if($order['order_status']=="Cancelled") echo "selected"; ?>>Cancelled</option>

</select>

</div>

<button type="submit" name="update_status" class="btn btn-success">
Update Status
</button>

<a href="manage-orders.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

<?php include("footer.php"); ?>
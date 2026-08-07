<?php
include("header.php");
include("../includes/config.php");

// Update Order Status
if(isset($_POST['update'])){

    $id = $_POST['order_id'];
    $status = $_POST['status'];

    mysqli_query($conn,"
    UPDATE orders
    SET order_status='$status'
    WHERE id='$id'
    ");

    echo "<script>
    alert('Order Status Updated Successfully');
    window.location='orders.php';
    </script>";
}

?>

<h2 class="mb-4">📦 Orders Management</h2>

<div class="card shadow">

<div class="card-header bg-dark text-white">

All Orders

</div>

<div class="card-body">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>User ID</th>

<th>Total</th>

<th>Address</th>

<th>Payment</th>

<th>Status</th>

<th>Date</th>

<th>Update</th>

</tr>

</thead>

<tbody>

<?php

$query=mysqli_query($conn,"
SELECT *
FROM orders
ORDER BY id DESC
");

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td>

#<?php echo $row['id']; ?>

</td>

<td>

<?php echo $row['user_id']; ?>

</td>

<td>

$<?php echo number_format($row['total'],2); ?>

</td>

<td>

<?php echo $row['address']; ?>

</td>

<td>

<?php echo $row['payment_method']; ?>

</td>

<td>

<?php

$status = $row['order_status'];

if($status=="Pending"){

echo "<span class='badge bg-warning'>Pending</span>";

}elseif($status=="Preparing"){

echo "<span class='badge bg-info'>Preparing</span>";

}elseif($status=="On the Way"){

echo "<span class='badge bg-primary'>On the Way</span>";

}else{

echo "<span class='badge bg-success'>Delivered</span>";

}

?>

</td>

<td>

<?php echo $row['created_at']; ?>

</td>

<td>

<form method="POST">

<input
type="hidden"
name="order_id"
value="<?php echo $row['id']; ?>">

<select
name="status"
class="form-select mb-2">

<option <?php if($status=="Pending") echo "selected"; ?>>

Pending

</option>

<option <?php if($status=="Preparing") echo "selected"; ?>>

Preparing

</option>

<option <?php if($status=="On the Way") echo "selected"; ?>>

On the Way

</option>

<option <?php if($status=="Delivered") echo "selected"; ?>>

Delivered

</option>

</select>

<button
name="update"
class="btn btn-success btn-sm w-100">

Update

</button>

</form>

</td>

</tr>

<?php } ?>
</tbody>

</table>

</div>

</div>

<?php
include("footer.php");
?>
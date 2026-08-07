<?php
include("header.php");
include("../includes/config.php");


$query = mysqli_query($conn,"
SELECT orders.*, users.full_name 
FROM orders
JOIN users 
ON orders.user_id = users.id
ORDER BY orders.id DESC
");

?>


<h2 class="mb-4">📦 Manage Orders</h2>


<div class="card shadow p-4">


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>


<tbody>


<?php

while($row = mysqli_fetch_assoc($query)){

?>


<tr>

<td>
#<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['full_name']; ?>
</td>


<td>
$<?php echo $row['total_amount']; ?>
</td>


<td>

<span class="badge bg-warning">
<?php echo $row['status']; ?>
</span>

</td>


<td>
<?php echo $row['created_at']; ?>
</td>


<td>

<a href="view-order.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

View

</a>


<a href="update-order.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">

Update

</a>


</td>


</tr>


<?php

}

?>


</tbody>


</table>


</div>


<?php
include("footer.php");
?>
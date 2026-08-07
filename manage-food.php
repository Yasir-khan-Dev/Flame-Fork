<?php
include("header.php");
include("../includes/config.php");


$query = mysqli_query($conn,"
SELECT foods.*, categories.category_name 
FROM foods
JOIN categories 
ON foods.category_id = categories.id
ORDER BY foods.id DESC
");

?>

<h2 class="mb-4">🍔 Manage Foods</h2>


<div class="card shadow p-4">


<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Food Name</th>
<th>Category</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>


<tbody>


<?php

while($row = mysqli_fetch_assoc($query)){

?>


<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>

<img src="../images/foods/<?php echo $row['image']; ?>"
width="80"
height="60"
style="object-fit:cover;">

</td>


<td>
<?php echo $row['food_name']; ?>
</td>


<td>
<?php echo $row['category_name']; ?>
</td>


<td>
$<?php echo $row['price']; ?>
</td>


<td>

<?php echo $row['status']; ?>

</td>


<td>

<a href="edit-food.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>


<a href="delete-food.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this food?');">

Delete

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
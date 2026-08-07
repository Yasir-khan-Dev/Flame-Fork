<?php
include("header.php");
include("../includes/config.php");


$query = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");

?>


<h2 class="mb-4">📂 Manage Categories</h2>


<div class="card shadow p-4">


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>ID</th>
<th>Category Name</th>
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
<?php echo $row['category_name']; ?>
</td>


<td>


<a href="edit-category.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>


<a href="delete-category.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this category?');">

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
<?php
include("header.php");
include("../includes/config.php");

// Delete Category
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM categories WHERE id='$id'");

    echo "<script>
    alert('Category Deleted Successfully');
    window.location='categories.php';
    </script>";
}

// Add Category
if(isset($_POST['add'])){

    $category_name = mysqli_real_escape_string($conn,$_POST['category_name']);

    mysqli_query($conn,"
    INSERT INTO categories(category_name)
    VALUES('$category_name')
    ");

    echo "<script>
    alert('Category Added Successfully');
    window.location='categories.php';
    </script>";
}
?>

<h2 class="mb-4">📂 Categories Management</h2>

<div class="card shadow p-4 mb-4">

<form method="POST">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="category_name"
class="form-control"
placeholder="Enter Category Name"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="add"
class="btn btn-warning w-100">

Add Category

</button>

</div>

</div>

</form>

</div>

<div class="card shadow">

<div class="card-header bg-dark text-white">

All Categories

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>Category</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$query=mysqli_query($conn,"
SELECT *
FROM categories
ORDER BY id DESC
");

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>

<a
href="?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this category?')">

Delete

</a>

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
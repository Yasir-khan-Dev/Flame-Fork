<?php
include("header.php");
include("../includes/config.php");

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['add_food'])){

    $food_name = mysqli_real_escape_string($conn, $_POST['food_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    $image = "";

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){

        $image = time() . "_" . $_FILES['image']['name'];

        $target = "../images/foods/" . $image;

if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
    echo "<div class='alert alert-success'>Image Uploaded Successfully!</div>";
}else{
    echo "<div class='alert alert-danger'>Image Upload Failed!</div>";
}
    }

    $insert = mysqli_query($conn,"
        INSERT INTO foods
        (category_id, food_name, description, price, image, status)
        VALUES
        ('$category_id','$food_name','$description','$price','$image','$status')
    ");

    if($insert){
        echo "<div class='alert alert-success'>✅ Food Added Successfully!</div>";
    }else{
        echo "<div class='alert alert-danger'>".mysqli_error($conn)."</div>";
    }
}
?>

<h2 class="mb-4">🍔 Add New Food</h2>

<div class="card shadow p-4">

<form action="" method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Food Name</label>
<input type="text" name="food_name" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="4"></textarea>
</div>

<div class="mb-3">
<label class="form-label">Price</label>
<input type="number" step="0.01" name="price" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Category</label>

<select name="category_id" class="form-select" required>

<option value="">Select Category</option>

<?php
while($row = mysqli_fetch_assoc($categories)){
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['category_name']; ?>
</option>

<?php
}
?>

</select>

</div>

<div class="mb-3">
<label class="form-label">Food Image</label>
<input type="file" name="image" class="form-control" accept="image/*">
</div>

<div class="mb-3">
<label class="form-label">Status</label>

<select name="status" class="form-select">

<option value="Available">Available</option>
<option value="Unavailable">Unavailable</option>

</select>

</div>

<button type="submit" name="add_food" class="btn btn-warning">
➕ Add Food
</button>

</form>

</div>

<?php
include("footer.php");
?>
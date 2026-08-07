<?php
include("header.php");
include("../includes/config.php");


if(!isset($_GET['id'])){
    header("Location: manage-food.php");
    exit();
}


$id = $_GET['id'];


// Get Food Data

$result = mysqli_query($conn, "SELECT * FROM foods WHERE id='$id'");

$food = mysqli_fetch_assoc($result);


// Categories

$categories = mysqli_query($conn,"SELECT * FROM categories");


// Update Food

if(isset($_POST['update_food'])){


    $food_name = mysqli_real_escape_string($conn,$_POST['food_name']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];


    $image = $food['image'];


    // Image update

    if(isset($_FILES['image']) && $_FILES['image']['name']!=""){


        $image = time()."_".$_FILES['image']['name'];

        $target="../images/foods/".$image;


        move_uploaded_file($_FILES['image']['tmp_name'],$target);

    }



    $update = mysqli_query($conn,"
    UPDATE foods SET

    category_id='$category_id',
    food_name='$food_name',
    description='$description',
    price='$price',
    image='$image',
    status='$status'

    WHERE id='$id'
    ");



    if($update){

        echo "<div class='alert alert-success'>
        ✅ Food Updated Successfully!
        </div>";

    }

}

?>


<h2 class="mb-4">✏️ Edit Food</h2>


<div class="card shadow p-4">


<form method="POST" enctype="multipart/form-data">


<div class="mb-3">

<label>Food Name</label>

<input type="text"
name="food_name"
class="form-control"
value="<?php echo $food['food_name']; ?>"
required>

</div>



<div class="mb-3">

<label>Description</label>

<textarea name="description"
class="form-control"><?php echo $food['description']; ?></textarea>

</div>



<div class="mb-3">

<label>Price</label>

<input type="number"
step="0.01"
name="price"
class="form-control"
value="<?php echo $food['price']; ?>"
required>

</div>



<div class="mb-3">

<label>Category</label>

<select name="category_id" class="form-select">


<?php

while($cat=mysqli_fetch_assoc($categories)){

?>


<option value="<?php echo $cat['id']; ?>"
<?php
if($cat['id']==$food['category_id']){
echo "selected";
}
?>
>

<?php echo $cat['category_name']; ?>

</option>


<?php } ?>


</select>

</div>




<div class="mb-3">

<label>Current Image</label><br>

<img src="../images/foods/<?php echo $food['image']; ?>"
width="120">


</div>



<div class="mb-3">

<label>Change Image</label>

<input type="file"
name="image"
class="form-control">

</div>




<div class="mb-3">

<label>Status</label>


<select name="status" class="form-select">


<option value="Available"
<?php if($food['status']=="Available") echo "selected"; ?>>
Available
</option>


<option value="Unavailable"
<?php if($food['status']=="Unavailable") echo "selected"; ?>>
Unavailable
</option>


</select>

</div>



<button type="submit"
name="update_food"
class="btn btn-warning">

Update Food

</button>


<a href="manage-food.php"
class="btn btn-secondary">

Back

</a>


</form>


</div>



<?php
include("footer.php");
?>
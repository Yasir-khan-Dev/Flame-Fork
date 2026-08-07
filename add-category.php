<?php
include("header.php");
include("../includes/config.php");


$message = "";


if(isset($_POST['add_category'])){


    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);


    $insert = mysqli_query($conn,
    "INSERT INTO categories (category_name)
    VALUES ('$category_name')");


    if($insert){

        $message = "<div class='alert alert-success'>
        ✅ Category Added Successfully!
        </div>";

    }else{

        $message = "<div class='alert alert-danger'>
        ".mysqli_error($conn)."
        </div>";

    }

}

?>


<h2 class="mb-4">📂 Add New Category</h2>


<div class="card shadow p-4">


<?php echo $message; ?>


<form method="POST">


<div class="mb-3">

<label class="form-label">
Category Name
</label>

<input 
type="text"
name="category_name"
class="form-control"
placeholder="Example: Pizza, Burger, Drinks"
required>

</div>


<button 
type="submit"
name="add_category"
class="btn btn-warning">

➕ Add Category

</button>


</form>


</div>


<?php
include("footer.php");
?>
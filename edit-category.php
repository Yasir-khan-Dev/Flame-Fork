<?php
include("header.php");
include("../includes/config.php");


if(!isset($_GET['id'])){
    header("Location: manage-category.php");
    exit();
}


$id = $_GET['id'];


// Get category data

$result = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'");

$category = mysqli_fetch_assoc($result);



$message = "";


// Update Category

if(isset($_POST['update_category'])){


    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);


    $update = mysqli_query($conn,"
    UPDATE categories 
    SET category_name='$category_name'
    WHERE id='$id'
    ");



    if($update){

        $message = "
        <div class='alert alert-success'>
        ✅ Category Updated Successfully!
        </div>";

    }else{

        $message = "
        <div class='alert alert-danger'>
        ".mysqli_error($conn)."
        </div>";

    }

}

?>


<h2 class="mb-4">✏️ Edit Category</h2>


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
value="<?php echo $category['category_name']; ?>"
required>


</div>



<button 
type="submit"
name="update_category"
class="btn btn-warning">

Update Category

</button>


<a href="manage-category.php"
class="btn btn-secondary">

Back

</a>


</form>


</div>



<?php
include("footer.php");
?>
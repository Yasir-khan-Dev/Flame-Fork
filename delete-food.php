<?php
include("header.php");
include("../includes/config.php");


if(isset($_GET['id'])){


    $id = $_GET['id'];


    // Get image name first

    $result = mysqli_query($conn, "SELECT image FROM foods WHERE id='$id'");

    $food = mysqli_fetch_assoc($result);



    // Delete image from folder

    if($food['image'] != ""){

        $image_path = "../images/foods/".$food['image'];

        if(file_exists($image_path)){

            unlink($image_path);

        }

    }



    // Delete food from database

    $delete = mysqli_query($conn, 
    "DELETE FROM foods WHERE id='$id'");



    if($delete){

        echo "<div class='alert alert-success'>
        ✅ Food Deleted Successfully!
        </div>";

    }else{

        echo "<div class='alert alert-danger'>
        ❌ Delete Failed!
        </div>";

    }



}


?>


<a href="manage-food.php" class="btn btn-warning">
Back to Manage Foods
</a>


<?php
include("footer.php");
?>
<?php
include("header.php");
include("../includes/config.php");


if(isset($_GET['id'])){


    $id = $_GET['id'];


    // Check if category has foods

    $check = mysqli_query($conn,
    "SELECT * FROM foods WHERE category_id='$id'");


    if(mysqli_num_rows($check) > 0){


        echo "
        <div class='alert alert-danger'>
        ❌ Cannot Delete! This category has food items.
        </div>
        ";


    }else{


        $delete = mysqli_query($conn,
        "DELETE FROM categories WHERE id='$id'");


        if($delete){

            echo "
            <div class='alert alert-success'>
            ✅ Category Deleted Successfully!
            </div>
            ";

        }else{

            echo "
            <div class='alert alert-danger'>
            ❌ Delete Failed!
            </div>
            ";

        }

    }


}


?>


<a href="manage-category.php" class="btn btn-warning">
Back to Categories
</a>


<?php
include("footer.php");
?>
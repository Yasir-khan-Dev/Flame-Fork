<?php
include("includes/config.php");

// Search
$search = "";
if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Category
$category = "";
if(isset($_GET['category'])){
    $category = mysqli_real_escape_string($conn, $_GET['category']);
}

// Categories
$categories = mysqli_query($conn,"
SELECT * FROM categories
ORDER BY category_name ASC
");

// Foods Query
$sql = "
SELECT foods.*, categories.category_name
FROM foods
JOIN categories
ON foods.category_id = categories.id
WHERE foods.status='Available'
";

if($search != ""){
    $sql .= " AND (
        foods.food_name LIKE '%$search%'
        OR categories.category_name LIKE '%$search%'
    )";
}

if($category != ""){
    $sql .= " AND foods.category_id='$category'";
}

$sql .= " ORDER BY foods.id DESC";

$query = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Menu | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand text-warning fw-bold" href="index.php">
🔥 Flame & Fork
</a>

<div>

<a href="my-orders.php" class="btn btn-success me-2">
📦 My Orders
</a>

<a href="cart.php" class="btn btn-warning">
🛒 Cart
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="text-center mb-4">
🍔 Our Menu
</h2>

<form method="GET" class="row mb-4">

<div class="col-md-5 mb-2">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Food..."
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-5 mb-2">

<select name="category" class="form-select">

<option value="">All Categories</option>

<?php
mysqli_data_seek($categories,0);

while($cat = mysqli_fetch_assoc($categories)){
?>

<option
value="<?php echo $cat['id']; ?>"
<?php if($category==$cat['id']) echo "selected"; ?>>

<?php echo $cat['category_name']; ?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-2 mb-2 d-grid">

<button
type="submit"
class="btn btn-warning">

🔍 Search

</button>

</div>

</form>

<div class="row">

<?php

if(mysqli_num_rows($query)>0){

while($food = mysqli_fetch_assoc($query)){

?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<img
src="images/foods/<?php echo $food['image']; ?>"
class="card-img-top"
height="220"
style="object-fit:cover;">

<div class="card-body text-center">

<h4>

<?php echo $food['food_name']; ?>

</h4>

<p class="text-muted">

<?php echo $food['category_name']; ?>

</p>

<h5 class="text-warning">

$<?php echo number_format($food['price'],2); ?>

</h5>

<a
href="add-cart.php?id=<?php echo $food['id']; ?>"
class="btn btn-warning">

🛒 Add To Cart

</a>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-danger text-center">

No Food Found.

</div>

</div>

<?php

}

?>

</div>

</div>

</body>

</html>
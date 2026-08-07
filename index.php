<?php
include("includes/config.php");

// Fetch Categories
$categories = mysqli_query($conn,"
SELECT * FROM categories
ORDER BY id DESC
");

// Fetch Featured Foods
$foods = mysqli_query($conn,"
SELECT foods.*, categories.category_name
FROM foods
JOIN categories
ON foods.category_id = categories.id
WHERE foods.status='Available'
ORDER BY foods.id DESC
LIMIT 6
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Flame & Fork | Restaurant</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="css/style.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


</head>


<body>


<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

<div class="container">


<a class="navbar-brand fw-bold text-warning fs-3" href="index.php">

🔥 Flame & Fork

</a>



<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#navbarMenu">

<span class="navbar-toggler-icon"></span>

</button>



<div class="collapse navbar-collapse" id="navbarMenu">


<ul class="navbar-nav ms-auto">


<li class="nav-item">

<a class="nav-link active" href="index.php">

Home

</a>

</li>



<li class="nav-item">

<a class="nav-link" href="menu.php">

Menu

</a>

</li>



<li class="nav-item">

<a class="nav-link" href="about.php">

About

</a>

</li>



<li class="nav-item">

<a class="nav-link" href="contact.php">

Contact

</a>

</li>



<li class="nav-item ms-2">

<a href="login.php" class="btn btn-warning">

Login

</a>

</li>



<li class="nav-item ms-2">

<a href="register.php" class="btn btn-outline-warning">

Register

</a>

</li>


</ul>


</div>


</div>

</nav>



<!-- Hero Section -->


<section class="hero">


<div class="container text-center">


<h1>

Experience The Taste Of Excellence

</h1>


<p>

Fresh Ingredients • Expert Chefs • Fast Delivery

</p>



<a href="menu.php" class="btn btn-warning btn-lg">

Order Now 🍔

</a>


</div>


</section>



<!-- Categories -->


<section class="container py-5">


<!-- Categories -->

<section class="container py-5">

<h2 class="text-center mb-5">
🍽️ Food Categories
</h2>


<div class="row g-4">


<?php while($cat=mysqli_fetch_assoc($categories)){ ?>


<div class="col-lg-4 col-md-6 col-sm-12">


<div class="card shadow category-card">


<img src="images/categories/<?php echo $cat['image']; ?>"
class="card-img-top"
alt="<?php echo $cat['category_name']; ?>">


<div class="card-body text-center">


<h4>
<?php echo $cat['category_name']; ?>
</h4>


<a href="menu.php?category=<?php echo $cat['id']; ?>"
class="btn btn-warning">

View Foods

</a>


</div>


</div>


</div>


<?php } ?>


</div>


</section>



<h2 class="text-center mb-5 mt-5 popular-title">
🔥 Popular Dishes
</h2>


<div class="row">


<?php while($food=mysqli_fetch_assoc($foods)){ ?>


<div class="col-md-4 mb-4">


<div class="card shadow food-card h-100">


<img 
src="images/foods/<?php echo $food['image']; ?>"
class="card-img-top"
height="230"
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



<a href="add-cart.php?id=<?php echo $food['id']; ?>"
class="btn btn-warning w-100">

🛒 Add To Cart

</a>


</div>


</div>


</div>


<?php } ?>


</div>


<div class="text-center mt-4">

<a href="menu.php" class="btn btn-dark btn-lg">

View Full Menu

</a>

</div>


</section>





<!-- About Section -->


<section id="about" class="about-section py-5">


<div class="container">


<div class="row align-items-center">


<div class="col-md-6">


<h2>

About Flame & Fork 🔥

</h2>


<p>

Flame & Fork is a modern restaurant where we serve
fresh, delicious and high quality food prepared by
professional chefs.

</p>


<p>

Our mission is to provide the best taste with fast
and reliable service.

</p>


</div>



<div class="col-md-6 text-center">


<div class="about-box shadow p-5">


<i class="fa-solid fa-utensils fa-4x text-warning"></i>


<h3 class="mt-3">

Fresh Food Everyday

</h3>


</div>


</div>


</div>


</div>


</section>





<!-- Why Choose Us -->


<section class="container py-5">


<h2 class="text-center mb-5">

⭐ Why Choose Us

</h2>


<div class="row text-center">


<div class="col-md-3">


<i class="fa-solid fa-truck fa-3x text-warning"></i>


<h5 class="mt-3">

Fast Delivery

</h5>


</div>



<div class="col-md-3">


<i class="fa-solid fa-user-chef fa-3x text-warning"></i>


<h5 class="mt-3">

Expert Chefs

</h5>


</div>



<div class="col-md-3">


<i class="fa-solid fa-leaf fa-3x text-warning"></i>


<h5 class="mt-3">

Fresh Ingredients

</h5>


</div>



<div class="col-md-3">


<i class="fa-solid fa-star fa-3x text-warning"></i>


<h5 class="mt-3">

Best Quality

</h5>


</div>


</div>


</section>





<!-- Contact -->


<section id="contact" class="contact-section py-5">


<div class="container text-center">


<h2>

📞 Contact Us

</h2>


<p>

📍 Lahore, Pakistan

</p>


<p>

📧 info@flameandfork.com

</p>


<p>

📱 +92 300 0000000

</p>


</div>


</section>





<!-- Footer -->


<footer class="bg-dark text-white text-center p-4">


<h4 class="text-warning">

🔥 Flame & Fork

</h4>


<p>

Fresh Taste | Fast Delivery | Best Experience

</p>


<div>


<a href="#" class="text-white mx-2">

<i class="fab fa-facebook"></i>

</a>


<a href="#" class="text-white mx-2">

<i class="fab fa-instagram"></i>

</a>


<a href="#" class="text-white mx-2">

<i class="fab fa-twitter"></i>

</a>


</div>


<p class="mt-3">

© 2026 Flame & Fork. All Rights Reserved.

</p>


</footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script src="js/script.js"></script>


</body>

</html>
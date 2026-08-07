<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="index.php">
🔥 Flame & Fork
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="menu.php">Menu</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="contact.php">Contact</a>
</li>

<li class="nav-item">
<a class="btn btn-warning ms-3" href="login.php">
Login
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Hero -->

<section class="hero">

<div class="container text-center">

<h1>Contact Flame & Fork</h1>

<p>
We'd love to hear from you. Send us your questions or feedback.
</p>

</div>

</section>

<!-- Contact Section -->

<section class="container py-5">

<div class="row">

<!-- Contact Form -->

<div class="col-lg-7">

<h2 class="mb-4">Send Us a Message</h2>

<form>

<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" class="form-control" placeholder="Enter your name">
</div>

<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email" class="form-control" placeholder="Enter your email">
</div>

<div class="mb-3">
<label class="form-label">Subject</label>
<input type="text" class="form-control" placeholder="Subject">
</div>

<div class="mb-3">
<label class="form-label">Message</label>
<textarea class="form-control" rows="5" placeholder="Write your message"></textarea>
</div>

<button class="btn btn-warning px-4">
Send Message
</button>

</form>

</div>

<!-- Contact Info -->

<div class="col-lg-5">

<div class="card shadow border-0 mb-3">

<div class="card-body">

<h3 class="mb-3">Contact Information</h3>

<p>
<i class="fas fa-map-marker-alt text-warning"></i>
<strong> Address</strong><br>
123 Main Street, Lahore, Pakistan
</p>

<p>
<i class="fas fa-phone text-warning"></i>
<strong> Phone</strong><br>
+92 300 1234567
</p>

<p>
<i class="fas fa-envelope text-warning"></i>
<strong> Email</strong><br>
info@flameandfork.com
</p>

<p>
<i class="fas fa-clock text-warning"></i>
<strong> Opening Hours</strong><br>
Monday - Sunday<br>
11:00 AM - 11:00 PM
</p>

</div>

</div>

</div>

</div>

</section>

<!-- Google Map -->

<section class="container pb-5">

<h2 class="text-center mb-4">Find Us</h2>

<div class="shadow rounded overflow-hidden">

<iframe
src="https://www.google.com/maps?q=Lahore,Pakistan&output=embed"
width="100%"
height="400"
style="border:0;"
allowfullscreen=""
loading="lazy">
</iframe>

</div>

</section>

<!-- Footer -->

<footer>

<p>

© 2026 Flame & Fork | All Rights Reserved

</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
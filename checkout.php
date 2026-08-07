<?php
session_start();
include("includes/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
    header("Location: menu.php");
    exit();
}

$message = "";

// Calculate Grand Total
$grandTotal = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $result = mysqli_query($conn,"SELECT * FROM foods WHERE id='$id'");
    $food = mysqli_fetch_assoc($result);

    $grandTotal += ($food['price'] * $qty);
}

// Place Order
if(isset($_POST['place_order'])){

    $user_id = $_SESSION['user_id'];
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $order = mysqli_query($conn,"
    INSERT INTO orders
    (user_id,total,address,payment_method,order_status)
    VALUES
    ('$user_id','$grandTotal','$address','Cash on Delivery','Pending')
    ");

    if($order){

        $order_id = mysqli_insert_id($conn);

        foreach($_SESSION['cart'] as $id => $qty){

            $food = mysqli_fetch_assoc(
                mysqli_query($conn,"SELECT * FROM foods WHERE id='$id'")
            );

            mysqli_query($conn,"
            INSERT INTO order_items
            (order_id,food_id,quantity,price)
            VALUES
            ('$order_id','$id','$qty','".$food['price']."')
            ");
        }

        unset($_SESSION['cart']);

        $message = "<div class='alert alert-success'>
        🎉 Order Placed Successfully!
        </div>";
    }else{

        $message = "<div class='alert alert-danger'>"
        . mysqli_error($conn) .
        "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | Flame & Fork</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">📦 Checkout</h2>

<?php echo $message; ?>

<div class="card shadow p-4">

<h4 class="mb-4">
Grand Total: $<?php echo number_format($grandTotal,2); ?>
</h4>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Delivery Address
</label>

<textarea
name="address"
class="form-control"
rows="4"
required></textarea>

</div>

<button
type="submit"
name="place_order"
class="btn btn-success">

Place Order

</button>

<a href="cart.php" class="btn btn-secondary">
Back to Cart
</a>

</form>

</div>

</div>

</body>
</html>
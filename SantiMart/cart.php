<?php
session_start();
include 'config.php';

$query = mysqli_query($conn, "SELECT * FROM cart");

$total = 0;
?>

<!DOCTYPE html>
<html>

<head>
<title>My Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(-45deg,#f3f4f6,#dbeafe,#fef3c7,#f3e8ff);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* TITLE */
.title{
    font-size:32px;
    font-weight:700;
    margin:30px 0;
    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* CART CARD */
.cart-item{
    background:white;
    padding:18px;
    margin-bottom:12px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    transition:0.3s;
    animation:slideUp 0.5s ease;
}

.cart-item:hover{
    transform:scale(1.03);
}

@keyframes slideUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

/* RIGHT BOX */
.summary{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    position:sticky;
    top:20px;
    animation:fadeIn 1s ease;
}

/* CHECKOUT BUTTON */
.checkout-btn{
    background:linear-gradient(135deg,#ff9900,#ff6600);
    color:white;
    border:none;
    width:100%;
    padding:14px;
    border-radius:12px;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
    animation:pulse 2s infinite;
}

.checkout-btn:hover{
    transform:scale(1.05);
}

@keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(255,153,0,0.5);}
    70%{box-shadow:0 0 0 15px rgba(255,153,0,0);}
    100%{box-shadow:0 0 0 0 rgba(255,153,0,0);}
}

.price{
    color:#16a34a;
    font-weight:700;
}

</style>

</head>

<body>

<div class="container">

<h2 class="title">🛒 Your Cart</h2>

<div class="row">

<div class="col-md-8">

<?php while($row = mysqli_fetch_assoc($query)){
$total += $row['price'];
?>

<div class="cart-item">

<div>
<h5><?php echo $row['product_name']; ?></h5>
</div>

<div class="price">
₹<?php echo $row['price']; ?>
</div>

</div>

<?php } ?>

</div>

<div class="col-md-4">

<div class="summary">

<h4>Order Summary</h4>
<hr>

<h2>₹<?php echo $total; ?></h2>

<?php $_SESSION['cart_total'] = $total; ?>

<a href="checkout.php">
<button class="checkout-btn">
Proceed Checkout 🚚
</button>
</a>

</div>

</div>

</div>

</div>

</body>

</html>
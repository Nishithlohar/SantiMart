<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("location:login.php");
    exit();
}

$total = $_SESSION['cart_total'] ?? 0;
?>

<!DOCTYPE html>
<html>

<head>

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(-45deg,#fef3c7,#dbeafe,#f3e8ff,#f3f4f6);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.box{
    max-width:900px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:25px;
    box-shadow:0 10px 40px rgba(0,0,0,0.2);
    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

input, textarea{
    border-radius:12px !important;
    padding:12px;
}

.pay-btn{
    background:linear-gradient(135deg,#ff9900,#ff6600);
    color:white;
    border:none;
    width:100%;
    padding:15px;
    border-radius:12px;
    font-weight:bold;
    font-size:18px;
    transition:0.3s;
    animation:pulse 2s infinite;
}

.pay-btn:hover{
    transform:scale(1.05);
}

@keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(255,153,0,0.5);}
    70%{box-shadow:0 0 0 15px rgba(255,153,0,0);}
    100%{box-shadow:0 0 0 0 rgba(255,153,0,0);}
}

</style>

</head>

<body>

<div class="box">

<h2>🧾 Secure Checkout</h2>

<form method="POST" action="place_order.php">

<input type="text" name="customer_name" class="form-control mb-3" placeholder="Full Name" required>

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>

<textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>

<input type="hidden" name="product_name" value="Cart Items">

<input type="hidden" name="total_price" value="<?php echo $total; ?>">

<h4>Total: ₹<?php echo $total; ?></h4>

<button type="submit" class="pay-btn mt-3">
Place Order 🚚
</button>

</form>

</div>

</body>

</html>
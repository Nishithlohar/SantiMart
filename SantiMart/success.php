<?php
session_start();

$method = $_GET['method'] ?? 'unknown';
$payment_id = $_GET['payment_id'] ?? null;

$_SESSION['cart'] = []; // clear cart after order
?>

<!DOCTYPE html>
<html>

<head>

<title>Order Success - SantiMart</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#f5f5f5,#e9ecef);
    font-family:Arial;
}

.box{
    max-width:500px;
    margin:80px auto;
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    animation:fadeIn 0.8s ease;
}

.check{
    font-size:70px;
}

.btn-shop{
    background:#ff9900;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn-shop:hover{
    background:#e68a00;
    transform:scale(1.05);
}

.badge-method{
    padding:8px 15px;
    border-radius:20px;
    font-weight:bold;
}

.cod{
    background:#16a34a;
    color:white;
}

.upi{
    background:#2563eb;
    color:white;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<div class="box text-center">

    <div class="check">🎉</div>

    <h2 class="fw-bold text-success">Order Placed Successfully!</h2>

    <p class="mt-3 text-muted">
        Thank you for shopping with SantiMart ❤️
    </p>

    <p>

        Payment Method:

        <?php if($method == "cod"){ ?>

            <span class="badge-method cod">Cash on Delivery</span>

        <?php } else { ?>

            <span class="badge-method upi">UPI Paid</span>

        <?php } ?>

    </p>

    <?php if($payment_id){ ?>
        <p class="text-muted">
            Payment ID: <?php echo $payment_id; ?>
        </p>
    <?php } ?>

    <a href="index.php" class="btn btn-shop mt-3 text-white">
        Continue Shopping 🛍️
    </a>

</div>

</body>

</html>
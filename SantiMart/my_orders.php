<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id'])){

    header("location:login.php");

    exit();

}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,

"SELECT * FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>

<head>

<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f5f5f5;
    font-family:Arial;
}

.order-box{

    background:white;

    padding:25px;

    border-radius:20px;

    margin-bottom:20px;

    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.status{

    color:white;

    padding:8px 15px;

    border-radius:50px;

    font-weight:bold;
}

.Pending{
    background:orange;
}

.Shipped{
    background:blue;
}

.Delivered{
    background:green;
}

.Cancelled{
    background:red;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
📦 My Orders
</h2>

<?php

while($row = mysqli_fetch_assoc($query)){

$status =
str_replace(" ","",$row['order_status']);

?>

<div class="order-box">

<h3>

<?php echo $row['product_name']; ?>

</h3>

<h4>

₹<?php echo $row['total_price']; ?>

</h4>

<p>

<?php echo $row['created_at']; ?>

</p>

<span class="status <?php echo $status; ?>">

<?php echo $row['order_status']; ?>

</span>

</div>

<?php } ?>

</div>

</body>

</html>
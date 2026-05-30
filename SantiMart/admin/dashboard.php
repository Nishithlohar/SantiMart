<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* TOTAL PRODUCTS */

$p = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products");

$product = mysqli_fetch_assoc($p);

/* TOTAL ORDERS */

$o = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders");

$order = mysqli_fetch_assoc($o);

/* TOTAL EARNINGS */

$e = mysqli_query($conn,
"SELECT SUM(total_price) AS total FROM orders");

$earn = mysqli_fetch_assoc($e);

$totalEarnings = $earn['total'] ?? 0;

/* MONTHLY SALES */

$salesData = mysqli_query($conn,

"SELECT MONTH(created_at) as month,

SUM(total_price) as total

FROM orders

GROUP BY MONTH(created_at)");

$months = [];

$totals = [];

while($data = mysqli_fetch_assoc($salesData)){

    $months[] = $data['month'];

    $totals[] = $data['total'];
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f1f3f6;
    font-family:Arial;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    height:100vh;
    background:#111827;
    position:fixed;
    padding-top:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px 20px;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1f2937;
}

/* MAIN */

.main{
    margin-left:260px;
    padding:20px;
}

.topbar{
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

.card-box{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-5px);
}

.number{
    font-size:32px;
    font-weight:bold;
    color:#B12704;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>🛍️ SantiMart</h2>

    <a href="dashboard.php">📊 Dashboard</a>

    <a href="add-product.php">➕ Add Product</a>

    <a href="products.php">🛒 Manage Products</a>

    <a href="orders.php">📦 Orders</a>

    <a href="../index.php">🏠 Home</a>

</div>

<!-- MAIN -->

<div class="main">

    <div class="topbar">

        <?php

$newOrders = mysqli_query($conn,

"SELECT COUNT(*) as total
FROM orders
WHERE order_status='Pending'");

$new = mysqli_fetch_assoc($newOrders);

?>

<div class="d-flex justify-content-between align-items-center">

<h3>
Welcome Admin 👋
</h3>

<div style="
background:red;
color:white;
padding:10px 18px;
border-radius:50px;
font-weight:bold;
">

🔔 New Orders:
<?php echo $new['total']; ?>

</div>

</div>

    </div>

    <div class="row">

        <!-- PRODUCTS -->

        <div class="col-md-4 mb-4">

            <div class="card-box">

                <h4>🛍 Products</h4>

                <div class="number">

                    <?php echo $product['total']; ?>

                </div>

            </div>

        </div>

        <!-- ORDERS -->

        <div class="col-md-4 mb-4">

            <div class="card-box">

                <h4>📦 Orders</h4>

                <div class="number">

                    <?php echo $order['total']; ?>

                </div>

            </div>

        </div>

        <!-- EARNINGS -->

        <div class="col-md-4 mb-4">

            <div class="card-box">

                <h4>💰 Earnings</h4>

                <div class="number">

                    ₹<?php echo $totalEarnings; ?>

                </div>

            </div>

        </div>

    </div>

    <!-- SALES GRAPH -->

    <div class="card-box mt-4">

        <h4 class="mb-4">
            📈 Monthly Sales Graph
        </h4>

        <canvas id="salesChart"></canvas>

    </div>

</div>

<script>

const ctx =
document.getElementById('salesChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels:
        <?php echo json_encode($months); ?>,

        datasets: [{

            label: 'Sales ₹',

            data:
            <?php echo json_encode($totals); ?>,

            borderWidth: 1

        }]
    },

    options: {

        responsive: true

    }

});

</script>
<script>

let count =
<?php echo $new['total']; ?>;

if(count > 0){

    let audio =
    new Audio('notification.mp3');

    audio.play();

}

</script>
</body>
</html>
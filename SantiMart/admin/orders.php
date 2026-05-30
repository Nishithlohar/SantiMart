<?php
session_start();
include '../config.php';

$query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(-45deg,#eef2f3,#dbeafe,#fef3c7,#f3e8ff);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.container{
    margin-top:40px;
}

/* CARD */
.order-box{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
    animation:fadeUp 0.6s ease;
}

.order-box:hover{
    transform:scale(1.02);
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

/* STATUS TEXT */
.status{
    font-weight:bold;
    padding:5px 10px;
    border-radius:8px;
    display:inline-block;
}

.pending{background:#fff3cd; color:#856404;}
.shipped{background:#cce5ff; color:#004085;}
.out{background:#e2d9f3; color:#4b0082;}
.delivered{background:#d4edda; color:#155724;}
.cancelled{background:#f8d7da; color:#721c24;}

/* BUTTON */
.update-btn{
    background:linear-gradient(135deg,#ff9900,#ff6600);
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.update-btn:hover{
    transform:scale(1.05);
}

/* SELECT */
select{
    border-radius:10px !important;
    padding:10px;
}

</style>

</head>

<body>

<div class="container">

<h2 class="mb-4">📦 Admin Orders Panel</h2>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<div class="order-box">

<h3>🛍 <?php echo $row['product_name']; ?></h3>

<h4>₹<?php echo $row['total_price']; ?></h4>

<p>
Current Status:
<?php
$status = $row['order_status'];

if($status == "Pending"){
    echo "<span class='status pending'>Pending</span>";
}
elseif($status == "Shipped"){
    echo "<span class='status shipped'>Shipped</span>";
}
elseif($status == "Out for Delivery"){
    echo "<span class='status out'>Out for Delivery</span>";
}
elseif($status == "Delivered"){
    echo "<span class='status delivered'>Delivered</span>";
}
elseif($status == "Cancelled"){
    echo "<span class='status cancelled'>Cancelled</span>";
}
?>
</p>

<form method="POST" action="update_order.php">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status" class="form-control mb-3">

<option>Pending</option>
<option>Shipped</option>
<option>Out for Delivery</option>
<option>Delivered</option>
<option>Cancelled</option>

</select>

<button type="submit" class="update-btn">
Update Status
</button>

</form>

</div>

<?php } ?>

</div>

</body>

</html>
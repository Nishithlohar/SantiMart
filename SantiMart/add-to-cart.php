<?php
session_start();
include 'config.php';

$product_id = $_GET['id'];

/* product fetch */
$p = mysqli_query($conn,
"SELECT * FROM products WHERE id='$product_id'");

$product = mysqli_fetch_assoc($p);

$product_name = $product['name'];
$price = $product['price'];

/* insert into cart */
mysqli_query($conn,
"INSERT INTO cart (product_name, price)
VALUES ('$product_name','$price')");

header("location:cart.php");
?>
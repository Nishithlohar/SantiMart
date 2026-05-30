<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    die("Please login first");
}

$user_id = $_SESSION['user_id'];

$customer_name = $_POST['customer_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$product_name = $_POST['product_name'] ?? '';
$total_price = $_POST['total_price'] ?? 0;

$sql = "INSERT INTO orders
(user_id, customer_name, phone, address, product_name, total_price, order_status)
VALUES
('$user_id','$customer_name','$phone','$address','$product_name','$total_price','Pending')";

if(mysqli_query($conn,$sql)){
    header("location:my_orders.php");
}else{
    echo mysqli_error($conn);
}
?>
<?php

include '../config.php';

$id = $_POST['id'];

$status = $_POST['status'];

mysqli_query($conn,

"UPDATE orders
SET order_status='$status'
WHERE id='$id'");

header("location:orders.php");

?>
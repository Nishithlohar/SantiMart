<?php

include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$address = $data['address'];
$phone = $data['phone'];
$method = $data['method'];
$payment_id = $data['payment_id'];
$total = $data['total'];

mysqli_query($conn, "INSERT INTO orders 
(name, address, phone, payment_method, payment_id, total_amount)
VALUES 
('$name','$address','$phone','$method','$payment_id','$total')");

echo "success";

?>
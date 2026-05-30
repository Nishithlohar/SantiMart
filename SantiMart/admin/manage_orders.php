<?php
include '../config/db.php';

$query = mysqli_query($conn,
"SELECT * FROM orders ORDER BY id DESC");

while($row = mysqli_fetch_assoc($query)){
?>

<div style="
border:1px solid #ccc;
padding:20px;
margin:20px;
">

<h2><?php echo $row['product_name']; ?></h2>

<p>
Price: ₹<?php echo $row['total_price']; ?>
</p>

<p>
Current Status:
<b><?php echo $row['order_status']; ?></b>
</p>

<form method="POST">

<input type="hidden"
name="order_id"
value="<?php echo $row['id']; ?>">

<select name="status">

<option>Pending</option>

<option>Shipped</option>

<option>Out for Delivery</option>

<option>Delivered</option>

<option>Cancelled</option>

</select>

<button type="submit"
name="update">
Update
</button>

</form>

</div>

<?php } ?>


<?php

if(isset($_POST['update'])){

$order_id = $_POST['order_id'];

$status = $_POST['status'];

mysqli_query($conn,
"UPDATE orders
SET order_status='$status'
WHERE id='$order_id'");

echo "Status Updated";

}
?>
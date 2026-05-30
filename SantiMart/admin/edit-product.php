<?php

session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query($conn,
    "UPDATE products SET 
    name='$name',
    price='$price',
    description='$description'
    WHERE id=$id");

    header("Location: products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2>Edit Product</h2>

        <form method="POST">

            <input type="text"
                   name="name"
                   value="<?php echo $product['name']; ?>"
                   class="form-control mb-3">

            <input type="number"
                   name="price"
                   value="<?php echo $product['price']; ?>"
                   class="form-control mb-3">

            <textarea name="description"
                      class="form-control mb-3"><?php echo $product['description']; ?></textarea>

            <button name="update"
                    class="btn btn-success w-100">

                Update

            </button>

        </form>

    </div>

</div>

</body>

</html>
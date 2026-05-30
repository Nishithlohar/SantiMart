<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_product'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../images/".$image);

    mysqli_query($conn,
    "INSERT INTO products(name,price,description,image)
    VALUES('$name','$price','$description','$image')");

    echo "<script>alert('Product Added Successfully!');</script>";
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h3>Add Product 🛍️</h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required>

            <input type="text" name="price" class="form-control mb-3" placeholder="Price" required>

            <textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>

            <input type="file" name="image" class="form-control mb-3" required>

            <button name="add_product" class="btn btn-success w-100">
                Add Product
            </button>

        </form>

    </div>

</div>

</body>

</html>
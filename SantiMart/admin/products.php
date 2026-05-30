<?php

session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* DELETE PRODUCT */
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");

    header("Location: products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand">📦 Products</a>

        <a href="dashboard.php"
           class="btn btn-warning">

            Back

        </a>

    </div>

</nav>



<div class="container mt-5">

    <table class="table table-bordered shadow bg-white">

        <tr class="table-dark">

            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Action</th>

        </tr>

        <?php

        $query = mysqli_query($conn, "SELECT * FROM products");

        while($row = mysqli_fetch_assoc($query)){

        ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['name']; ?></td>

            <td>₹<?php echo $row['price']; ?></td>

            <td>

                <!-- EDIT -->
                <a href="edit-product.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-primary btn-sm">

                    Edit

                </a>

                <!-- DELETE -->
                <a href="products.php?delete=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this product?')">

                    Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>

</html>
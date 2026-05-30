<?php

session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];

    $password = $_POST['password'];

    if($username == "nishith" && $password == "n@1234"){

        $_SESSION['admin'] = true;

        header("Location: dashboard.php");

    }else{

        $error = "Invalid Admin Login";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#111827;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{
    width:400px;
    background:white;
    padding:40px;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="login-box">

    <h2 class="text-center mb-4">
        🔒 Admin Login
    </h2>

    <?php if(isset($error)){ ?>

        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               class="form-control mb-3"
               placeholder="Admin Username"
               required>

        <input type="password"
               name="password"
               class="form-control mb-3"
               placeholder="Password"
               required>

        <button type="submit"
                name="login"
                class="btn btn-dark w-100">

            Login

        </button>

    </form>

</div>

</body>
</html>
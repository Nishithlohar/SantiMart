<?php

session_start();

include 'config.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];

    $email = $_POST['email'];

    $password = $_POST['password'];

    $check = mysqli_query($conn,

    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $error = "Email Already Exists";

    }else{

        mysqli_query($conn,

        "INSERT INTO users(name,email,password)

        VALUES('$name','$email','$password')");

        $success = "Registration Successful";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register - SantiMart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{

    background:#f3f4f6;

    font-family:Arial;
}

.register-box{

    width:430px;

    background:white;

    padding:40px;

    border-radius:20px;

    box-shadow:0 4px 20px rgba(0,0,0,0.1);
}

.logo{

    font-size:40px;

    font-weight:bold;

    color:#131921;
}

.logo span{
    color:#ff9900;
}

.register-btn{

    background:#ff9900;

    color:white;

    border:none;

    padding:12px;

    border-radius:10px;

    width:100%;

    font-size:18px;
}

.register-btn:hover{
    background:#e68a00;
}

.login-link{

    text-decoration:none;

    color:#ff9900;

    font-weight:bold;
}

</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
style="height:100vh;">

<div class="register-box">

<h1 class="logo text-center mb-4">

Santi<span>Mart</span>

</h1>

<h4 class="text-center mb-4">

Create Account

</h4>

<?php
if(isset($error)){
?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<?php
if(isset($success)){
?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="register"
class="register-btn">

Create Account

</button>

</form>

<div class="text-center mt-4">

Already have account?

<a href="login.php"
class="login-link">

Login

</a>

</div>

</div>

</div>

</body>
</html>
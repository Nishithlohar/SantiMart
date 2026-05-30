<?php

include 'config.php';

if(isset($_POST['reset'])){

    $email = $_POST['email'];

    $new_password = $_POST['new_password'];

    $check = mysqli_query($conn,

    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        mysqli_query($conn,

        "UPDATE users
         SET password='$new_password'
         WHERE email='$email'");

        $success = "Password Updated Successfully";

    }else{

        $error = "Email Not Found";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Forgot Password - SantiMart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

    background:#f3f4f6;

    font-family:Arial;
}

.reset-box{

    width:420px;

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

.reset-btn{

    background:#ff9900;

    color:white;

    border:none;

    width:100%;

    padding:12px;

    border-radius:10px;

    font-size:18px;
}

.reset-btn:hover{
    background:#e68a00;
}

</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
style="height:100vh;">

<div class="reset-box">

<h1 class="logo text-center mb-4">

Santi<span>Mart</span>

</h1>

<h4 class="text-center mb-4">

Reset Password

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

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>New Password</label>

<input type="password"
name="new_password"
class="form-control"
required>

</div>

<button type="submit"
name="reset"
class="reset-btn">

Reset Password

</button>

</form>

<div class="text-center mt-4">

<a href="login.php"
style="
text-decoration:none;
color:#ff9900;
font-weight:bold;
">

Back To Login

</a>

</div>

</div>

</div>

</body>
</html>
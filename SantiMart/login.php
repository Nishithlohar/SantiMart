<?php

session_start();

include 'config.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];

    $password = $_POST['password'];

    $query = mysqli_query($conn,

    "SELECT * FROM users
     WHERE email='$email'
     AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_assoc($query);

        $_SESSION['user'] = $row['name'];

        $_SESSION['user_id'] = $row['id'];

        header("location:index.php");

        exit();

    }else{

        $error = "Invalid Email or Password";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login - SantiMart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f3f4f6;
    font-family:Arial;
}

.login-box{

    width:400px;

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

.login-btn{

    background:#ff9900;

    color:white;

    border:none;

    padding:12px;

    border-radius:10px;

    width:100%;
}

.login-btn:hover{
    background:#e68a00;
}

</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
style="height:100vh;">

<div class="login-box">

<h1 class="logo text-center mb-4">

Santi<span>Mart</span>

</h1>

<?php
if(isset($error)){
?>

<div class="alert alert-danger">

<?php echo $error; ?>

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

<label>Password</label>

<div style="position:relative;">

<input type="password"
name="password"
id="password"
class="form-control"
required>

<i class="fa fa-eye"
onclick="showPassword()"
id="eye"

style="
position:absolute;
right:15px;
top:12px;
cursor:pointer;
color:gray;
"></i>

</div>
</div>

<button type="submit"
name="login"
class="login-btn">

Login

</button>
<div class="text-center mt-3">

<a href="forgot_password.php"
style="
text-decoration:none;
color:#ff9900;
font-weight:bold;
">

Forgot Password?

</a>

</div>

<div class="text-center mt-3">

<a href="register.php"
style="text-decoration:none;
color:#ff9900;
font-weight:bold;">

Create New Account

</a>

</div>

</form>

</div>

</div>
<script>

function showPassword(){

let password =
document.getElementById("password");

let eye =
document.getElementById("eye");

if(password.type == "password"){

    password.type = "text";

    eye.classList.remove("fa-eye");

    eye.classList.add("fa-eye-slash");

}else{

    password.type = "password";

    eye.classList.remove("fa-eye-slash");

    eye.classList.add("fa-eye");

}

}

</script>
</body>
</html>
<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SantiMart</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Font Awesome -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Google Font -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f3f4f6;
}

/* NAVBAR */

.custom-navbar{
    background:#131921;
    padding:16px 0;
}

.logo{
    text-decoration:none;
    font-size:32px;
    font-weight:700;
    color:white;
}

.logo span{
    color:#ff9900;
}

.search-box{
    width:40%;
}

.search-input{
    border:none;
    padding:12px;
    border-radius:50px 0 0 50px;
}

.search-input:focus{
    box-shadow:none;
}

.search-btn{
    border:none;
    background:#ff9900;
    color:white;
    padding:12px 20px;
    border-radius:0 50px 50px 0;
}

.menu-btn{

    background:rgba(255,255,255,0.08);

    color:white;

    text-decoration:none;

    padding:12px 20px;

    border-radius:14px;

    transition:0.3s;

    border:none;

    font-weight:500;
}

.menu-btn:hover{

    background:#ff9900;

    color:white;

    transform:translateY(-2px);
}

.cart-nav-btn{
    background:#16a34a;
}

.cart-nav-btn:hover{
    background:#15803d;
}

.admin-nav-btn{
    background:#2563eb;
}

.admin-nav-btn:hover{
    background:#1d4ed8;
}

.dropdown-menu{
    border-radius:15px;
    padding:10px;
    min-width:220px;
}

.dropdown-item{
    border-radius:10px;
    padding:12px;
    transition:0.3s;
}

.dropdown-item:hover{
    background:#f3f4f6;
}

/* HERO */

.hero{

    height:90vh;

    background:
    linear-gradient(rgba(0,0,0,0.6),
    rgba(0,0,0,0.6)),

    url('images/banner.png');

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;
    justify-content:center;

    text-align:center;

    color:white;
}

.hero h1{
    font-size:75px;
    font-weight:700;
}

.hero p{
    font-size:22px;
    margin-top:20px;
}

.hero-btn{

    background:#ff9900;

    color:white;

    border:none;

    padding:15px 40px;

    border-radius:50px;

    font-size:20px;

    margin-top:30px;

    transition:0.3s;
}

.hero-btn:hover{

    background:#e68a00;

    transform:scale(1.05);
}

/* SECTION TITLE */

.section-title{
    font-size:42px;
    font-weight:700;
    text-align:center;
    margin-bottom:50px;
}

/* CATEGORY */

.category-card{

    background:white;

    border:none;

    border-radius:20px;

    padding:40px 20px;

    text-align:center;

    transition:0.3s;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.category-card:hover{
    transform:translateY(-10px);
}

.category-icon{
    font-size:50px;
}

/* PRODUCT */

.product-card{

    border:none;

    border-radius:20px;

    overflow:hidden;

    transition:0.3s;

    background:white;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.product-card:hover{
    transform:translateY(-10px);
}

.product-card img{
    height:280px;
    object-fit:cover;
}

.price{
    color:#16a34a;
    font-size:24px;
    font-weight:700;
}

.cart-btn{

    background:#ff9900;

    color:white;

    border:none;

    border-radius:12px;

    padding:12px;

    width:100%;

    transition:0.3s;
}

.cart-btn:hover{
    background:#e68a00;
}

/* ABOUT */

.about-box{

    background:white;

    border-radius:25px;

    padding:60px;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

/* FOOTER */

footer{

    background:#131921;

    color:white;

    text-align:center;

    padding:50px 20px;

    margin-top:80px;
}

/* CHAT BOT */

.chat-btn{

    position:fixed;

    bottom:20px;

    right:20px;

    width:65px;

    height:65px;

    border-radius:50%;

    background:#ff9900;

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

    cursor:pointer;

    z-index:999;
}

.chat-box{

    position:fixed;

    bottom:95px;

    right:20px;

    width:340px;

    background:white;

    border-radius:20px;

    overflow:hidden;

    display:none;

    z-index:999;

    box-shadow:0 4px 20px rgba(0,0,0,0.2);
}

.chat-header{

    background:#131921;

    color:white;

    padding:15px;

    font-weight:600;
}

.chat-body{

    height:300px;

    overflow-y:auto;

    padding:10px;

    background:#f5f5f5;
}

.bot-msg,
.user-msg{

    padding:10px;

    border-radius:10px;

    margin-bottom:10px;
}

.bot-msg{
    background:#e5e5ea;
}

.user-msg{
    background:#ff9900;
    color:white;
    text-align:right;
}

.chat-footer{
    display:flex;
}

.chat-footer input{

    flex:1;

    border:none;

    padding:12px;

    outline:none;
}

.chat-footer button{

    background:#ff9900;

    border:none;

    color:white;

    padding:12px 20px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg custom-navbar">

<div class="container">

<!-- LOGO -->

<a href="index.php" class="logo">
    Santi<span>Mart</span>
</a>

<!-- SEARCH -->

<form class="d-flex search-box">

    <input type="text"
           class="form-control search-input"
           placeholder="Search products...">

    <button class="search-btn">

        <i class="fa fa-search"></i>

    </button>

</form>

<!-- MENU -->

<div class="d-flex align-items-center gap-3">

    <!-- HOME -->

    <a href="index.php"
       class="menu-btn">

       <i class="fa fa-home"></i>

       Home

    </a>

    <!-- LOGIN -->

    <div class="dropdown">

        <button class="menu-btn dropdown-toggle"
                data-bs-toggle="dropdown">

            <i class="fa fa-user"></i>

            <?php
            if(isset($_SESSION['user'])){
                echo $_SESSION['user'];
            }else{
                echo "Login";
            }
            ?>

        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow border-0">

            <?php if(isset($_SESSION['user'])){ ?>

                <li>

                    <a class="dropdown-item"
                       href="my_orders.php">

                       📦 My Orders

                    </a>

                </li>

                <li>

                    <a class="dropdown-item"
                       href="logout.php">

                       🚪 Logout

                    </a>

                </li>

            <?php } else { ?>

                <li>

                    <a class="dropdown-item"
                       href="login.php">

                       🔑 Login

                    </a>

                </li>

            <?php } ?>

        </ul>

    </div>

    <!-- CART -->

    <a href="cart.php"
       class="menu-btn cart-nav-btn">

       <i class="fa fa-shopping-cart"></i>

       Cart

    </a>

    <!-- ADMIN -->

    <a href="admin/login.php"
       class="menu-btn admin-nav-btn">

       <i class="fa fa-user-shield"></i>

       Admin

    </a>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div>

<h1>
Welcome To SantiMart
</h1>

<p>
Handmade Bengali Marketplace
</p>

<button class="hero-btn">
Shop Now
</button>

</div>

</section>

<!-- CATEGORY -->

<div class="container mt-5">

<h2 class="section-title">
Shop By Categories
</h2>

<div class="row">

<div class="col-md-3 mb-4">
<div class="category-card">
<div class="category-icon">👜</div>
<h4 class="mt-3">Leather</h4>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="category-card">
<div class="category-icon">🏺</div>
<h4 class="mt-3">Terracotta</h4>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="category-card">
<div class="category-icon">💍</div>
<h4 class="mt-3">Jewelry</h4>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="category-card">
<div class="category-icon">🧵</div>
<h4 class="mt-3">Handloom</h4>
</div>
</div>

</div>

</div>

<!-- PRODUCTS -->

<div class="container mt-5">

<h2 class="section-title">
Featured Products
</h2>

<div class="row">

<?php
$query = mysqli_query($conn,"SELECT * FROM products");

while($row = mysqli_fetch_assoc($query)){
?>

<div class="col-md-4 mb-4">

<div class="card product-card h-100">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-body text-center">

<h4>
<?php echo $row['name']; ?>
</h4>

<p class="price">
₹<?php echo $row['price']; ?>
</p>

<p>
<?php echo $row['description']; ?>
</p>

<a href="add-to-cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning w-100">

Add To Cart 🛒

</a>

</a>
</form>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- ABOUT -->

<div class="container mt-5">

<div class="about-box text-center">

<h2 class="fw-bold">
Why Choose SantiMart?
</h2>

<p class="mt-4 text-muted fs-5">

SantiMart supports local Bengali artists
and handmade businesses across India.

</p>

</div>

</div>

<!-- FOOTER -->

<footer>

<img src="images/logo.png"
width="150"
class="mb-3">

<h4>
SantiMart
</h4>

<p class="mt-3">
Handmade Bengali Marketplace
</p>

<p>
© 2026 SantiMart | Developed by Nishith Lohar
</p>

</footer>

<!-- CHAT BOT -->

<div class="chat-btn"
onclick="toggleChat()">

🤖

</div>

<div class="chat-box"
id="chatBox">

<div class="chat-header">
SantiMart Assistant
</div>

<div class="chat-body"
id="chatBody">

<div class="bot-msg">
👋 Hello! Welcome to SantiMart
</div>

</div>

<div class="chat-footer">

<input type="text"
id="userInput"
placeholder="Type message...">

<button onclick="sendMessage()">
Send
</button>

</div>

</div>

<!-- JS -->

<script>

function toggleChat(){

let box =
document.getElementById("chatBox");

if(box.style.display == "block"){
box.style.display = "none";
}else{
box.style.display = "block";
}

}

function sendMessage(){

let input =
document.getElementById("userInput");

let message = input.value;

if(message.trim() == ""){
return;
}

let body =
document.getElementById("chatBody");

body.innerHTML +=
`<div class="user-msg">${message}</div>`;

input.value = "";

setTimeout(()=>{

body.innerHTML +=
`<div class="bot-msg">
Thank you for contacting SantiMart ❤️
</div>`;

body.scrollTop = body.scrollHeight;

},500);

}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
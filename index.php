<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Canteen</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI';
    background: linear-gradient(120deg,#ff7e5f,#feb47b);
}
.container{
    text-align:center;
    margin-top:120px;
}
.box{
    background:white;
    width:350px;
    margin:auto;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
h1{
    color:#ff5722;
}
input{
    width:90%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    background:#ff5722;
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
button:hover{
    background:#e64a19;
}
.share{
    margin-top:15px;
}
</style>
</head>

<body>

<div class="container">
<div class="box">

<h1>🍔 Canteen</h1>

<form action="menu.php" method="post">
<input type="text" name="name" placeholder="Enter your name" required><br><br>
<button>Start Ordering</button>
</form>

<div class="share">
<p>Share:</p>
<input type="text" value="https://yourlink.infinityfreeapp.com" readonly>
</div>

</div>
</div>

</body>
</html>

<?php
session_start();
$_SESSION['name'] = $_POST['name'];
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{
    font-family:Segoe UI;
    background:#f5f5f5;
    text-align:center;
}
.grid{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
}
.card{
    background:white;
    width:180px;
    margin:15px;
    padding:15px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}
.card:hover{
    transform:scale(1.05);
}
img{
    width:100%;
    height:120px;
    border-radius:10px;
}
button{
    background:#4CAF50;
    color:white;
    padding:10px;
    border:none;
    border-radius:8px;
}
select{
    padding:10px;
    border-radius:8px;
}
</style>

<script>
function validateForm(){
    let inputs = document.querySelectorAll("input[type=number]");
    let valid = false;

    inputs.forEach(i=>{
        if(i.value > 0){
            valid = true;
        }
    });

    if(!valid){
        alert("Select at least one item!");
        return false;
    }
}
</script>

</head>

<body>

<h2>Welcome <?php echo $_SESSION['name']; ?></h2>

<form action="process.php" method="post" onsubmit="return validateForm()">

<div class="grid">

<!-- 1 -->
<div class="card">
<img src="images/idli.jpg">
<h3>Idli</h3>
<p>₹20</p>
<input type="number" name="qty[idli]" min="0">
</div>

<!-- 2 -->
<div class="card">
<img src="images/dosa.jpg">
<h3>Dosa</h3>
<p>₹30</p>
<input type="number" name="qty[dosa]" min="0">
</div>

<!-- 3 -->
<div class="card">
<img src="images/vada.jpg">
<h3>Vada</h3>
<p>₹15</p>
<input type="number" name="qty[vada]" min="0">
</div>

<!-- 4 -->
<div class="card">
<img src="images/poori.jpg">
<h3>Poori</h3>
<p>₹25</p>
<input type="number" name="qty[poori]" min="0">
</div>

<!-- 5 -->
<div class="card">
<img src="images/burger.jpg">
<h3>Burger</h3>
<p>₹50</p>
<input type="number" name="qty[burger]" min="0">
</div>

<!-- 6 -->
<div class="card">
<img src="images/sandwich.jpg">
<h3>Sandwich</h3>
<p>₹40</p>
<input type="number" name="qty[sandwich]" min="0">
</div>

<!-- 7 -->
<div class="card">
<img src="images/tea.jpg">
<h3>Tea</h3>
<p>₹10</p>
<input type="number" name="qty[tea]" min="0">
</div>

<!-- 8 -->
<div class="card">
<img src="images/coffee.jpg">
<h3>Coffee</h3>
<p>₹15</p>
<input type="number" name="qty[coffee]" min="0">
</div>

<!-- 9 -->
<div class="card">
<img src="images/juice.jpg">
<h3>Juice</h3>
<p>₹20</p>
<input type="number" name="qty[juice]" min="0">
</div>

<!-- 10 -->
<div class="card">
<img src="images/cake.jpg">
<h3>Cake</h3>
<p>₹35</p>
<input type="number" name="qty[cake]" min="0">
</div>

</div>

<br>

<select name="payment">
<option value="cod">Pay at Canteen</option>
<option value="online">Online Payment</option>
</select>

<br><br>
<button>Place Order</button>

</form>

</body>
</html>

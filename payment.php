<?php session_start(); ?>
<!DOCTYPE html>
<html>
<body style="text-align:center;font-family:Segoe UI;">

<h2>Scan & Pay</h2>
<p>Total: ₹<?php echo $_SESSION['total']; ?></p>

<img src="qr.png" width="200"><br><br>

<form method="post">
<button name="pay">I Have Paid</button>
</form>

<?php
if(isset($_POST['pay'])){
    $_SESSION['paid']=true;
    header("Location: order.php");
}
?>

</body>
</html>

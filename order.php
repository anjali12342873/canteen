<?php
session_start();

$name = $_SESSION['name'];
$total = $_SESSION['total'];
$payment = $_SESSION['payment'];

if($payment=="online"){
    if(isset($_SESSION['paid'])){
        $status="Paid ✅";
    } else {
        $status="Pending ❌";
    }
} else {
    $status="Pay at Canteen";
}
?>

<!DOCTYPE html>
<html>
<body style="text-align:center;font-family:Segoe UI;">

<h2>Order Summary</h2>

<p><b>Name:</b> <?php echo $name; ?></p>
<p><b>Total:</b> ₹<?php echo $total; ?></p>
<p><b>Status:</b> <?php echo $status; ?></p>

</body>
</html>

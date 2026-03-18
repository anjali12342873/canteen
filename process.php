<?php
session_start();

$_SESSION['qty'] = $_POST['qty'];
$_SESSION['payment'] = $_POST['payment'];

$total = 0;

if($_POST['qty']['idli'] > 0){
    $total += $_POST['qty']['idli'] * 20;
}
if($_POST['qty']['tea'] > 0){
    $total += $_POST['qty']['tea'] * 10;
}

$_SESSION['total'] = $total;

if($_SESSION['payment']=="online"){
    header("Location: payment.php");
} else {
    header("Location: order.php");
}
?>

<?php
$conn = new mysqli("localhost","root","Mysql@123","canteen");

if($conn->connect_error){
    die("Connection Failed");
}
?>

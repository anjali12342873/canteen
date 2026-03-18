
<?php
$message="";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$event=$_POST['event'];
$date=$_POST['date'];
$time=$_POST['time'];
$place=$_POST['place'];
$description=$_POST['description'];

$data=json_decode(file_get_contents("participants.json"),true);

$data[]=[
"name"=>$name,
"email"=>$email,
"phone"=>$phone,
"event"=>$event,
"date"=>$date,
"time"=>$time,
"place"=>$place,
"description"=>$description
];

file_put_contents("participants.json",json_encode($data));

$message="Registration Successful!";
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Event Registration</h2>

<p><?php echo $message; ?></p>

<form method="POST">

Name
<input type="text" name="name" required>

Email
<input type="email" name="email" required>

Phone
<input type="text" name="phone" required>

Event
<select name="event">
<option>Tech Seminar</option>
<option>Workshop</option>
<option>Hackathon</option>
<option>Coding Competition</option>
</select>

Event Date
<input type="date" name="date" required>

Event Time
<input type="time" name="time" required>

Event Place
<input type="text" name="place" required>

Description
<textarea name="description"></textarea>

<br><br>

<button name="register">Register</button>

</form>

<br>
<a href="participants.php">View Participants</a>

</div>

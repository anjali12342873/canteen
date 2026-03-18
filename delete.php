<?php

$id = $_GET['id'];

$data = json_decode(file_get_contents("participants.json"), true);

unset($data[$id]);

$data = array_values($data);

file_put_contents("participants.json", json_encode($data));

header("Location: participants.php");

?>

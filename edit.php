<?php
include 'db_connect.php';

$original_id = $_POST['original_id']; // original ID before change
$id = $_POST['Employee_ID'];
$name = $_POST['Full_name'];
$user_name = $_POST['user_name'];
$team = $_POST['team'];

$conn->query("UPDATE employees SET Employee_ID='$id', Full_name='$name', user_name='$user_name', team='$team' WHERE Employee_ID='$original_id'");

header("Location: index2.php");
?>

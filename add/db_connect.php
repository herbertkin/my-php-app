<?php
$conn = new mysqli("localhost", "root", "", "addorg");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

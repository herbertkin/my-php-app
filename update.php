<?php
include 'db_connect.php';

// Sanitize inputs
$original_id = $conn->real_escape_string($_POST['original_id']);
$new_id = $conn->real_escape_string($_POST['Employee_ID']);
$full_name = $conn->real_escape_string($_POST['Full_name']);
$team = $conn->real_escape_string($_POST['team']);

// Update query using original ID to locate the record
$sql = "UPDATE employees 
        SET Employee_ID = '$new_id', Full_name = '$full_name', team = '$team' 
        WHERE Employee_ID = '$original_id'";

if ($conn->query($sql) === TRUE) {
    header("Location: index2.php");
} else {
    echo "Error updating record: " . $conn->error;
}
?>

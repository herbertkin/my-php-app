<?php
include 'db_connect.php';

$Employee_ID = $_POST['Employee_ID'] ?? '';
$user_name = $_POST['user_name'] ?? '';

if ($Employee_ID && $user_name) {
    $stmt = $conn->prepare("INSERT INTO employees (Employee_ID, user_name) VALUES (?, ?)");
    $stmt->bind_param("ss", $Employee_ID, $user_name);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Employee added successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
} else {
    echo "<div class='alert alert-warning'>All fields are required.</div>";
}
?>

<?php
include 'db_connect.php';

// Check if 'id' is passed in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $employee_id = $_GET['id'];

    // Prepare the DELETE query
    $sql = "DELETE FROM employees WHERE Employee_ID = $employee_id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
        header("Location: index2.php"); // Redirect to the employee list after deletion
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid Employee ID.";
}

$conn->close();
?>

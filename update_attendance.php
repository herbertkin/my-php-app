<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id = $_POST['emp_id'];
    $date = $_POST['date'];
    $value = floatval($_POST['value']);

    // Check if record exists
    $check = $conn->query("SELECT * FROM attendance WHERE Employee_ID = '$emp_id' AND date = '$date'");
    if ($check->num_rows > 0) {
        $sql = "UPDATE attendance SET deduction = $value WHERE Employee_ID = '$emp_id' AND date = '$date'";
    } else {
        $sql = "INSERT INTO attendance (Employee_ID, date, deduction) VALUES ('$emp_id', '$date', $value)";
    }

    if ($conn->query($sql)) {
        echo "success";
    } else {
        echo "error: " . $conn->error;
    }
}
?>

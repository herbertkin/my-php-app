<?php
include 'db_connect.php';

// Retrieve POST values
$employee_id = $_POST['Employee_ID'] ?? $_POST['employee_id'] ?? null;
$date = $_POST['date'] ?? null;
$deduction = $_POST['deduction'] ?? 0;
$status = $_POST['status'] ?? '';
$remarks = $_POST['remarks'] ?? '';

if (!$employee_id || !$date) {
    die("Missing employee ID or date.");
}

// Check if record exists
$stmt = $conn->prepare("SELECT recid FROM attendance WHERE employee_id = ? AND date = ?");
$stmt->bind_param("is", $employee_id, $date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update
    $update = $conn->prepare("UPDATE attendance SET status = ?, remarks = ?, deduction = ? WHERE employee_id = ? AND date = ?");
    $update->bind_param("ssdss", $status, $remarks, $deduction, $employee_id, $date);
    $update->execute();
} else {
    // Insert
    $insert = $conn->prepare("INSERT INTO attendance (employee_id, date, status, remarks, deduction) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("isssd", $employee_id, $date, $status, $remarks, $deduction);
    $insert->execute();
}

header("Location: new_indexcal.php");
exit;
?>

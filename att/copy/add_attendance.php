<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $Employee_ID = $_POST['Employee_ID'];
  $Full_name = $_POST['Full_name'];
  $date = $_POST['date'];
  $deduction = $_POST['deduction'];

  $stmt = $conn->prepare("INSERT INTO attendance (Employee_ID, Full_name, date, deduction) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("isss", $Employee_ID, $Full_name, $date, $deduction);
  if ($stmt->execute()) {
    header("Location: index.php");
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }
}
?>

<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['attendance_id'];
  $Employee_ID = $_POST['Employee_ID'];
  $Full_name = $_POST['Full_name'];
  $date = $_POST['date'];
  $deduction = $_POST['deduction'];

  $stmt = $conn->prepare("UPDATE attendance SET Employee_ID = ?, Full_name = ?, date = ?, deduction = ? WHERE id = ?");
  $stmt->bind_param("isssi", $Employee_ID, $Full_name, $date, $deduction, $id);
  if ($stmt->execute()) {
    header("Location: index.php");
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }
}
?>

<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['recid'];
    $emp_id = $_POST['Employee_ID'];
    $user_name = $_POST['user_name'];
    $date = $_POST['date'];
    $deduction = $_POST['deduction'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks']; // Optional if you're using it

    $sql = "UPDATE attendance SET Employee_ID=?, user_name=?, date=?, status=?, remarks=?, deduction=? WHERE recid=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssdi", $emp_id, $user_name, $date, $status, $remarks, $deduction, $id);
    $stmt->execute();

    header("Location: ".$_SERVER['HTTP_REFERER']);
    exit;
}

?>

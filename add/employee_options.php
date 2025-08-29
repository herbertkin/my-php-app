<?php
include 'db_connect.php';

$res = $conn->query("SELECT Employee_ID, user_name FROM employees");
while ($row = $res->fetch_assoc()) {
    echo "<option value='{$row['Employee_ID']}'>{$row['Employee_ID']} - {$row['user_name']}</option>";
}
?>

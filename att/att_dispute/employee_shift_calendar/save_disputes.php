<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dispute'])) {
    foreach ($_POST['dispute'] as $employee_id => $ranges) {
        foreach ($ranges as $range_key => $message) {
            $message = trim($message);
            if (!empty($message)) {
                $stmt = $conn->prepare("INSERT INTO disputes (employee_id, range_key, message) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $employee_id, $range_key, $message);
                $stmt->execute();
            }
        }
    }
    header("Location: disputes_view.php?status=success");
    exit;
}
?>
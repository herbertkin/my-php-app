<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dispute'])) {
    foreach ($_POST['dispute'] as $recid => $dispute_entries) {
        foreach ($dispute_entries as $range_key => $message) {
            $message = trim($message); // Remove spaces
            $range_key = $conn->real_escape_string($range_key);
            $recid = $conn->real_escape_string($recid);

            $check_sql = "SELECT * FROM disputes WHERE employee_recid = '$recid' AND range_key = '$range_key'";
            $check_res = $conn->query($check_sql);

            if ($check_res->num_rows > 0) {
                if (!empty($message)) {
                    // Update
                    $message = $conn->real_escape_string($message);
                    $update_sql = "UPDATE disputes SET message = '$message' WHERE employee_recid = '$recid' AND range_key = '$range_key'";
                    $conn->query($update_sql);
                } else {
                    // Delete if message is now empty
                    $delete_sql = "DELETE FROM disputes WHERE employee_recid = '$recid' AND range_key = '$range_key'";
                    $conn->query($delete_sql);
                }
            } else {
                if (!empty($message)) {
                    // Insert
                    $message = $conn->real_escape_string($message);
                    $insert_sql = "INSERT INTO disputes (employee_recid, range_key, message) VALUES ('$recid', '$range_key', '$message')";
                    $conn->query($insert_sql);
                }
            }
        }
    }
}

header("Location: new_indexcal.php?status=success");
exit;
?>

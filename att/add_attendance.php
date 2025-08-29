<?php
include 'db_connect.php';

date_default_timezone_set('Asia/Manila');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $deduction = trim($_POST['deduction'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $remarks = trim($_POST['remarks'] ?? '');
    $date = trim($_POST['date'] ?? '');

    if (empty($user_name) || empty($date)) {
        die("Error: 'user_name' and 'date' are required fields.");
    }

    // Get current time in 12-hour format with AM/PM
    $current_time = date('h:i A'); // Example: 02:45 PM

    echo "<pre>";
    echo "Submitted Data:\n";
    print_r($_POST);
    echo "Current Time (12-hour): $current_time\n";
    echo "</pre>";

    $stmt = $conn->prepare("SELECT Employee_ID FROM employees WHERE user_name = ?");
    $stmt->bind_param("s", $user_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $Employee_ID = $row['Employee_ID'];

        //$status = "Present";

        $insert = $conn->prepare("INSERT INTO attendance (Employee_ID, user_name, date, time, deduction, status, remarks) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("issssss", $Employee_ID, $user_name, $date, $current_time, $deduction, $status, $remarks);

        if ($insert->execute()) {
            echo "Insert successful. Redirecting...";
            header("Location: index.php");
            exit();
        } else {
            echo "Insert Error: " . $insert->error;
        }
    } else {
        echo "Error: Username '$user_name' not found in employees table.";
    }
}
?>

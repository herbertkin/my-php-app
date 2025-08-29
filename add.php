<?php
include 'db_connect.php';

// Get arrays from POST
$employee_ids = $_POST['Employee_ID'];
$full_names = $_POST['Full_name'];
$user_names = $_POST['user_name'];
$teams = $_POST['team'];

// Prepare the SQL statement
$stmt = $conn->prepare("INSERT INTO employees (Employee_ID, Full_name, user_name,  team) VALUES (?, ?, ?, ?)");

for ($i = 0; $i < count($employee_ids); $i++) {
    // Skip empty rows (optional)
    if (empty($employee_ids[$i]) || empty($full_names[$i])) {
        continue;
    }

    // Sanitize inputs
    $id = $conn->real_escape_string($employee_ids[$i]);
    $name = $conn->real_escape_string($full_names[$i]);
    $user = $conn->real_escape_string($user_names[$i]);
 
    $team = $conn->real_escape_string($teams[$i]);

    // Bind and execute
    $stmt->bind_param("ssss", $id, $name, $user, $team);
    $stmt->execute();
}

$stmt->close();
$conn->close();

// Redirect with success flag
header("Location: index2.php?added=1");
exit;

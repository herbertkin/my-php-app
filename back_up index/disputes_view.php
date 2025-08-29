<?php 
include 'db_connect.php';

$sql = "SELECT d.*, e.Full_name, e.team 
        FROM disputes d 
        JOIN employees e ON d.employee_recid = e.recid 
        ORDER BY d.submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submitted Disputes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head> 
<body class="p-4">
<div class="container">
    <h3 class="mb-3">Submitted Disputes</h3>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success">Disputes submitted successfully!</div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>Team</th>
                <th>Range Key</th>
                <th>Dispute Message</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['Full_name']) ?></td>
                <td><?= htmlspecialchars($row['team']) ?></td>
                <td><?= htmlspecialchars($row['range_key']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                <td><?= $row['submitted_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
<button type="submit" class="btn btn-primary mt-3">Submit Disputes</button>
</html>

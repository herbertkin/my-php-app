<?php
include 'db_connect.php';

$search = isset($_POST['search']) ? $conn->real_escape_string($_POST['search']) : '';

$query = "SELECT * FROM attendance";
if ($search !== '') {
    $query .= " WHERE user_name LIKE '%$search%' OR team LIKE '%$search%' OR date LIKE '%$search%'";
}
$query .= " ORDER BY date DESC";

$result = $conn->query($query);
?>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th><th>Employee ID</th><th>Name</th>
      <th>Deduction</th><th>Status</th><th>Remarks</th>
      <th>Date</th><th>Time</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['recid'] ?></td>
        <td><?= $row['Employee_ID'] ?></td>
        <td><?= $row['user_name'] ?></td>
        <td><?= $row['deduction'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['remarks'] ?></td>
        <td><?= $row['date'] ?></td>
        <td><?= $row['time'] ?></td>
        <td>
          <button class="btn btn-sm btn-warning" onclick='populateEditModal(<?= json_encode($row) ?>)'>Edit</button>
          <a href="delete_attendance.php?id=<?= $row['recid'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="9" class="text-center">No records found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

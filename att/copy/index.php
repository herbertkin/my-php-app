<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2 class="mb-4">Attendance Management</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addAttendanceModal">Add Attendance</button>

    <?php
    $result = $conn->query("SELECT * FROM attendance ORDER BY date DESC");
    ?>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Employee ID</th><th>Name</th><th>Date</th><th>Deduction</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['Employee_ID'] ?></td>
          <td><?= $row['Full_name'] ?></td>
          <td><?= $row['date'] ?></td>
          <td><?= $row['deduction'] ?></td>
          <td>
            <button class="btn btn-sm btn-warning" onclick='populateEditModal(<?= json_encode($row) ?>)'>Edit</button>
            <a href="delete_attendance.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

<?php include 'modals.php'; ?>

<script>
document.getElementById('emp_name')?.addEventListener('change', function () {
  const empId = this.options[this.selectedIndex].getAttribute('data-id');
  document.getElementById('emp_id').value = empId;
});
document.getElementById('edit_emp_name')?.addEventListener('change', function () {
  const empId = this.options[this.selectedIndex].getAttribute('data-id');
  document.getElementById('edit_emp_id').value = empId;
});
function populateEditModal(attendance) {
  document.getElementById('edit_attendance_id').value = attendance.id;
  document.getElementById('edit_emp_name').value = attendance.Full_name;
  document.getElementById('edit_emp_id').value = attendance.Employee_ID;
  document.getElementById('edit_date').value = attendance.date;
  document.getElementById('edit_deduction').value = attendance.deduction;
  new bootstrap.Modal(document.getElementById('editAttendanceModal')).show();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include 'db_connect.php';

// Initialize search variables
$search = $_POST['search'] ?? '';
$searchDate = $_POST['search_date'] ?? '';

// Prepare SQL with filters if set
$sql = "SELECT * FROM attendance WHERE 1=1 ";
$params = [];

if (!empty($search)) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (user_name LIKE '%$search_escaped%' OR Employee_ID LIKE '%$search_escaped%') ";
}

if (!empty($searchDate)) {
    $searchDate_escaped = $conn->real_escape_string($searchDate);
    $sql .= " AND date = '$searchDate_escaped' ";
}

$sql .= " ORDER BY date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Attendance Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-4">
  <div class="container">
    <h2 class="mb-4">Attendance Management</h2>
    
    <form action="index.php" method="POST" class="mb-2 d-flex align-items-center gap-2 flex-wrap">
      <input 
        type="text" 
        name="search" 
        class="form-control" 
        placeholder="Search by name or team..." 
        value="<?= htmlspecialchars($search) ?>" 
        style="max-width: 300px;"
      />

      <input 
        type="date" 
        name="search_date" 
        class="form-control" 
        value="<?= htmlspecialchars($searchDate) ?>" 
        style="max-width: 180px;"
      />

      <button type="submit" class="btn btn-primary">Search</button>

      <div class="btn-group ms-2">
        <button 
          type="button" 
          class="btn btn-secondary dropdown-toggle" 
          data-bs-toggle="dropdown" 
          aria-expanded="false"
        >
          Actions
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="http://localhost/att_new/new_indexcal.php/">Records</a></li>
          <li><a class="dropdown-item" href="http://localhost/att_new/index2.php">Add Employee</a></li>
        </ul>
      </div>
    </form>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addAttendanceModal">Add Attendance</button>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Employee ID</th><th>Name</th>
          <th>Deduction</th><th>Status</th><th>Remarks</th>
          <th>Date</th><th>Time</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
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
      </tbody>
    </table>
  </div>

<?php include 'modals.php'; ?>

<script>
document.getElementById('emp_name')?.addEventListener('change', function () {
  const empId = this.options[this.selectedIndex].getAttribute('data-recid');
  document.getElementById('emp_id').value = empId;
});
document.getElementById('edit_emp_name')?.addEventListener('change', function () {
  const empId = this.options[this.selectedIndex].getAttribute('data-recid');
  document.getElementById('edit_emp_id').value = empId;
});
function populateEditModal(attendance) {
  document.getElementById('edit_attendance_id').value = attendance.recid;
  document.getElementById('edit_emp_name').value = attendance.user_name;
  document.getElementById('edit_emp_id').value = attendance.Employee_ID;
  document.getElementById('edit_date').value = attendance.date;
  document.getElementById('edit_deduction').value = attendance.deduction;
  document.getElementById('edit_remarks').value = attendance.remarks;
  document.getElementById('edit_status').value = attendance.status;

  new bootstrap.Modal(document.getElementById('editAttendanceModal')).show();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

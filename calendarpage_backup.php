<?php
include 'db_connect.php';

// Pagination
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search query (optional)
$search = isset($_POST['search']) ? $conn->real_escape_string($_POST['search']) : '';
$where = $search ? "WHERE Full_name LIKE '%$search%' OR team LIKE '%$search%'" : '';

// Fetching employees with pagination and search
$sql = "SELECT * FROM employees $where ORDER BY team ASC, Employee_ID ASC, Full_name DESC LIMIT $start, $limit";
$res = $conn->query($sql);

// Total records
$total_sql = "SELECT COUNT(*) FROM employees $where";
$total_res = $conn->query($total_sql);
$total_records = $total_res->fetch_row()[0];
$total_pages = ceil($total_records / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3>Employees</h3>
    <form action="index.php" method="POST" class="mb-2">
        <input type="text" name="search" class="form-control d-inline-block w-50" placeholder="Search by name or team..." value="<?= $search ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    
    <!--<a href="export.php" class="btn btn-success mb-2">Export to Excel</a> -->
    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Employee</button>
    
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>ID</th><th>Full Name</th><th>User Name</th><th>Team</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $row['Employee_ID'] ?></td>
                <td><?= $row['Full_name'] ?></td>
                <td><?= $row['user_name'] ?></td>
                <td><?= $row['team'] ?></td>
                <td>
                    <button class="btn btn-sm btn-warning editBtn" data-id="<?= $row['Employee_ID'] ?>" data-name="<?= $row['Full_name'] ?>"data-user_name="<?= $row['user_name'] ?>" data-team="<?= $row['team'] ?>" data-bs-toggle="modal" data-bs-target="#editModal">Edit</button>
                    <a href="delete.php?id=<?= $row['Employee_ID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
            </li>
        </ul>
    </nav>
</div>

 
<!--Add Modal 
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="add.php" method="POST" class="modal-content">
      <div class="modal-header"><h5>Add Employee</h5></div>
      <div class="modal-body">
        <input type="text" name="Employee_ID" class="form-control" placeholder="Employee_ID" required>
        <input type="text" name="Full_name" class="form-control mb-2" placeholder="Full Name" required>
        <input type="text" name="user_name" class="form-control" placeholder="user_name" required> 
        <input type="text" name="team" class="form-control" placeholder="Team" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Add</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>-->
 <div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form action="add.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Employees</h5>
      </div>
      <div class="modal-body">
        <div id="employee-rows">
          <div class="row g-2 mb-3 employee-row">
            <div class="col-md-3">
              <input type="text" name="Employee_ID[]" class="form-control" placeholder="Employee_ID" required>
            </div>
            <div class="col-md-3">
             <input type="text" name="Full_name[]" class="form-control mb-2" placeholder="Full Name" >
            </div>
            <div class="col-md-3">
              <input type="text" name="user_name[]" class="form-control" placeholder="user_name" > 
            </div>
            <div class="col-md-3">
              <input type="text" name="team[]" class="form-control" placeholder="Team" required>
            </div>
          </div>
        </div>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addEmployeeRow()">+ Add Row</button>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Add All</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function addEmployeeRow() {
    const container = document.getElementById('employee-rows');
    const row = document.querySelector('.employee-row').cloneNode(true);

    // Clear input values
    row.querySelectorAll('input').forEach(input => input.value = '');

    container.appendChild(row);
}
</script>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="edit.php" method="POST" class="modal-content">
      <div class="modal-header"><h5>Edit Employee</h5></div>
      <div class="modal-body">
        <input type="hidden" name="original_id" id="original_id">
        <input type="text" name="Employee_ID" id="edit_id" class="form-control mb-2" >
        <input type="text" name="Full_name" id="edit_name" class="form-control mb-2" >
        <input type="text" name="user_name" id="edit_user_name" class="form-control" required>
        <select name="team" id="edit_team" class="form-control" required>
          <option value="">-- Select Team --</option>
          <option value="AMZ">AMZ</option>
          <option value="CCP">CCP</option>
          <option value="YFE">YFE</option>
          <option value="Pricing">Pricing</option>
          <option value="Uphil">Uphil</option>
          <option value="QMIT">QMIT</option>
        
        </select>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-warning">Update</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('original_id').value = btn.dataset.id; // keep original ID
        document.getElementById('edit_name').value = btn.dataset.name;
        document.getElementById('edit_user_name').value = btn.dataset.user_name;
        document.getElementById('edit_team').value = btn.dataset.team;
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

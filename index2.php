<?php
include 'db_connect.php';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_POST['search']) ? $conn->real_escape_string($_POST['search']) : '';
$where = $search ? "WHERE Full_name LIKE '%$search%' OR team LIKE '%$search%' OR position LIKE '%$search%'" : '';

// Fetching employees
$sql = "SELECT * FROM employees $where ORDER BY team ASC, Employee_ID ASC, Full_name DESC LIMIT $start, $limit";
$res = $conn->query($sql);

// Total count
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

    <form method="POST" class="mb-2">
        <input type="text" name="search" class="form-control d-inline-block w-50" placeholder="Search by name, team, or position..." value="<?= $search ?>">
        <button type="submit" class="btn btn-primary">Search</button>

        <div class="btn-group ms-2">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Actions
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="http://localhost/att_new/new_indexcal.php?status=success">Records</a></li>
                <li><a class="dropdown-item" href="http://localhost/att_new/att/">Add Attendance</a></li>
            </ul>
        </div>
    </form>
    
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Employee</button>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>User Name</th>
                <th>Team</th>
                <th>Actions</th>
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
                    <button class="btn btn-sm btn-warning editBtn" 
                        data-id="<?= $row['Employee_ID'] ?>" 
                        data-name="<?= $row['Full_name'] ?>" 
                        data-user_name="<?= $row['user_name'] ?>" 
                        data-team="<?= $row['team'] ?>" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editModal">Edit</button>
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

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form action="add.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5>Add Employees</h5>
      </div>
      <div class="modal-body">
        <div id="employee-fields">
          <!-- Initial employee input group -->
          <div class="employee-group border rounded p-3 mb-3">
            <h6>Employee</h6>
            <input type="text" name="Employee_ID[]" class="form-control mb-2" placeholder="Employee ID" required>
            <input type="text" name="Full_name[]" class="form-control mb-2" placeholder="Full Name" >
            <input type="text" name="user_name[]" class="form-control mb-2" placeholder="Username" >
            
            <select name="team[]" class="form-control mb-2" required>
              <option value="">-- Select Team --</option>
              <option value="AMZ">AMZ</option>
              <option value="CCP">CCP</option>
              <option value="YFE">YFE</option>
              <option value="Pricing">Pricing</option>
              <option value="Uphil">Uphil</option>
              <option value="QMIT">QMIT</option>
            </select>
            <button type="button" class="btn btn-danger btn-sm remove-btn d-none">Remove</button>
          </div>
        </div>

        <button type="button" id="addMoreBtn" class="btn btn-secondary">+ Add More</button>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Add Employees</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>


<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="edit.php" method="POST" class="modal-content">
      <div class="modal-header"><h5>Edit Employee</h5></div>
      <div class="modal-body">
        <input type="hidden" name="original_id" id="original_id">
        <input type="text" name="Employee_ID" id="edit_id" class="form-control mb-2">
        <input type="text" name="Full_name" id="edit_name" class="form-control mb-2">
        <input type="text" name="user_name" id="edit_user_name" class="form-control mb-2">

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

<!-- Scripts -->
<script>
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('original_id').value = btn.dataset.id;
        document.getElementById('edit_name').value = btn.dataset.name;
        document.getElementById('edit_user_name').value = btn.dataset.user_name;
        document.getElementById('edit_team').value = btn.dataset.team;
        
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>
document.getElementById('addMoreBtn').addEventListener('click', function () {
    const container = document.getElementById('employee-fields');
    const clone = container.querySelector('.employee-group').cloneNode(true);

    // Clear the cloned input values
    clone.querySelectorAll('input').forEach(input => input.value = '');
    clone.querySelector('select').selectedIndex = 0;

    // Show the remove button
    const removeBtn = clone.querySelector('.remove-btn');
    removeBtn.classList.remove('d-none');
    removeBtn.addEventListener('click', function () {
        clone.remove();
    });

    container.appendChild(clone);
});
</script>

</body>
</html>
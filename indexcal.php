<?php
include 'db_connect.php';

function getDateRange($start, $end) {
    $dates = [];
    $current = strtotime($start); 
    $end = strtotime($end);
    while ($current <= $end) {
        $dates[] = date("Y-m-d", $current);
        $current = strtotime("+1 day", $current);
    }
    return $dates;
}

$start_date = '2025-04-16';
$end_date = '2025-04-30';
$dates = getDateRange($start_date, $end_date);

if (isset($_POST['date_range'])) {
    $date_range = $_POST['date_range'];
    $date_parts = explode(" - ", $date_range);
    $start_date = $date_parts[0];
    $end_date = $date_parts[1];
    $dates = getDateRange($start_date, $end_date);
}

$search_name = isset($_POST['search_name']) ? $_POST['search_name'] : '';

// Employees
$employees = [];
$sql = "SELECT * FROM employees WHERE Full_name LIKE '%$search_name%' ORDER BY team, Full_name";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $employees[$row['team']][] = $row;
}

// Attendance
$attendance = [];
$att_sql = "SELECT * FROM attendance WHERE date BETWEEN '$start_date' AND '$end_date'";
$att_res = $conn->query($att_sql);
while ($row = $att_res->fetch_assoc()) {
    $attendance[$row['Employee_ID']][$row['date']] = $row;
}

// Disputes
$disputes = [];
$dispute_sql = "SELECT employee_recid, range_key, message FROM disputes";
$dispute_res = $conn->query($dispute_sql);
while ($row = $dispute_res->fetch_assoc()) {
    $disputes[$row['employee_recid']][$row['range_key']] = $row['message'];
}

$dispute_indexes = [];
foreach ($dates as $i => $date) {
    $day = date('d', strtotime($date));
    $month = date('m', strtotime($date));
    $year = date('Y', strtotime($date));
    $last_day = date('d', strtotime("last day of $year-$month-01"));
    if ($day == '15' || $day == $last_day) {
        $dispute_indexes[] = $i;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Employee Shift Calendar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        .header-dark { background-color: #343a40; color: white; text-align: center; }
        .bg-day { background-color: #ffffcc; text-align: center; cursor: pointer; }
        input.dispute-input { width: 80px; padding: 5px 8px; font-size: 0.9rem; }
    </style>
</head>
<body class="p-4">
<div class="container-fluid">
    <h3>Employee Shift Calendar (<?= date('F j, Y', strtotime($start_date)); ?> - <?= date('F j, Y', strtotime($end_date)); ?>)</h3>

    <form method="POST" class="mb-3">
        <select name="date_range" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
          <option value="2025-01-01 - 2025-01-15" <?= $start_date == '2025-01-01' ? 'selected' : '' ?>>January 1 - January 15</option>
            <option value="2025-01-16 - 2025-01-31" <?= $start_date == '2025-01-16' ? 'selected' : '' ?>>January 16 - January 30</option>
            <option value="2025-02-01 - 2025-02-15" <?= $start_date == '2025-02-01' ? 'selected' : '' ?>>Febuary 1 - Febuary 15</option>
            <option value="2025-02-16 - 2025-02-28" <?= $start_date == '2025-02-16' ? 'selected' : '' ?>>Febuary 16 - Febuary 30</option>
            <option value="2025-03-01 - 2025-03-15" <?= $start_date == '2025-03-01' ? 'selected' : '' ?>>March 1 - March 15</option>
            <option value="2025-03-16 - 2025-03-31" <?= $start_date == '2025-03-16' ? 'selected' : '' ?>>March 16 - March 30</option>
            <option value="2025-04-01 - 2025-04-15" <?= $start_date == '2025-04-01' ? 'selected' : '' ?>>April 1 - April 15</option>
            <option value="2025-04-16 - 2025-04-30" <?= $start_date == '2025-04-16' ? 'selected' : '' ?>>April 16 - April 30</option>
             <option value="2025-05-01 - 2025-05-15" <?= $start_date == '2025-05-01' ? 'selected' : '' ?>>May 1 - May 15</option>
            <option value="2025-05-16 - 2025-05-31" <?= $start_date == '2025-05-16' ? 'selected' : '' ?>>May 16 - May 30</option>
            <!-- Add other date ranges if needed -->
        </select>
        <input type="text" name="search_name" class="form-control d-inline-block w-50 ms-2" placeholder="Search by name..." value="<?= htmlspecialchars($search_name) ?>" onchange="this.form.submit()">
        
        <div class="btn-group ms-2">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Actions
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="http://localhost/att_new/index2.php?status=success"> Employee Records</a></li>
                <li><a class="dropdown-item" href="http://localhost/att_new/att/">Add Attendance</a></li>
            </ul>
        </div>

    </form>

    <form method="POST" action="save_disputes.php">
        <table class="table table-bordered table-sm">
            <thead>
                <tr class="header-dark">
                    <th>Emp #</th>
                    <th>Team</th>
                    <th>Name</th>
                    <th>Shift</th>
                    <?php foreach ($dates as $i => $date): ?>
                        <th><?= date('d', strtotime($date)) ?><br><?= date('M', strtotime($date)) ?></th>
                        <?php if (in_array($i, $dispute_indexes)): ?>
                            <th>Dispute</th>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($employees as $team => $members): ?>
                <?php foreach ($members as $emp): ?>
                <tr>
                    <td><?= $emp['Employee_ID'] ?></td>
                    <td><?= $emp['team'] ?></td>
                    <td><?= $emp['Full_name'] ?></td>
                    <td>08:00</td>
                    <?php foreach ($dates as $i => $date): ?>
                        <?php
                        $record = $attendance[$emp['Employee_ID']][$date] ?? null;
                        $deduction = $record['deduction'] ?? '';
                        $remarks = $record['remarks'] ?? '';
                        $status = $record['status'] ?? '';
                        ?>
                        <td class="bg-day attendance-cell"
                            data-employee-id="<?= $emp['Employee_ID'] ?>"
                            data-employee-name="<?= htmlspecialchars($emp['Full_name']) ?>"
                            data-date="<?= $date ?>"
                            data-deduction="<?= $deduction ?>"
                            data-status="<?= $status ?>"
                            data-remarks="<?= htmlspecialchars($remarks) ?>">
                            <?= $deduction !== '' ? number_format($deduction, 0) : '-' ?>
                        </td>

                        <?php if (in_array($i, $dispute_indexes)): ?>
                            <?php
                                $recid = $emp['recid'];
                                $range_key = date('Ymd', strtotime($date));
                                $existing_message = $disputes[$recid][$range_key] ?? '';
                            ?>
                            <td>
                                <input type="text" name="dispute[<?= $recid ?>][<?= $range_key ?>]"
                                       class="dispute-input"
                                       value="<?= htmlspecialchars($existing_message) ?>"
                                       placeholder="Enter dispute" />
                            </td>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-end">
        <button type="submit" class="btn btn-success">Save Disputes</button>
        </div>
    </form>
</div>

<!-- Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editAttendanceForm" method="POST" action="edit_attendance.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Attendance</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="Employee_ID" id="modalEmployeeID">
            <input type="hidden" name="date" id="modalDate">

        <div class="mb-3">
                <label>Name</label>
                <input type="text" id="edit_emp_name" class="form-control" disabled>
            </div> 
            <div class="mb-3">
                <label>Deduction</label>
                <input type="number" step="0.01" name="deduction" id="edit_deduction" class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" id="edit_status" class="form-select">
                    <option value="">Select</option>
                    <option value="Late">Late</option>
                    <option value="OB">OB</option>
                    <option value="Absent">Absent</option>
                    <option value="Leave">Leave</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Remarks</label>
                <input type="text" name="remarks" id="edit_remarks" class="form-control">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = new bootstrap.Modal(document.getElementById('editAttendanceModal'));

    document.querySelectorAll('.attendance-cell').forEach(cell => {
        cell.addEventListener('click', () => {
            document.getElementById('modalEmployeeID').value = cell.dataset.employeeId;
            document.getElementById('modalDate').value = cell.dataset.date;
            document.getElementById('edit_emp_name').value = cell.dataset.employeeName;
            document.getElementById('edit_deduction').value = cell.dataset.deduction || '';
            document.getElementById('edit_status').value = cell.dataset.status || '';
            document.getElementById('edit_remarks').value = cell.dataset.remarks || '';
            modal.show();
        });
    });
});
</script>
</body>
</html>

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
$search_team = isset($_POST['search_team']) ? $_POST['search_team'] : '';

$employees = [];
$sql = "SELECT * FROM employees WHERE Full_name LIKE '%$search_name%' ORDER BY team ASC, Employee_ID ASC, Full_name ASC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $employees[$row['team']][] = $row;
}

// Modified attendance query to sum total deductions per employee per date
$attendance = [];
$att_sql = "
    SELECT Employee_ID, date, 
           SUM(deduction) AS total_deduction, 
           GROUP_CONCAT(status SEPARATOR ', ') AS statuses,
           GROUP_CONCAT(remarks SEPARATOR ' | ') AS remarks_list
    FROM attendance
    WHERE date BETWEEN '$start_date' AND '$end_date'
    GROUP BY Employee_ID, date
";
$att_res = $conn->query($att_sql);
while ($row = $att_res->fetch_assoc()) {
    $attendance[$row['Employee_ID']][$row['date']] = [
        'deduction' => $row['total_deduction'],
        'remarks' => $row['remarks_list'],
        'status' => $row['statuses']
    ];
}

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
        .text-white.bg-danger { background-color: #dc3545 !important; }
        .text-white.bg-primary { background-color: #0d6efd !important; }
        .bg-purple { background-color: #6f42c1 !important; /* Bootstrap purple */}
       .bg-violet { background-color: #8e44ad !important; /* Custom violet */}
       body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h3 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #343a40;
}

.table {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
}

.header-dark th {
    background-color: #343a40;
    color: #ffffff;
    font-size: 14px;
    padding: 10px;
}

.table td, .table th {
    vertical-align: middle;
    font-size: 13px;
}

.bg-day {
    background-color: #fffbe6;
    text-align: center;
    cursor: pointer;
    transition: background-color 0.2s;
}

.bg-day:hover {
    background-color: #f0e68c;
}

input.dispute-input {
    width: 100%;
    font-size: 13px;
    padding: 4px 6px;
    border-radius: 4px;
    border: 1px solid #ced4da;
}

.form-select, .form-control {
    font-size: 14px;
}

.btn-group .btn {
    font-size: 14px;
}

.modal-content {
    border-radius: 10px;
}

.modal-header, .modal-footer {
    border: none;
    background-color: #f1f3f5;
}

.modal-title {
    font-weight: 600;
}

.modal-body label {
    font-weight: 500;
}

    </style>
</head>
<body class="p-4">
<div class="container-fluid">
    <h3>Employee Shift Calendar (<?= date('F j, Y', strtotime($start_date)); ?> - <?= date('F j, Y', strtotime($end_date)); ?>)</h3>

    <form method="POST" class="mb-3">
        <select name="date_range" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
            <option value="2025-04-01 - 2025-04-15" <?= $start_date == '2025-04-01' ? 'selected' : '' ?>>April 1 - April 15</option>
            <option value="2025-04-16 - 2025-04-30" <?= $start_date == '2025-04-16' ? 'selected' : '' ?>>April 16 - April 30</option>
            <option value="2025-05-01 - 2025-05-15" <?= $start_date == '2025-05-01' ? 'selected' : '' ?>>May 1 - May 15</option>
            <option value="2025-05-16 - 2025-05-31" <?= $start_date == '2025-05-16' ? 'selected' : '' ?>>May 16 - May 31</option>
            <option value="2025-06-01 - 2025-06-15" <?= $start_date == '2025-06-01' ? 'selected' : '' ?>>June 1 - June 15</option>
            <option value="2025-06-16 - 2025-06-30" <?= $start_date == '2025-06-16' ? 'selected' : '' ?>>June 16 - June 30</option>
        </select>
        <input type="text" name="search_name" class="form-control d-inline-block w-50 ms-2" placeholder="Search by name..." value="<?= htmlspecialchars($search_name) ?>" onchange="this.form.submit()">

        <div class="btn-group ms-2">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                Actions
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="http://localhost/att_new/index2.php?status=success">Employee Records</a></li>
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
                            <td><?= htmlspecialchars($emp['team']) ?></td>
                            <td><?= htmlspecialchars($emp['Full_name']) ?></td>
                            <td>08:00</td>
                            <?php foreach ($dates as $i => $date): ?>
                                <?php
                                $record = $attendance[$emp['Employee_ID']][$date] ?? null;
                                $deduction = $record['deduction'] ?? '';
                                $remarks = $record['remarks'] ?? '';
                                $status = $record['status'] ?? '';

                                $status_class = 'bg-day';

                            switch (strtolower($status)) {
                                case 'absent':
                                    $status_class = 'text-black bg-danger'; 
                                    break;
                                case 'sl (paid)':
                                    $status_class = 'text-white bg-success'; 
                                    break;
                                case 'sl (unpaid)':
                                    $status_class = 'text-black bg-success'; 
                                    break;

                                case 'vl (paid)':
                                    $status_class = 'text-white bg-primary'; 
                                    break;
                                case 'vl (unpaid)':
                                    $status_class = 'text-black bg-primary'; 
                                    break;
                                case 'maternity':
                                case 'paternity':
                                    $status_class = 'text-white bg-purple'; 
                                    break;
                                case 'magnacarta':
                                    $status_class = 'text-white bg-violet'; 
                                    break;
                                default:
                                    $status_class = 'bg-day';
                                    break;
                            }
                                ?>
                                <td class="<?= $status_class ?> attendance-cell"
                                    data-bs-toggle="tooltip"
                                    data-bs-html="true"
                                    title="Date: <?= $date ?><br>Status: <?= htmlspecialchars($status) ?: 'N/A' ?><br>Remarks: <?= htmlspecialchars($remarks) ?: 'N/A' ?>"
                                    data-employee-id="<?= $emp['Employee_ID'] ?>"
                                    data-employee-name="<?= htmlspecialchars($emp['Full_name']) ?>"
                                    data-date="<?= $date ?>"
                                    data-deduction="<?= $deduction ?>"
                                    data-status="<?= htmlspecialchars($status) ?>"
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
    <form id="editAttendanceForm" method="POST" action="new_edit_attendance.php">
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
                    <option value="">Select status</option>
                    <option value="Late">Late</option>
                    <option value="OB">OB</option>
                    <option value="Absent">Absent</option>
                    <option value="SL (Paid)">SL (Paid)</option>
                    <option value="SL (Unpaid)">SL (Unpaid)</option>
                    <option value="VL (Paid)">VL (Paid)</option>
                    <option value="VL (Unpaid)">VL (Unpaid)</option>
                    <option value="Maternity">Maternity</option>
                    <option value="Paternity">Paternity</option>
                    <option value="MagnaCarta">MagnaCarta</option>
              </select>
                </select>
            </div>

            <div class="mb-3">
                <label>Remarks</label>
                <textarea name="remarks" id="edit_remarks" class="form-control"></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const tooltipTriggerList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')]
    tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));

    // Click cell to open edit modal
    document.querySelectorAll('.attendance-cell').forEach(cell => {
        cell.addEventListener('click', () => {
            const empId = cell.getAttribute('data-employee-id');
            const empName = cell.getAttribute('data-employee-name');
            const date = cell.getAttribute('data-date');
            const deduction = cell.getAttribute('data-deduction');
            const status = cell.getAttribute('data-status');
            const remarks = cell.getAttribute('data-remarks');

            document.getElementById('modalEmployeeID').value = empId;
            document.getElementById('modalDate').value = date;
            document.getElementById('edit_emp_name').value = empName;
            document.getElementById('edit_deduction').value = deduction;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_remarks').value = remarks;

            const editModal = new bootstrap.Modal(document.getElementById('editAttendanceModal'));
            editModal.show();
        });
    });
</script>
</body>
</html>
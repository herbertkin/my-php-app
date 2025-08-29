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

// Default: Last two weeks of April
$start_date = '2025-04-16';
$end_date = '2025-04-30';
$dates = getDateRange($start_date, $end_date);

// Check if date filter is applied and update $start_date and $end_date
if (isset($_POST['date_range'])) {
    $date_range = $_POST['date_range'];
    $date_parts = explode(" - ", $date_range);
    $start_date = $date_parts[0];
    $end_date = $date_parts[1];
    $dates = getDateRange($start_date, $end_date);
}

// Fetch employees
$employees = [];
$search_name = isset($_POST['search_name']) ? $_POST['search_name'] : '';
$sql = "SELECT * FROM employees WHERE Full_name LIKE '%$search_name%' ORDER BY team, Full_name";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $employees[$row['team']][] = $row;
}

// Fetch attendance and sum deductions for each employee per date
$attendance = [];
$att_sql = "SELECT Employee_ID, date, SUM(deduction) AS total_deduction 
            FROM attendance 
            WHERE date BETWEEN '$start_date' AND '$end_date' 
            GROUP BY Employee_ID, date";
$att_res = $conn->query($att_sql);
while ($row = $att_res->fetch_assoc()) {
    $attendance[$row['Employee_ID']][$row['date']] = $row['total_deduction'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Shift Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-dark { background-color: #343a40; color: white; text-align: center; }
        .bg-team { background-color: #a5d1ff; font-weight: bold; }
        .bg-day { background-color: #ffffcc; text-align: center; }
    </style>
</head>
<body class="p-4">
    <div class="container-fluid">
        <h3>Employee Shift Calendar (<?php echo date('F j, Y', strtotime($start_date)); ?> - <?php echo date('F j, Y', strtotime($end_date)); ?>)</h3>
        
        <!-- Filter by Date Range -->
        <form method="POST">
            <div class="my-3">
                <select name="date_range" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
                    <option value="2025-01-01 - 2025-01-15" <?php echo ($start_date == '2025-01-01' && $end_date == '2025-01-15') ? 'selected' : ''; ?>>January 1 - January 15</option>
                    <option value="2025-01-16 - 2025-01-31" <?php echo ($start_date == '2025-01-16' && $end_date == '2025-01-31') ? 'selected' : ''; ?>>January 16 - January 31</option>
                    <option value="2025-02-01 - 2025-02-15" <?php echo ($start_date == '2025-02-01' && $end_date == '2025-02-15') ? 'selected' : ''; ?>>February 1 - February 15</option>
                    <option value="2025-02-16 - 2025-02-28" <?php echo ($start_date == '2025-02-16' && $end_date == '2025-02-28') ? 'selected' : ''; ?>>February 16 - February 28</option>
                    <option value="2025-03-01 - 2025-03-15" <?php echo ($start_date == '2025-03-01' && $end_date == '2025-03-15') ? 'selected' : ''; ?>>March 1 - March 15</option>
                    <option value="2025-03-16 - 2025-03-31" <?php echo ($start_date == '2025-03-16' && $end_date == '2025-03-31') ? 'selected' : ''; ?>>March 16 - March 31</option>
                    <option value="2025-04-01 - 2025-04-15" <?php echo ($start_date == '2025-04-01' && $end_date == '2025-04-15') ? 'selected' : ''; ?>>April 1 - April 15</option>
                    <option value="2025-04-16 - 2025-04-31" <?php echo ($start_date == '2025-04-16' && $end_date == '2025-04-31') ? 'selected' : ''; ?>>April 16 - April 31</option>
                    <option value="2025-05-01 - 2025-05-15" <?php echo ($start_date == '2025-05-01' && $end_date == '2025-05-15') ? 'selected' : ''; ?>>May 1 - May 15</option>
                    <option value="2025-05-16 - 2025-05-31" <?php echo ($start_date == '2025-05-16' && $end_date == '2025-05-31') ? 'selected' : ''; ?>>May 16 - May 31</option>

                </select>

                <input type="text" name="search_name" class="form-control d-inline-block w-50 ms-2" placeholder="Search by name..." value="<?php echo $search_name; ?>" onchange="this.form.submit()">
            </div>
        </form>

        <table class="table table-bordered table-sm">
            <thead>
                <tr class="header-dark">
                    <th>Emp #</th>
                    <th>Team</th>
                    <th>Name</th>
                    <th>Shift</th>
                    <?php foreach ($dates as $date): ?>
                        <th><?= date('d', strtotime($date)) ?><br><?= date('M', strtotime($date)) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($employees as $team => $members): ?>
                <!--<tr class="bg-team"><td colspan="<?= count($dates) + 4 ?>">▶ Team: <?= $team ?></td></tr> -->
                <?php foreach ($members as $emp): ?>
                <tr>
                    <td><?= $emp['Employee_ID'] ?></td>
                    <td><?= $emp['team'] ?></td>
                    <td><?= $emp['Full_name'] ?></td>
                    <td>08:00</td>
                    <?php foreach ($dates as $date): ?>
                        <td class="bg-day">
                            <?= isset($attendance[$emp['Employee_ID']][$date]) ? number_format($attendance[$emp['Employee_ID']][$date], ) : '-' ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
            </tbody>
        
        </table>
    </div>
</body>
</html>

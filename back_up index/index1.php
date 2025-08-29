<?php
include 'db_connect.php';

// Get selected year and month (or default to current)
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$selectedWeekIndex = isset($_GET['week']) ? (int)$_GET['week'] : 0;

// Get all Sundays of the month
function getSundays($year, $month) {
    $sundays = [];
    $date = new DateTime("$year-$month-01");

    while ($date->format('m') == str_pad($month, 2, '0', STR_PAD_LEFT)) {
        if ($date->format('w') == 0) {
            $sundays[] = clone $date;
        }
        $date->modify('+1 day');
    }

    return $sundays;
}

$sundays = getSundays($year, $month);
$startDate = $sundays[$selectedWeekIndex] ?? $sundays[0];
$endDate = clone $startDate;
$endDate->modify('+6 days');

// Fetch attendance from DB
$sql = "SELECT 
            e.full_name,
            a.Employee_ID,
            a.date,
            a.deduction,
            a.status,
            a.remarks 
        FROM attendance a
        JOIN employees e ON a.Employee_ID = e.Employee_ID
        WHERE a.date BETWEEN ? AND ?";

$stmt = $conn->prepare($sql);
$startStr = $startDate->format('Y-m-d');
$endStr = $endDate->format('Y-m-d');
$stmt->bind_param("ss", $startStr, $endStr);
$stmt->execute();
$result = $stmt->get_result();

$attendanceData = [];
while ($row = $result->fetch_assoc()) {
    $attendanceData[$row['date']][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Weekly Attendance Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .calendar td {
            height: 150px;
            vertical-align: top;
            padding: 5px;
        }
        .calendar .date {
            font-weight: bold;
        }
        .entry {
            font-size: 12px;
            background-color: #f1f1f1;
            margin-bottom: 3px;
            padding: 4px;
            border-radius: 4px;
        }
    </style>
</head>
<body class="container my-4">

    <h3>Attendance: <?php echo $startDate->format('F j') . ' – ' . $endDate->format('F j, Y'); ?></h3>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <label class="form-label">Select Month:</label>
            <select name="month" class="form-select" onchange="this.form.submit()">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= ($m == $month) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-auto">
            <label class="form-label">Select Year:</label>
            <select name="year" class="form-select" onchange="this.form.submit()">
                <?php for ($y = date('Y') - 2; $y <= date('Y') + 1; $y++): ?>
                    <option value="<?= $y ?>" <?= ($y == $year) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-auto">
            <label class="form-label">Select Week:</label>
            <select name="week" class="form-select" onchange="this.form.submit()">
                <?php foreach ($sundays as $i => $sunday): ?>
                    <option value="<?= $i ?>" <?= ($i == $selectedWeekIndex) ? 'selected' : '' ?>>
                        Week of <?= $sunday->format('M j') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <table class="table table-bordered calendar">
        <thead class="table-light">
            <tr>
                <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th>
                <th>Thu</th><th>Fri</th><th>Sat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php
                $weekDate = clone $startDate;
                for ($i = 0; $i < 7; $i++) {
                    $currentDate = $weekDate->format('Y-m-d');
                    echo "<td><div class='date'>" . $weekDate->format('M j') . "</div>";

                    if (isset($attendanceData[$currentDate])) {
                        foreach ($attendanceData[$currentDate] as $entry) {
                            echo "<div class='entry'>";
                            echo "<strong>" . htmlspecialchars($entry['full_name']) . "</strong><br>";
                            echo "₱" . $entry['deduction'] . " – " . $entry['status'];
                            echo "</div>";
                        }
                    }

                    echo "</td>";
                    $weekDate->modify('+1 day');
                }
                ?>
            </tr>
        </tbody>
    </table>

</body>
</html>

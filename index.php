<?php
include __DIR__ . "/session.php";
include __DIR__ . "/functions.php";

/* ADD EMPLOYEE */
if (isset($_POST['add_employee'])) {
    if ($_POST['wage'] >= 10 && $_POST['regular_hours'] <= 60) {
        addEmployee($employees, $_POST['name'], $_POST['wage'], $_POST['regular_hours']);
    }
}

/* ADD OT */
if (isset($_POST['add_overtime'])) {
    if ($_POST['hours'] >= 0 && $_POST['hours'] <= 20) {
        addOvertime($employees, $_POST['ot_name'], $_POST['hours']);
    }
}

/* DELETE OT */
if (isset($_POST['delete_ot'])) {
    deleteLastOvertime($employees, $_POST['delete_name']);
}

/* RESET */
if (isset($_POST['reset'])) {
    $_SESSION['employees'] = [];
}

/* SEARCH */
$search = $_GET['search'] ?? "";
$data = $search ? filterEmployeesByName($employees, $search) : $employees;
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Overtime Tracker</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>⏰Employee Overtime Tracker</h1>
<p class="subtitle">Track overtime hours, calculate premium pay, and view statistics</p>

<div class="container">

<div class="card">
<h2>👤Add Employee</h2>
<form method="POST">
<input name="name" placeholder="Full Name" required>
<input type="number" name="wage" placeholder="Hourly Wage ($10+)" required>
<input type="number" name="regular_hours" placeholder="Regular Hours (0-60)" required>
<button class="btn-blue" name="add_employee">➕Add Employee</button>
</form>
</div>

<div class="card">
<h2>⏰Log Overtime</h2>
<form method="POST">
<select name="delete_name" required>
    <option value="">-- Select employee --</option>
    <?php foreach ($employees as $e): ?>
        <option value="<?= $e['name'] ?>"><?= $e['name'] ?></option>
    <?php endforeach; ?>
</select>
<input type="number" name="hours" placeholder="0-20" required>
<button class="btn-blue" name="add_overtime">📥Add Overtime</button>
</form>
</div>

<div class="card">
<h2>🛠Actions</h2>

<form method="POST">
<button class="btn-red" name="reset">🗑Reset All Data</button>
</form>

<form method="POST">
<select name="delete_name">
<?php foreach ($employees as $e) echo "<option>{$e['name']}</option>"; ?>
</select>
<button class="btn-orange" name="delete_ot">⏮Delete Last OT</button>
</form>

</div>

</div>

</div>

<h2 class="stats-title">📊 Overtime Statistics</h2>

<div class="stats">
<div class="stat-box"><h3><?= count($employees) ?></h3><p>Total Employees</p></div>
<div class="stat-box"><h3><?= maxOvertimeEmployee($employees) ?></h3><p>Most OT</p></div>
<div class="stat-box"><h3>$<?= number_format(averageOvertimePay($employees),2) ?></h3><p>Avg Pay</p></div>
<div class="stat-box"><h3>$<?= number_format(totalOvertimePayout($employees),2) ?></h3><p>Total Payout</p></div>
</div>

<table>
<tr>
<th>Name</th>
<th>Regular Hours</th>
<th>Wage</th>
<th>OT Hours</th>
<th>OT Pay</th>
<th>Total Pay</th>
<th>Logs</th>
</tr>

<?php foreach ($data as $emp): ?>
<tr>
<td><?= $emp['name'] ?></td>
<td><?= $emp['regular_hours'] ?></td>
<td>$<?= $emp['wage'] ?></td>
<td><?= getTotalOvertimeHours($emp) ?></td>
<td>$<?= number_format(getOvertimePay($emp),2) ?></td>
<td>$<?= number_format(getTotalWages($emp),2) ?></td>
<td><?= implode(", ", $emp['overtime_logs']) ?> hrs</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
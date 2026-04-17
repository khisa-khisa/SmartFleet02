<?php
session_start();
require_once "../config/database.php";

/* SECURITY CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

/* STATS QUERIES */
$v = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM vehicles"));
$d = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM drivers"));
$t = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM trips"));

$f = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM fuel"));
$m = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM maintenance"));

$p = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM trips WHERE status='Pending'"));
$o = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM trips WHERE status='Ongoing'"));
$c = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM trips WHERE status='Completed'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartFleet Dashboard</title>

<link rel="stylesheet" href="../assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}
.card {
    padding: 15px;
    background: #fff;
    border-radius: 10px;
}
</style>

</head>

<body>

<div class="sidebar">
    <h2>🚛 SmartFleet</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="../vehicles.php">Vehicles</a>
    <a href="../drivers.php">Drivers</a>
    <a href="../trips.php">Trips</a>
    <a href="../fuel.php">Fuel</a>
    <a href="../maintenance.php">Maintenance</a>
    <a href="../reports/trips_report.php">Reports</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">

<h2>Admin Dashboard</h2>

<!-- MAIN STATS -->
<div class="grid">

<div class="card">🚗 Vehicles <h2><?= $v ?></h2></div>
<div class="card">🧑 Drivers <h2><?= $d ?></h2></div>
<div class="card">🚛 Trips <h2><?= $t ?></h2></div>
<div class="card">⛽ Fuel <h2><?= $f ?></h2></div>

</div>

<!-- EXTRA STATS -->
<div class="grid">

<div class="card">🟡 Pending <h2><?= $p ?></h2></div>
<div class="card">🔵 Ongoing <h2><?= $o ?></h2></div>
<div class="card">🟢 Completed <h2><?= $c ?></h2></div>
<div class="card">🛠 Maintenance <h2><?= $m ?></h2></div>

</div>

<!-- CHART -->
<div class="card">
<h3>System Analytics</h3>
<canvas id="chart"></canvas>
</div>

</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            'Vehicles',
            'Drivers',
            'Trips',
            'Fuel',
            'Maintenance'
        ],
        datasets: [{
            label: 'SmartFleet Overview',
            data: [
                <?= $v ?>,
                <?= $d ?>,
                <?= $t ?>,
                <?= $f ?>,
                <?= $m ?>
            ],
            backgroundColor: [
                '#2563eb',
                '#10b981',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6'
            ]
        }]
    }
});
</script>

</body>
</html>
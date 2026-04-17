<?php
require_once "config/database.php";

/* ADD TRIP (WITH SAFETY CHECKS) */
if (isset($_POST['add'])) {

    $vehicle_id = $_POST['vehicle_id'];
    $driver_id = $_POST['driver_id'];
    $destination = $_POST['destination'];

    // prevent double booking vehicle
    $checkV = mysqli_query($conn,
        "SELECT * FROM trips WHERE vehicle='$vehicle_id' AND status!='Completed'"
    );

    // prevent double booking driver
    $checkD = mysqli_query($conn,
        "SELECT * FROM trips WHERE driver='$driver_id' AND status!='Completed'"
    );

    if (mysqli_num_rows($checkV) > 0 || mysqli_num_rows($checkD) > 0) {
        die("Vehicle or Driver already assigned to active trip");
    }

    $v = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT plate FROM vehicles WHERE id=$vehicle_id"
    ));

    $d = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT name FROM drivers WHERE id=$driver_id"
    ));

    mysqli_query($conn, "INSERT INTO trips (vehicle, driver, destination, status)
    VALUES ('$v[plate]', '$d[name]', '$destination', 'Pending')");
}

/* START */
if (isset($_GET['start'])) {
    mysqli_query($conn,
        "UPDATE trips SET status='Ongoing' WHERE id=$_GET[start]"
    );
}

/* END */
if (isset($_GET['end'])) {
    mysqli_query($conn,
        "UPDATE trips SET status='Completed' WHERE id=$_GET[end]"
    );
}

$result = mysqli_query($conn, "SELECT * FROM trips ORDER BY id DESC");
$vehicles = mysqli_query($conn, "SELECT * FROM vehicles");
$drivers = mysqli_query($conn, "SELECT * FROM drivers");
?>

<!DOCTYPE html>
<html>
<head>
<title>Trips</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="sidebar">
<h2>🚛 SmartFleet</h2>
<a href="admin/dashboard.php">Dashboard</a>
<a href="vehicles.php">Vehicles</a>
<a href="drivers.php">Drivers</a>
<a href="trips.php">Trips</a>
<a href="fuel.php">Fuel</a>
<a href="auth/logout.php">Logout</a>
</div>

<div class="main">

<h2>🚛 Trips</h2>

<div class="card">

<form method="POST">

<select name="vehicle_id">
<?php while($v = mysqli_fetch_assoc($vehicles)) { ?>
<option value="<?= $v['id'] ?>"><?= $v['plate'] ?></option>
<?php } ?>
</select>

<select name="driver_id">
<?php while($d = mysqli_fetch_assoc($drivers)) { ?>
<option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
<?php } ?>
</select>

<input name="destination" placeholder="Destination">

<button name="add">Add Trip</button>

</form>

</div>

<div class="card">

<table>
<tr>
<th>ID</th><th>Vehicle</th><th>Driver</th><th>Destination</th><th>Status</th><th>Action</th>
</tr>

<?php while($t = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['vehicle'] ?></td>
<td><?= $t['driver'] ?></td>
<td><?= $t['destination'] ?></td>
<td><?= $t['status'] ?></td>
<td>
<?php if($t['status']=='Pending'){ ?>
<a href="?start=<?= $t['id'] ?>">Start</a>
<?php } elseif($t['status']=='Ongoing'){ ?>
<a href="?end=<?= $t['id'] ?>">End</a>
<?php } ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
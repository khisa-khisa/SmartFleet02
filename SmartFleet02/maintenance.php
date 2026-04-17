<?php
require_once "config/database.php";

/* ADD MAINTENANCE */
if (isset($_POST['add'])) {

    $vehicle_id = $_POST['vehicle_id'];
    $description = $_POST['description'];
    $cost = $_POST['cost'];

    mysqli_query($conn,
        "INSERT INTO maintenance (vehicle_id, description, cost)
        VALUES ('$vehicle_id','$description','$cost')"
    );
}

/* GET DATA */
$data = mysqli_query($conn,"SELECT * FROM maintenance ORDER BY id DESC");
$vehicles = mysqli_query($conn,"SELECT * FROM vehicles");
?>

<!DOCTYPE html>
<html>
<head>
<title>Maintenance</title>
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
<a href="maintenance.php">Maintenance</a>
<a href="auth/logout.php">Logout</a>
</div>

<div class="main">

<h2>🛠 Maintenance Module</h2>

<div class="card">

<form method="POST">

<select name="vehicle_id">
<?php while($v=mysqli_fetch_assoc($vehicles)){ ?>
<option value="<?= $v['id'] ?>"><?= $v['plate'] ?></option>
<?php } ?>
</select>

<input name="description" placeholder="Description">
<input name="cost" placeholder="Cost">

<button name="add">Add Maintenance</button>

</form>

</div>

<div class="card">

<table>
<tr>
<th>ID</th>
<th>Vehicle</th>
<th>Description</th>
<th>Cost</th>
</tr>

<?php while($m=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $m['id'] ?></td>
<td><?= $m['vehicle_id'] ?></td>
<td><?= $m['description'] ?></td>
<td><?= $m['cost'] ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
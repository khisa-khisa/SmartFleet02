<?php
require_once "config/database.php";

/* -------------------------
   ADD FUEL (SAFE VERSION)
--------------------------*/
if (isset($_POST['add'])) {

    $trip_id = $_POST['trip_id'] ?? null;
    $litres = $_POST['litres'] ?? null;
    $cost = $_POST['cost'] ?? null;

    if (!$trip_id) {
        die("❌ Please select a trip first");
    }

    mysqli_query($conn,
        "INSERT INTO fuel (trip_id, litres, cost)
         VALUES ('$trip_id', '$litres', '$cost')"
    );
}

/* -------------------------
   LOAD ONGOING TRIPS ONLY
--------------------------*/
$trips = mysqli_query($conn,
    "SELECT * FROM trips WHERE status='Ongoing'"
);

/* -------------------------
   LOAD FUEL RECORDS
--------------------------*/
$fuel = mysqli_query($conn,
    "SELECT * FROM fuel ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Fuel Module</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🚛 SmartFleet</h2>

    <a href="admin/dashboard.php">Dashboard</a>
    <a href="vehicles.php">Vehicles</a>
    <a href="drivers.php">Drivers</a>
    <a href="trips.php">Trips</a>
    <a href="fuel.php">Fuel</a>
    <a href="auth/logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>⛽ Fuel Management</h2>

<!-- ADD FUEL -->
<div class="card">

<form method="POST">

<select name="trip_id" required>
    <option value="">Select Trip</option>

    <?php while($t = mysqli_fetch_assoc($trips)) { ?>
        <option value="<?= $t['id'] ?>">
            <?= $t['vehicle'] ?> → <?= $t['destination'] ?>
        </option>
    <?php } ?>

</select>

<input type="number" name="litres" placeholder="Litres" required>
<input type="number" name="cost" placeholder="Cost" required>

<button name="add">Add Fuel</button>

</form>

</div>

<!-- FUEL TABLE -->
<div class="card">

<table>
<tr>
    <th>ID</th>
    <th>Trip ID</th>
    <th>Litres</th>
    <th>Cost</th>
</tr>

<?php while($f = mysqli_fetch_assoc($fuel)) { ?>
<tr>
    <td><?= $f['id'] ?></td>
    <td><?= $f['trip_id'] ?></td>
    <td><?= $f['litres'] ?></td>
    <td><?= $f['cost'] ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
<?php
require_once "config/database.php";

/* -------------------------
   ADD VEHICLE
--------------------------*/
if (isset($_POST['add'])) {

    $plate = $_POST['plate'];
    $model = $_POST['model'];
    $status = $_POST['status'];

    $sql = "INSERT INTO vehicles (plate, model, status)
            VALUES ('$plate', '$model', '$status')";

    mysqli_query($conn, $sql);
}

/* -------------------------
   DELETE VEHICLE
--------------------------*/
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM vehicles WHERE id=$id");
}

/* -------------------------
   UPDATE VEHICLE
--------------------------*/
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $plate = $_POST['plate'];
    $model = $_POST['model'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE vehicles SET
        plate='$plate',
        model='$model',
        status='$status'
        WHERE id=$id
    ");
}

/* -------------------------
   GET SINGLE FOR EDIT
--------------------------*/
$edit = null;
if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $edit = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM vehicles WHERE id=$id")
    );
}

/* -------------------------
   FETCH ALL VEHICLES
--------------------------*/
$result = mysqli_query($conn, "SELECT * FROM vehicles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicles</title>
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

<h2>🚗 Vehicles Module</h2>

<!-- FORM -->
<div class="card">

<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input type="text" name="plate" placeholder="Plate Number"
value="<?= $edit['plate'] ?? '' ?>" required>

<input type="text" name="model" placeholder="Model"
value="<?= $edit['model'] ?? '' ?>" required>

<select name="status">
    <option value="Active" <?= ($edit['status'] ?? '')=='Active'?'selected':'' ?>>Active</option>
    <option value="In Repair" <?= ($edit['status'] ?? '')=='In Repair'?'selected':'' ?>>In Repair</option>
</select>

<button type="submit" name="<?= isset($edit) ? 'update' : 'add' ?>">
    <?= isset($edit) ? 'Update Vehicle' : 'Add Vehicle' ?>
</button>

</form>

</div>

<!-- TABLE -->
<div class="card">

<table>
<tr>
    <th>ID</th>
    <th>Plate</th>
    <th>Model</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['plate'] ?></td>
    <td><?= $row['model'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="?edit=<?= $row['id'] ?>">Edit</a> |
        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this vehicle?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
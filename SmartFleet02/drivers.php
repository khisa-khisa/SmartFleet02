<?php
require_once "config/database.php";

/* ADD */
if (isset($_POST['add'])) {
mysqli_query($conn, "INSERT INTO drivers (name, phone, license_id, status)
VALUES ('$_POST[name]', '$_POST[phone]', '$_POST[license]', '$_POST[status]')");
}

/* DELETE */
if (isset($_GET['delete'])) {
mysqli_query($conn, "DELETE FROM drivers WHERE id=$_GET[delete]");
}

/* UPDATE */
if (isset($_POST['update'])) {
mysqli_query($conn, "UPDATE drivers SET
name='$_POST[name]',
phone='$_POST[phone]',
license_id='$_POST[license]',
status='$_POST[status]'
WHERE id=$_POST[id]");
}

/* EDIT */
$edit = null;
if (isset($_GET['edit'])) {
$edit = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM drivers WHERE id=$_GET[edit]"));
}

/* SEARCH */
$search = "";
if (isset($_GET['search'])) {
$search = $_GET['search'];
$result = mysqli_query($conn,
"SELECT * FROM drivers WHERE name LIKE '%$search%' OR phone LIKE '%$search%'");
} else {
$result = mysqli_query($conn, "SELECT * FROM drivers");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Drivers</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

<h2>🧑 Drivers</h2>

<form method="GET">
<input name="search" placeholder="Search driver">
<button>Search</button>
</form>

<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input name="name" placeholder="Name" value="<?= $edit['name'] ?? '' ?>" required>
<input name="phone" placeholder="Phone" value="<?= $edit['phone'] ?? '' ?>" required>
<input name="license" placeholder="License" value="<?= $edit['license_id'] ?? '' ?>" required>

<select name="status">
<option <?= ($edit['status'] ?? '')=='Available'?'selected':'' ?>>Available</option>
<option <?= ($edit['status'] ?? '')=='Busy'?'selected':'' ?>>Busy</option>
</select>

<button name="<?= $edit ? 'update' : 'add' ?>">
<?= $edit ? 'Update' : 'Add' ?>
</button>

</form>

<table>
<tr>
<th>ID</th><th>Name</th><th>Phone</th><th>License</th><th>Status</th><th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['license_id'] ?></td>
<td><?= $row['status'] ?></td>
<td>
<a href="?edit=<?= $row['id'] ?>">Edit</a> |
<a href="?delete=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
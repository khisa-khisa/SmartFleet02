<?php
require_once "../config/database.php";

$data = mysqli_query($conn, "SELECT * FROM trips ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Trips Report</title>

<style>
body {
    font-family: Arial;
    padding: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #0f172a;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
}

button {
    margin-bottom: 10px;
    padding: 10px;
    background: #2563eb;
    color: white;
    border: none;
    cursor: pointer;
}

@media print {
    button { display: none; }
}
</style>

</head>

<body>

<h2>🚛 Trips Report</h2>

<button onclick="window.print()">🖨 Print Report</button>

<table>
<tr>
<th>ID</th>
<th>Vehicle</th>
<th>Driver</th>
<th>Destination</th>
<th>Status</th>
</tr>

<?php while($t = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['vehicle'] ?></td>
<td><?= $t['driver'] ?></td>
<td><?= $t['destination'] ?></td>
<td><?= $t['status'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
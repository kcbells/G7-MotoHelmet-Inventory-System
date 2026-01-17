<?php
session_start();
if ($_SESSION['role'] !== 'main') {
    header("Location: login.html"); exit();
}
require 'db.php';

$inventory = $conn->query("SELECT * FROM inventory");
$sales = $conn->query("SELECT * FROM sales_transactions");
?>
<h1>Main Dashboard</h1>
<a href="logout.php">Logout</a>

<h2>Inventory</h2>
<table border="1">
<tr><th>Code</th><th>Item</th><th>Desc</th><th>Price</th><th>End Bal</th><th>Branch</th></tr>
<?php while($row = $inventory->fetch_assoc()): ?>
<tr>
<td><?= $row['code_no'] ?></td>
<td><?= $row['item_name'] ?></td>
<td><?= $row['description'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['ending_balance'] ?></td>
<td><?= $row['branch_name'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<h2>Sales</h2>
<table border="1">
<tr><th>Date</th><th>Code</th><th>Item</th><th>Total</th><th>Payments</th><th>Branch</th></tr>
<?php while($row = $sales->fetch_assoc()): ?>
<tr>
<td><?= $row['date'] ?></td>
<td><?= $row['code_no'] ?></td>
<td><?= $row['item_name'] ?></td>
<td><?= $row['total_amount'] ?></td>
<td><?= $row['total_payments'] ?></td>
<td><?= $row['branch_name'] ?></td>
</tr>
<?php endwhile; ?>
</table>

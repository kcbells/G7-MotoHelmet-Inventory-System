<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO inventory (code_no, item_name, description, price, beginning_inventory, branch_name) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdis", $_POST['code_no'], $_POST['item_name'], $_POST['description'], $_POST['price'], $_POST['beginning_inventory'], $_SESSION['branch']);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard_branch.php");
}
?>

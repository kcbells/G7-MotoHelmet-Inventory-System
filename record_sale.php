<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    extract($_POST);
    $branch = $_SESSION['branch'];

    $stmt = $conn->prepare("INSERT INTO sales_transactions (date, code_no, item_name, description, price, quantity, cash_received, gcash, home_credit, salmon, bank_transfer, branch_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdiddddds", $date, $code_no, $item_name, $description, $price, $quantity, $cash_received, $gcash, $home_credit, $salmon, $bank_transfer, $branch);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("UPDATE inventory SET sold = sold + ? WHERE code_no = ? AND branch_name = ?");
    $stmt->bind_param("dss", $quantity, $code_no, $branch);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard_branch.php");
}
?>

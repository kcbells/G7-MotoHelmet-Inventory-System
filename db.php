<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // update this if needed
$db = 'g7_motohelmet';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

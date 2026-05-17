<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $status = $_POST['fee_status'];
    $conn->query("UPDATE users SET fee_status = '$status' WHERE id = $id");
}
header("Location: admin_dashboard.php");
exit();

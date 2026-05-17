<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM users WHERE id = $id");
}
header("Location: admin_dashboard.php");
exit();

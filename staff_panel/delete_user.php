<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $delete = "DELETE FROM users WHERE id = $id";

    if ($conn->query($delete) === TRUE) {
        echo "<script>alert('User deleted successfully'); window.location.href='manage_users.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "<h2>Invalid request.</h2>";
}

$conn->close();
?>

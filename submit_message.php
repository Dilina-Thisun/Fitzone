<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if (!isset($_SESSION['id'])) {
    echo "<script>alert('Please login to send a message'); window.location='signin.html';</script>";
    exit();
}

$user_id = $_SESSION['id'];
$subject = $conn->real_escape_string($_POST['subject']);
$message = $conn->real_escape_string($_POST['message']);

$conn->query("INSERT INTO contact_messages (user_id, subject, message) 
              VALUES ('$user_id', '$subject', '$message')");

echo "<script>alert('Message sent successfully!'); window.location='member_dashboard.php';</script>";
?>

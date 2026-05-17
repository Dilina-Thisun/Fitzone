<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM members WHERE email = '$email'");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['member_id'] = $row['member_id'];
        } else {
            echo "Invalid credentials!";
        }
    }
}

if (isset($_SESSION['member_id'])) {
    $id = $_SESSION['member_id'];
    $res = $conn->query("SELECT * FROM members WHERE member_id = $id");
    $row = $res->fetch_assoc();

    echo "Name: " . $row['full_name'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Phone: " . $row['phone'] . "<br>";
    echo "Fee Status: " . $row['fee_status'] . "<br>";
}
?>
<!-- Add login form and display profile here -->

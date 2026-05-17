<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if (isset($_POST['add'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO members (full_name, email, phone, password, join_date) VALUES (?, ?, ?, ?, CURDATE())");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);
    $stmt->execute();
    echo "Member added!";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM members WHERE member_id = $id");
    echo "Member deleted!";
}

if (isset($_POST['update_fee'])) {
    $id = $_POST['member_id'];
    $status = $_POST['fee_status'];
    $conn->query("UPDATE members SET fee_status = '$status' WHERE member_id = $id");
    echo "Fee status updated!";
}
?>
<!-- HTML Table to show members and actions here -->

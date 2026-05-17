<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $conn->real_escape_string($_POST['name']);
    $email    = $conn->real_escape_string($_POST['email']);
    $phone    = $conn->real_escape_string($_POST['phone']);
    $age      = (int)$_POST['age'];
    $gender   = $conn->real_escape_string($_POST['gender']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check for existing email
    $check = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.history.back();</script>";
        exit();
    }

    // Insert user
    $sql = "INSERT INTO users (name, email, phone, age, gender, password) 
            VALUES ('$name', '$email', '$phone', $age, '$gender', '$hashed_password')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='signin.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

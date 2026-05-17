<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM users WHERE id = $id");

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
    } else {
        echo "<h2>User not found.</h2>";
        exit();
    }
} else {
    echo "<h2>Invalid request.</h2>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $role = $_POST['role'];
    $fee_status = $_POST['fee_status'];

    $update = "UPDATE users SET name='$name', email='$email', phone='$phone', age='$age', gender='$gender', role='$role', fee_status='$fee_status' WHERE id=$id";

    if ($conn->query($update) === TRUE) {
        echo "<script>alert('User updated successfully'); window.location.href='manage_users.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial; padding: 40px; background: #f0f0f0; }
        form { background: #fff; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc; }
        button, .back-btn { padding: 10px 20px; background: #1976d2; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        button:hover, .back-btn:hover { background: #125ea6; }
        .back-container { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <h2>Edit User</h2>
    <form method="POST">
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
        <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>
        <input type="number" name="age" value="<?php echo $user['age']; ?>" required>
        <select name="gender">
            <option value="Male" <?php if($user['gender'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($user['gender'] == 'Female') echo 'selected'; ?>>Female</option>
        </select>
        <select name="role">
            <option value="member" <?php if($user['role'] == 'member') echo 'selected'; ?>>Member</option>
            <option value="Admin" <?php if($user['role'] == 'coach') echo 'selected'; ?>>Admin</option>
        </select>
        <select name="fee_status">
            <option value="Paid" <?php if($user['fee_status'] == 'Paid') echo 'selected'; ?>>Paid</option>
            <option value="unpaid" <?php if($user['fee_status'] == 'Pending') echo 'selected'; ?>>Unpaid</option>
        </select>
        <button type="submit">Update</button>
    </form>
    <div class="back-container">
        <a href="manage_users.php" class="back-btn">Go Back</a>
    </div>
</body>
</html>

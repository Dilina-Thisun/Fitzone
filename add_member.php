<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, age, gender, password, role) VALUES (?, ?, ?, ?, ?, ?, 'member')");
    $stmt->bind_param("sssiss", $name, $email, $phone, $age, $gender, $password);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Member</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <div class="card p-4 shadow w-50 mx-auto">
    <h3 class="text-center mb-3">Add New Member</h3>
    <form method="POST">
      <input name="name" class="form-control mb-2" placeholder="Name" required>
      <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
      <input name="phone" class="form-control mb-2" placeholder="Phone" required>
      <input name="age" type="number" class="form-control mb-2" placeholder="Age" required>
      <select name="gender" class="form-select mb-2" required>
        <option value="">Select Gender</option>
        <option>Male</option><option>Female</option><option>Other</option>
      </select>
      <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
      <button class="btn btn-success w-100">Add Member</button>
    </form>
  </div>
</div>
</body>
</html>

<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // Store user information in session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on the role
            if ($row['role'] == 'admin') {
                header("Location:admin_dashboard.php");
                exit();
            } else if ($row['role'] == 'staff') {
                header("Location:./staff_panel/staff_dashboard.php");
                exit();
            } else if ($row['role'] == 'member') {
                header("Location:member_dashboard.php");
                exit();
            } else {
                echo "Invalid role!";
                exit();
            }
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No user found with this email.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - FitZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }
    .login-card {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      color: #333;
    }
    .login-title {
      font-weight: 700;
      color: #0d6efd;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-login {
      background-color: #0d6efd;
      color: white;
      font-weight: bold;
      border-radius: 10px;
    }
    .btn-login:hover {
      background-color: #0056b3;
    }
    .motivation {
      text-align: center;
      font-size: 1rem;
      color: #0d6efd;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
  <div class="col-md-6 col-lg-5">
    <div class="login-card">
      <h3 class="text-center login-title mb-3">🤦‍♂ Ooops!!!</h3>
      <p class="text-center text-muted mb-4">Welcome back! Let’s crush your fitness goals 💪</p>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="📧 Email Address" required>
        </div>
        <div class="mb-4">
          <input type="password" name="password" class="form-control" placeholder="🔐 Password" required>
        </div>
        <button class="btn btn-login w-100" type="submit">🚀 Login</button>
      </form>

      <p class="motivation mt-4">Don't have an account? <a href="signup.html" class="text-decoration-none text-primary">Sign up now</a></p>
    </div>
  </div>
</div>

</body>
</html>
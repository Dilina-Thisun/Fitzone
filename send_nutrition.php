<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$member_id = $_GET['id'];

// Fetch the member name
$member_res = $conn->query("SELECT name FROM users WHERE id = $member_id");
$member_data = $member_res->fetch_assoc();
$member_name = $member_data ? $member_data['name'] : "Unknown Member";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO nutrition_plans (member_id, plan_title, plan_description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $member_id, $title, $description);
    $stmt->execute();
    header("Location: admin_dashboard.php?message=plan_sent");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Send Nutrition Plan - FitZone Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #d0f4de, #fef9ef);
      font-family: 'Segoe UI', sans-serif;
    }
    .form-card {
      max-width: 600px;
      margin: 80px auto;
      padding: 30px 40px;
      border-radius: 20px;
      background-color: #ffffff;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    .form-title {
      text-align: center;
      color: #0d6efd;
      margin-bottom: 10px;
      font-weight: 600;
    }
    .member-name {
      text-align: center;
      font-size: 1.2rem;
      font-weight: 500;
      color: #198754;
      margin-bottom: 25px;
    }
    .btn-send {
      background-color: #198754;
      border: none;
      font-weight: 500;
    }
    .btn-send:hover {
      background-color: #146c43;
    }
    .motivational-quote {
      font-style: italic;
      text-align: center;
      color: #666;
      margin-top: 15px;
    }
    label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="form-card">
  <h2 class="form-title"><i class="bi bi-nutrition"></i> Send Nutrition Plan</h2>
  <div class="member-name">To: <?= htmlspecialchars($member_name) ?></div>

  <form method="POST">
    <div class="mb-3">
      <label for="title" class="form-label">Plan Title</label>
      <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Weight Loss Boost Plan" required>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Plan Description</label>
      <textarea name="description" id="description" rows="5" class="form-control" placeholder="Describe meals, portions, supplements, etc." required></textarea>
    </div>

    <button type="submit" class="btn btn-send w-100">📤 Send Nutrition Plan</button>
  </form>

  <div class="motivational-quote">
    🍎 “Your body deserves the best fuel — plan it right, live it strong.”
  </div>
</div>

</body>
</html>

<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM users WHERE id = $id");
$row = $res->fetch_assoc();

// Fetch nutrition plans for the logged-in member
$plans = $conn->query("SELECT * FROM nutrition_plans WHERE member_id = $id ORDER BY created_at DESC");

// Handle sending a message to admin
if (isset($_POST['send_message'])) {
    $message = $conn->real_escape_string($_POST['message']);
    $stmt = $conn->prepare("INSERT INTO contact_coach (member_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $id, $message);
    $stmt->execute();
    echo "<script>alert('Message sent successfully!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Member Dashboard - FitZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #43cea2, #185a9d);
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }
    .dashboard-container {
      background-color: rgba(255, 255, 255, 0.95);
      color: #333;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    .motivational-text {
      font-size: 1.2rem;
      font-weight: 600;
      color: #0d6efd;
      margin-bottom: 20px;
      text-align: center;
    }
    .table th {
      background-color: #0d6efd;
      color: white;
    }
    .badge-paid {
      background-color: #28a745;
      font-size: 1rem;
    }
    .badge-unpaid {
      background-color: #dc3545;
      font-size: 1rem;
    }
    .btn-logout {
      background-color: #dc3545;
      color: white;
      border-radius: 30px;
      padding: 10px 25px;
      transition: all 0.3s ease-in-out;
    }
    .btn-logout:hover {
      background-color: #c82333;
    }
    .plan-card {
      background-color: #f1f1f1;
      border-left: 5px solid #0d6efd;
      padding: 15px 20px;
      margin-bottom: 20px;
      border-radius: 10px;
    }
    .plan-title {
      font-weight: bold;
      color: #0d6efd;
    }
    .plan-date {
      font-size: 0.9rem;
      color: #888;
    }
  </style>
</head>
<body>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="dashboard-container">
        <h2 class="text-center mb-4">👋 Hello, <?= htmlspecialchars($row['name']) ?>!</h2>
        <p class="motivational-text">Stay strong and keep moving forward! 💪</p>

        <table class="table table-striped table-bordered text-center">
          <thead>
            <tr>
              <th>Detail</th>
              <th>Information</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Register Number</td>
              <td><?= htmlspecialchars($row['id']) ?></td>
            </tr>
            <tr>
              <td>Email</td>
              <td><?= htmlspecialchars($row['email']) ?></td>
            </tr>
            <tr>
              <td>Phone</td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
            </tr>
            <tr>
              <td>Age</td>
              <td><?= htmlspecialchars($row['age']) ?></td>
            </tr>
            <tr>
              <td>Gender</td>
              <td><?= htmlspecialchars($row['gender']) ?></td>
            </tr>
            <tr>
              <td>Fee Status</td>
              <td>
                <?php if ($row['fee_status'] === 'paid'): ?>
                  <span class="badge badge-paid">Paid ✅</span>
                <?php else: ?>
                  <span class="badge badge-unpaid">Unpaid ❌</span>
                <?php endif; ?>
              </td>
            </tr>
          </tbody>
        </table>

        <div class="text-center mt-4">
          <a href="./staff_panel/view_classes.php" class="btn btn-logout">New classes</a>
        </div>

        <hr class="my-4">

        <h4 class="text-primary mb-3">🥗 Your Nutrition Plans</h4>

        <?php if ($plans->num_rows > 0): ?>
          <?php while ($plan = $plans->fetch_assoc()): ?>
            <div class="plan-card">
              <div class="plan-title"><?= htmlspecialchars($plan['plan_title']) ?></div>
              <div class="plan-date">📅 <?= date("F j, Y", strtotime($plan['created_at'])) ?></div>
              <p><?= nl2br(htmlspecialchars($plan['plan_description'])) ?></p>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-muted">No nutrition plans assigned yet. Stay tuned!</p>
        <?php endif; ?>

        <hr class="my-4">

        <h4 class="text-primary mb-3">💬 Send Message to Admin</h4>
        <form method="POST">
          <div class="mb-3">
            <textarea name="message" rows="4" class="form-control" placeholder="Type your question, feedback, or request..." required></textarea>
          </div>
          <button type="submit" name="send_message" class="btn btn-success w-100">Send Message</button>
        </form>

        <div class="text-center mt-4">
          <a href="signin.html" class="btn btn-logout">Logout</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>

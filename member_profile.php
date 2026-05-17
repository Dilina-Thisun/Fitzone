<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($_SESSION['role'] !== 'admin') {
    header("Location: member_dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Member not found.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Member Profile - FitZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }
    .profile-card {
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      background-color: #fff;
    }
    .badge-status {
      font-size: 0.9rem;
      padding: 0.4em 0.7em;
      border-radius: 20px;
    }
    .header-icon {
      font-size: 1.5rem;
      color: #0d6efd;
      margin-right: 8px;
    }
    .motivational-banner {
      background: #0d6efd;
      color: white;
      padding: 12px;
      border-radius: 15px;
      text-align: center;
      font-weight: 500;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="card profile-card p-4">
    <div class="motivational-banner mb-4">
      <i class="bi bi-stars"></i> Stay strong, stay fit! Every step counts 💪
    </div>

    <h3 class="text-center text-primary mb-4"><i class="bi bi-person-circle header-icon"></i>Member Profile</h3>

    <dl class="row">
      <dt class="col-sm-3">👤 Full Name:</dt>
      <dd class="col-sm-9"><?= htmlspecialchars($row['name']) ?></dd>

      <dt class="col-sm-3">📧 Email:</dt>
      <dd class="col-sm-9"><?= htmlspecialchars($row['email']) ?></dd>

      <dt class="col-sm-3">📱 Phone:</dt>
      <dd class="col-sm-9"><?= htmlspecialchars($row['phone']) ?></dd>

      <dt class="col-sm-3">🎂 Age:</dt>
      <dd class="col-sm-9"><?= htmlspecialchars($row['age']) ?> years</dd>

      <dt class="col-sm-3">🚻 Gender:</dt>
      <dd class="col-sm-9"><?= htmlspecialchars($row['gender']) ?></dd>

      <dt class="col-sm-3">💰 Fee Status:</dt>
      <dd class="col-sm-9">
        <?php if ($row['fee_status'] === 'paid'): ?>
          <span class="badge bg-success badge-status">Paid</span>
        <?php else: ?>
          <span class="badge bg-danger badge-status">Unpaid</span>
        <?php endif; ?>
      </dd>

      <dt class="col-sm-3">📅 Joined On:</dt>
      <dd class="col-sm-9"><?= date("F j, Y", strtotime($row['created_at'])) ?></dd>
    </dl>

    <div class="text-end mt-4">
      <a href="admin_dashboard.php" class="btn btn-secondary">
        ⬅ Back to Dashboard
      </a>
    </div>
  </div>
</div>
</body>
</html>

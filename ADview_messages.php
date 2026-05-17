<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get all messages with member info
$sql = "SELECT m.*, u.name, u.email 
        FROM contact_messages m 
        JOIN users u ON m.user_id = u.id 
        ORDER BY m.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Messages - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f5f7fa, #c3cfe2);
      font-family: 'Segoe UI', sans-serif;
    }
    .message-card {
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="mb-4 d-flex justify-content-between align-items-center">
    <h2>📨 Member Contact Messages</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
  </div>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($msg = $result->fetch_assoc()): ?>
      <div class="card message-card p-4">
        <div class="d-flex justify-content-between">
          <h5 class="text-primary"><?= htmlspecialchars($msg['subject']) ?></h5>
          <span class="text-muted small"><?= date('Y-m-d H:i', strtotime($msg['created_at'])) ?></span>
        </div>
        <p class="mb-1"><strong>From:</strong> <?= htmlspecialchars($msg['name']) ?> (<?= htmlspecialchars($msg['email']) ?>)</p>
        <p class="text-dark"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-info">No contact messages available.</div>
  <?php endif; ?>
</div>

</body>
</html>

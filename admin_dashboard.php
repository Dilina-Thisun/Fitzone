<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

// Redirect if not admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get all members
$result = $conn->query("SELECT * FROM users WHERE role = 'member'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - FitZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }
    .dashboard-card {
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      background-color: #ffffff;
    }
    .btn-custom {
      border-radius: 10px;
    }
    .motivated-header {
      color: #0d6efd;
      font-weight: bold;
      text-align: center;
      margin-bottom: 10px;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }
    .logout-btn {
      border-radius: 10px;
      background-color: #dc3545;
      color: white;
    }
    .logout-btn:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="card p-4 dashboard-card">
    
    <!-- Top Bar -->
    <div class="top-bar">
      <h2 class="motivated-header">FitZone Admin Dashboard 🏋️‍♀️</h2>
      <div>
        <a href="view_messages.php" class="btn btn-outline-primary me-2 btn-custom">📨 View Contact Messages</a>
        <a href="signin.html" class="btn logout-btn">Logout</a>
      </div>
    </div>

    <!-- Add New Member Button -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">
        Members List <span class="badge bg-primary"><?= $result->num_rows ?> Members</span>
      </h5>
      <a href="add_member.php" class="btn btn-success btn-custom">➕ Add Member</a>
    </div>

    <!-- Member Table -->
    <div class="table-responsive">
      <table class="table table-hover table-striped">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Fee</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td>
                <form method="POST" action="update_fee.php" class="d-flex">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <select name="fee_status" class="form-select form-select-sm me-2">
                    <option value="paid" <?= $row['fee_status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="unpaid" <?= $row['fee_status'] === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-outline-primary btn-custom">Update</button>
                </form>
              </td>
              <td>
                <a href="member_profile.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info btn-custom">👤View</a>
                <a href="send_nutrition.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success btn-custom"> send Plan</a>
                <a href="view_membership.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning btn-custom">View Plan</a>
                <a href="ADview_messages.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning btn-custom">View Messages</a>
                <a href="delete_member.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger btn-custom" onclick="return confirm('Are you sure you want to delete this member?');">🗑️ Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    
  </div>
</div>

</body>
</html>

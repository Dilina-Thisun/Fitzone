<?php
// Connect to database
$pdo = new PDO("mysql:host=localhost;dbname=fitzone_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch all classes
$stmt = $pdo->query("SELECT * FROM classes ORDER BY id DESC");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Fitness Classes</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f4f8;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #1976d2;
      margin-bottom: 30px;
    }
    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px 18px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #1976d2;
      color: white;
      font-size: 18px;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    .back-btn {
      display: block;
      width: 150px;
      margin: 30px auto 0;
      padding: 10px 0;
      background-color: #1976d2;
      color: white;
      text-align: center;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .back-btn:hover {
      background-color: #1558a0;
    }
  </style>
</head>
<body>

<h1>🏋️‍♂️ Our Fitness Classes</h1>

<table>
  <thead>
    <tr>
      <th>Class Name</th>
      <th>Instructor</th>
      <th>Schedule</th>
    </tr>
  </thead>
  <tbody>
    <?php if (count($classes) > 0): ?>
      <?php foreach ($classes as $class): ?>
        <tr>
          <td><?= htmlspecialchars($class['class_name']) ?></td>
          <td><?= htmlspecialchars($class['instructor']) ?></td>
          <td><?= htmlspecialchars($class['schedule']) ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="3" style="text-align:center;">No classes available at the moment. Stay tuned!</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<a href="../member_dashboard.php" class="back-btn">⬅️ Back to Dashboard</a>

</body>
</html>

<?php
// Connect to database
$pdo = new PDO("mysql:host=localhost;dbname=fitzone_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Delete single class
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM classes WHERE id = ?")->execute([$id]);
    echo "<script>alert('Class deleted successfully!'); window.location.href='manage_classes.php';</script>";
}

// Delete all classes
if (isset($_GET['delete_all'])) {
    $pdo->exec("DELETE FROM classes");
    echo "<script>alert('All classes deleted successfully!'); window.location.href='manage_classes.php';</script>";
}

// Fetch all classes
$stmt = $pdo->query("SELECT * FROM classes ORDER BY id DESC");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Classes</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    .buttons {
      text-align: center;
      margin-bottom: 20px;
    }
    .add-button, .delete-all-button {
      display: inline-block;
      margin: 0 10px 20px 10px;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .add-button {
      background: #4CAF50;
      color: white;
    }
    .add-button:hover {
      background: #45a049;
    }
    .delete-all-button {
      background: #e74c3c;
      color: white;
    }
    .delete-all-button:hover {
      background: #c0392b;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background: #1976d2;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    .action-buttons a {
      text-decoration: none;
      padding: 6px 10px;
      margin: 0 5px;
      border-radius: 5px;
      font-size: 14px;
      color: white;
    }
    .edit-btn {
      background-color: #1976d2;
    }
    .delete-btn {
      background-color: #e74c3c;
    }
  </style>
</head>
<body>

<h1>Manage Classes</h1>

<div class="buttons">
  <a href="add_class.php" class="add-button">➕ Add New Class</a>
  <a href="manage_classes.php?delete_all=1" class="delete-all-button" onclick="return confirm('Are you sure you want to delete ALL classes?');">🗑️ Delete All Classes</a>
</div>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Class Name</th>
      <th>Instructor</th>
      <th>Schedule</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (count($classes) > 0): ?>
      <?php foreach ($classes as $class): ?>
        <tr>
          <td><?= htmlspecialchars($class['id']) ?></td>
          <td><?= htmlspecialchars($class['class_name']) ?></td>
          <td><?= htmlspecialchars($class['instructor']) ?></td>
          <td><?= htmlspecialchars($class['schedule']) ?></td>
          <td class="action-buttons">
            <a href="edit_class.php?id=<?= $class['id'] ?>" class="edit-btn">✏️ Edit</a>
            <a href="manage_classes.php?delete=<?= $class['id'] ?>" class="delete-btn" onclick="return confirm('Delete this class?');">🗑️ Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="5" style="text-align:center;">No classes available. Add new classes!</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</ht

<?php
$pdo = new PDO("mysql:host=localhost;dbname=fitzone_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_GET['id'])) {
    header("Location: manage_classes.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch class details
$stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
$stmt->execute([$id]);
$class = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$class) {
    echo "Class not found!";
    exit;
}

// Update logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = trim($_POST['class_name']);
    $instructor = trim($_POST['instructor']);
    $schedule = trim($_POST['schedule']);

    $update = $pdo->prepare("UPDATE classes SET class_name = ?, instructor = ?, schedule = ? WHERE id = ?");
    $update->execute([$class_name, $instructor, $schedule, $id]);

    echo "<script>alert('Class updated successfully!'); window.location.href='staff_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Class</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f7fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .form-container {
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      width: 400px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    input[type="text"],
    input[type="submit"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    input[type="submit"] {
      background-color: #1976d2;
      color: white;
      border: none;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background-color: #135ba1;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 10px;
      color: #1976d2;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Edit Class</h2>
  <form method="POST" action="">
    <input type="text" name="class_name" value="<?= htmlspecialchars($class['class_name']) ?>" required>
    <input type="text" name="instructor" value="<?= htmlspecialchars($class['instructor']) ?>" required>
    <input type="text" name="schedule" value="<?= htmlspecialchars($class['schedule']) ?>" required>
    <input type="submit" value="Update Class">
  </form>
  <a href="staff_dashboard.php" class="back-link">⬅️ Back to Manage Classes</a>
</div>

</body>
</html>

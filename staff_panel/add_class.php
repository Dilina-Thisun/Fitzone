<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = trim($_POST['class_name']);
    $instructor = trim($_POST['instructor']);
    $schedule = trim($_POST['schedule']);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=fitzone_db", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("INSERT INTO classes (class_name, instructor, schedule) VALUES (?, ?, ?)");
        $stmt->execute([$class_name, $instructor, $schedule]);

        echo "<script>alert('Class added successfully!'); window.location.href='manage_classes.php';</script>";
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Class</title>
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
      background-color: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background-color: #45a049;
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
  <h2>Add New Class</h2>
  <form method="POST" action="">
    <input type="text" name="class_name" placeholder="Class Name" required>
    <input type="text" name="instructor" placeholder="Instructor Name" required>
    <input type="text" name="schedule" placeholder="Schedule (e.g., Monday 6PM)" required>
    <input type="submit" value="Add Class">
  </form>
  <a href="manage_classes.php" class="back-link">⬅️ Back to Manage Classes</a>
</div>

</body>
</html>

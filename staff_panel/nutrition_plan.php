<?php
// Connect to database
$pdo = new PDO("mysql:host=localhost;dbname=fitzone_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch all members
$members = $pdo->query("SELECT id, name FROM users ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Nutrition Plan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Your same CSS */
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #e0f7fa, #ffffff);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background-color: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
      color: #333;
    }

    select, input[type="text"], textarea {
      width: 100%;
      padding: 12px 14px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      font-size: 16px;
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    input[type="submit"], .back-button {
      background-color: #1976d2;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      width: 100%;
      transition: background 0.3s ease;
      margin-top: 10px;
    }

    input[type="submit"]:hover, .back-button:hover {
      background-color: #135ba1;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Create Nutrition Plan</h2>
    <form action="insert_nutrition_plan.php" method="POST">
      <label for="member_id">Select Member</label>
      <select id="member_id" name="member_id" required>
        <option value="">-- Choose Member --</option>
        <?php foreach ($members as $member): ?>
          <option value="<?= htmlspecialchars($member['id']) ?>">
            <?= htmlspecialchars($member['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="plan_title">Plan Title</label>
      <input type="text" id="plan_title" name="plan_title" required>

      <label for="plan_description">Plan Description</label>
      <textarea id="plan_description" name="plan_description" required></textarea>

      <input type="submit" value="Create Plan">
    </form>

    <!-- Back Button -->
    <form action="../staff_panel/staff_dashboard.php" method="get">
      <button type="submit" class="back-button">⬅️ Back to Dashboard</button>
    </form>
  </div>
</body>
</html>

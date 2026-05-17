<?php
// DB connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'fitzone_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - View Contact Messages</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-6">

  <h1 class="text-3xl font-bold mb-6 text-center text-blue-900">Admin - Contact Messages</h1>

  <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-6">
    <?php if ($result->num_rows > 0): ?>
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-blue-900 text-white">
            <th class="p-3">Name</th>
            <th class="p-3">Email</th>
            <th class="p-3">Message</th>
            <th class="p-3">Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr class="border-b hover:bg-gray-100">
              <td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
              <td class="p-3"><?= htmlspecialchars($row['email']) ?></td>
              <td class="p-3"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
              <td class="p-3"><?= $row['submitted_at'] ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-gray-600 text-center">No messages found.</p>
    <?php endif; ?>

     <!-- Go Back to Home Button -->
     <div class="mt-6 text-center">
      <a href="admin_dashboard.php" 
         class="bg-gray-800 text-white font-semibold py-2 px-6 rounded-full hover:bg-gray-700 transition duration-300 inline-block">
        ⬅️ Go Back
      </a>
    </div>
  </div>

</body>
</html>

<?php $conn->close(); ?>

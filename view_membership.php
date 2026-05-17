<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$member_id = $_GET['id'];
$result = $conn->query("SELECT * FROM membership_plans WHERE member_id = $member_id");
?>

<h2>Membership Plans</h2>
<table class="table">
  <tr><th>Type</th><th>Start</th><th>End</th></tr>
  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['plan_type'] ?></td>
      <td><?= $row['start_date'] ?></td>
      <td><?= $row['end_date'] ?></td>
    </tr>
  <?php endwhile; ?>
</table>

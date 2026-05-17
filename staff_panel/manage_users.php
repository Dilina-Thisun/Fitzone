<?php
$conn = new mysqli("localhost", "root", "", "fitzone_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, email, phone, age, gender, role, fee_status, join_date, created_at FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px;
            background: #f0f8ff;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .user-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .user-table th, .user-table td {
            padding: 14px 16px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .user-table th {
            background-color: #1976d2;
            color: #fff;
        }
        .user-table tr:hover {
            background-color: #f1f1f1;
        }
        .action-btn {
            padding: 8px 14px;
            margin: 2px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 6px;
            transition: background 0.3s ease;
        }
        .edit-btn {
            background-color: #28a745;
            color: white;
        }
        .edit-btn:hover {
            background-color: #218838;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>";

    echo "<h2>👥 All Registered Users</h2>";

    echo "<table class='user-table'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Role</th>
                <th>Fee Status</th>
                <th>Join Date</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row["id"]}</td>
                <td>{$row["name"]}</td>
                <td>{$row["email"]}</td>
                <td>{$row["phone"]}</td>
                <td>{$row["age"]}</td>
                <td>{$row["gender"]}</td>
                <td>{$row["role"]}</td>
                <td>{$row["fee_status"]}</td>
                <td>{$row["join_date"]}</td>
                <td>{$row["created_at"]}</td>
                <td>
                    <a href='edit_user.php?id={$row["id"]}' class='action-btn edit-btn'>Edit</a>
                    <a href='delete_user.php?id={$row["id"]}' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a>
                </td>
              </tr>";
    }

    echo "</table>";
    echo "<div style='text-align:center; margin-top: 20px;'>
        <a href='../staff_panel/staff_dashboard.php' style='padding: 10px 20px; background: #1976d2; color: white; text-decoration: none; border-radius: 5px;'>Go Back</a>
      </div>";

} else {
    echo "<h2>No user records found 😕</h2>";
}

$conn->close();
?>

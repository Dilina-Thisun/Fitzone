<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from membership_plans table
$sql = "SELECT id, member_id, plan_type, start_date, end_date, created_at FROM membership_plans";
$result = $conn->query($sql);

// Check if there are any records
if ($result->num_rows > 0) {
    // Display data in a table with CSS styling
    echo "<style>
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                font-family: Arial, sans-serif;
            }
            th, td {
                padding: 12px;
                text-align: left;
                border: 1px solid #ddd;
            }
            th {
                background-color: #4CAF50;
                color: white;
            }
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }
            tr:hover {
                background-color: #ddd;
            }
            caption {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 10px;
                color: #333;
            }
            .action-btn {
                color: white;
                padding: 5px 10px;
                text-decoration: none;
                margin: 2px;
                border-radius: 5px;
            }
            .edit-btn {
                background-color: #4CAF50;
            }
            .delete-btn {
                background-color: #f44336;
            }
        </style>";

    echo "<table>
            <caption>Membership Plans</caption>
            <tr>
                <th>ID</th>
                <th>Member ID</th>
                <th>Plan Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>";

    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["member_id"] . "</td>
                <td>" . $row["plan_type"] . "</td>
                <td>" . $row["start_date"] . "</td>
                <td>" . $row["end_date"] . "</td>
                <td>" . $row["created_at"] . "</td>
                <td>
                    <a href='edit_membership_plan.php?id=" . $row["id"] . "' class='action-btn edit-btn'>Edit</a>
                    <a href='delete_membership_plan.php?id=" . $row["id"] . "' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this plan?\")'>Delete</a>
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No records found.";
}

// Close connection
$conn->close();
?>
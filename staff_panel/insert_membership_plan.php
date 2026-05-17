<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $plan_type = $_POST['plan_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO membership_plans (member_id, plan_type, start_date, end_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $member_id, $plan_type, $start_date, $end_date);

    // Execute the query
    if ($stmt->execute()) {
        echo "New membership plan created successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
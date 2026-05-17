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
    $plan_title = $_POST['plan_title'];
    $plan_description = $_POST['plan_description'];

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO nutrition_plans (member_id, plan_title, plan_description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $member_id, $plan_title, $plan_description);

    // Execute the query
    if ($stmt->execute()) {
        echo "New nutrition plan created successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
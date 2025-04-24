<?php
include '../db.php'; // Database connection file

// Get data from the AJAX request
$data = json_decode(file_get_contents("php://input"), true);

// Validate the received data
if (!isset($data['employeeCode'], $data['skillName'], $data['proficiencyLevel'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit;
}

$employeeCode = $data['employeeCode'];
$skillName = $data['skillName'];
$proficiencyLevel = $data['proficiencyLevel'];

// Use a prepared statement to insert or update the proficiency rating
$sql = "INSERT INTO rate_proficiency (employee_code, skill_name, proficiency_level)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE proficiency_level = ?";

// Prepare the statement
$stmt = mysqli_prepare($con, $sql);

if ($stmt) {
    // Bind the parameters to the prepared statement
    mysqli_stmt_bind_param($stmt, "ssss", $employeeCode, $skillName, $proficiencyLevel, $proficiencyLevel);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_stmt_error($stmt)]);
    }

    // Close the statement
    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to prepare the SQL query']);
}

// Close the database connection
mysqli_close($con);
?>

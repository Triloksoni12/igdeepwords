<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
include '../db.php';

// Ensure content type is JSON
header('Content-Type: application/json');

// Your existing SQL query here
$skill = $_GET['skill'] ?? '';
if (!$skill) {
    echo json_encode(['error' => 'Skill parameter missing']);
    exit;
}

// Fetch data based on the skill
$query = "SELECT CONCAT(e.first_name, ' ', e.last_name) AS employee_name, 
                 s.skill_name, 
                 d.department_name 
          FROM employee e 
          JOIN skills s ON e.department_code = s.department_code
          JOIN department d ON e.department_code = d.department_code
          WHERE s.skill_name = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $skill);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Send JSON response
echo json_encode($data);
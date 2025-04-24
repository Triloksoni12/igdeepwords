<?php
include '../db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Check connection
if ($con->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $con->connect_error]));
}

$sql = "SELECT e.first_name, e.last_name, rp.skill_name, rp.proficiency_level 
        FROM employee e
        JOIN rate_proficiency rp ON e.employee_code = rp.employee_code
       ";
$result = $con->query($sql);

$employeeData = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $employeeData[] = $row;
    }
} else {
    $employeeData = ["error" => "No data found"];
}

echo json_encode($employeeData);
$con->close();
?>

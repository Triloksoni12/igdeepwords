<?php
header('Content-Type: application/json');
include('../db.php');

$employee_id = $_GET['id'] ?? '';

if (empty($employee_id)) {
    echo json_encode(['error' => 'Invalid employee ID']);
    exit();
}

$sql = "SELECT e.employee_code, e.first_name, e.last_name, e.email, e.title, e.is_active, 
        r.role_name, d.department_name, l.location_name,
        (SELECT CONCAT(first_name, ' ', last_name) FROM employee m WHERE m.employee_code = e.reporting_manager_code) AS manager_name
        FROM employee e
        LEFT JOIN roles r ON e.role_id = r.role_id
        LEFT JOIN department d ON e.department_code = d.department_code
        LEFT JOIN location l ON e.location_code = l.location_code
        WHERE e.employee_code = ?";

$stmt = $con->prepare($sql);
$stmt->bind_param('s', $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if ($employee) {
    echo json_encode($employee);
} else {
    echo json_encode(['error' => 'Employee not found']);
}

$stmt->close();
$con->close();
?>
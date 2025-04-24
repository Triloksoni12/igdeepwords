<?php
include '../db.php';

$category_id = $_POST['category'] ?? null;
$skill_name = $_POST['skill'] ?? null;
$department_code = $_POST['department'] ?? null;
$view = $_POST['view'] ?? 'graph';

// Fetch employees who match the selected filters
$query = "
    SELECT e.first_name, e.last_name, sm.manager_rating
    FROM employee e
    JOIN skills s ON e.employee_code = s.employee_code
    JOIN skillmaster sm ON s.skill_name = sm.skill_name
    WHERE sm.skill_name = '$skill_name' 
    AND e.department_code = '$department_code' 
    AND sm.department_code = e.department_code
";

$result = mysqli_query($con, $query);

$employees = [];
while ($row = mysqli_fetch_assoc($result)) {
    $employees[] = [
        'employee_name' => $row['first_name'] . ' ' . $row['last_name'],
        'manager_rating' => $row['manager_rating']
    ];
}

echo json_encode($employees);
?>

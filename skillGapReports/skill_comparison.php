<?php
header('Content-Type: application/json');

include '../db.php';

$skill_name = $_GET['skill_name'] ?? '';

if (empty($skill_name)) {
    echo json_encode(["error" => "Skill name is required"]);
    exit;
}

$sql = "SELECT 
    d.department_name,
    AVG(
        CASE 
            WHEN rp.proficiency_level = 'Beginner' THEN 1
            WHEN rp.proficiency_level = 'Intermediate' THEN 2
            WHEN rp.proficiency_level = 'Advanced' THEN 3
            WHEN rp.proficiency_level = 'Expert' THEN 4
            ELSE 0
        END
    ) AS avg_proficiency,
    e.first_name,
    e.last_name
FROM 
    employee e
INNER JOIN 
    rate_proficiency rp ON rp.employee_code = e.employee_code
INNER JOIN 
    department d ON d.department_code = e.department_code
WHERE 
    rp.skill_name = ?
GROUP BY 
    d.department_name, e.first_name, e.last_name";

$stmt = $con->prepare($sql);

if (!$stmt) {
    echo json_encode(["error" => "Failed to prepare SQL: " . $con->error]);
    exit;
}

$stmt->bind_param("s", $skill_name);

if (!$stmt->execute()) {
    echo json_encode(["error" => "Query execution failed: " . $stmt->error]);
    exit;
}

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

if (empty($data)) {
    echo json_encode([]); // Return empty array for no results
} else {
    echo json_encode($data);
}

// Log to help debug
error_log("Skill Name: $skill_name, Data: " . json_encode($data));

$stmt->close();
$con->close();
?>

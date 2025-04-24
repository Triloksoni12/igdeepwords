<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "sonig";
$dbname = "iconnectdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$skill_name = $_GET['skill_name'] ?? '';

// Check if skill_name is passed
if (empty($skill_name)) {
    echo json_encode(["error" => "Skill name is required"]);
    exit;
}

// SQL to get employees' proficiency grouped by business unit and skill
$sql = "SELECT 
            d.business_unit_name,
            d.department_name,
            e.first_name,
            e.last_name,
            rp.skill_name,
            CASE 
                WHEN rp.proficiency_level = 'Beginner' THEN 1
                WHEN rp.proficiency_level = 'Advanced' THEN 2
                WHEN rp.proficiency_level = 'Intermediate' THEN 3
                WHEN rp.proficiency_level = 'Expert' THEN 4
                ELSE 0
            END AS proficiency_value
        FROM 
            employee e
        INNER JOIN 
            rate_proficiency rp ON rp.employee_code = e.employee_code
        INNER JOIN 
            department d ON d.department_code = e.department_code
        WHERE 
            rp.skill_name = ?
        ORDER BY 
            d.business_unit_name, e.first_name, e.last_name";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(["error" => "Error preparing the SQL statement: " . $conn->error]);
    exit;
}

$stmt->bind_param("s", $skill_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["error" => "No data found for the skill: " . $skill_name]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>

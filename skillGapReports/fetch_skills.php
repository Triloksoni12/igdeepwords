<?php
// Database connection
$con = mysqli_connect('localhost', 'root', 'sonig', 'iconnect4');

// Check if the `employeeId` parameter is provided
if (isset($_POST['employeeId'])) {
    $employeeId = $_POST['employeeId'];

    // Fetch skills based on the selected employee
    $skillsQuery = "
        SELECT s.id, s.skill_name
        FROM rate_proficiency rp
        JOIN skills s ON rp.skill_name = s.skill_name
        JOIN employee e ON e.employee_code = rp.employee_code
        WHERE e.id = ?
        GROUP BY s.id, s.skill_name";
    
    $stmt = $con->prepare($skillsQuery);
    $stmt->bind_param("i", $employeeId);
    
    // Check for successful query execution
    if ($stmt->execute()) {
        $skillsRes = $stmt->get_result();
        $skills = [];
        
        // Fetch each skill
        while ($row = $skillsRes->fetch_assoc()) {
            $skills[] = ['id' => $row['id'], 'skill_name' => $row['skill_name']];
        }
        
        // Return skills as JSON
        echo json_encode(['skills' => $skills]);
    } else {
        // If query fails, return an error message
        echo json_encode(['error' => 'Query failed']);
    }
    
    $stmt->close();
} else {
    // If employeeId is not set, return an error
    echo json_encode(['error' => 'Invalid request']);
}

mysqli_close($con);
?>

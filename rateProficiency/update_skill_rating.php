<?php
// Include the database connection
include '../db.php';

// Get the raw POST data
$inputData = file_get_contents('php://input');

// Decode the JSON data
$data = json_decode($inputData, true);

// Check if the necessary fields are set
if (isset($data['employee_code']) && isset($data['skills'])) {
    $employee_code = $data['employee_code'];
    $skills = $data['skills'];

    // Prepare an array for the query values
    $errors = [];
    foreach ($skills as $skill) {
        if (isset($skill['skill_name']) && isset($skill['manager_rating'])) {
            // Prepare SQL query to update manager rating for the skill
            $skill_name = mysqli_real_escape_string($con, $skill['skill_name']);
            $manager_rating = mysqli_real_escape_string($con, $skill['manager_rating']);

            // Perform the update in the database
            $query = "UPDATE skillmaster SET manager_rating = '$manager_rating' 
                      WHERE employee_code = '$employee_code' 
                      AND skill_name = '$skill_name'";

            if (!mysqli_query($con, $query)) {
                $errors[] = "Failed to update skill: $skill_name";
            }
        } else {
            $errors[] = "Missing skill name or rating for skill.";
        }
    }

    if (empty($errors)) {
        // Success
        echo json_encode(['success' => true]);
    } else {
        // Return errors
        echo json_encode(['error' => implode(', ', $errors)]);
    }
} else {
    echo json_encode(['error' => 'Missing required fields: employee_code or skills']);
}
?>
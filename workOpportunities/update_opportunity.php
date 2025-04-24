<?php
// Include database connection
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input data
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    $positions = isset($_POST['positions']) ? intval($_POST['positions']) : 0;
    $duration = isset($_POST['duration']) ? trim($_POST['duration']) : '';
    $mobility = isset($_POST['mobility']) ? trim($_POST['mobility']) : '';
    $start_date = isset($_POST['start_date']) ? trim($_POST['start_date']) : '';
    $end_date = isset($_POST['end_date']) ? trim($_POST['end_date']) : '';
    $experience = isset($_POST['experience']) ? trim($_POST['experience']) : '';
    $active = isset($_POST['active']) ? 1 : 0;
    $business_unit = isset($_POST['business_unit']) ? trim($_POST['business_unit']) : '';
    $department = isset($_POST['department']) ? trim($_POST['department']) : '';
    $qualification = isset($_POST['qualification']) ? trim($_POST['qualification']) : '';
    $specialization = isset($_POST['specializations']) ? trim($_POST['specializations']) : '';
    $function = isset($_POST['function']) ? trim($_POST['function']) : '';

    // Validate required fields
    if (!$id || !$title || !$description || !$location || !$positions || !$duration || !$mobility || !$start_date || !$end_date || !$experience) {
        echo json_encode(["status" => "error", "message" => "All required fields must be filled."]);
        exit;
    }

    try {
        // Prepare SQL query to update the record
        $sql = "UPDATE opportunities SET 
                    title = ?,
                    description = ?,
                    location = ?,
                    positions = ?,
                    duration = ?,
                    mobility = ?,
                    start_date = ?,
                    end_date = ?,
                    experience = ?,
                    active = ?,
                    business_unit = ?,
                    department = ?,
                    qualification = ?,
                    specialization = ?,
                    `function` = ?
                WHERE id = ?";

        // Prepare and execute the statement
        $stmt = $con->prepare($sql);
        $stmt->bind_param(
            'sssissssssissssi',
            $title,
            $description,
            $location,
            $positions,
            $duration,
            $mobility,
            $start_date,
            $end_date,
            $experience,
            $active,
            $business_unit,
            $department,
            $qualification,
            $specialization,
            $function,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Opportunity updated successfully."]);
            echo "<script>window.location='workOpportunities.php' </script>";
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update opportunity."]);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "An error occurred: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}

$con->close();
?>

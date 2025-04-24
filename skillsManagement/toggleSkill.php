<?php
include '../db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $skill_name = isset($_POST['skill_name']) ? mysqli_real_escape_string($con, $_POST['skill_name']) : '';
    $is_active = isset($_POST['is_active']) && in_array($_POST['is_active'], ['0', '1']) ? (int)$_POST['is_active'] : null;

    if (empty($skill_name) || $is_active === null) {
        $response['message'] = 'Invalid input provided.';
        echo json_encode($response);
        exit;
    }

    // Update the skills table
    $query = "UPDATE skills SET is_active = ? WHERE skill_name = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 'is', $is_active, $skill_name);
    
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $response['success'] = true;
        } else {
            $response['message'] = 'Skill not found.';
        }
    } else {
        $response['message'] = 'Database error occurred.';
    }

    mysqli_stmt_close($stmt);
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
mysqli_close($con);
?>
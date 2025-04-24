<?php
session_start();
include('../db.php');

// Ensure this script only outputs JSON
header('Content-Type: application/json');

// Validate input
if (!isset($_POST['id']) || !isset($_POST['is_active'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

$id = $_POST['id'];
$is_active = (int)$_POST['is_active'];

// Prepare and execute the update query
$update_sql = "UPDATE employee SET is_active = ? WHERE employee_code = ?";
$update_stmt = $con->prepare($update_sql);
if (!$update_stmt) {
    error_log("Prepare failed: " . $con->error);
    echo json_encode(['success' => false, 'message' => 'Database prepare error']);
    exit;
}

$update_stmt->bind_param("is", $is_active, $id);
$success = $update_stmt->execute();

$response = ['success' => $success];
if (!$success) {
    $response['message'] = $update_stmt->error ?: 'Unknown database error';
    error_log("Update failed: " . $response['message']);
}

echo json_encode($response);
exit;
?>
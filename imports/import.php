<?php
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);


// Log request for debugging
file_put_contents('import_debug.log', print_r(['time' => date('Y-m-d H:i:s'), 'input' => file_get_contents('php://input')], true), FILE_APPEND);

include('../db.php');

if (!$con || mysqli_connect_error()) {
    file_put_contents('import_debug.log', "Database connection failed: " . mysqli_connect_error() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'errors' => ['Database connection failed']]);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$rows = $input['rows'] ?? [];
$errorMessages = [];
$importedCount = 0;

const MAX_FUNCTION_NAME = 50;
const MAX_DEPT_CODE = 15;
const MAX_DEPT_NAME = 50;

if (empty($rows)) {
    $errorMessages[] = "No data received";
    file_put_contents('import_debug.log', "No data received\n", FILE_APPEND);
}

foreach ($rows as $index => $data) {
    if (count($data) < 4) {
        $errorMessages[] = "Row " . ($index + 2) . ": Missing fields";
        continue;
    }

    [$businessUnit, $functionName, $deptCode, $deptName] = array_map('trim', array_map('strval', $data));

    // Field validation
    $errors = [];
    if (empty($businessUnit)) $errors[] = "Business Unit required";
    if (empty($functionName)) $errors[] = "Function Name required";
    if (empty($deptCode)) $errors[] = "Department Code required";
    if (empty($deptName)) $errors[] = "Department Name required";
    
    if (strlen($functionName) > MAX_FUNCTION_NAME) $errors[] = "Function Name exceeds max length of " . MAX_FUNCTION_NAME . " characters";
    if (strlen($deptCode) > MAX_DEPT_CODE) $errors[] = "Department Code exceeds max length of " . MAX_DEPT_CODE . " characters";
    if (strlen($deptName) > MAX_DEPT_NAME) $errors[] = "Department Name exceeds max length of " . MAX_DEPT_NAME . " characters";

    // Check duplicate department code
    $checkStmt = $con->prepare("SELECT department_code FROM department WHERE department_code = ?");
    if (!$checkStmt) {
        $errorMessages[] = "Row " . ($index + 2) . ": Database error - Prepare failed";
        continue;
    }
    $checkStmt->bind_param("s", $deptCode);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        $errors[] = "Department Code '$deptCode' already exists";
    }
    $checkStmt->close();

    if (!empty($errors)) {
        $errorMessages[] = "Row " . ($index + 2) . ": " . implode(', ', $errors);
        continue;
    }

    // Insert record
    $insertStmt = $con->prepare("INSERT INTO department 
        (business_unit_name, function_name, department_code, department_name, created_at)
        VALUES (?, ?, ?, ?, NOW())");
    if (!$insertStmt) {
        $errorMessages[] = "Row " . ($index + 2) . ": Database error - Prepare failed";
        continue;
    }
    $insertStmt->bind_param("ssss", $businessUnit, $functionName, $deptCode, $deptName);
    
    if (!$insertStmt->execute()) {
        $errorMessages[] = "Row " . ($index + 2) . ": Database error - " . $insertStmt->error;
    } else {
        $importedCount++;
    }
    $insertStmt->close();
}

// Store messages in session for display after redirect
$_SESSION['successMessage'] = $importedCount > 0 ? "Imported $importedCount departments successfully!" : '';
$_SESSION['errorMessages'] = $errorMessages;

echo json_encode([
    'success' => $importedCount > 0,
    'message' => $importedCount > 0 ? "Imported $importedCount departments successfully!" : '',
    'errors' => $errorMessages
]);
exit();
?>
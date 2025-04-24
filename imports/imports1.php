<?php
ob_start();
session_start();
include('../db.php');

header('Content-Type: application/json');

// Log incoming request
file_put_contents('../logs/import_log.txt', date('Y-m-d H:i:s') . " - Request received: " . file_get_contents('php://input') . "\n", FILE_APPEND);

$response = ['success' => false, 'message' => '', 'errors' => []];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['rows']) || !isset($input['type']) || $input['type'] !== 'location') {
        throw new Exception('Invalid data format');
    }

    $rows = $input['rows'];
    file_put_contents('../logs/import_log.txt', date('Y-m-d H:i:s') . " - Rows: " . json_encode($rows) . "\n", FILE_APPEND);

    $maxLocationNameLength = 100;
    $maxLocationCodeLength = 15;
    $errors = [];

    foreach ($rows as $index => $row) {
        if (count($row) < 2) {
            $errors[] = "Row " . ($index + 2) . ": Missing required fields";
            continue;
        }

        $locationCode = trim($row[0]);
        $locationName = trim($row[1]);

        // Validation
        if (empty($locationCode) || empty($locationName)) {
            $errors[] = "Row " . ($index + 2) . ": Location Code and Name are required";
            continue;
        }
        if (strlen($locationCode) > $maxLocationCodeLength) {
            $errors[] = "Row " . ($index + 2) . ": Location Code exceeds $maxLocationCodeLength characters";
            continue;
        }
        if (strlen($locationName) > $maxLocationNameLength) {
            $errors[] = "Row " . ($index + 2) . ": Location Name exceeds $maxLocationNameLength characters";
            continue;
        }

        // Check for duplicate location code
        $checkQuery = "SELECT COUNT(*) as count FROM location WHERE location_code = ?";
        $stmt = mysqli_prepare($con, $checkQuery);
        if (!$stmt) {
            throw new Exception('Database error: ' . mysqli_error($con));
        }
        mysqli_stmt_bind_param($stmt, 's', $locationCode);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if ($row['count'] > 0) {
            $errors[] = "Row " . ($index + 2) . ": Location Code '$locationCode' already exists";
            continue;
        }

        // Insert data
        $insertQuery = "INSERT INTO location (location_code, location_name, created_at) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($con, $insertQuery);
        if (!$stmt) {
            throw new Exception('Database error: ' . mysqli_error($con));
        }
        mysqli_stmt_bind_param($stmt, 'ss', $locationCode, $locationName);
        if (!mysqli_stmt_execute($stmt)) {
            $errors[] = "Row " . ($index + 2) . ": Failed to import - " . mysqli_error($con);
        }
    }

    if (empty($errors)) {
        $response['success'] = true;
        $response['message'] = "Locations imported successfully";
        $_SESSION['successMessage'] = $response['message'];
    } else {
        $response['errors'] = $errors;
        $_SESSION['errorMessages'] = $errors;
    }

} catch (Exception $e) {
    $response['errors'] = [$e->getMessage()];
    $_SESSION['errorMessages'] = $response['errors'];
    file_put_contents('../logs/import_log.txt', date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n", FILE_APPEND);
}

echo json_encode($response);
mysqli_close($con);
ob_end_flush();
?>
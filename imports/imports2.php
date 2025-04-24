<?php
ob_start();
session_start();
include('../db.php');

header('Content-Type: application/json');

// Log incoming request
file_put_contents('../logs/import_log.txt', date('Y-m-d H:i:s') . " - Request received: " . file_get_contents('php://input') . "\n", FILE_APPEND);

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['rows']) || !isset($input['type']) || $input['type'] !== 'skill') {
        throw new Exception('Invalid data format');
    }

    $rows = $input['rows'];
    file_put_contents('../logs/import_log.txt', date('Y-m-d H:i:s') . " - Rows: " . json_encode($rows) . "\n", FILE_APPEND);

    $maxSkillNameLength = 50;
    $maxDepartmentCodeLength = 15;
    $maxSkillCategoryLength = 50;
    $validCategories = ['Technical', 'Behavioural', 'Knowledge'];
    $errors = [];

    // Fetch valid category IDs
    $categoryQuery = "SELECT category_id, category_name FROM skill_category WHERE category_name IN ('Technical', 'Behavioural', 'Knowledge')";
    $categoryResult = mysqli_query($con, $categoryQuery);
    if (!$categoryResult) {
        throw new Exception('Database error: ' . mysqli_error($con));
    }
    $categoryMap = [];
    while ($row = mysqli_fetch_assoc($categoryResult)) {
        $categoryMap[$row['category_name']] = $row['category_id'];
    }

    foreach ($rows as $index => $row) {
        if (count($row) < 3) {
            $errors[] = "Row " . ($index + 2) . ": Missing required fields";
            continue;
        }

        $departmentCode = trim($row[0]);
        $skillCategory = trim($row[1]);
        $skillName = trim($row[2]);
        $skillDefinition = isset($row[3]) ? trim($row[3]) : '';

        // Validation
        if (empty($departmentCode) || empty($skillCategory) || empty($skillName)) {
            $errors[] = "Row " . ($index + 2) . ": Department Code, Skill Category, and Skill Name are required";
            continue;
        }
        if (strlen($departmentCode) > $maxDepartmentCodeLength) {
            $errors[] = "Row " . ($index + 2) . ": Department Code exceeds $maxDepartmentCodeLength characters";
            continue;
        }
        if (strlen($skillCategory) > $maxSkillCategoryLength) {
            $errors[] = "Row " . ($index + 2) . ": Skill Category exceeds $maxSkillCategoryLength characters";
            continue;
        }
        if (strlen($skillName) > $maxSkillNameLength) {
            $errors[] = "Row " . ($index + 2) . ": Skill Name exceeds $maxSkillNameLength characters";
            continue;
        }
        if (!in_array($skillCategory, $validCategories)) {
            $errors[] = "Row " . ($index + 2) . ": Invalid Skill Category. Must be one of: " . implode(', ', $validCategories);
            continue;
        }

        // Check if department code exists
        $deptQuery = "SELECT COUNT(*) as count FROM department WHERE department_code = ?";
        $stmt = mysqli_prepare($con, $deptQuery);
        if (!$stmt) {
            throw new Exception('Database error: ' . mysqli_error($con));
        }
        mysqli_stmt_bind_param($stmt, 's', $departmentCode);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if ($row['count'] == 0) {
            $errors[] = "Row " . ($index + 2) . ": Department Code '$departmentCode' does not exist";
            continue;
        }

        // Check for duplicate skill
        $checkQuery = "SELECT COUNT(*) as count FROM skills WHERE department_code = ? AND skill_category_name = ? AND skill_name = ?";
        $stmt = mysqli_prepare($con, $checkQuery);
        if (!$stmt) {
            throw new Exception('Database error: ' . mysqli_error($con));
        }
        $categoryId = $categoryMap[$skillCategory];
        mysqli_stmt_bind_param($stmt, 'sis', $departmentCode, $categoryId, $skillName);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if ($row['count'] > 0) {
            $errors[] = "Row " . ($index + 2) . ": Skill '$skillName' already exists for Department '$departmentCode' and Category '$skillCategory'";
            continue;
        }

        // Insert data
        $insertQuery = "INSERT INTO skills (department_code, skill_category_name, skill_name, skill_definition, created_at) VALUES (?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($con, $insertQuery);
        if (!$stmt) {
            throw new Exception('Database error: ' . mysqli_error($con));
        }
        mysqli_stmt_bind_param($stmt, 'siss', $departmentCode, $categoryId, $skillName, $skillDefinition);
        if (!mysqli_stmt_execute($stmt)) {
            $errors[] = "Row " . ($index + 2) . ": Failed to import - " . mysqli_error($con);
        }
    }

    if (empty($errors)) {
        $response['success'] = true;
        $response['message'] = "Skills imported successfully";
        $_SESSION['successMessage'] = $response['message'];
    } else {
        $response['message'] = implode('; ', $errors);
        $_SESSION['errorMessages'] = [$response['message']];
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $_SESSION['errorMessages'] = [$response['message']];
    file_put_contents('../logs/import_log.txt', date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n", FILE_APPEND);
}

echo json_encode($response);
mysqli_close($con);
ob_end_flush();
?>
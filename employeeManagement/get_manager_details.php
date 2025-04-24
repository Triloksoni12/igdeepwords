<?php
header('Content-Type: application/json');
include('../db.php');

if (!isset($_GET['name'])) {
    echo json_encode(['error' => 'No manager name provided']);
    exit();
}

$name = explode(' ', urldecode($_GET['name']));
$firstName = $name[0] ?? '';
$lastName = $name[1] ?? '';

if (empty($firstName)) {
    echo json_encode(['error' => 'Invalid manager name']);
    exit();
}

try {
    $sql = "SELECT e.employee_code, e.first_name, e.last_name, e.email, e.role_id, e.title, e.is_active, 
            e.location_code, e.department_code, l.location_name, d.department_name
            FROM employee e
            LEFT JOIN location l ON e.location_code = l.location_code
            LEFT JOIN department d ON e.department_code = d.department_code
            WHERE e.first_name = ? AND (e.last_name = ? OR ? = '')";
    $stmt = $con->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $con->error);
    }
    $stmt->bind_param('sss', $firstName, $lastName, $lastName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($manager = $result->fetch_assoc()) {
        // Fetch role name
        $roleStmt = $con->prepare("SELECT role_name FROM roles WHERE role_id = ?");
        if (!$roleStmt) {
            throw new Exception('Prepare failed: ' . $con->error);
        }
        $roleStmt->bind_param('i', $manager['role_id']);
        $roleStmt->execute();
        $roleResult = $roleStmt->get_result();
        $manager['role_name'] = $roleResult->num_rows > 0 ? $roleResult->fetch_assoc()['role_name'] : 'N/A';
        $roleStmt->close();

        // Fetch direct reports
        $reportSql = "SELECT first_name, last_name FROM employee WHERE reporting_manager_code = ?";
        $reportStmt = $con->prepare($reportSql);
        if (!$reportStmt) {
            throw new Exception('Prepare failed: ' . $con->error);
        }
        $reportStmt->bind_param('s', $manager['employee_code']);
        $reportStmt->execute();
        $reportResult = $reportStmt->get_result();
        $directReports = [];
        while ($report = $reportResult->fetch_assoc()) {
            $directReports[] = $report;
        }
        $reportStmt->close();

        echo json_encode(['manager' => $manager, 'direct_reports' => $directReports]);
    } else {
        echo json_encode(['manager' => null, 'error' => 'Manager not found']);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} finally {
    $con->close();
}
?>
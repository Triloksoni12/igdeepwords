<?php
// Include necessary libraries for PhpSpreadsheet
require '../vendor/autoload.php'; // Make sure to update the path if you manually download the library

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Include your DB connection and any other necessary files
include '../db.php';

// Initialize search variables (you can adapt this to the existing search filters if needed)
$searchTitle = $_POST['title'] ?? '';
$searchLocation = $_POST['location'] ?? '';
$searchDepartment = $_POST['department'] ?? '';

$roles = [];
$rolesResult = $con->query("SELECT role_id, role_name FROM roles");
while ($role = $rolesResult->fetch_assoc()) {
    $roles[$role['role_id']] = $role['role_name'];
}

// Construct SQL query based on search filters
$sql = "SELECT e.employee_code, e.first_name, e.last_name, e.email, e.role_id, e.title, e.reporting_manager_code, e.is_active, 
        (SELECT CONCAT(first_name, ' ', last_name) FROM employee WHERE employee_code = e.reporting_manager_code) AS manager_name 
        FROM employee e 
        WHERE 1=1";
$params = [];

// Apply search filters
if (!empty($searchTitle)) {
    $sql .= " AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ?)";
    $params[] = "%$searchTitle%";
    $params[] = "%$searchTitle%";
    $params[] = "%$searchTitle%";
}
if (!empty($searchLocation)) {
    $sql .= " AND e.location_code = ?";
    $params[] = $searchLocation;
}
if (!empty($searchDepartment)) {
    $sql .= " AND e.department_code = ?";
    $params[] = $searchDepartment;
}

// Fetch employee data
$stmt = $con->prepare($sql);
if ($params) {
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Initialize PhpSpreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Employee List');

// Set headers for the Excel file
$sheet->setCellValue('A1', 'Employee Code');
$sheet->setCellValue('B1', 'First Name');
$sheet->setCellValue('C1', 'Last Name');
$sheet->setCellValue('D1', 'Email');
$sheet->setCellValue('E1', 'Role');
$sheet->setCellValue('F1', 'Title');
$sheet->setCellValue('G1', 'Manager');
$sheet->setCellValue('H1', 'Active Status');

// Fetching and writing data to Excel
$rowNum = 2; // Start row for data
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNum, $row['employee_code']);
    $sheet->setCellValue('B' . $rowNum, $row['first_name']);
    $sheet->setCellValue('C' . $rowNum, $row['last_name']);
    $sheet->setCellValue('D' . $rowNum, $row['email']);
    $sheet->setCellValue('E' . $rowNum, $roles[$row['role_id']]);
    $sheet->setCellValue('F' . $rowNum, $row['title']);
    $sheet->setCellValue('G' . $rowNum, $row['manager_name'] ?? 'N/A');
    $sheet->setCellValue('H' . $rowNum, $row['is_active'] == 1 ? 'Active' : 'Inactive');
    $rowNum++;
}

// Set column widths and text alignment
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Optional: Apply bold formatting to the header row
$headerStyle = [
    'font' => [
        'bold' => true,
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
];
$sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

// Set the response headers to force download the file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="employees.xlsx"');
header('Cache-Control: max-age=0');

// Write the file to output
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>

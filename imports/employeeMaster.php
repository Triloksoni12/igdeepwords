<?php
// Include header and database connection
include '../header.php';
include '../db.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Set maximum lengths for fields
$maxNameLength = 50; // For first and last name
$maxEmailLength = 100; // For email
$maxJobTypeLength = 20; // Adjust based on your requirements

// Initialize variables for messages
$successMessage = "";
$errorMessages = [];

// Expected Excel column names
$expectedColumns = [
    'Employee Code',
    'Department Code',
    'Location Code',
    'Role Id',
    'Reporting Manager Code',
    'First Name',
    'Last Name',
    'Email',
    'Date Of Hiring',
    'Title',
    'Job Type'
];

// Process file upload and data import
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['importFile'])) {
    $filePath = $_FILES['importFile']['tmp_name'];

    // Check if the uploaded file is empty
    if (filesize($filePath) == 0) {
        $errorMessages[] = "The uploaded file is empty. Please upload a valid file.";
    } else {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $importedRows = 0;

        // Validate column names
        $actualColumns = $worksheet->rangeToArray('A1:K1')[0]; // Get the first row (header)
        if ($actualColumns !== $expectedColumns) {
            $errorMessages[] = "The column names in the Excel file do not match the expected format.";
        } else {
            // Loop through each row in the sheet
            foreach ($worksheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);

                // Get cell values into an array
                $data = [];
                foreach ($cellIterator as $cell) {
                    $data[] = $cell->getValue();
                }

                // Skip header row
                if ($row->getRowIndex() == 1) continue;

                // Skip empty rows
                if (empty(array_filter($data))) continue;

                // Check if there are enough fields
                if (count($data) < count($expectedColumns)) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: All fields are mandatory.";
                    continue;
                }

                // Assign values with trimming
                list(
                    $employee_code,
                    $department_code,
                    $location_code,
                    $role_id,
                    $reporting_manager_code,
                    $first_name,
                    $last_name,
                    $email,
                    $date_of_hiring,
                    $title,
                    $job_type
                ) = array_map('trim', $data);

                // Convert Excel date format to MySQL date format if necessary
                if (is_numeric($date_of_hiring)) {
                    $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date_of_hiring);
                    $date_of_hiring = $excelDate->format('Y-m-d');
                }

                // Validate inputs
                if (strlen($first_name) > $maxNameLength) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: First Name '$first_name' exceeds max length of $maxNameLength characters.";
                    continue;
                }
                if (strlen($last_name) > $maxNameLength) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: Last Name '$last_name' exceeds max length of $maxNameLength characters.";
                    continue;
                }
                if (strlen($email) > $maxEmailLength) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: Email '$email' exceeds max length of $maxEmailLength characters.";
                    continue;
                }
                if (strlen($job_type) > $maxJobTypeLength) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: Job Type '$job_type' exceeds max length of $maxJobTypeLength characters.";
                    continue;
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: Invalid email '$email'.";
                    continue;
                }

                // Check for unique email
                $checkQuery = "SELECT * FROM employee WHERE email = ?";
                $stmt = $con->prepare($checkQuery);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $errorMessages[] = "Row {$row->getRowIndex()}: Email '$email' already exists.";
                    continue;
                }

                // Validate reporting manager code
                if (!empty($reporting_manager_code)) {
                    $managerCheckQuery = "SELECT * FROM employee WHERE employee_code = ?";
                    $managerStmt = $con->prepare($managerCheckQuery);
                    $managerStmt->bind_param("s", $reporting_manager_code);
                    $managerStmt->execute();
                    $managerResult = $managerStmt->get_result();
                    if ($managerResult->num_rows === 0) {
                        $reporting_manager_code = null; // Set to NULL if not found
                        $errorMessages[] = "Row {$row->getRowIndex()}: Reporting manager code '$reporting_manager_code' does not exist, setting to NULL.";
                    }
                }

                // Validate department code
                if (!empty($department_code)) {
                    $departmentCheckQuery = "SELECT * FROM department WHERE department_code = ?";
                    $departmentStmt = $con->prepare($departmentCheckQuery);
                    $departmentStmt->bind_param("s", $department_code);
                    $departmentStmt->execute();
                    $departmentResult = $departmentStmt->get_result();
                    if ($departmentResult->num_rows === 0) {
                        $department_code = null; // Set to NULL if not found
                        $errorMessages[] = "Row {$row->getRowIndex()}: Department code '$department_code' does not exist, setting to NULL.";
                    }
                }

                // Insert data using prepared statements
                $insertQuery = "INSERT INTO employee (employee_code, department_code, location_code, role_id, reporting_manager_code, first_name, last_name, email, date_of_hiring, title, job_type, created_at) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                $insertStmt = $con->prepare($insertQuery);
                $insertStmt->bind_param("sssssssssss", $employee_code, $department_code, $location_code, $role_id, $reporting_manager_code, $first_name, $last_name, $email, $date_of_hiring, $title, $job_type);
                if ($insertStmt->execute()) {
                    $importedRows++;
                } else {
                    $errorMessages[] = "Row {$row->getRowIndex()}: Error inserting data - " . $insertStmt->error;
                }
            }

            // Set success message if any rows were imported
            if ($importedRows > 0) {
                $successMessage = "$importedRows employees imported successfully!";
            }
        }
    }
}

// Pagination settings
$perPage = 10; // Set records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Sorting settings
$sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'employee_code';
$sortOrder = isset($_GET['order']) ? $_GET['order'] : 'ASC';

// Allowable sort columns
$allowedSortColumns = ['employee_code', 'department_code', 'location_code', 'role_id', 'reporting_manager_code', 'first_name', 'last_name', 'email', 'date_of_hiring', 'title', 'job_type', 'created_at'];
if (!in_array($sortColumn, $allowedSortColumns)) {
    $sortColumn = 'employee_code'; // Default sort column
}

// Count total records
$totalQuery = "SELECT COUNT(*) as total FROM employee";
$totalResult = mysqli_query($con, $totalQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $perPage);

// Fetch employee data with role names
$query = "
SELECT e.employee_code, e.first_name, e.last_name, e.email, r.role_name AS role, 
       e.title, CONCAT(m.first_name, ' ', m.last_name) AS manager, e.created_at
FROM employee e
LEFT JOIN roles r ON e.role_id = r.role_id  -- Ensure this matches your actual column name
LEFT JOIN employee m ON e.reporting_manager_code = m.employee_code
ORDER BY e.employee_code $sortOrder
";


$result = mysqli_query($con, $query);

// Close database connection
$con->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css"> <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            /* Light background for the page */
        }

        .container {
            margin-top: 30px;
            /* Add space above the container */
        }

        .card {
            border-radius: 15px;
            /* Rounded corners for the card */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            /* Soft shadow */
        }

        .card-header {
            background-color: #007bff;
            /* Bootstrap primary color */
            color: white;
            /* White text for header */
            border-top-left-radius: 15px;
            /* Rounded corners */
            border-top-right-radius: 15px;
            /* Rounded corners */
        }

        .table th a {
            color: white;
            /* Set link color to white */
        }

        .header-link {
            color: white;
            /* Set link color to white */
            text-decoration: none;
            /* Remove underline */
        }

        .header-link:hover {
            text-decoration: underline;
            /* Optional: underline on hover */
        }







        .table tr th {
            background-color: #007bff;
            /* Bootstrap primary color for table header */
            color: white;
            /* White text for table header */
            cursor: pointer;
            /* Indicate sortable columns */

            /* Maintain consistent padding */
            text-align: left;
            /* Align text to the left */
        }




        .active-toggle {
            cursor: pointer;
            /* Pointer for checkbox */
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
            /* Adjust button padding */
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Employee Master</h1>
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                <li class="breadcrumb-item">
                    <a href="#"><i class="fas fa-upload"></i> Import</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Employee Master</li>
            </ol>
        </nav>

        <!-- Display Success and Error Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($successMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMessages)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    <?php foreach ($errorMessages as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- File Import Form -->
        <div class="card">
            <div class="card-header">
                <h5>Import Employees</h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="importFile" class="form-label">Select Excel File</label>
                        <input type="file" class="form-control" id="importFile" name="importFile" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Import</button>
                </form>

                <div class="card mt-4">
                    <div class="card-header">Instructions</div>
                    <div class="card-body">
                    <p>While importing the master data for employee following points should be considered:</p>
                        <ul>
                            
                            <li>1. All the departments, locations, and skills data should be imported prior to the employee data import.</li>
                            <li>2. Employee code should be unique.</li>
                            <li>3. The email address should be valid.</li>
                            <li>4. Joining Date format should be DD-MM-YYYY.</li>
                            <li>5. Department, Location Code, and Role Id should exist in the system with respect to each employee.</li>
                            <li>6. All fields are mandatory to import employee master except the Job Type field.</li>
                            <li>7. Reporting Manager Code field is mandatory for all roles of employee except Superuser.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Employees Table -->
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Employees List</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="text-align: left;">
                                        <a href="?sort=employee_code&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Code <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=first_name&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            First Name <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=last_name&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Last Name <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=email&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Email <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=role&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Role <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=title&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Title <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=manager&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Manager(s) <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                    <th style="text-align: left;">
                                        <a href="?sort=created_at&order=<?= $sortOrder === 'ASC' ? 'DESC' : 'ASC' ?>" class="header-link">
                                            Date Created <i class="fas <?= $sortOrder === 'ASC' ? 'fa-sort-up' : 'fa-sort-down' ?>"></i>
                                        </a>
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['employee_code']) ?></td>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['first_name']) ?></td>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['last_name']) ?></td>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['email']) ?></td>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['role']) ?></td>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['title']) ?></td>
                                        <td style='border-right: 1px solid #ddd; text-align: left;'><?= htmlspecialchars($row['manager']) ?></td>
                                        <td style='text-align: left;'><?= htmlspecialchars($row['created_at']) ?></td> <!-- No border for the last cell -->
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>

                        </table>

                        <!-- Pagination Links -->
                        <nav>
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?= max($page - 1, 1); ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>">
                                        <i class="fas fa-chevron-left"></i> Previous
                                    </a>
                                </li>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= ($i === $page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&sort=<?= $sortColumn ?>&order=<?= $sortOrder; ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?= min($page + 1, $totalPages); ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>

                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?= $totalPages; ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>">
                                        Last >> <i class="fas fa-arrow-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>

                        <!-- Page info -->
                        <div class="text-center mt-3">
                            <small>
                                Page <?= $page; ?> of <?= $totalPages; ?>, showing <?= $perPage; ?> record(s) out of <?= $totalRecords; ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>



    </div>
    <?php include '../footer.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
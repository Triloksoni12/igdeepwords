<?php
ob_start(); // Start output buffering

iinclude '../headers/header3.php';
include '../header.php';
// Include database connection
include '../db.php';

// Define the upload directory globally
define('UPLOAD_DIR', '../uploads/');

// Check if the uploads directory exists, if not, create it
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true); // Create directory with permissions
}

// Handle form submission for adding employee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $dateOfBirth = $_POST['date_of_birth'];
    $title = $_POST['title'];
    $role = $_POST['role'];
    $reportingManager = $_POST['reporting_manager'];
    $dateOfHire = $_POST['date_of_hire'];
    $jobType = $_POST['job_type'] === 'Other' ? $_POST['other_job_type'] : $_POST['job_type'];
    $department = $_POST['department'];
    $location = $_POST['location'];

    // Generate employee code
    $sql = "SELECT MAX(employee_code) AS max_code FROM employee";
    $result = $con->query($sql);
    $row = $result->fetch_assoc();
    $maxCode = $row['max_code'];

    if ($maxCode) {
        $codeNumber = (int)substr($maxCode, 3) + 1; // Get the next number
        $employeeCode = 'EMP' . str_pad($codeNumber, 3, '0', STR_PAD_LEFT); // Format as EMP001
    } else {
        $employeeCode = 'EMP001'; // Default if no employees exist
    }

    // Initialize the profile picture variable
    $profilePicture = '';

    // Validate email domain
    if (!preg_match('/@i-Connectresources\.com$/', $email)) {
        $_SESSION['error'] = "Email must end with @i-Connectresources.com.";
    }

    // Handle file upload for profile picture
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $fileTmp = $_FILES['profile_picture']['tmp_name'];
        $fileName = basename($_FILES['profile_picture']['name']);
        $targetFilePath = UPLOAD_DIR . $fileName;

        // Check if the file is an image
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            // Move the uploaded file to the target directory
            if (move_uploaded_file($fileTmp, $targetFilePath)) {
                $profilePicture = $fileName;
            } else {
                $_SESSION['error'] = "Error: Unable to move the uploaded file.";
            }
        } else {
            $_SESSION['error'] = "Error: Invalid file type. Only JPG, PNG, and GIF files are allowed.";
        }
    } elseif ($_FILES['profile_picture']['error'] != 4) {
        $_SESSION['error'] = "Error: " . $_FILES['profile_picture']['error'];
    }

    // Check for empty mandatory fields
    if (empty($firstName) || empty($lastName) || empty($email) || empty($dateOfBirth) || empty($title) || empty($role) || empty($reportingManager) || empty($dateOfHire) || empty($jobType) || empty($department) || empty($location)) {
        $_SESSION['error'] = "Please fill in all mandatory fields.";
    } else if (!isset($_SESSION['error'])) {
        // Prepare SQL insert statement
        $insertSql = "INSERT INTO employee (employee_code, first_name, last_name, email, date_of_birth, title, role_id, reporting_manager_code, date_of_hiring, job_type, department_code, location_code, profile_picture) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($insertSql);
        $stmt->bind_param("sssssssssssss", $employeeCode, $firstName, $lastName, $email, $dateOfBirth, $title, $role, $reportingManager, $dateOfHire, $jobType, $department, $location, $profilePicture);

        // Execute the statement and check for success
        if ($stmt->execute()) {
            $_SESSION['success'] = "Employee added successfully.";
            header("Location: manageEmployees.php");
            exit();
        } else {
            $_SESSION['error'] = "Error adding employee: " . $con->error;
        }
    }
}

// Fetch data for dropdowns
$managers = $con->query("SELECT employee_code, CONCAT(first_name, ' ', last_name) AS full_name FROM employee WHERE role_id = 2");
$departments = $con->query("SELECT department_code, department_name FROM department");
$locations = $con->query("SELECT location_code, location_name FROM location");
$roles = $con->query("SELECT role_id, role_name FROM roles");

// Fetch job types from the database
$jobTypes = [];
$query = "SELECT DISTINCT job_type FROM employee WHERE job_type IS NOT NULL";
$result = $con->query($query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $jobTypes[] = $row['job_type'];
    }
}

// Add 'Other' option
$jobTypes[] = 'Other';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <title>Add Employee</title>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-start mb-4">Add Employee</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                <li class="breadcrumb-item"><a href="manageEmployees.php">Employee Management</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Employee</li>
            </ol>
        </nav>

        <!-- Display error or success message -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div class="card mb-5">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><span><strong>Add Employee</strong></span></h5>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="p-4 mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" maxlength="30" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" maxlength="30" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" maxlength="50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <?php while ($role = $roles->fetch_assoc()): ?>
                                    <option value="<?php echo $role['role_id']; ?>"><?php echo $role['role_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="reporting_manager" class="form-label">Reporting Manager <span class="text-danger">*</span></label>
                            <select class="form-select" id="reporting_manager" name="reporting_manager" required>
                                <option value="">Select Manager</option>
                                <?php while ($manager = $managers->fetch_assoc()): ?>
                                    <option value="<?php echo $manager['employee_code']; ?>"><?php echo $manager['full_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_of_hire" class="form-label">Date of Hiring <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_of_hire" name="date_of_hire" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="job_type" class="form-label">Job Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="job_type" name="job_type" required onchange="showOtherJobTypeInput(this)">
                                <option value="">Select Job Type</option>
                                <?php foreach ($jobTypes as $type): ?>
                                    <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" class="form-control mt-2" id="other_job_type" name="other_job_type" style="display:none;" placeholder="Please specify">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                            <select class="form-select" id="department" name="department" required>
                                <option value="">Select Department</option>
                                <?php while ($department = $departments->fetch_assoc()): ?>
                                    <option value="<?php echo $department['department_code']; ?>"><?php echo $department['department_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                            <select class="form-select" id="location" name="location" required>
                                <option value="">Select Location</option>
                                <?php while ($location = $locations->fetch_assoc()): ?>
                                    <option value="<?php echo $location['location_code']; ?>"><?php echo $location['location_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="profile_picture" class="form-label">Profile Picture</label>
                            <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Employee</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showOtherJobTypeInput(select) {
            const otherJobTypeInput = document.getElementById('other_job_type');
            if (select.value === 'Other') {
                otherJobTypeInput.style.display = 'block';
            } else {
                otherJobTypeInput.style.display = 'none';
                otherJobTypeInput.value = ''; // Clear input if it's not used
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

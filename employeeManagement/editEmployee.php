<?php
ob_start(); // Start output buffering
include '../header.php';
// Include database connection
include '../db.php';

// Define the upload directory globally
define('UPLOAD_DIR', '../Uploads/');

// Check if the uploads directory exists, if not, create it
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true); // Create directory with permissions
}

// Get employee ID from URL
$employeeCode = isset($_GET['id']) ? $_GET['id'] : '';
if (!$employeeCode) {
    die("Employee code is required.");
}

// Verify database connection
if (!$con || $con->connect_error) {
    $_SESSION['error'] = "Database connection failed: " . ($con ? $con->connect_error : "No connection object");
    header("Location: editEmployee.php?id=" . urlencode($employeeCode));
    exit();
}

// Fetch employee data
$sql = "SELECT * FROM employee WHERE employee_code = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $employeeCode);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if (!$employee) {
    die("Employee not found.");
}

// Function to check for circular dependency in reporting hierarchy
function checkCircularDependency($con, $employeeCode, $reportingManagerCode, $maxDepth = 10) {
    $currentCode = $reportingManagerCode;
    $depth = 0;

    while ($currentCode && $depth < $maxDepth) {
        if ($currentCode === $employeeCode) {
            return true; // Circular dependency detected
        }

        // Fetch the reporting manager of the current employee
        $sql = "SELECT reporting_manager_code FROM employee WHERE employee_code = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $currentCode);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row || !$row['reporting_manager_code']) {
            break;
        }

        $currentCode = $row['reporting_manager_code'];
        $depth++;
    }

    return false; // No circular dependency
}

// Handle form submission for updating employee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $dateOfBirth = $_POST['date_of_birth'];
    $title = $_POST['title'];
    $role = $_POST['role'];
    $reportingManager = $_POST['reporting_manager'] ?? null; // Allow null for Superuser
    $dateOfHire = $_POST['date_of_hire'];
    $jobType = $_POST['job_type'];
    $department = $_POST['department'];
    $location = $_POST['location'];

    // Initialize the profile picture variable
    $profilePicture = $employee['profile_picture'];

    // Get current date for validation
    $currentDate = date('Y-m-d');

    // Validate email domain
    if (!preg_match('/@i-connectresources\.com$/', $email)) {
        $_SESSION['error'] = "Email must end with @i-connectresources.com";
    }

    // Validate date of birth (must be in the past)
    if ($dateOfBirth >= $currentDate) {
        $_SESSION['error'] = "Date of birth must be in the past.";
    }

    // Validate date of hire (must be in the past)
    if ($dateOfHire >= $currentDate) {
        $_SESSION['error'] = "Date of hire must be in the past.";
    }

    // Skip reporting manager validations if role is Superuser (role_id = 1)
    if ($role != 1) {
        // Validate reporting manager (cannot be the same as the employee being edited)
        if ($reportingManager === $employeeCode) {
            $_SESSION['error'] = "An employee cannot be their own reporting manager.";
        }

        // Validate reporting manager (cannot create a circular dependency)
        if (!isset($_SESSION['error']) && $reportingManager && checkCircularDependency($con, $employeeCode, $reportingManager)) {
            $_SESSION['error'] = "Invalid reporting manager selection: This would create a circular reporting loop.";
        }
    } else {
        // If role is Superuser, set reporting manager to NULL
        $reportingManager = null;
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

    // Check for empty mandatory fields (skip reporting manager if Superuser)
    $mandatoryFieldsCheck = empty($firstName) || empty($lastName) || empty($email) || empty($dateOfBirth) || empty($role) || empty($dateOfHire) || empty($department);
    $reportingManagerCheck = $role != 1 && empty($reportingManager); // Require reporting manager only if not Superuser

    if ($mandatoryFieldsCheck || $reportingManagerCheck) {
        $_SESSION['error'] = "Please fill in all mandatory fields.";
    } else if (!isset($_SESSION['error'])) {
        // Start transaction
        $con->autocommit(false);

        // Prepare SQL update statement
        $updateSql = "UPDATE employee SET 
                        first_name = ?, 
                        last_name = ?, 
                        email = ?, 
                        date_of_birth = ?, 
                        title = ?, 
                        role_id = ?, 
                        reporting_manager_code = ?, 
                        date_of_hiring = ?, 
                        job_type = ?, 
                        department_code = ?, 
                        location_code = ?, 
                        profile_picture = ? 
                      WHERE employee_code = ?";
        $stmt = $con->prepare($updateSql);
        $stmt->bind_param("sssssssssssss", $firstName, $lastName, $email, $dateOfBirth, $title, $role, $reportingManager, $dateOfHire, $jobType, $department, $location, $profilePicture, $employeeCode);

        // Execute the statement and check for success
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $con->commit();
                $_SESSION['success'] = "Employee updated successfully.";
                header("Location: manageEmployees.php");
                exit();
            } else {
                $con->rollback();
                $_SESSION['error'] = "No employee found with code: " . htmlspecialchars($employeeCode);
            }
        } else {
            $con->rollback();
            $_SESSION['error'] = "Error updating employee: " . $con->error;
        }

        $con->autocommit(true);
    }
}

// Fetch Managers, Departments, and Roles for dropdowns
$userData = $_SESSION['graph_user_data'];
$loggedInUserCode = $userData['employeeId'];
$managers = $con->query("
    SELECT 
        e.employee_code, 
        CONCAT(e.first_name, ' ', e.last_name) AS full_name,
        e.role_id,
        CASE 
            WHEN e.role_id = 4 THEN 
                (SELECT CONCAT(m.first_name, ' ', m.last_name) 
                 FROM employee m 
                 WHERE m.role_id = 3 AND m.employee_code = e.reporting_manager_code)
            WHEN e.role_id = 3 THEN 
                (SELECT CONCAT(m.first_name, ' ', m.last_name) 
                 FROM employee m 
                 WHERE m.role_id = 2 AND m.employee_code = e.reporting_manager_code)
            WHEN e.role_id = 2 THEN 
                (SELECT CONCAT(m.first_name, ' ', m.last_name) 
                 FROM employee m 
                 WHERE m.role_id = 1 AND m.employee_code = e.reporting_manager_code)
            WHEN e.role_id = 1 THEN 'you are already superuser'
            ELSE 'No manager found'
        END AS manager_name
    FROM employee e
    WHERE e.role_id IN (1, 2, 3) AND e.employee_code != '$loggedInUserCode'
");

// Fetch unique departments, trimming and standardizing case to avoid duplicates
$departments = $con->query("SELECT DISTINCT department_code, TRIM(LOWER(department_name)) AS department_name FROM department");
$seenDepartments = []; // Array to track seen department names
$locations = $con->query("SELECT location_code, location_name FROM location");
$roles = $con->query("SELECT role_id, role_name FROM roles");

// Check if the current role is Superuser to set initial visibility
$isSuperuser = $employee['role_id'] == 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }

        .main-content {
            margin-left: 250px;
            padding: 1.5rem 2rem;
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Assuming the logo is in the header.php, style it for proper alignment */
        .header-logo {
            display: flex;
            align-items: center;
            justify-content: center; /* Center the logo */
            padding: 0.5rem;
        }

        .header-logo img {
            max-height: 40px; /* Adjust based on your logo size */
            width: auto;
        }

        .card {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(94, 234, 212, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.7);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            animation: slideUp 0.8s ease forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-title {
            font-size: 2.25rem;
            font-weight: 700;
            background: white;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .breadcrumb-item {
            position: relative;
            transition: all 0.3s ease;
        }

        .breadcrumb-item:hover {
            color: #93c5fd;
        }

        .breadcrumb-item:not(:last-child):after {
            content: ">";
            margin: 0 8px;
            color: #64748b;
        }
        @keyframes underline {
            from { width: 0; }
            to { width: 100%; }
        }

        .breadcrumb span {
            color: #64748b;
            font-size: 0.875rem;
        }

        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #1e293b;
            border: 1px solid #374151;
            border-radius: 8px;
            color: #e2e8f0;
            font-size: 0.875rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        }

        /* Custom styling for date input to hide default calendar icon and add a custom white one */
        .date-input-container {
            position: relative;
        }

        .date-input-container input[type="date"] {
            padding-right: 2.5rem; /* Space for the custom icon */
        }

        /* Hide the default calendar icon in Webkit browsers (Chrome, Edge, Safari) */
        .date-input-container input[type="date"]::-webkit-calendar-picker-indicator {
            opacity: 0;
            width: 20px;
            height: 20px;
            position: absolute;
            right: 10px;
            cursor: pointer;
        }

        /* Add a custom white calendar icon using ::after */
        .date-input-container::after {
            content: '\f073'; /* Font Awesome calendar icon */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #ffffff; /* White color */
            position: absolute;
            right: 15px;
            top: 70%;
            transform: translateY(-50%);
            pointer-events: none; /* Allows clicking through to the date picker */
            font-size: 1rem;
        }

        .label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }

        .required {
            color: #f87171;
        }

        .btn-primary {
            background: linear-gradient(90deg,rgb(56, 94, 248),rgb(34, 88, 238));
            color: #ffffff;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
           
            box-shadow: linear-gradient(90deg,rgb(56, 94, 248),rgb(34, 88, 238));
        }

        .btn-secondary {
            background: #4b5563;
            color: #e2e8f0;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-secondary:hover {
            background: #6b7280;
            box-shadow: 0 0 10px rgba(107, 114, 128, 0.4);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
        }

        .alert-success {
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .alert-error {
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        /* Two-column grid for the form */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* Two columns */
            gap: 1.5rem;
        }

        /* Single column on smaller screens */
        @media (max-width: 640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="main-content container">
        <!-- Header Section -->
      
          <!-- Header Section -->
          <div class="glass-card rounded-xl p-6 mb-8 fade-in">
            <div class="flex items-center">
                <div class="flex items-center text-sm">
                    <a href="../dashboard.php" class="breadcrumb-item">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                    <a href="manageEmployees.php" class="breadcrumb-item">
                        <i class="fas fa-users mr-1"></i> Employee Management
                    </a>
                    <span class="breadcrumb-item font-semibold text-blue-300">
                        <i class="fas fa-user-cog mr-1"></i> Edit Employee
                    </span>
                </div>
            </div>
            <h1 class="text-3xl font-bold mt-4">Edit Employee</h1>
            
        </div>

        <!-- Form Section -->
        <div class="card">
            <!-- Display error or success message -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['error']); ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <form method="POST" action="editEmployee.php?id=<?php echo htmlspecialchars($employeeCode); ?>" enctype="multipart/form-data">
                <input type="hidden" name="employee_code" value="<?php echo htmlspecialchars($employee['employee_code']); ?>">
                <div class="form-grid">
                    <div>
                        <label for="first_name" class="label">First Name <span class="required">*</span></label>
                        <input type="text" class="input-field" id="first_name" name="first_name" value="<?php echo htmlspecialchars($employee['first_name']); ?>" maxlength="30" required>
                    </div>
                    <div>
                        <label for="last_name" class="label">Last Name <span class="required">*</span></label>
                        <input type="text" class="input-field" id="last_name" name="last_name" value="<?php echo htmlspecialchars($employee['last_name']); ?>" maxlength="30" required>
                    </div>
                    <div>
                        <label for="email" class="label">Email <span class="required">*</span></label>
                        <input type="email" class="input-field" id="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>
                    </div>
                    <div class="date-input-container">
                        <label for="date_of_birth" class="label">Date of Birth <span class="required">*</span></label>
                        <input type="date" class="input-field" id="date_of_birth" name="date_of_birth" value="<?php echo htmlspecialchars($employee['date_of_birth']); ?>" max="<?php echo date('Y-m-d', strtotime('-1 day')); ?>" required>
                    </div>
                    <div>
                        <label for="title" class="label">Title</label>
                        <input type="text" class="input-field" id="title" name="title" value="<?php echo htmlspecialchars($employee['title']); ?>" maxlength="50">
                    </div>
                    <div>
                        <label for="role" class="label">Role <span class="required">*</span></label>
                        <select class="input-field" id="role" name="role" required onchange="toggleReportingManager()">
                            <option value="">Select Role</option>
                            <?php while ($role = $roles->fetch_assoc()): ?>
                                <option value="<?php echo $role['role_id']; ?>" <?php echo ($employee['role_id'] == $role['role_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($role['role_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div id="reporting-manager-container" style="<?php echo $isSuperuser ? 'display: none;' : 'display: block;'; ?>">
                        <label for="reporting_manager" class="label">Reporting Manager <span class="required">*</span></label>
                        <select class="input-field" id="reporting_manager" name="reporting_manager" <?php echo $isSuperuser ? 'disabled' : 'required'; ?>>
                            <option value="">Select Manager</option>
                            <?php while ($manager = $managers->fetch_assoc()): ?>
                                <option value="<?php echo $manager['employee_code']; ?>" <?php echo ($employee['reporting_manager_code'] == $manager['employee_code']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($manager['full_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="date-input-container">
                        <label for="date_of_hire" class="label">Date of Hire <span class="required">*</span></label>
                        <input type="date" class="input-field" id="date_of_hire" name="date_of_hire" value="<?php echo htmlspecialchars($employee['date_of_hiring']); ?>" max="<?php echo date('Y-m-d', strtotime('-1 day')); ?>" required>
                    </div>
                    <div>
                        <label for="job_type" class="label">Job Type <span class="required">*</span></label>
                        <select class="input-field" id="job_type" name="job_type" required>
                            <option value="">Select Job Type</option>
                            <option value="Full-Time" <?php echo ($employee['job_type'] == 'Full-Time') ? 'selected' : ''; ?>>Full-Time</option>
                            <option value="Part-Time" <?php echo ($employee['job_type'] == 'Part-Time') ? 'selected' : ''; ?>>Part-Time</option>
                            <option value="Contract" <?php echo ($employee['job_type'] == 'Contract') ? 'selected' : ''; ?>>Contract</option>
                        </select>
                    </div>
                    <div>
                        <label for="department" class="label">Department <span class="required">*</span></label>
                        <select class="input-field" id="department" name="department">
                            <option value="">Select Department</option>
                            <?php while ($department = $departments->fetch_assoc()): ?>
                                <?php 
                                $deptName = htmlspecialchars($department['department_name']);
                                // Skip if this department name has already been seen
                                if (in_array($deptName, $seenDepartments)) {
                                    continue;
                                }
                                $seenDepartments[] = $deptName;
                                ?>
                                <option value="<?php echo $department['department_code']; ?>" <?php echo ($employee['department_code'] == $department['department_code']) ? 'selected' : ''; ?>>
                                    <?php echo $deptName; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label for="location" class="label">Location</label>
                        <select class="input-field" id="location" name="location">
                            <option value="">Select Location</option>
                            <?php while ($location = $locations->fetch_assoc()): ?>
                                <option value="<?php echo $location['location_code']; ?>" <?php echo ($employee['location_code'] == $location['location_code']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($location['location_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label for="profile_picture" class="label">Profile Picture (optional)</label>
                        <input type="file" class="input-field" id="profile_picture" name="profile_picture" accept=".jpg,.jpeg,.png,.gif">
                        <p class="text-xs text-slate-400 mt-1">Supported formats: .png, .jpg, .jpeg, .gif. Max size: 1MB.</p>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="btn-primary">Update Employee</button>
                    <a href="manageEmployees.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleReportingManager() {
            const roleSelect = document.getElementById('role');
            const reportingManagerContainer = document.getElementById('reporting-manager-container');
            const reportingManagerSelect = document.getElementById('reporting_manager');

            // Superuser role_id is 1
            if (roleSelect.value === '1') {
                reportingManagerContainer.style.display = 'none';
                reportingManagerSelect.disabled = true;
                reportingManagerSelect.required = false;
                reportingManagerSelect.value = ''; // Clear selection
            } else {
                reportingManagerContainer.style.display = 'block';
                reportingManagerSelect.disabled = false;
                reportingManagerSelect.required = true;
            }
        }

        // Run on page load to set initial state
        document.addEventListener('DOMContentLoaded', toggleReportingManager);
    </script>
</body>
</html>

<?php
$stmt->close();
$con->close(); // Close the database connection
ob_end_flush(); // Flush the output buffer
?>
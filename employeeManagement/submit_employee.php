<?php
session_start(); // Start the session to store messages

// Database connection
$servername = "localhost"; 
$username = "root"; 
$password = "Pr@tik12@"; 
$dbname = "iconnect";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    $_SESSION['error'] = "Connection failed: " . $conn->connect_error;
    header("Location: manageEmplyees.php");
    exit();
}

// Fetch the last employee code
$result = $conn->query("SELECT employee_code FROM employee ORDER BY employee_id DESC LIMIT 1");
$last_employee_code = $result->fetch_assoc()['employee_code'] ?? 'emp0000';

// Increment the employee code
$last_number = (int)substr($last_employee_code, 3); 
$new_employee_code = 'emp' . str_pad($last_number + 1, 4, '0', STR_PAD_LEFT);

// Email validation function
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Get form data
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$date_of_birth = $_POST['date_of_birth'];
$role = $_POST['role'];
$title = $_POST['title'];
$reporting_manager = $_POST['reporting_manager'];
$date_of_hire = $_POST['date_of_hire'];
$job_type = $_POST['job_type'];
$department = $_POST['department'] === "Specify" ? $_POST['specify_department'] : $_POST['department'];
$location = $_POST['location'];
$profile_picture = $_POST['profile_picture'];
$address = $_POST['address'];
$phone_number = $_POST['phone_number'];
$is_active = $_POST['is_active'];

// Check if email is valid
if (!validateEmail($email)) {
    $_SESSION['error'] = "Invalid email format.";
    header("Location: manageEmplyees.php");
    exit();
}

// Check if phone number is not empty
if (empty($phone_number)) {
    $_SESSION['error'] = "Phone number cannot be empty.";
    header("Location: manageEmplyees.php");
    exit();
}

// Check for duplicate email or phone number
$duplicateCheck = $conn->prepare("SELECT COUNT(*) FROM employee WHERE email = ? OR phone_number = ?");
$duplicateCheck->bind_param("ss", $email, $phone_number);
$duplicateCheck->execute();
$duplicateCheck->bind_result($count);
$duplicateCheck->fetch();
$duplicateCheck->close();

if ($count > 0) {
    $_SESSION['error'] = "An employee with this email or phone number already exists.";
    header("Location: manageEmplyees.php");
    exit();
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO employee (employee_code, first_name, last_name, email, date_of_birth, role, title, reporting_manager, date_of_hire, job_type, department, location, profile_picture, address, phone_number, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssssssssss", $new_employee_code, $first_name, $last_name, $email, $date_of_birth, $role, $title, $reporting_manager, $date_of_hire, $job_type, $department, $location, $profile_picture, $address, $phone_number, $is_active);

if ($stmt->execute()) {
    $_SESSION['success'] = "New employee added successfully. Employee Code: $new_employee_code";
} else {
    $_SESSION['error'] = "Error: " . $stmt->error;
}

// Redirect to manage employee page
$stmt->close();
$conn->close();
header("Location: manageEmplyees.php");
exit();
?>

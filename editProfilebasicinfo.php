<?php
// Include database connection file
require_once 'db.php';

// Start the session if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Retrieve the employee code from the session (assuming it is stored in session upon login)
// $employee_code = $_SESSION['employee_code'] ?? '';
$userData = $_SESSION['graph_user_data'];
$employee_code = $userData['employeeId'];
// Check if employee_code is set in session
// if (empty($employee_code)) {
//     // If not logged in, redirect to login page
//     header('Location: login.php');
//     exit();
// }

$profile_data = [];

// Fetch existing profile data for the employee
$query = "SELECT * FROM myprofile WHERE employee_code = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $employee_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch the profile data if it exists
    $profile_data = $result->fetch_assoc();
}
$stmt->close();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data and sanitize inputs
    $mobile_number = $_POST['Mobile_Number'];
    $language = $_POST['Languages'];  // Single language selected
    $job_description = $_POST['Job_Description'];
    $training = $_POST['Training'];
    $experience = $_POST['Experience'];
    $career_aspirations = $_POST['Career_Aspirations'];
    $achievement = $_POST['Achievement'];
    $professional_affiliation = $_POST['Professional_Affiliation'];
    $mobility_preferences = $_POST['Mobility_Preferences'];
    $willing_to_relocate = isset($_POST['Willing_To_Relocate']) ? '1' : '0';

    // Profile picture upload handling
    $profile_picture = $profile_data['profile_picture'] ?? ''; // Keep the old picture if not updated
    if (!empty($_FILES['profile_picture']['name'])) {
        $file = $_FILES['profile_picture'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_extensions = ['png', 'jpg', 'jpeg', 'gif'];
        if (in_array($file_ext, $allowed_extensions) && $file_size <= 1048576) {
            $profile_picture = 'uploads/' . uniqid() . '.' . $file_ext;
            move_uploaded_file($file_tmp, $profile_picture);
        } else {
            echo "Invalid file. Only .png, .jpg, .jpeg, .gif files under 1MB are allowed.";
            exit;
        }
    }

    // Insert or update data in the database
    if ($profile_data) {
        // Update existing record
        $query = "UPDATE myprofile SET Mobile_Number=?, Languages=?, Job_Description=?, Training=?, Experience=?, Career_Aspirations=?, Achievement=?, Professional_Affiliation=?, Mobility_Preferences=?, Willing_To_Relocate=?, profile_picture=? WHERE employee_code=?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("issssssssssi", $mobile_number, $language, $job_description, $training, $experience, $career_aspirations, $achievement, $professional_affiliation, $mobility_preferences, $willing_to_relocate, $profile_picture, $employee_code);
    } else {
        // Insert new record
        $query = "INSERT INTO myprofile (employee_code, Mobile_Number, Languages, Job_Description, Training, Experience, Career_Aspirations, Achievement, Professional_Affiliation, Mobility_Preferences, Willing_To_Relocate, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($query);
        $stmt->bind_param("isssssssssss", $employee_code, $mobile_number, $language, $job_description, $training, $experience, $career_aspirations, $achievement, $professional_affiliation, $mobility_preferences, $willing_to_relocate, $profile_picture);
    }

    if ($stmt->execute()) {
        // If successful, set a session message and redirect
        $_SESSION['success_message'] = 'Profile updated successfully!';
        header('Location: ./my-profile.php');  // Redirect to the same page
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

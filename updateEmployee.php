<?php
// Start the session to access session variables
session_start();

// Include the database conection file
include 'db.php';

// Check if the employee code is stored in the session
if (isset($_SESSION['employee_code'])) {
    // Get the employee code from the session
    $employeeId = $_SESSION['employee_code']; // Assuming you have employee code in session
} else {
    // Redirect the user if the session is not set or the employee code is missing
    echo "Employee is not logged in. Please log in again.";
    exit; // Exit the script to prevent further execution
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the input values from the form
    $mobile_number = mysqli_real_escape_string($con, $_POST['mobile_number']);
    $job_description = mysqli_real_escape_string($con, $_POST['job_description']);
    $experience = mysqli_real_escape_string($con, $_POST['experience']);
    $career_aspirations = mysqli_real_escape_string($con, $_POST['career_aspirations']);
    $professional_affiliation = mysqli_real_escape_string($con, $_POST['professional_affiliation']);
    $languages = mysqli_real_escape_string($con, $_POST['languages']);
    $trainings = mysqli_real_escape_string($con, $_POST['trainings']);
    $willing_to_relocate = isset($_POST['willing_to_relocate']) ? 1 : 0; // Willing to relocate checkbox

    // Check if a file is uploaded for the profile picture
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $profile_picture = $_FILES['profile_picture']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($profile_picture);
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file);
    } else {
        $profile_picture = ''; // If no file is uploaded, keep the existing profile picture
    }

    // Prepare the UPDATE query for myprofile table
    $updateQuery = "UPDATE myprofile SET 
                    mobile_number = '$mobile_number', 
                    job_description = '$job_description',
                    experience = '$experience',
                    career_aspirations = '$career_aspirations',
                    professional_affiliation = '$professional_affiliation',
                    languages = '$languages',
                    trainings = '$trainings',
                    willing_to_relocate = '$willing_to_relocate',
                    profile_picture = '$profile_picture'
                    WHERE employee_code = '$employeeId'";

    // Execute the query
    if (mysqli_query($con, $updateQuery)) {
        echo "Profile updated successfully!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<?php
// Include the database connection file
include('db.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $employee_code = isset($_SESSION['employee_code']) ? $_SESSION['employee_code'] : '';
    $mobileNumber = isset($_POST['mobile_number']) ? $_POST['mobile_number'] : '';
    $languages = isset($_POST['languages']) ? $_POST['languages'] : '';
    $jobDescription = isset($_POST['job_description']) ? $_POST['job_description'] : '';
    $training = isset($_POST['training']) ? $_POST['training'] : '';
    $experience = isset($_POST['experience']) ? $_POST['experience'] : '';
    $careerAspirations = isset($_POST['career_aspirations']) ? $_POST['career_aspirations'] : '';
    $achievements = isset($_POST['achievements']) ? $_POST['achievements'] : '';
    $mobilityPreferences = isset($_POST['mobility_preferences']) ? $_POST['mobility_preferences'] : '';
    $willingToRelocate = isset($_POST['willing_to_relocate']) ? $_POST['willing_to_relocate'] : '0'; // Default to '0' if not provided

    // Handle profile picture upload (optional)
    $profilePicture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $targetDir = "uploads/"; // Directory where the file will be uploaded
        $targetFile = $targetDir . basename($_FILES["profile_picture"]["name"]);
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        
        // Check if file is an image
        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check !== false) {
            // Move the uploaded file to the target directory
            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFile)) {
                $profilePicture = $targetFile;
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            echo "File is not an image.";
        }
    }

    // SQL query to update employee information using prepared statements
    $query = "UPDATE myprofile SET 
                Mobile_Number = ?, 
                Languages = ?, 
                Job_Description = ?, 
                Training = ?, 
                Experience = ?, 
                Career_Aspirations = ?, 
                Achievement = ?, 
                Mobility_Preferences = ?, 
                Willing_To_Relocate = ?, 
                profile_picture = ? 
              WHERE employee_code = ?";

    $stmt = mysqli_prepare($con, $query);

    // Check if the query preparation was successful
    if (!$stmt) {
        die('MySQL prepare failed: ' . mysqli_error($con));
    }

    // Bind the parameters to the prepared statement
    mysqli_stmt_bind_param($stmt, 'sssssssssss', 
        $mobileNumber, 
        $languages, 
        $jobDescription, 
        $training, 
        $experience, 
        $careerAspirations, 
        $achievements, 
        $mobilityPreferences, 
        $willingToRelocate, 
        $profilePicture, 
        $employeeCode
    );

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        // If successful, redirect to the profile page
        header("Location: my-profile.php?employee_code=$employeeCode");
        exit; // Always call exit after header redirect
    } else {
        // Show error message if query execution fails
        echo "Error executing query: " . mysqli_error($con);
    }

    // Close the prepared statement and the database connection
    mysqli_stmt_close($stmt);
    mysqli_close($con);
}
?>

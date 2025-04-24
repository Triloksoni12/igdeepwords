<?php
// Initialize database connection
include'db.php';

// Get and sanitize input
$mob = mysqli_real_escape_string($con, $_POST['mobileNumber']);
$JobDesc = mysqli_real_escape_string($con, $_POST['jobDescription']);
$Career_Aspirations = mysqli_real_escape_string($con, $_POST['careerAspirations']);
$Professional_Affiliation = mysqli_real_escape_string($con, $_POST['professionalAffiliation']);
$languages = mysqli_real_escape_string($con, $_POST['languages']);
$training = mysqli_real_escape_string($con, $_POST['trainings']);
$experience = mysqli_real_escape_string($con, $_POST['experience']);
$Achievement = mysqli_real_escape_string($con, $_POST['achievements']);
$Mobility_Preferences = mysqli_real_escape_string($con, $_POST['mobilityPreferences']);
$willingToRelocate = isset($_POST['willingToRelocate']) ? 1 : 0; // Set to 1 if checked, 0 otherwise

// Update query
$q = "UPDATE myprofile 
      SET Mobile_Number = '$mob',
          Languages = '$languages',
          Job_Description = '$JobDesc',
          Training = '$training',
          Career_Aspirations = '$Career_Aspirations',
          Achievement = '$Achievement',
          Professional_Affiliation = '$Professional_Affiliation',
          Mobility_Preferences = '$Mobility_Preferences',
          Willing_To_Relocate = '$willingToRelocate' 
      WHERE Mobile_Number = '$mob'";

// Execute query
$result = mysqli_query($con, $q);

if ($result) {
    echo "<script>
    alert('Saved successfully');
    window.location.href = 'editprofile.php'; // Corrected to use href
    </script>";
} else {
    echo "<script>
    alert('Error: " . mysqli_error($con) . "');
    </script>";
}

// Close the connection
?>

<?php
include 'db.php';

// Ensure the session is started
session_start();

// Check if the necessary GET parameters are set
if (isset($_GET['deleteSkill']) && isset($_GET['category_id']) && isset($_GET['skill_name'])) {
    $category_id = $_GET['category_id'];
    $skill_name = $_GET['skill_name'];
    $employee_code = $_SESSION['employee_code']; // Get employee code from session

    // Delete the skill from the database
    $delete_query = "DELETE FROM skillmaster WHERE employee_code = ? AND skill_category_id = ? AND skill_name = ?";
    $delete_stmt = $con->prepare($delete_query);
    $delete_stmt->bind_param("sss", $employee_code, $category_id, $skill_name);

    if ($delete_stmt->execute()) {
        // Redirect back to the skills page with a success message
        header("Location: editProfile.php?message=Skill deleted successfully");
        exit(); // Always call exit after a redirect
    } else {
        // Redirect back to the skills page with an error message
        header("Location: editProfile.php?message=Error deleting skill");
        exit(); // Always call exit after a redirect
    }
} else {
    // If necessary parameters are not set, redirect back with an error
    header("Location: editProfile.php?message=Invalid request");
    exit(); // Always call exit after a redirect
}
?>

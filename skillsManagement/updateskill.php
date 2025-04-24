<?php

include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skillCategory = mysqli_real_escape_string($con, trim($_POST['skill_cat'])); // Trim removes extra whitespace
    $department = mysqli_real_escape_string($con, trim($_POST['department']));
    $skillName = mysqli_real_escape_string($con, trim($_POST['skill_name']));
    $isActive = mysqli_real_escape_string($con, $_POST['is_active']);
    
    // Validate department existence
    $valid_department = "SELECT department_code FROM department WHERE department_name = '$department' LIMIT 1";
    $department_name_result = mysqli_query($con, $valid_department);

    if (mysqli_num_rows($department_name_result) == 0) { // Changed condition
        echo "<script>alert('Invalid Department');</script>";
        exit; // Stop further execution
    }

    // Perform the update
    $updateQuery = "
        UPDATE skills
        SET 
            skill_category_name = (SELECT category_id FROM skill_category WHERE category_name = '$skillCategory' LIMIT 1),
            department_code = (SELECT department_code FROM department WHERE department_name = '$department' LIMIT 1),
            is_active = '$isActive'
        WHERE 
            skill_name = '$skillName'
    ";

    if (mysqli_query($con, $updateQuery)) {
        echo "<script>alert('Skill updated successfully');</script>";
        echo "<script>window.location.href='skills.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

?>
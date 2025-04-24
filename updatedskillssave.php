<?php  
include 'db.php';

// Start the session if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Retrieve the employee code from the session (assuming it is stored in session upon login)
$employee_code = $userData['mail'];

// Check if employee_code is set in session
// if (empty($employee_code)) {
//     // If not logged in, redirect to login page
//     header('Location: login.php');
//     exit();
// }
// Handle skill deletion from database
if (isset($_GET['deleteSkill']) && isset($_GET['skill_name']) && isset($_GET['category_id'])) {
    $skill_name = $_GET['skill_name'];
    $category_id = $_GET['category_id'];

    $delete_query = "DELETE FROM skillmaster WHERE employee_code = ? AND skill_name = ? AND skill_category_id = ?";
    $delete_stmt = $con->prepare($delete_query);
    $delete_stmt->bind_param("sss", $employee_code, $skill_name, $category_id);

    if ($delete_stmt->execute()) {
        
        exit();
    } else {
        echo '<div class="alert alert-danger">Error deleting the skill.</div>';
    }
}

// Fetch existing skills by category
$existing_skills_query = "SELECT skill_category_id, skill_name, self_rating FROM skillmaster WHERE employee_code = ?";
$existing_skills_stmt = $con->prepare($existing_skills_query);
$existing_skills_stmt->bind_param("s", $employee_code);
$existing_skills_stmt->execute();
$existing_skills_result = $existing_skills_stmt->get_result();
$existing_skills = [];
while ($row = $existing_skills_result->fetch_assoc()) {
    $existing_skills[$row['skill_category_id']][] = $row;
}

// Save new or updated skills
if (isset($_POST['saveSkills'])) {
    $errors = [];
    $new_skills_added = false;

    if (isset($_POST['category_id']) && isset($_POST['skill_name']) && isset($_POST['self_rating'])) {
        foreach ($_POST['category_id'] as $index => $category_id) {
            $skill_name = $_POST['skill_name'][$index];
            $self_rating = $_POST['self_rating'][$index];

            $existing_skill = null;
            if (isset($existing_skills[$category_id])) {
                foreach ($existing_skills[$category_id] as $existing) {
                    if ($existing['skill_name'] == $skill_name) {
                        $existing_skill = $existing;
                        break;
                    }
                }
            }

            if ($existing_skill) {
                $update_query = "UPDATE skillmaster SET self_rating = ? WHERE employee_code = ? AND skill_name = ? AND skill_category_id = ?";
                $update_stmt = $con->prepare($update_query);
                $update_stmt->bind_param("ssss", $self_rating, $employee_code, $skill_name, $category_id);
                if (!$update_stmt->execute()) {
                    $errors[] = "Error updating rating for skill: " . htmlspecialchars($skill_name);
                }
            } else {
                $insert_query = "INSERT INTO skillmaster (employee_code, skill_category_id, skill_name, self_rating) VALUES (?, ?, ?, ?)";
                $insert_stmt = $con->prepare($insert_query);
                $insert_stmt->bind_param("ssss", $employee_code, $category_id, $skill_name, $self_rating);
                if ($insert_stmt->execute()) {
                    $new_skills_added = true;
                } else {
                    $errors[] = "Error adding new skill: " . htmlspecialchars($skill_name);
                }
            }
        }
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
        }
    } elseif ($new_skills_added) {
        echo "<div class='alert alert-success'>Skills saved successfully!</div>
    <script>window.location='editProfile.php'</script>";
    }
}

// Fetch all skill categories
$category_query = "SELECT * FROM skill_category ORDER BY category_id";
$category_result = $con->query($category_query);
$categories = $category_result->fetch_all(MYSQLI_ASSOC);

// Fetch skills to populate dropdown
$skills_query = "SELECT skill_name FROM skills ORDER BY skill_name";
$skills_result = $con->query($skills_query);
$skills = $skills_result->fetch_all(MYSQLI_ASSOC);

?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../header.php';
include '../db.php'; 

if (isset($_GET['id'])) { // Use GET to retrieve the skill name
    $skillName = mysqli_real_escape_string($con, $_GET['id']); // Sanitize the input

    // Log the ID in the browser console for debugging
    echo "<script>console.log('ID from PHP: ' + " . json_encode($skillName) . ");</script>";

    // Corrected SQL query with properly quoted string value
    $fetch = "
        SELECT 
            sc.category_id, 
            sc.category_name, 
            d.department_name, 
            d.function_name, 
            d.business_unit_name, 
            s.is_active,
            s.skill_name
        FROM 
            skill_category sc
        LEFT JOIN 
            department d ON d.department_code = (
                SELECT department_code FROM skills WHERE skill_category_name = sc.category_id LIMIT 1
            )
        LEFT JOIN 
            skills s ON s.skill_category_name = sc.category_id
        WHERE 
            s.skill_name = '$skillName'"; // Wrap $skillName in single quotes

    $fetchres = mysqli_query($con, $fetch);

    if (!$fetchres) {
        die("Query Failed: " . mysqli_error($con)); // Debugging query error
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Skill Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        #contain {
            box-shadow: 2px 2px 10px rgba(185, 204, 208, 0.5);
            border-radius: 5px;
        }
    </style>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container mt-5">
    <h1>Edit Skill Category</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="link text-secondary">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="link text-secondary">Skills Management</a></li>
            <li class="breadcrumb-item"><a href="#" class="link text-secondary">Skills Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Skill Category</li>
        </ol>
    </nav>

    <div class="card mt-4" id="contain">
        <div class="card-header">
            Update Category
        </div>
        <div class="card-body">
            <form action="updateskill.php" method="post">
                <div class="row">
                    <?php
                    if ($fetchres && mysqli_num_rows($fetchres) > 0) {
                        $row = mysqli_fetch_assoc($fetchres); 
                    ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($row['category_id']) ?>"> <!-- Hidden input for ID -->

                        <div class="col-md-6 mb-3">
                            <label for="categoryName" class="form-label">Skill Category</label>
                            <input type="text" class="form-control" name="skill_cat" id="categoryName" placeholder="Enter Skill Category" required value="<?= htmlspecialchars($row['category_name']) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control" name="department" id="department" placeholder="Enter Department" required value="<?= htmlspecialchars($row['department_name']) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">skill_name</label>
                            <input type="text" class="form-control" name="skill_name" id="skill_name" placeholder="Enter Department" required value="<?= htmlspecialchars($row['skill_name']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">Active</label>
                            <select class="form-control" name="is_active" id="is_active">
                                <option value="1" <?= $row['is_active'] ? 'selected' : '' ?>>Yes</option>
                                <option value="0" <?= !$row['is_active'] ? 'selected' : '' ?>>No</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    <?php 
                    } else {
                        echo "<p class='text-danger'>Skill category not found.</p>";
                    } 
                    ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
$timezone = new DateTimeZone('Asia/Kolkata'); 
$now = new DateTime('now', $timezone);
$modify_date = $now->format('Y-m-d H:i:s');
$_SESSION['modify_date'] = $modify_date;
include '../footer.php'; 
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

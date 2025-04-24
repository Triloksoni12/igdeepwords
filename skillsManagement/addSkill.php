<?php
// Include header and database connection
include '../header.php';
include '../db.php'; // Make sure you include your database connection file

// Initialize variables for messages
$successMessage = '';
$errorMessages = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $businessUnitId = intval($_POST['business_unit']);
    $functionId = intval($_POST['function']);
    $departmentId = intval($_POST['department']);
    $skillName = trim($_POST['skill_name']);
    $skillCategoryId = intval($_POST['skill_category']);
    $skillDefinition = trim($_POST['skill_definition']);
    $isActive = isset($_POST['active']) ? 'Yes' : 'No'; // Checkbox handling

    // Prepare the insert query
    $insertSkillQuery = "INSERT INTO skills (skill_name, skill_category_id, department, skill_function, Bussiness_Unit, skill_definition, is_active) 
                         VALUES ('$skillName', $skillCategoryId, $departmentId, $functionId, $businessUnitId, '$skillDefinition', '$isActive')";

    // Execute the query
    if (mysqli_query($con, $insertSkillQuery)) {
        $successMessage = 'Skill added successfully!';
    } else {
        $errorMessages[] = 'Error adding skill: ' . mysqli_error($con);
    }
}

// Fetch data for dropdowns (you may need to adjust these queries based on your actual table names and relationships)
$businessUnits = mysqli_query($con, "SELECT * FROM Business_Unit");
$functions = mysqli_query($con, "SELECT * FROM functions");
$departments = mysqli_query($con, "SELECT * FROM department");
$skillCategories = mysqli_query($con, "SELECT * FROM skill_category");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Skill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css"> <!-- Link to your CSS file -->
    <script>
        function toggleOtherInput(selectId, inputId) {
            const selectElement = document.getElementById(selectId);
            const inputElement = document.getElementById(inputId);
            inputElement.style.display = selectElement.value === "other" ? "block" : "none";
        }
    </script>
</head>
<body>
    <div class="container my-5">
        <h1 class="d-flex justify-content-between align-items-center mb-4">Add Skill</h1>
        
        <!-- Breadcrumb Section -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href=""><i class="fas fa-home"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="/">Skill Management</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Skill</li>
            </ol>
        </nav>

        <!-- Success message alert -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($successMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Error messages alert -->
        <?php if (!empty($errorMessages)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php foreach ($errorMessages as $error): ?>
                    <?= htmlspecialchars($error) ?><br>
                <?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="card mb-5 shadow-sm">
            <div class="card-header">
                <h3>Add Skill</h3>
            </div>
            <div class="card-body">
                <form action="" method="post"> <!-- Specify the method for form submission -->
                    <div class="mb-3">
                        <label for="businessUnitName" class="form-label">Business Unit Name</label>
                        <select class="form-select" id="businessUnitName" name="business_unit" required onchange="toggleOtherInput('businessUnitName', 'businessUnitOther')">
                            <option selected disabled>Please Select Business Unit</option>
                            <?php while ($row = mysqli_fetch_assoc($businessUnits)): ?>
                                <option value="<?= $row['business_unit_id'] ?>"><?= htmlspecialchars($row['business_unit_name']) ?></option>
                            <?php endwhile; ?>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="businessUnitOther" class="form-control mt-2" placeholder="Please specify" style="display: none;" name="business_unit_other">
                    </div>
                    <div class="mb-3">
                        <label for="function" class="form-label">Function</label>
                        <select class="form-select" id="function" name="function" required onchange="toggleOtherInput('function', 'functionOther')">
                            <option selected disabled>Please Select Function</option>
                            <?php while ($row = mysqli_fetch_assoc($functions)): ?>
                                <option value="<?= $row['function_id'] ?>"><?= htmlspecialchars($row['function_name']) ?></option>
                            <?php endwhile; ?>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="functionOther" class="form-control mt-2" placeholder="Please specify" style="display: none;" name="function_other">
                    </div>
                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <select class="form-select" id="department" name="department" required onchange="toggleOtherInput('department', 'departmentOther')">
                            <option selected disabled>Please Select Department</option>
                            <?php while ($row = mysqli_fetch_assoc($departments)): ?>
                                <option value="<?= $row['department_code'] ?>"><?= htmlspecialchars($row['department_name']) ?></option>
                            <?php endwhile; ?>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="departmentOther" class="form-control mt-2" placeholder="Please specify" style="display: none;" name="department_other">
                    </div>
                    <div class="mb-3">
                        <label for="skillName" class="form-label">Skill Name</label>
                        <input type="text" class="form-control" id="skillName" name="skill_name" placeholder="Enter Skill Name" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="skillCategory" class="form-label">Skill Category</label>
                        <select class="form-select" id="skillCategory" name="skill_category" required onchange="toggleOtherInput('skillCategory', 'skillCategoryOther')">
                            <option selected disabled>Please Select Skill Category</option>
                            <?php while ($row = mysqli_fetch_assoc($skillCategories)): ?>
                                <option value="<?= $row['category_id'] ?>"><?= htmlspecialchars($row['category_name']) ?></option>
                            <?php endwhile; ?>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="skillCategoryOther" class="form-control mt-2" placeholder="Please specify" style="display: none;" name="skill_category_other">
                    </div>
                    <div class="mb-3">
                        <label for="skillDefinition" class="form-label">Skill Definition</label>
                        <textarea class="form-control" id="skillDefinition" name="skill_definition" rows="3" required></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="active" name="active">
                        <label class="form-check-label" for="active">Active</label>
                    </div>
                    <div class="form-group text-end">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php 
    // Include footer
    // include '../footer.php'; 
    ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

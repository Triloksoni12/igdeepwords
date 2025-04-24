<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../header.php';
include '../db.php';

// Initialize variables for messages
$successMessage = '';
$errorMessages = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the category name and ID from the POST request
    $category = trim($_POST['skill_cat']);
    $id = intval($_POST['id']); // Use the ID from the POST request

    // Prepare the update query for the skill_category table
    $updatecat = "UPDATE skill_category
                  SET category_name = '$category', 
                      date_modified = NOW() -- Update the modification date automatically
                  WHERE category_id = $id"; // Use category_id for the WHERE clause

    // Execute the query
    if (mysqli_query($con, $updatecat)) {
        $successMessage = 'Skill category updated successfully!';
    } else {
        $errorMessages[] = 'Error updating skill category: ' . mysqli_error($con);
    }
}

// Fetch the specific skill category data for editing
if (isset($_GET['id'])) { // Use GET to fetch data for editing
    $id = intval($_GET['id']); // Sanitize the ID

    // Fetch the skill category data from skill_category table
    $fetch = "SELECT * FROM skill_category WHERE category_id = $id";
    $fetchres = mysqli_query($con, $fetch);

    if ($fetchres && mysqli_num_rows($fetchres) > 0) {
        $row = mysqli_fetch_assoc($fetchres);
    } else {
        $errorMessages[] = 'Skill category not found.';
    }
} else {
    $errorMessages[] = 'No ID provided for editing.';
    exit();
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

        <div class="card mt-4" id="contain">
            <div class="card-header">
                Update Category
            </div>
            <div class="card-body">
                <form action="" method="post"> <!-- The action is the same page -->
                    <input type='hidden' name='id' value='<?php echo htmlspecialchars($row['category_id']); ?>'> <!-- Hidden input for ID -->
                    <div class='mb-3'>
                        <label for='categoryName' class='form-label'>Category Name</label>
                        <input type='text' class='form-control' name='skill_cat' id='categoryName' placeholder='Enter Category Name' required value='<?php echo htmlspecialchars($row['category_name']); ?>'>
                    </div>
                    <button type='submit' class='btn btn-primary'>Submit</button>
                </form>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
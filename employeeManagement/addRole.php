<?php
// Include your database connection file and header
include '../headers/header3.php';
include '../header.php';
// Include database connection
include '../db.php';

// Initialize variables
$role_name = '';
$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['role_name'])) {
        $role_name = trim($_POST['role_name']);

        // Validate input
        if (empty($role_name)) {
            $error_message = "Role name is required.";
        } else {
            // Insert new role into the database
            $insert_query = "INSERT INTO roles (role_name, created_at) VALUES (?, NOW())";
            $stmt = $con->prepare($insert_query);
            $stmt->bind_param("s", $role_name);

            if ($stmt->execute()) {
                $success_message = "Role added successfully.";
                $role_name = ''; // Reset role name for the form
            } else {
                $error_message = "Error adding role: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}

// Close the database connection
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        
        .container {
            margin-top: 30px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <h2 class="text-center">Add New Role</h2>

        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="manageRoles.php">Manage Roles</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Role</li>
            </ol>
        </nav>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form action="addRole.php" method="POST">
                    <div class="mb-3">
                        <label for="role_name" class="form-label">Role Name</label>
                        <input type="text" class="form-control" id="role_name" name="role_name" value="<?php echo htmlspecialchars($role_name); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Role</button>
                    <a href="manageRoles.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

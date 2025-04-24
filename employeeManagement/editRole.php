<?php
ob_start(); // Start output buffering

include '../headers/header3.php';
include '../header.php';
// Include database connection
include '../db.php';


// Get the role ID from the request (e.g., from a URL parameter)
$role_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if the role ID is valid
if ($role_id <= 0) {
    die("Invalid role ID.");
}

// Fetch the role to check if it exists
$role_check = $con->query("SELECT * FROM roles WHERE role_id = $role_id");
if ($role_check->num_rows === 0) {
    die("Role not found.");
}

// Fetch the current role's permissions
$current_permissions = [];
$result = $con->query("SELECT permission_id FROM role_permissions WHERE role_id = $role_id");
while ($row = $result->fetch_assoc()) {
    $current_permissions[] = $row['permission_id'];
}

// Fetch all permissions
$permissions_result = $con->query("SELECT * FROM permissions");

// Handle the form submission for updating permissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $permissions = isset($_POST['permissions']) ? $_POST['permissions'] : []; // This should be an array of permission IDs

    // Start a transaction
    $con->begin_transaction();

    try {
        // First, delete the existing role permissions
        $stmt = $con->prepare("DELETE FROM role_permissions WHERE role_id = ?");
        $stmt->bind_param("i", $role_id);
        if (!$stmt->execute()) {
            throw new Exception("Error deleting existing permissions: " . $stmt->error); // Provide detailed error information
        }

        // Insert the new permissions
        if (!empty($permissions)) {
            $stmt = $con->prepare("INSERT INTO role_permissions (role_id, permission_id, assigned_permission_status) VALUES (?, ?, TRUE)");
            foreach ($permissions as $permission_id) {
                $stmt->bind_param("ii", $role_id, $permission_id);
                if (!$stmt->execute()) {
                    throw new Exception("Error inserting permission: " . $stmt->error); // Provide detailed error information
                }
            }
        }

        // Commit the transaction
        $con->commit();
        $_SESSION['success'] = "Permissions updated successfully.";
        header("Location: manageRole.php");
        exit();

    } catch (Exception $e) {
        // Rollback the transaction in case of error
        $con->rollback();
        echo "Error updating permissions: " . $e->getMessage(); // Display the error message
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <title>Edit Role Permissions</title>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-start mb-4">Edit Permissions for Role ID: <?php echo htmlspecialchars($role_id); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                <li class="breadcrumb-item"><a href="manageRole.php">Manage Roles</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Role Permissions</li>
            </ol>
        </nav>

        <!-- Display success message -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="card mb-5">
            <div class="card-header">
                <h5 class="mb-0"><strong>Permissions</strong></h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Permission</th>
                            <th>Assigned</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($permission = $permissions_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($permission['permission_name']); ?></td>
                                <td>
                                    <input type="checkbox" name="permissions[]" value="<?php echo $permission['permission_id']; ?>" <?php echo in_array($permission['permission_id'], $current_permissions) ? 'checked' : ''; ?>>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <input type="submit" class="btn btn-primary" value="Update Permissions">
                <a href="manageRole.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$con->close(); // Close the database connection
ob_end_flush(); // Flush the output buffer
?>

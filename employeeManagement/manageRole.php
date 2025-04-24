<?php
// Include your database connection file and header
// include '../headers/header3.php';
include '../db.php';
include '../header.php';

// Fetch roles from the database
$query = "SELECT role_id, role_name, created_at FROM roles";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}

// Handle role deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_role_id'])) {
    $role_id = $_POST['delete_role_id'];

    $delete_query = "DELETE FROM roles WHERE role_id = ?";
    $stmt = $con->prepare($delete_query);
    $stmt->bind_param("i", $role_id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Role deleted successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error deleting role: " . $stmt->error . "</div>";
    }

    $stmt->close();
}

// Close the database connection
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Roles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">


    <style>
    .container {
        margin-top: 30px;
        /* Add space above the container */
    }

    .card {
        border-radius: 15px;
        /* Rounded corners for the card */
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        /* Soft shadow */
    }

    .card-header {
        background-color: #007bff;
        /* Bootstrap primary color */
        color: white;
        /* White text for header */
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        /* Rounded corners */
    }

    .table thead th {
        background-color: #007bff;
        /* Header background color */
        color: white;
        /* Header text color */
        cursor: pointer;
        /* Indicate sortable columns */
        text-align: left;
        /* Align text to the left */
    }

    .table th a {
        color: white;
        /* Set link color to white */
    }

    .header-link {
        color: white;
        /* Set link color to white */
        text-decoration: none;
        /* Remove underline */
    }

    .header-link:hover {
        text-decoration: underline;
        /* Optional: underline on hover */
    }

    .active-toggle {
        cursor: pointer;
        /* Pointer for checkbox */
    }

    .btn-sm {
        padding: 0.2rem 0.5rem;
        /* Adjust button padding */
    }
</style>

</head>

<body>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-5">Manage Employee Roles</h1>
        </div>


        
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../dashboard.php"><i class="fas fa-home"></i> Home</a>
                </li>
               
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fas fa-user-shield"></i> Manage Roles
                </li>
            </ol>
        </nav>


        <!-- Button to Add New Role -->
        <div class="text-right mb-3">
            <!-- <a href="addRole.php" class="btn btn-primary">Add New Role</a> -->
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th><a href="?sort=role_id&order=<?php echo ($sortColumn == 'role_id' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="header-link">ID <i class="fas <?php echo ($sortColumn == 'role_id' && $sortOrder == 'ASC') ? 'fa-sort-up' : 'fa-sort-down'; ?>"></i></a></th>
                            <th><a href="?sort=role_name&order=<?php echo ($sortColumn == 'role_name' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="header-link">Role Name <i class="fas <?php echo ($sortColumn == 'role_name' && $sortOrder == 'ASC') ? 'fa-sort-up' : 'fa-sort-down'; ?>"></i></a></th>
                            <th><a href="?sort=created_at&order=<?php echo ($sortColumn == 'created_at' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="header-link">Created At <i class="fas <?php echo ($sortColumn == 'created_at' && $sortOrder == 'ASC') ? 'fa-sort-up' : 'fa-sort-down'; ?>"></i></a></th>
                            <th style="color: white;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['role_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['role_name']); ?></td>
                                <td><?php echo date("m/d/Y, h:i A", strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="editRole.php?id=<?php echo $row['role_id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <form action="manageRole.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="delete_role_id" value="<?php echo $row['role_id']; ?>">
                                        <!-- <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this role?');"><i class="fas fa-trash-alt"></i></button> -->
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <?php
    // Include footer
    include '../footer.php';
    ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

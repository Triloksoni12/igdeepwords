<?php
// Include the database connection file
include 'db.php';

// Start the session


// Start the session if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Retrieve the employee code from the session (assuming it is stored in session upon login)
$employee_code = $_SESSION['employee_code'] ?? '';

// Check if employee_code is set in session
if (empty($employee_code)) {
    // If not logged in, redirect to login page
    header('Location: login.php');
    exit();
}
// Fetch work history of the logged-in user
$query = "SELECT * FROM workhistory WHERE employee_code = '$employee_code' ORDER BY start_date DESC";
$result = mysqli_query($con, $query);

// Check if the user has any work history
$has_work_history = mysqli_num_rows($result) > 0;

// Handle form submission for adding work history
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieving data from the form
    $title = $_POST['title'];
    $company_name = $_POST['companyName'];
    $start_date = $_POST['startDate'];
    $is_current = isset($_POST['isCurrent']) ? 1 : 0; // Checkbox handling (1 for checked, 0 for unchecked)

    // If "Is Current" is checked, don't insert an end date
    $end_date = ($is_current == 1) ? NULL : $_POST['endDate'];

    // Database connection
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // SQL query to insert work history, including employee code
    $q = "INSERT INTO workhistory (employee_code, title, company_name, start_date, end_date, is_current) 
          VALUES ('$employee_code', '$title', '$company_name', '$start_date', " . ($end_date ? "'$end_date'" : "NULL") . ", '$is_current')";

    // Executing the query
    $res = mysqli_query($con, $q);

    // Feedback to the user
    if ($res) {
        // Success message and redirect to the specific page
        echo "<script>alert('Work history saved successfully'); window.location.href = '/forcastMainproject4/my-profile.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
    }
    

    // Closing the connection
    mysqli_close($con);
}

// Handle the deletion of a work history entry
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // SQL query to delete the work history entry
    $delete_query = "DELETE FROM workhistory WHERE id = '$delete_id' AND employee_code = '$employee_code'";

    if (mysqli_query($con, $delete_query)) {
        echo "<script>alert('Work history deleted successfully'); window.location.href = '/forcastMainproject4/my-profile.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
    }
    

    // Closing the connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- Custom CSS -->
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

        .table th a,
        .header-link {
            color: white;
            text-decoration: none;
        }

        .table th {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }

        .active-toggle {
            cursor: pointer;
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
        }

        /* Button for Add Work History */
        .btn-custom {
            background-color: #28a745;
            color: white;
            border-radius: 5px;
        }

        .btn-custom:hover {
            background-color: #218838;
        }

        .form-container {
            display: none;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .form-container .form-check {
            margin-top: 15px;
        }

        .table th,
        .table td {
            padding: 15px;
        }

        .status {
            text-transform: capitalize;
        }
    </style>
    <script>
        function showForm() {
            document.getElementById("workHistoryFormContainer").style.display = "block";
        }

        function toggleEndDate() {
            const endDateField = document.getElementById("endDateField");
            const isCurrentCheckbox = document.getElementById("isCurrentCheckbox");

            if (isCurrentCheckbox.checked) {
                endDateField.style.display = "none";
            } else {
                endDateField.style.display = "block";
            }
        }
    </script>
</head>

<body>

    <div class="container mt-5">
        <!-- Work History Card -->
        <div class="card mb-4">
            <div class="card-header">
                Work History
            </div>
            <div class="card-body">
                

                <!-- Display Work History if user has any -->
                <?php if ($has_work_history): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Company</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                                    <td><?php echo $row['is_current'] ? 'Current' : htmlspecialchars($row['end_date']); ?></td>
                                    <td class="status">
                                        <button class="btn btn-danger btn-sm">
                                            <a href="?delete_id=<?php echo $row['id']; ?>" class="text-white text-decoration-none">Delete</a>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No work history available.</p>
                <?php endif; ?>


                <!-- Add Work History Button -->
                <p class="text-start">
                    <button id="addbutton" class="btn btn-dark" onclick="showForm()">Add</button>
                </p>


                <!-- Add Work History Form -->
                <div id="workHistoryFormContainer" class="form-container">
                    <form id="workHistoryForm" method='POST' enctype='multipart/form-data'>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" placeholder="Title" maxlength="40" required>
                                <small class="text-muted">Max length: 40 characters</small>
                            </div>
                            <div class="col-md-6">
                                <label for="companyName" class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="companyName" placeholder="Company Name" maxlength="50" required>
                                <small class="text-muted">Max length: 50 characters</small>
                            </div>
                        </div>
                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <label for="startDate" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="startDate" required>
                            </div>
                            <div class="col-md-6" id="endDateField">
                                <label for="endDate" class="form-label">End Date</label>
                                <input type="date" class="form-control" name="endDate">
                            </div>
                        </div>
                        <div class="form-check mt-3">
                            <input type="checkbox" class="form-check-input" name="isCurrent" id="isCurrentCheckbox" onclick="toggleEndDate()">
                            <label class="form-check-label" for="isCurrentCheckbox">Current Job</label>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-custom">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

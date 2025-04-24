<?php
// Include necessary files
include 'header.php';
include 'db.php'; // This will now use the $con MySQLi connection

// Function to generate URLs (optional, for redirects or other use)
function url($path) {
    return htmlspecialchars($path);
}

// Function to check if the current password is correct (plain text comparison)
function check_current_password($employee_code, $currentPassword) {
    global $con; // Use MySQLi connection



    // Prepare and execute the query to get the plain-text password from the database
    $stmt = $con->prepare("SELECT password FROM employee WHERE employee_code = ?");
    $stmt->bind_param("s", $employee_code); // "s" indicates the parameter is a string
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the employee exists and the current password matches
    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();

       

        // Compare the entered password with the plain-text password from the database
        if (trim($currentPassword) === trim($employee['password'])) {
            return true;
        } else {
            echo "Error: Passwords do not match.<br>";
        }
    } else {
        echo "Error: Employee not found.<br>";
    }
    return false;
}

// Function to update the new password (plain text)
function update_user_password($employee_code, $newPassword) {
    global $con; // Use MySQLi connection

    // Prepare and execute the query to update the plain-text password in the database
    $stmt = $con->prepare("UPDATE employee SET password = ? WHERE employee_code = ?");
    $stmt->bind_param("ss", $newPassword, $employee_code); // "ss" indicates both parameters are strings
    return $stmt->execute();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get posted form data
    $employee_code = $_POST['employee_code'] ?? ''; // Employee identifier
    $currentPassword = $_POST['currentPassword'] ?? '';
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmNewPassword = $_POST['confirmNewPassword'] ?? '';

    // Check if new passwords match
    if ($newPassword !== $confirmNewPassword) {
        echo "Error: New Password and Confirm Password do not match.";
        exit;
    }

    // Check if the current password is correct
    if (!check_current_password($employee_code, $currentPassword)) {
        echo "Error: Current password is incorrect.";
        exit;
    }

    // Update the new password in the database
    if (update_user_password($employee_code, $newPassword)) {
        echo "Success: Password changed successfully.";
    } else {
        echo "Error: Failed to change password. Please try again.";
    }
}
?>

<!-- Your form and HTML code here -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Password</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Password</h1>
    </div>

    <!-- Change Password Form -->
    <div class="card mb-5">
        <div class="card-header">
            Change Your Password
        </div>
        <div class="card-body">
            <form action="changePassword.php" method="POST">
                <!-- Employee Code (Hidden field or could be dynamically populated) -->
                <input type="hidden" name="employee_code" value="<?= $_SESSION['employee_code']; ?>">
                <!-- Replace "EMP12345" with the actual code dynamically -->

                <!-- Current Password -->
                <div class="mb-3">
                    <label for="currentPassword" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
                    <small class="text-muted">Please enter your current password.</small>
                </div>

                <!-- New Password -->
                <div class="mb-3">
                    <label for="newPassword" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                    <small class="text-muted">Password should be between 6 and 16 characters and must contain at least one digit, one lowercase, one uppercase, and one special character.</small>
                </div>

                <!-- Confirm New Password -->
                <div class="mb-3">
                    <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirmNewPassword" name="confirmNewPassword" required>
                    <small class="text-muted">Please make sure your new password matches.</small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary w-100">Change Password</button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>

<!-- JavaScript to validate password match -->
<script>
    const newPassword = document.getElementById('newPassword');
    const confirmNewPassword = document.getElementById('confirmNewPassword');
    const form = document.querySelector('form');

    form.addEventListener('submit', function (e) {
        if (newPassword.value !== confirmNewPassword.value) {
            e.preventDefault(); // Prevent form submission
            alert("New Password and Confirm Password do not match.");
        }
    });
</script>
</body>
</html>
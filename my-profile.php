<?php
// Start the session
// Include database connection
include 'db.php';

// Include headers
include './headers/header3.php';
include 'header.php';

// Validate session data
if (!isset($_SESSION['graph_user_data'])) {
    die('Session data not found. Please log in again.');
}

// Fetch user data from session
$userData = $_SESSION['graph_user_data'];
$employee_code = $userData['employeeId'];
$managerName = $userData['manager']['displayName'] ?? 'No Manager Assigned';
$email = $userData['mail'];
$first_name = $userData['givenName'];
$display = $userData['displayName'];
$last_name = $userData['surname'];
$title = $userData['jobTitle'];
$department = $userData['department'];
$jobtype = $userData['employeeType'];
$mobile_number = $userData['mobilePhone'];
$location = $userData['officeLocation'];
// Validate $hireDate: convert empty, blank, or invalid dates to NULL
$hireDateSQL = (!empty($hireDate) && strtotime($hireDate)) ? $hireDate : NULL;

// Check if the employee already exists in the database
$checkquery = "SELECT * FROM employee WHERE email = ?";
$checkstmt = $con->prepare($checkquery);
if (!$checkstmt) {
    die('Error in query: ' . $con->error);
}
$checkstmt->bind_param("s", $email);
$checkstmt->execute();
$checkres = $checkstmt->get_result();

if ($checkres->num_rows > 0) {
    // Fetch employee details
    $employeeDetails = $checkres->fetch_assoc();

    // Check if any details need updating
    if (
        $employee_code != $employeeDetails['employee_code'] ||
        $first_name != $employeeDetails['first_name'] ||
        $last_name != $employeeDetails['last_name'] ||
        $email != $employeeDetails['email'] ||
        $title != $employeeDetails['title'] ||
        $department != $employeeDetails['department_code'] ||
        $hireDateSQL != $employeeDetails['date_of_hiring'] ||
        $jobtype != $employeeDetails['job_type']
    ) {
        // Update employee details
        $empupdate = "UPDATE employee SET 
            employee_code = ?, 
            first_name = ?, 
            last_name = ?, 
            email = ?, 
            title = ?, 
            department_code = ?, 
            date_of_hiring = ?, 
            job_type = ?, 
            manager_id = ?, 
            location_code = ?
            WHERE email = ?";
        $stmt = $con->prepare($empupdate);
        if (!$stmt) {
            die('Error in query: ' . $con->error);
        }
        $stmt->bind_param("issssssssss", $employee_code, $first_name, $last_name, $email, $title, $department, $hireDateSQL, $jobtype, $managerName, $location, $email);
        $rl = $stmt->execute();

        if ($rl) {
            echo "<p>User data successfully updated in the database.</p>";
        } else {
            echo "<p>Error updating user data: ". $stmt->error . "</p>";
        }
        $stmt->close();
    }
} else {
    echo "<p>No existing user found.</p>";
}
$checkstmt->close();

// Fetch employee profile details
$query_profile = "SELECT * FROM myprofile WHERE employee_code = ?";
$stmt_profile = $con->prepare($query_profile);
if (!$stmt_profile) {
    die('Error in query: ' . $con->error);
}
$stmt_profile->bind_param("s", $employee_code);
$stmt_profile->execute();
$res_basicinfo = $stmt_profile->get_result();
$stmt_profile->close();

// Fetch roles and map role IDs to role names
$roles = "SELECT role_id, role_name FROM roles";
$roleres = mysqli_query($con, $roles);
if (!$roleres) {
    die('Error in query: ' . mysqli_error($con));
}
$roleNames = [];
while ($role = mysqli_fetch_assoc($roleres)) {
    $roleNames[$role['role_id']] = $role['role_name'];
}

// Fetch work history
$query_workhistory = "SELECT * FROM workhistory WHERE employee_code = ?";
$stmt_workhistory = $con->prepare($query_workhistory);
if (!$stmt_workhistory) {
    die('Error in query: ' . $con->error);
}
$stmt_workhistory->bind_param("s", $employee_code);
$stmt_workhistory->execute();
$res_whquery = $stmt_workhistory->get_result();
$stmt_workhistory->close();

// Fetch qualifications
$query_qualifications = "SELECT * FROM qualifications WHERE employee_code = ?";
$stmt_qualifications = $con->prepare($query_qualifications);
if (!$stmt_qualifications) {
    die('Error in query: ' . $con->error);
}
$stmt_qualifications->bind_param("s", $employee_code);
$stmt_qualifications->execute();
$result_qualifications = $stmt_qualifications->get_result();
$stmt_qualifications->close();

// Fetch certifications
$query_certifications = "SELECT * FROM certifications WHERE employee_code = ?";
$stmt_certifications = $con->prepare($query_certifications);
if (!$stmt_certifications) {
    die('Error in query: ' . $con->error);
}
$stmt_certifications->bind_param("s", $employee_code);
$stmt_certifications->execute();
$result_certifications = $stmt_certifications->get_result();
$stmt_certifications->close();

// Fetch skills
$query_skills = "
    SELECT skillmaster.skill_name, skill_category.category_name AS category, 
           skillmaster.self_rating, skillmaster.manager_rating
    FROM skillmaster
    JOIN skill_category ON skillmaster.skill_category_id = skill_category.category_id
    WHERE skillmaster.employee_code = ?
";
$stmt_skills = $con->prepare($query_skills);
if (!$stmt_skills) {
    die('Error in query: ' . $con->error);
}
$stmt_skills->bind_param("s", $employee_code);
$stmt_skills->execute();
$result_skills = $stmt_skills->get_result();
$stmt_skills->close();

// Fetch recommendations
$team_recommendations = [];
$query_recommendations = "
    SELECT r.*, e.first_name, e.last_name 
    FROM recommendations r 
    JOIN employee e ON r.employee_code = e.employee_code
";
$result_recommendations = $con->query($query_recommendations);
if (!$result_recommendations) {
    die('Error in query: ' . $con->error);
}
if ($result_recommendations->num_rows > 0) {
    while ($row = $result_recommendations->fetch_assoc()) {
        $team_recommendations[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Add your custom styles here */
    </style>
</head>

<body> 
    <div class="container mt-5">
        <h1>My Profile</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">My Profile</li>
            </ol>
        </nav>
        <!-- Profile Detail Card -->
        <div class='card mb-4'>
    <div class='card-header text-white'>
        <?= htmlspecialchars($userData['jobTitle'] ?? 'Unknown Role') ?> - Profile Detail   
    </div>
    <div class='card-body'>
        <div class='row'>
               <?php   $checkquery = "SELECT * FROM employee WHERE email = ?";
                       $checkstmt = $con->prepare($checkquery);
                       if (!$checkstmt) {
                         die('Error in query: ' . $con->error);
                                   }
                        $checkstmt->bind_param("s", $email);
                        $checkstmt->execute();
                        $checkres = $checkstmt->get_result();
                         while($detailsprof =  mysqli_fetch_array($checkres)):?>
            <div class='col-md-6'>
                <p><strong>Employee Code:</strong> <?= htmlspecialchars($detailsprof['employee_code'] ) ?></p>
                <p><strong>Title:</strong> <?= htmlspecialchars($detailsprof['title'] ) ?></p>
                <p><strong>Department:</strong> <?= htmlspecialchars($detailsprof['department_code'] ) ?></p> 
                <p><strong>Date of Hire:</strong> <?= htmlspecialchars($detailsprof['date_of_hiring']) // Not available in AD data ?></p>
                <p><strong>Manager(s):</strong> <?= htmlspecialchars($detailsprof['manager_id']) // Not available in AD data ?></p>
            </div>
            <div class='col-md-6'>
                <p><strong>Email:</strong> <?= htmlspecialchars($detailsprof['email'] ) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($userData['displayName'] ) ?></p>
                <p><strong>Location:</strong> <?= htmlspecialchars($detailsprof['location_code'] ) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($userData['mobilePhone'] ??'') ?></p>
                <p><strong>Job Type:</strong> <?= htmlspecialchars($detailsprof['job_type'])  ?></p>
            </div>
            <?php endwhile; ?>
        </div>
        <div class='d-flex justify-content-end'>
            <!-- <a href='changePassword.php' class='btn btn-dark me-2'>Change Password</a> -->
            <a href='editprofile.php' class='btn btn-success'>Edit Profile</a>
        </div>
    </div>
</div>
          <div class="card-body">
            <div class="card mt-4">
                <div class="card-header">Edit Profile</div>
                <?php
            // Include database connection
                include('db.php');

                // Query to fetch employee profile data
                $employee_code = $userData['employeeId'];
                $query = "SELECT * FROM myprofile WHERE employee_code = '$employee_code'";
                $rl = mysqli_query($con, $query);
                // Check if the query was successful
                if (!$rl) {
                    die('Error: ' . mysqli_error($con));
                }
                ?>
                <div class="card-body">
                    <div class="row">
                        <?php if (mysqli_num_rows($rl) > 0): ?>
                            <?php while ($row = mysqli_fetch_array($rl)): ?>
                                <div class="col-md-6">
                                    <p><strong>Mobile Number:</strong> <?= htmlspecialchars($row['Mobile_Number'] ?? 'N/A') ?>
                                    </p>
                                    <p><strong>Job Description:</strong>
                                        <?= htmlspecialchars($row['Job_Description'] ?? 'N/A') ?></p>
                                    <p><strong>Experience:</strong> <?= htmlspecialchars($row['Experience'] ?? 'N/A') ?></p>
                                    <p><strong>Achievement(s):</strong> <?= htmlspecialchars($row['Achievement'] ?? 'N/A') ?>
                                    </p>
                                    <p><strong>Mobility Preferences:</strong>
                                        <?= htmlspecialchars($row['Mobility_Preferences'] ?? 'N/A') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Languages:</strong> <?= htmlspecialchars($row['Languages'] ?? 'N/A') ?></p>
                                    <p><strong>Training(s):</strong> <?= htmlspecialchars($row['Training'] ?? 'N/A') ?></p>
                                    <p><strong>Career Aspirations:</strong>
                                        <?= htmlspecialchars($row['Career_Aspirations'] ?? 'N/A') ?></p>
                                    <p><strong>Professional Affiliation:</strong>
                                        <?= htmlspecialchars($row['Professional_Affiliation'] ?? 'N/A') ?></p>
                                    <p><strong>Willing to Relocate:</strong>
                                        <?= htmlspecialchars($row['Willing_To_Relocate'] == '1' ? 'Yes' : 'No') ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-md-6">
                                <p><strong>Mobile Number:</strong> N/A</p>
                                <p><strong>Job Description:</strong> N/A</p>
                                <p><strong>Experience:</strong> N/A</p>
                                <p><strong>Achievement(s):</strong> N/A</p>
                                <p><strong>Mobility Preferences:</strong> N/A</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Languages:</strong> N/A</p>
                                <p><strong>Training(s):</strong> N/A</p>
                                <p><strong>Career Aspirations:</strong> N/A</p>
                                <p><strong>Professional Affiliation:</strong> N/A</p>
                                <p><strong>Willing to Relocate:</strong> N/A</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
        <!-- workhistory -->
        <div class="card mb-4">
            <div class="card-header text-white">
                Work History
            </div>
            <div class="card-body">
                <table class="table table-responsive table-bordered ">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Company Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Is Current</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res_whquery)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['end_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['is_current']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- <script>
                    document.getElementById('addwork').addEventListener('click', function() {
                        window.location.href = '/forcastMainproject4/editProfileWorkhistory.php';
                    });
                </script> -->
        <!-- Qualification(s) -->
        <div class="card mb-4">
            <div class="card-header text-white">
                Qualification(s)
            </div>
            <div class="card-body">
                <table class="table table-responsive table-bordered ">
                    <thead>
                        <tr>
                            <th>Qualification</th>
                            <th>Specialization</th>
                            <th>Year of Graduation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result_qualifications)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['qualification']); ?></td>
                                <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                <td><?php echo htmlspecialchars($row['year_of_graduation']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Certification(s) -->
        <div class="card mb-4">
            <div class="card-header text-white">
                Certification(s)
            </div>
            <div class="card-body">
                <table class="table table-responsive table-bordered " id="certificationsTable">
                    <thead>
                        <tr>
                            <th onclick="sortTable(0)">Certification </th>
                            <th onclick="sortTable(1)">Certificate Level </th>
                            <th onclick="sortTable(2)">Issued by </th>
                            <th onclick="sortTable(3)">Validity </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result_certifications)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['certification_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['certificate_level']); ?></td>
                                <td><?php echo htmlspecialchars($row['issued_by']); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($row['validity']))); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header text-white bg-primary">
                <i class="fas fa-lightbulb"></i> Skills
            </div>
            <div class="card-body">
                <table class="table table-responsive table-bordered ">
                    <thead>
                        <tr>
                            <th>Skill Detail</th>
                            <th>Self Rating</th>
                            <th>Manager Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_skills->num_rows > 0) {
                            // Loop through each skill and display it in a table row
                            while ($row = $result_skills->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['skill_name']) . "<br><small>Category: " . htmlspecialchars($row['category']) . "</small></td>";
                                echo "<td>" . (!empty($row['self_rating']) ? htmlspecialchars($row['self_rating']) : 'N/A') . "</td>";
                                echo "<td>" . (!empty($row['manager_rating']) ? htmlspecialchars($row['manager_rating']) : 'N/A') . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No skills found for this employee.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Recommendations Section -->
        <div class="card mb-4">
            <div class="card-header text-white d-flex justify-content-between align-items-center">
                <span>Recommendations</span>
                <button class="btn btn-warning btn-sm"><?php echo "0 Recommendations"; ?></button>
            </div>
            <div class="card-body">
                  <ul class="nav nav-tabs" id="recommendationTabs" role="tablist">
                <li class="nav-item" role="presentation">            
                </li>
            </ul>
            <!-- Tab Content -->
            <div class="tab-content mt-3" id="recommendationTabContent">
                <!-- Team Tab -->
                <div class="tab-pane fade show active" id="team" role="tabpanel" aria-labelledby="team-tab">
                    <!-- Table to display team recommendations -->
                    <table class="table table-bordered table-hover text-center">
                        <thead>
                            <tr>
                                <th scope="col">Employee</th>
                                <th scope="col">Note</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($team_recommendations)): ?>
                                <?php foreach ($team_recommendations as $recommendation): ?>
                                    <tr>
                                    <td><?php echo htmlspecialchars($recommendation['first_name']) . ' ' . htmlspecialchars($recommendation['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($recommendation['note']); ?></td>
                                        <td><?php echo htmlspecialchars($recommendation['status']); ?></td>
                                        <td><?php echo htmlspecialchars($recommendation['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4">No Records Found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Custom JS -->
        <script src="app.js"></script>
    </div>
    </div>
    </div>
    </div>
</body>
</html>

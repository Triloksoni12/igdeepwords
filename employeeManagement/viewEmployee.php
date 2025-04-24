<?php

 // Include database conection
 include '../db.php'; 
include '../header.php'; // Include header


$employee_code = $_GET['id'];
// Fetch employee profile details
$profile_details = "
    SELECT employee.*, department.department_name, location.location_name
    FROM employee
    LEFT JOIN department ON employee.department_code = department.department_code
    LEFT JOIN location ON employee.location_code = location.location_code
    WHERE employee.employee_code = '$employee_code'
";
$respd = mysqli_query($con, $profile_details);

$q = "SELECT *   FROM myprofile
INNER JOIN employee
  ON myprofile.id = employee.id
  where employee.employee_code = '$_SESSION[employee_code]'";
$rl = mysqli_query($con, $q);
if (!$rl) {
    die("Query failed: " . mysqli_error($con));
}

// Fetch roles and map role IDs to role names
$roles = "SELECT role_id, role_name FROM roles";
$roleres = mysqli_query($con, $roles);
$roleNames = [];
while ($role = mysqli_fetch_assoc($roleres)) {
    $roleNames[$role['role_id']] = $role['role_name'];
}
// Fetch basic info, work history, qualifications, and certifications
$basic_info = "SELECT * FROM myprofile  WHERE employee_code='$employee_code'";
$res_basicinfo = mysqli_query($con, $basic_info);

$workhistory = "SELECT * FROM workhistory  WHERE employee_code='$employee_code'";
$res_whquery = mysqli_query($con, $workhistory);

$sql_qualifications = "SELECT * FROM qualifications WHERE employee_code='$employee_code'";
$result_qualifications = mysqli_query($con, $sql_qualifications);

$sql_certifications = "SELECT * FROM certifications WHERE employee_code='$employee_code'";

$result_certifications = mysqli_query($con, $sql_certifications);


//here data fech for skill in myprofile
// Query to fetch skills, category, self rating, and manager rating from skillmaster and skill_category tables
$query = "
SELECT skillmaster.skill_name, skill_category.category_name AS category, 
       skillmaster.self_rating, skillmaster.manager_rating
FROM skillmaster
JOIN skill_category ON skillmaster.skill_category_id = skill_category.category_id
WHERE skillmaster.employee_code = ?
";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $employee_code);
$stmt->execute();
$result = $stmt->get_result();


$team_recommendations = [];

// Modify the SQL query to join recommendations with employees
$result = $con->query("
    SELECT r.*, e.first_name, e.last_name 
    FROM recommendations r 
    JOIN employee e ON r.employee_code = e.employee_code
");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Assuming you have a way to categorize recommendations
        $team_recommendations[] = $row; // For demonstration, adding all to team recommendations
    }
} else {
    $team_recommendations = []; // No records found
}

$query = "SELECT * FROM myprofile WHERE employee_code = '$employee_code'";
$rl = mysqli_query($con, $query);

// Check if the query was successful
if (!$rl) {
    die('Error: ' . mysqli_error($con));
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
    <link rel="stylesheet" href="../style.css"> <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            /* Light background for the page */
        }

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
            /* Rounded corners */
            border-top-right-radius: 15px;
            /* Rounded corners */
        }

        /* Base Table Styling */
        table {
            width: 100%;
            /* Make table occupy the full container width */
            border-collapse: collapse;
            /* Merge table borders */
            margin-bottom: 20px;
            /* Add spacing between tables */
            font-family: 'Arial', sans-serif;
            /* Use clean, professional font */
            table-layout: fixed;
            /* Maintain uniform column widths */
            background-color: #ffffff;
            /* Set background to white */
        }

        /* Header Styling */
        th {
            padding: 15px;
            /* Add spacing inside header cells */
            background-color: #004085;
            /* Professional blue tone */
            color: #ffffff;
            /* White text color for contrast */
            text-align: center;
            /* Center align header text */
            font-size: 16px;
            /* Slightly larger, bold text for headers */
            font-weight: bold;
            text-transform: capitalize;
            /* Capitalize each word for neatness */
            border-bottom: 2px solid #ddd;
            /* Add subtle bottom border */
        }

        /* Body Styling */
        td {
            padding: 12px 15px;
            /* Consistent spacing inside data cells */
            text-align: center;
            /* Center-align text in cells */
            font-size: 14px;
            /* Professional font size for clarity */
            color: #333;
            /* Neutral dark-gray text */
            border-bottom: 1px solid #ddd;
            /* Add light row separator */
            word-wrap: break-word;
            /* Ensure long text wraps properly */
        }

        /* Row Striping */
        tr:nth-child(even) {
            background-color: #f9f9f9;
            /* Light gray background for alternate rows */
        }

        tr:hover {
            background-color: #f1f5f9;
            /* Subtle hover effect */
            transition: background-color 0.3s ease-in-out;
            /* Smooth transition */
        }

        /* Table Container Styling */
        .container {
            margin: 20px auto;
            /* Center the container */
            padding: 20px;
            /* Inner padding for the container */
            border-radius: 10px;
            /* Rounded corners for modern look */
            background-color: #f8f9fa;
            /* Soft gray background for contrast */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            /* Subtle shadow for depth */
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
    <div class="container mt-5">
        <h1>View Employee</h1>

        <!-- Breadcrumb Section -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../dashboard.php"><i class="fas fa-home"></i> Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#"><i class="fas fa-users"></i> Employee Management</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="manageEmployees.php"><i class="fas fa-user-cog"></i> Manage Employees</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fas fa-user-cog"></i> View Employee
                </li>
            </ol>
        </nav>



        <!-- Profile Detail Card -->
        <?php
        while ($row2 = mysqli_fetch_array($respd)) {
            $role = $row2['role_id'];
            ?>
            <div class='card mb-4'>
                <div class='card-header text-white'>
                    <?= htmlspecialchars($roleNames[$row2['role_id']] ?? 'Unknown Role') ?> - Profile Detail
                </div>
                <div class='card-body'>
                    <div class='row'>
                        <div class='col-md-6'>
                            <p><strong>Employee Code:</strong> <?= htmlspecialchars($row2['employee_code']) ?></p>
                            <p><strong>Title:</strong> <?= htmlspecialchars($row2['title']) ?></p>
                            <p><strong>Department:</strong> <?= htmlspecialchars($row2['department_name'] ?? 'N/A') ?></p>
                            <p><strong>Date of Hire:</strong> <?= htmlspecialchars($row2['date_of_hiring'] ?? 'N/A') ?></p>
                            <p><strong>Manager(s):</strong>
                                <?= htmlspecialchars($row2['reporting_manager_code'] ?? 'N/A') ?></p>
                        </div>
                        <div class='col-md-6'>
                            <p><strong>Email:</strong> <?= htmlspecialchars($row2['email'] ?? 'N/A') ?></p>
                            <p><strong>Role:</strong>
                                <?= htmlspecialchars($roleNames[$row2['role_id']] ?? 'Unknown Role') ?></p>
                            <p><strong>Location:</strong> <?= htmlspecialchars($row2['location_name'] ?? 'N/A') ?></p>
                            <p><strong>Date of Birth:</strong> <?= htmlspecialchars($row2['date_of_birth'] ?? 'N/A') ?></p>
                            <p><strong>Job Type:</strong> <?= htmlspecialchars($row2['job_type'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>



        <div class="card-body">
            <div class="card mt-4">
                <div class="card-header">Edit Profile</div>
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

                    <!-- <script>
                        document.getElementById('addbasicinfoBtn').addEventListener('click', function() {
                            window.location.href = '/forcastMainproject4/editProfilebasicinfo.php';
                        });
                    </script> -->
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
                        if ($result->num_rows > 0) {
                            // Loop through each skill and display it in a table row
                            while ($row = $result->fetch_assoc()) {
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
                <!-- <div class="col-md-12 text-start">
                        <button type="button" class="btn btn-dark" id="addskill">Edit Skills</button>
                    </div>
                </div>

                <script>
                    document.getElementById('addskill').addEventListener('click', function() {
                        window.location.href = '/forcastMainproject4/editProfileskill.php';
                    });
                </script> -->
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
                                            <td><?php echo htmlspecialchars($recommendation['first_name']) . ' ' . htmlspecialchars($recommendation['last_name']); ?>
                                            </td>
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
    <?php
    // Include footer
    include '../footer.php';
    ?>
</body>

</html>
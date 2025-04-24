<?php
// $empCode this variable is declared in header.php 

include './headers/header3.php'; 
include 'header.php';
include 'db.php';
include './editProfilebasicinfo.php';
// Fetch employee profile details
$userData = $_SESSION['graph_user_data'];
$email = $userData['mail'];
$profile_details = "select * from employee where email='$email'";;
$respd = mysqli_query($con, $profile_details);



// Fetch roles and map role IDs to role names
$roles = "SELECT role_id, role_name FROM roles";
$roleres = mysqli_query($con, $roles);
$roleNames = [];
while ($role = mysqli_fetch_assoc($roleres)) {
    $roleNames[$role['role_id']] = $role['role_name'];
}


if (isset($_POST['qualificationFieldsUpdate'])) {
    $qualification = $_POST['qualification'] ?? null;
    $specialization = $_POST['specialization'] ?? null;
    $year = $_POST['year'] ?? null;

    // Use prepared statements for security
    $stmt = $con->prepare("INSERT INTO qualifications (qualification, specialization, year_of_graduation) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $qualification, $specialization, $year);

    if ($stmt->execute()) {
        echo 1;
    } else {
        echo "Error updating qualifications: " . $con->error;
    }
    $stmt->close();
}


if (isset($_POST['showqualificationvalue'])) {
    $sql = "SELECT * FROM qualifications";
    $result = mysqli_query($con, $sql);
    $resultarray = array();

    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) { // Fetch as associative array
        $resultarray[] = $row;
    }

    echo json_encode($resultarray);
}




if (isset($_POST['certificationFieldsUpdate'])) {
    // Retrieve the certification data from POST request
    $certificationName = $_POST['certificationName'] ?? null;
    $certificateLevel = $_POST['certificateLevel'] ?? null;
    $issuedBy = $_POST['issuedBy'] ?? null;
    $validity = $_POST['validity'] ?? null;
    $lifetimeValidity = isset($_POST['lifetimeValidity']) ? 1 : 0; // Check if checkbox is set

    // Use prepared statements for security
    $stmt = $con->prepare("INSERT INTO certifications (certification_name, certificate_level, issued_by, validity, lifetime_validity) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sissi", $certificationName, $certificateLevel, $issuedBy, $validity, $lifetimeValidity);

    if ($stmt->execute()) {
        echo 1; // Success
    } else {
        echo "Error updating certifications: " . $con->error; // Error handling
    }
    $stmt->close();
}



if (isset($_POST['showqualificationvalue'])) {
    $sql = "SELECT * FROM qualifications"; // Assuming you're still fetching qualifications
    $result = mysqli_query($con, $sql);
    $resultArray = array();

    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) { // Fetch as associative array
        $resultArray[] = $row;
    }

    echo json_encode($resultArray);
}



$q = "SELECT *   FROM myprofile
INNER JOIN employee
  ON myprofile.employee_code = employee.employee_code
 where employee.employee_code ='$email' ";
$rl = mysqli_query($con, $q);
if (!$rl) {
    die("Query failed: " . mysqli_error($con));
}



// WorkHistory

// Fetch work history of the logged-in user
$query = "SELECT * FROM workhistory WHERE employee_code = '$email' ORDER BY start_date DESC";
$result = mysqli_query($con, $query);

// Check if the user has any work history
$has_work_history = mysqli_num_rows($result) > 0;

// Handle form submission for adding work history
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieving data from the form
    $title = isset($_POST['title']) ? $_POST['title'] : '';
    $companyName = isset($_POST['companyName']) ? $_POST['companyName'] : '';
    $startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
    $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

    $is_current = isset($_POST['isCurrent']) ? 1 : 0; // Checkbox handling (1 for checked, 0 for unchecked)




    // If "Is Current" is checked, don't insert an end date
    // $end_date = ($is_current == 1) ? NULL : $_POST['endDate'];

    // Database connection
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // SQL query to insert work history, including employee code
    $query = "INSERT INTO workhistory (title, company_name, start_date, end_date,is_current) VALUES (?, ?, ?, ?,?)";
    $stmt = $con->prepare($query);

    // Feedback to the user
    if ($stmt) {
        // Success message and redirect to the specific page
        echo "<script>alert('Work history saved successfully'); window.location.href = '/forcastMainproject4/editProfile.php';</script>";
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
    <title>Edit Profile</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- Include your custom CSS if needed -->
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
    <style>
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

        /* Section Headings */
        .container h3 {
            font-size: 18px;
            /* Professional heading size */
            color: #004085;
            /* Same blue tone as headers */
            text-transform: uppercase;
            /* Consistent capitalization */
            margin-bottom: 15px;
            /* Space between heading and table */
            font-weight: bold;
            text-align: left;
            /* Left-align headings for consistency */
        }

        .form-container {
            display: none;
            transition: all 0.3s ease-in-out;
        }

        #active-toggle {
            cursor: pointer;
            /* Pointer for checkbox */
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
            /* Adjust button padding */
        }


        
        .profile-picture {
            margin-top: 10px;
        }

        .profile-picture img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            margin-top: 10px;
        }

    </style>

</head>

<body>
    <!-- Profile Section -->
 <div class="container mt-5">
   <div class="container mt-5">
        <h1>Edit Profile</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="my-profile.php">My Profile</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
            </ol>
        </nav>
        <!-- Profile Detail Card -->        
           <div class='card mb-4'>
  <!-- its break -->
           <div class='card-header text-white'>
        <?= htmlspecialchars($userData['jobTitle'] ?? 'Unknown Role') ?> - Profile Detail
    </div>
    <div class='card-body'>

        <div class='row'>

               <?php 
                         $profile_details = "select * from employee where email='$email'";
                         $respd = mysqli_query($con, $profile_details); 
                   while($detailsprof =  mysqli_fetch_array($respd)):?>
            <div class='col-md-6'>
                <p><strong>Employee Code:</strong> <?= htmlspecialchars($detailsprof['employee_code'] ) ?></p>
                <p><strong>Title:</strong> <?= htmlspecialchars($detailsprof['title'] ) ?></p>
                <p><strong>Department:</strong> <?= htmlspecialchars($detailsprof['department_code']) ?></p>
                <p><strong>Date of Hire:</strong> <?= htmlspecialchars($detailsprof['date_of_hiring']) // Not available in AD data ?></p>
                <p><strong>Manager(s):</strong> <?= htmlspecialchars($detailsprof['manager_id']) // Not available in AD data ?></p>
            </div>
            <div class='col-md-6'>
                <p><strong>Email:</strong> <?= htmlspecialchars($detailsprof['email'] ) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($userData['displayName'] ) ?></p>
                <p><strong>Location:</strong> <?= htmlspecialchars($detailsprof['location_code']) ?></p>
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
        <!-- Basic Information Card -->
        <div class="container my-5">
    <div class="card-body">
        <div class="card mt-4">
            <div class="card-header">Edit Profile</div>
            <div class="card-body">
                <form action="editProfilebasicinfo.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Mobile_Number">Mobile Number:</label>
                                <input type="text" class="form-control" name="Mobile_Number" maxlength="16" value="<?php echo htmlspecialchars($profile_data['Mobile_Number'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="Languages">Languages:</label>
                                <select name="Languages" class="form-control">
                                    <option value="">Select Language</option>
                                    <option value="English" <?php echo (isset($profile_data['Languages']) && $profile_data['Languages'] == 'English') ? 'selected' : ''; ?>>English</option>
                                    <option value="Hindi" <?php echo (isset($profile_data['Languages']) && $profile_data['Languages'] == 'Hindi') ? 'selected' : ''; ?>>Hindi</option>
                                    <option value="Spanish" <?php echo (isset($profile_data['Languages']) && $profile_data['Languages'] == 'Spanish') ? 'selected' : ''; ?>>Spanish</option>
                                    <option value="French" <?php echo (isset($profile_data['Languages']) && $profile_data['Languages'] == 'French') ? 'selected' : ''; ?>>French</option>
                                    <option value="German" <?php echo (isset($profile_data['Languages']) && $profile_data['Languages'] == 'German') ? 'selected' : ''; ?>>German</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="Job_Description">Job Description:</label>
                                <input type="text" class="form-control" name="Job_Description" maxlength="255" value="<?php echo htmlspecialchars($profile_data['Job_Description'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="Training">Training:</label>
                                <textarea class="form-control" name="Training" rows="3" maxlength="255"><?php echo htmlspecialchars($profile_data['Training'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="Experience">Experience:</label>
                                <textarea class="form-control" name="Experience" rows="3" maxlength="255"><?php echo htmlspecialchars($profile_data['Experience'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="Career_Aspirations">Career Aspirations:</label>
                                <textarea class="form-control" name="Career_Aspirations" rows="3" maxlength="255"><?php echo htmlspecialchars($profile_data['Career_Aspirations'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Achievement">Achievement:</label>
                                <textarea class="form-control" name="Achievement" rows="3" maxlength="255"><?php echo htmlspecialchars($profile_data['Achievement'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="Professional_Affiliation">Professional Affiliation:</label>
                                <textarea class="form-control" name="Professional_Affiliation" rows="3" maxlength="255"><?php echo htmlspecialchars($profile_data['Professional_Affiliation'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="Mobility_Preferences">Mobility Preferences:</label>
                                <textarea class="form-control" name="Mobility_Preferences" rows="3" maxlength="255"><?php echo htmlspecialchars($profile_data['Mobility_Preferences'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group form-check">
                                <label class="form-check-label">
                                    <input type="checkbox" class="form-check-input" id = "active-toggle" name="Willing_To_Relocate" <?php echo (isset($profile_data['Willing_To_Relocate']) && $profile_data['Willing_To_Relocate'] == '1') ? 'checked' : ''; ?>>
                                    Willing to Relocate
                                </label>
                            </div>

                            <div class="form-group profile-picture">
                                <label for="profile_picture">Profile Picture:</label><br>
                                <img src="<?php echo htmlspecialchars($profile_data['profile_picture'] ?? 'default-avatar.png'); ?>" alt="Profile Picture" class="img-fluid">
                                <input type="file" name="profile_picture" class="form-control" accept="image/*">
                            </div>
                        </div>
                    </div>
                <a href="editProfilebasicinfo.php"><button type="submit" class="btn btn-dark">Save Changes</button> </a>
                </form>
            </div>
        </div>
    </div>
</div>
       <!--  Work History  -->
            <div class="card-body">
                <div class="card mt-4">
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
                                            <td><?php echo $row['is_current'] ? 'Current' : htmlspecialchars($row['end_date']); ?>
                                            </td>
                                            <td class="status">
                                                <button class="btn btn-danger btn-sm">
                                                    <a href="?delete_id=<?php echo $row['id']; ?>"
                                                        class="text-white text-decoration-none">Delete</a>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No record found.</p>
                        <?php endif; ?>
                        <!-- Add Work History Button -->
                        <div class="card-body">
                            <div class='d-flex justify-content-end'>
                                <button id="addbutton" class="btn btn-dark" onclick="showForm()">Add</button>
                            </div>
                        </div>
                        <!-- Add Work History Form -->
                        <div id="workHistoryFormContainer" class="form-container">
                            <form id="workHistoryForm" method='POST' enctype='multipart/form-data' action="editProfileWorkhistory.php">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="title" class="form-label">Title <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="title" placeholder="Title"
                                            maxlength="40" required>
                                        <small class="text-muted">Max length: 40 characters</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="companyName" class="form-label">Company Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="companyName"
                                            placeholder="Company Name" maxlength="50" required>
                                        <small class="text-muted">Max length: 50 characters</small>
                                    </div>
                                </div>
                                <div class="row g-3 mt-3">
                                    <div class="col-md-6">
                                        <label for="startDate" class="form-label">Start Date <span
                                                class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="startDate" required>
                                    </div>
                                    <div class="col-md-6" id="endDateField">
                                        <label for="endDate" class="form-label">End Date</label>
                                        <input type="date" class="form-control" name="endDate">
                                    </div>
                                </div>
                                <div class="form-check mt-3">
                                    <input type="checkbox" class="form-check-input" name="isCurrent"
                                        id="isCurrentCheckbox" onclick="toggleEndDate()">
                                    <label class="form-check-label" for="isCurrentCheckbox">Current Job</label>
                                </div>
                                <div class="card-body">
                                    <div class='d-flex justify-content-end'>
                                        <button type="submit" class="btn btn-dark">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Qualification(s) -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center text-white">
                    Qualification(s)
                </div>
                <div class="card-body">
                    <p id="noQualificationRecordText">No record found.</p>

                    <div>
                        <table class="table table-responsive table-bordered d-none" id="addedQualificationTable">
                            <thead>
                                <th>S.No.</th>
                                <th>Qualification</th>
                                <th>Specilization</th>
                                <th>Year of Graduation</th>
                                <th>Action</th>
                            </thead>
                            <tbody id="addedQualifications"></tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-dark" id="addQualificationBtn">Add</button>
                        </div>
                    </div>
                    <!-- Container for dynamically added forms -->
                    <div id="qualificationFormContainer"></div>
                </div>
            </div>
            <!-- Certification(s) -->
            <div class="card mb-4">
                <div class="card-header text-white">
                    Certification(s)
                </div>
                <div class="card-body">
                    <p id="noCertificationRecordText">No record found.</p>

                    <div>
                        <table class="table table-responsive table-bordered d-none" id="addedCertificationsTable">
                            <thead>
                                <th>S.No.</th>
                                <th>certificationName</th>
                                <th>certificateLevel</th>
                                <th>issuedBy</th>
                                <th> validity</th>
                                <th>lifetimeValidity</th>
                                <th>Actions</th>
                            </thead>
                            <tbody id="addedCertifications"></tbody>
                        </table>
                    </div>
                    <div class="col-md-12 text-end">
                        <button type="button" class="btn btn-dark" id="addCertificationBtn">Add</button>
                    </div>
                    <div id="certificationFormContainer"></div>
                </div>
            </div>
    <!-- skills pages  -->
       <?php include 'updatedskillssave.php' ?>
        <div class="card-body">
            <div class="card mt-4">
                <div class="card-header">skills</div>

                <form method="POST" action="updatedskillssave.php">
                    <?php foreach ($categories as $category): ?>
                        <div class="card mb-3">
                            <div class="card-header  text-white">
                                <?= htmlspecialchars($category['category_name']); ?>
                            </div>
                            <div class="card-body">
                                <div class="skills-container mt-3"
                                    data-category-id="<?= htmlspecialchars($category['category_id']); ?>">
                                    <?php if (isset($existing_skills[$category['category_id']])): ?>
                                        <?php foreach ($existing_skills[$category['category_id']] as $existing_skill): ?>
                                            <div class="row align-items-center mb-3">
                                                <input type="hidden" name="category_id[]"
                                                    value="<?= htmlspecialchars($category['category_id']); ?>">
                                                <div class="col-md-5">
                                                    <label class="form-label">Skill Name</label>
                                                    <select class="form-select" name="skill_name[]" required>
                                                        <?php foreach ($skills as $skill): ?>
                                                            <option value="<?= htmlspecialchars($skill['skill_name']); ?>"
                                                                <?= $existing_skill['skill_name'] == $skill['skill_name'] ? "selected" : ""; ?>>
                                                             <?= htmlspecialchars($skill['skill_name']); ?>

                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Rating</label>
                                                    <select class="form-select" name="self_rating[]" required>
                                                        <option value="0 - No Experience" <?= $existing_skill['self_rating'] == "0 - No Experience" ? "selected" : ""; ?>>0 - No Experience</option>
                                                        <option value="1 - Background" <?= $existing_skill['self_rating'] == "1 - Background" ? "selected" : ""; ?>>1 - Background</option>
                                                        <option value="2 - Beginner" <?= $existing_skill['self_rating'] == "2 - Beginner" ? "selected" : ""; ?>>2 - Beginner</option>
                                                        <option value="3 - Advanced" <?= $existing_skill['self_rating'] == "3 - Advanced" ? "selected" : ""; ?>>3 - Advanced</option>
                                                        <option value="4 - Expert" <?= $existing_skill['self_rating'] == "4 - Expert" ? "selected" : ""; ?>>4 - Expert</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <a href='delete_skill.php?deleteSkill=true&category_id=<?= htmlspecialchars($category['category_id']) ?>&skill_name=<?= htmlspecialchars($existing_skill['skill_name']) ?>'
                                                        class="btn btn-danger btn-sm mt-4">Delete</a>

                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <div class="row">
                        <div class="col-md-12 text-end">
                        <button type="button" class="btn btn-dark add-skill-btn"
                        data-category-id="<?= htmlspecialchars($category['category_id']); ?>">Add </button>
                        </div>
                    </div>
                               
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="card-body">
                    <div class="col-md-12 text-end">
                        <button type="submit" name="saveSkills" class="btn btn-dark">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        </div>
        <script>
            const skills = <?= json_encode($skills); ?>;
            document.querySelectorAll('.add-skill-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const categoryId = this.getAttribute('data-category-id');
                    const container = this.closest('.card').querySelector('.skills-container');
                    const skillRow = document.createElement('div');
                    skillRow.classList.add('row', 'align-items-center', 'mb-3');
                    skillRow.innerHTML = `
                <input type="hidden" name="category_id[]" value="${categoryId}">
                <div class="col-md-5">
                    <label class="form-label">Skill Name</label>
                    <select class="form-select" name="skill_name[]" required>
                        ${skills.map(skill => `<option value="${skill.skill_name}">${skill.skill_name}</option>`).join('')}
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rating</label>
                    <select class="form-select" name="self_rating[]" required>
                        <option value="0 - No Experience">0 - No Experience</option>
                        <option value="1 - Background">1 - Background</option>
                        <option value="2 - Beginner">2 - Beginner</option>
                        <option value="3 - Advanced">3 - Advanced</option>
                        <option value="4 - Expert">4 - Expert</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-skill-btn mt-4">Remove</button>
                </div>
            `;
                    container.appendChild(skillRow);
                    skillRow.querySelector('.remove-skill-btn').addEventListener('click', function () {
                        skillRow.remove();
                    });
                });
            });
        </script>
        <!-- skills pages end  -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <!-- Qualification JavaScript -->
        <script>
            const addQualificationBtn = document.getElementById('addQualificationBtn');
            const qualificationFormContainer = document.getElementById('qualificationFormContainer');
            const noQualificationRecordText = document.getElementById('noQualificationRecordText');

            addQualificationBtn.addEventListener('click', function () {
                noQualificationRecordText.style.display = 'none';

                const formGroup = document.createElement('div');
                formGroup.classList.add('mt-3', 'p-3', 'border', 'border-secondary', 'rounded');

                formGroup.innerHTML = `
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="qualification" class="form-label">Qualification</label>
                    <select class="form-control qualification" name="qualification[]" id="qualificationsDropdown" required>
                        
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="specialization" class="form-label">Specialization</label>
                    <input type="text" class="form-control specialization" name="specialization[]" placeholder="Specialization" required>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Year Of Graduation</label>
                    <select class="form-control year" name="year[]" required>
                        <option value="">Select Year</option>
                        <option value="2020">2020</option>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <button type="button" class="btn btn-dark save-qualification">Save</button>
                </div>
                <div class="col-md-2 d-flex justify-content-end">
                    <button type="button" class="btn btn-danger remove-qualification">Remove</button>
                </div>
            </div>
            
        `;

                qualificationFormContainer.appendChild(formGroup);
                addQualificationRemoveListener();
                addQualificationSaveListener();
                loadQualificationsOptions();
            });

            function loadQualificationsOptions() {
                $.ajax({
                    url: 'backend.php',
                    type: 'post',
                    dataType: 'json',

                    data: {
                        loadQualificationsOptions: 'loadQualificationsOptions',
                    },
                    success: function (response) {
                        if (response != '') {
                            let options = "<option value='' selected disabled>Select an Option</option>";
                            for (let i = 0; i < response.length; i++) {
                                let {
                                    id,
                                    qualificationname
                                } = response[i];
                                options += "<option value=" + qualificationname + ">" + qualificationname + "</option>";
                            }

                            $('#qualificationsDropdown').html(options);
                        }
                    }
                });
            }
            $(document).ready(function () {
                // Your code here
                loadQualifications();
            });

            function loadQualifications() {
                $.ajax({
                    url: 'backend.php',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        loadQualifications: 'loadQualifications',
                    },
                    success: function (response) {
                        if (response != '') {
                            // console.log(response);
                            let tbody = "";
                            let Sno = 0;

                            for (let i = 0; i < response.length; i++) {

                                let {
                                    employee_code,
                                    id,
                                    qualification,
                                    specialization,
                                    year_of_graduation
                                } = response[i];

                                Sno++;
                                tbody += "<tr><td>" + Sno + "</td><td>" + qualification + "</td><td>" + specialization + "</td><td>" + year_of_graduation + "</td><td><button class='btn btn-danger' onclick='deleteQualification(" + id + ")'>Delete</button></td></tr>";
                            }
                            $('#addedQualifications').html(tbody);
                            $('#addedQualificationTable').removeClass('d-none');
                            $('#noQualificationRecordText').addClass('d-none');
                        } else {
                            $('#addedQualifications').html('');
                            $('#addedQualificationTable').addClass('d-none');
                            $('#noQualificationRecordText').removeClass('d-none');

                        }
                    }
                });
            }
            function deleteQualification(id) {
                if (!confirm('Are You Sure?')) return;
                $.ajax({
                    url: 'backend.php',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        deleteQualification: 'deleteQualification',
                        id
                    },
                    success: function (response) {
                        if (response != '') {
                            if (response == 1) {
                                alert('Deleted');
                                loadQualifications();
                            } else {
                                alert('Something Went Wrong');
                                loadQualifications();
                            }
                        }
                    }
                });
            }
            function addQualificationRemoveListener() {
                const removeButtons = document.querySelectorAll('.remove-qualification');
                removeButtons.forEach(function (btn) {
                    btn.onclick = function () {
                        this.closest('.mt-3').remove();
                        if (!qualificationFormContainer.hasChildNodes()) {
                            noQualificationRecordText.style.display = 'block';
                        }
                    };
                });
            }
            function addQualificationSaveListener() {
                const saveButtons = document.querySelectorAll('.save-qualification');
                saveButtons.forEach(function (btn) {
                    btn.onclick = function () {
                        const formGroup = this.closest('.mt-3');
                        const qualification = formGroup.querySelector('.qualification').value;
                        const specialization = formGroup.querySelector('.specialization').value;
                        const year = formGroup.querySelector('.year').value;

                        // Send AJAX POST request to save data

                        $.ajax({
                            url: 'backend.php',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                qualificationFieldsUpdate: 'qualificationFieldsUpdate',
                                qualification,
                                specialization,
                                year,
                            },
                            success: function (response) {
                                if (response != '') {
                                    if (response == 1) {
                                        alert('Saved');
                                        loadQualifications();
                                    } else {
                                        alert('Somethign Went Wrong!');
                                        loadQualifications();
                                    }
                                }
                            }
                        });
                    };
                });
            }
        </script>

        <!-- Certification JavaScript -->
        <script>
            const addCertificationBtn = document.getElementById('addCertificationBtn');
            const certificationFormContainer = document.getElementById('certificationFormContainer');
            const noCertificationRecordText = document.getElementById('noCertificationRecordText');

            addCertificationBtn.addEventListener('click', function () {
                noCertificationRecordText.style.display = 'none';

                const formGroup = document.createElement('div');
                formGroup.classList.add('mt-3', 'p-3', 'border', 'border-secondary', 'rounded');

                formGroup.innerHTML = `
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="certificationName" class="form-label">Certification Name *</label>
                <input type="text" class="form-control" name="certificationName[]" placeholder="Certification Name" id="certificationsDropdown"required>
            </div>
            <div class="col-md-3">
                <label for="certificateLevel" class="form-label">Certificate Level *</label>
                <select class="form-control" name="certificateLevel[]" required>
                    <option value="">Select Level</option>
                    <option value="1">1 - Beginner</option>
                    <option value="2">2 - Intermediate</option>
                    <option value="3">3 - Expert</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="issuedBy" class="form-label">Issued by *</label>
                <input type="text" class="form-control" name="issuedBy[]" placeholder="Issued by" required maxlength="30">
                <small>The maximum length is 30 characters.</small>
            </div>
            <div class="col-md-2">
                <label for="validity" class="form-label">Validity</label>
                <input type="text" class="form-control" name="validity[]" placeholder="Validity">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="lifetimeValidity[]">
                    <label class="form-check-label">Lifetime Validity</label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-10">
                <button type="button" class="btn btn-dark save-certification">Save</button>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-danger remove-certification">Remove</button>
            </div>
       
        `;
                certificationFormContainer.appendChild(formGroup);
                addCertificationRemoveListener();
                addCertificationSaveListener();

            });
            function loadCertificationsOptions() {
                $.ajax({
                    url: 'backend.php',
                    type: 'post',
                    dataType: 'json',

                    data: {
                        loadQualificationsOptions: 'loadQualificationsOptions',
                    },
                    success: function (response) {
                        if (response != '') {
                            let options = "<option value='' selected disabled>Select an Option</option>";
                            for (let i = 0; i < response.length; i++) {
                                let {
                                    id,
                                    certificationname
                                } = response[i];
                                options += "<option value=" + certificationname + ">" + certificationname + "</option>";
                            }

                            $('#certificationsDropdown').html(options);
                        }
                    }
                });
            }
            $(document).ready(function () {
                // Your code here
                loadCertifications();
            });
            function loadCertifications() {
                $.ajax({
                    url: 'backend.php',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        loadCertifications: 'loadCertifications',
                    },
                    success: function (response) {
                        if (response != '') {
                            // console.log(response);
                            let tbody = "";
                            let Sno = 0;

                            for (let i = 0; i < response.length; i++) {

                                let {
                                    employee_code,
                                    id,
                                    certification_name,
                                    certificate_level,
                                    issued_by,
                                    validity,
                                    lifetime_validity
                                } = response[i];

                                Sno++;
                                tbody += "<tr><td>" + Sno + "</td><td>" + certification_name + "</td><td>" + certificate_level + "</td><td>" + issued_by + "</td><td>" + validity + "</td><td>" + lifetime_validity + "</td><td><button class='btn btn-danger' onclick='deleteCertification(" + id + ")'>Delete</button></td></tr>";
                            }
                            $('#addedCertifications').html(tbody);
                            $('#addedCertificationsTable').removeClass('d-none');
                            $('#noCertificationRecordText').addClass('d-none');
                        } else {
                            $('#addedCertifications').html('');
                            $('#addedCertificationsTable').addClass('d-none');
                            $('#noCertificationRecordText').removeClass('d-none');

                        }
                    }
                });
            }
            function deleteCertification(id) {
                if (!confirm('Are You Sure?')) return;
                $.ajax({
                    url: 'backend.php',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        deleteCertification: 'deleteCertification',
                        id
                    },
                    success: function (response) {
                        if (response != '') {
                            if (response == 1) {
                                alert('Deleted');
                                loadCertifications();
                            } else {
                                alert('Something Went Wrong');
                                loadCertifications();
                            }
                        }
                    }
                });
            }
            function addCertificationRemoveListener() {
                const removeButtons = document.querySelectorAll('.remove-certification');
                removeButtons.forEach(function (btn) {
                    btn.onclick = function () {
                        this.closest('.mt-3').remove();
                        if (!certificationFormContainer.hasChildNodes()) {
                            noCertificationRecordText.style.display = 'block';
                        }
                    };
                });
            }
            function addCertificationSaveListener() {
                const saveButtons = document.querySelectorAll('.save-certification');
                saveButtons.forEach(function (btn) {
                    btn.onclick = function () {
                        const formGroup = this.closest('.mt-3');
                        const certificationName = formGroup.querySelector('[name="certificationName[]"]').value;
                        const certificateLevel = formGroup.querySelector('[name="certificateLevel[]"]').value;
                        const issuedBy = formGroup.querySelector('[name="issuedBy[]"]').value;
                        const validity = formGroup.querySelector('[name="validity[]"]').value;
                        const lifetimeValidity = formGroup.querySelector('[name="lifetimeValidity[]"]').checked ? 1 : 0;

                        // Send AJAX POST request to save data
                        $.ajax({
                            url: 'backend.php',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                certificationFieldsUpdate: 'certificationFieldsUpdate',
                                certificationName,
                                certificateLevel,
                                issuedBy,
                                validity,
                                lifetimeValidity,
                            },
                            success: function (response) {
                                if (response != '') {
                                    if (response == 1) {
                                        alert('Saved');
                                        loadCertifications();
                                    } else {
                                        alert('Somethign Went Wrong!');
                                        loadCertifications();
                                    }
                                }
                            }
                        });
                    };
                });
            }
        </script>
        <script>
            document.getElementById('workHistoryFormContainer').style.display = 'none'; // hide the form
            function showForm() {
                document.getElementById('addbutton').style.display = 'none'; // Hide the Add button
                document.getElementById('workHistoryFormContainer').style.display = 'block'; // Show the form
            }

            function Delete() {
                document.getElementById('addbutton').style.display = 'block'; // Hide the Add button
                document.getElementById('workHistoryFormContainer').style.display = 'none'; // Show the form
            }
        </script>




        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

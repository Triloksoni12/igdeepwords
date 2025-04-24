<?php
// $empCode this variable is declared in header.php 

// Include header
include 'header.php';
include 'db.php';
$profile_details = "SELECT * FROM employee where employee_code = '$_SESSION[employee_code]'";
$respd = mysqli_query($con, $profile_details);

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
$roles = "SELECT role_id, role_name FROM roles";
$roleres = mysqli_query($con, $roles);
$roleNames = []; // Array to store role_id => role_name mapping
while ($role = mysqli_fetch_assoc($roleres)) {
    $roleNames[$role['role_id']] = $role['role_name'];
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




if (isset($_POST['qualificationFieldsUpdate'])) {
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
  ON myprofile.id = employee.id
 where employee.employee_code ='$_SESSION[employee_code]' ";
$rl = mysqli_query($con, $q);
if (!$rl) {
    die("Query failed: " . mysqli_error($con));
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css"> <!-- Include your custom CSS if needed -->
</head>

<body></body>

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


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Qualification JavaScript -->
    <script>
        const addQualificationBtn = document.getElementById('addQualificationBtn');
        const qualificationFormContainer = document.getElementById('qualificationFormContainer');
        const noQualificationRecordText = document.getElementById('noQualificationRecordText');

        addQualificationBtn.addEventListener('click', function() {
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
                success: function(response) {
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

        $(document).ready(function() {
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
                success: function(response) {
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
                success: function(response) {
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
            removeButtons.forEach(function(btn) {
                btn.onclick = function() {
                    this.closest('.mt-3').remove();
                    if (!qualificationFormContainer.hasChildNodes()) {
                        noQualificationRecordText.style.display = 'block';
                    }
                };
            });
        }

        function addQualificationSaveListener() {
            const saveButtons = document.querySelectorAll('.save-qualification');
            saveButtons.forEach(function(btn) {
                btn.onclick = function() {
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
                        success: function(response) {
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

        addCertificationBtn.addEventListener('click', function() {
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
                success: function(response) {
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

        $(document).ready(function() {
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
                success: function(response) {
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
                success: function(response) {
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
            removeButtons.forEach(function(btn) {
                btn.onclick = function() {
                    this.closest('.mt-3').remove();
                    if (!certificationFormContainer.hasChildNodes()) {
                        noCertificationRecordText.style.display = 'block';
                    }
                };
            });
        }





        function addCertificationSaveListener() {
            const saveButtons = document.querySelectorAll('.save-certification');
            saveButtons.forEach(function(btn) {
                btn.onclick = function() {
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
                        success: function(response) {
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




    <?php
    // Include footer
    include 'footer.php';
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
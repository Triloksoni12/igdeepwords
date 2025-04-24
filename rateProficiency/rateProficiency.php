<?php
// Include header and database connection
include '../header.php';
include '../db.php';

include '../headers/header3.php';





// Fetch active employees
$employees = mysqli_query($con, "SELECT employee_code, first_name, last_name FROM employee WHERE is_active = 1");

if (!$employees) {
    die('Error fetching employees: ' . mysqli_error($con));
}

// Fetch skills for each employee
$employeeSkills = [];
while ($employee = mysqli_fetch_assoc($employees)) {
    $skillsQuery = mysqli_query($con, "
        SELECT sm.skill_name, sm.manager_rating 
        FROM skillmaster sm 
        WHERE sm.employee_code = '{$employee['employee_code']}'
    ");

    if (!$skillsQuery) {
        die('Error fetching skills: ' . mysqli_error($con));
    }

    $skills = mysqli_fetch_all($skillsQuery, MYSQLI_ASSOC);

    $employeeSkills[] = [
        'employee' => $employee,
        'skills' => $skills,
    ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Proficiency</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="../style.css"> <!-- Custom CSS -->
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

        .table tr th {
            background-color: #007bff;
            color: white;
        }

        .no-skills {
            color: #dc3545;
            font-style: italic;
        }

        .skill-list {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }

        .skill-list-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 8px;
            margin-bottom: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .skill-name {
            flex: 1;
            font-weight: 600;
        }

        .proficiency-select {
            width: 150px;
            margin-left: 10px;
        }

        .btn-save {
            margin-left: 10px;
        }

        .action-btn {
            display: flex;
            justify-content: center;
        }

        .action-btn button {
            margin-left: 5px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .skill-name {
            padding-right: 10px;
        }

        .select-container {
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }

        .select-container select {
            margin-left: 10px;
        }
    </style>
</head>

<body>
   

<div class="container">
       
       <!-- Page Title -->
       <div class="d-flex justify-content-between align-items-center mb-4">
           <h1>Rate Proficiency</h1>
       </div>

        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb">
           <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="../dashboard.php"><i class="fas fa-home"></i> Home</a></li>
               
               <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-building"></i>  Rate Proficiency</li>
           </ol>
       </nav>

       <!-- <div class="card-header">
                Employees
            </div> -->


            <div class="card-body">
                <table class="table table-hover mt-2">
                    <thead class="table-info">
                        <tr>
                            <th>Sno.</th>
                            <th>Employee</th>
                            <th>Skills</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sno = 1;
                        foreach ($employeeSkills as $data) {
                            $employee = $data['employee'];
                            $skills = $data['skills'];

                            echo "<tr>
                                <td>{$sno}</td>
                                <td>{$employee['first_name']} {$employee['last_name']}</td>";

                            if (count($skills) === 0) {
                                // Employee has no skills
                                echo "<td class='no-skills'>No skills specified</td>
                                      <td>-</td>";
                            } else {
                                echo "<td>
                                    <div class='skill-list'>";
                                foreach ($skills as $skill) {
                                    echo "<div class='skill-list-item'>
                                        <span class='skill-name'>{$skill['skill_name']}</span>
                                        <div class='select-container'>
                                            <label for='{$skill['skill_name']}'>Rating:</label>
                                            <select class='form-select proficiency-select' 
                                                data-emp='{$employee['employee_code']}' 
                                                data-skill='{$skill['skill_name']}'>
                                                <option value='No Experience' " . ($skill['manager_rating'] == 'No Experience' ? 'selected' : '') . ">No Experience</option>
                                                <option value='Background' " . ($skill['manager_rating'] == 'Background' ? 'selected' : '') . ">Background</option>
                                                <option value='Beginner' " . ($skill['manager_rating'] == 'Beginner' ? 'selected' : '') . ">Beginner</option>
                                                <option value='Advanced' " . ($skill['manager_rating'] == 'Advanced' ? 'selected' : '') . ">Advanced</option>
                                                <option value='Expert' " . ($skill['manager_rating'] == 'Expert' ? 'selected' : '') . ">Expert</option>
                                            </select>
                                        </div>
                                    </div>";
                                }
                                echo "</div>
                                </td>";

                                // Actions column
                                echo "<td class='action-btn'>
                                        <button class='btn btn-primary btn-sm btn-save' 
                                            data-emp='{$employee['employee_code']}'>
                                            Save
                                        </button>
                                      </td>";
                            }

                            echo "</tr>";
                            $sno++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Save manager rating
        document.querySelectorAll('.btn-save').forEach(button => {
            button.addEventListener('click', function () {
                const empCode = this.getAttribute('data-emp');
                const skills = document.querySelectorAll(`.proficiency-select[data-emp="${empCode}"]`);

                let skillsToUpdate = [];
                skills.forEach(skill => {
                    const skillName = skill.getAttribute('data-skill');
                    const proficiencyLevel = skill.value;
                    skillsToUpdate.push({ skill_name: skillName, manager_rating: proficiencyLevel });
                });

                fetch('update_skill_rating.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ employee_code: empCode, skills: skillsToUpdate }),
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Manager ratings updated successfully!');
                        } else {
                            alert('Error updating manager rating: ' + (data.error || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        alert('Failed to send request to the server.');
                    });
            });
        });
    </script>

    <?php include '../footer.php'; ?>
</body>

</html>

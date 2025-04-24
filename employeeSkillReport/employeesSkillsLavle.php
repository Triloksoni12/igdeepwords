<?php
// Include database connection
include '../db.php';
include '../header.php';

// Fetch options for dropdowns
$categories = $con->query("SELECT category_id, category_name FROM skill_category ORDER BY category_name ASC");
$skills = $con->query("SELECT DISTINCT skill_name FROM skills ORDER BY skill_name ASC");
$departments = $con->query("SELECT department_code, department_name FROM department ORDER BY department_name ASC");

// Fetch rating system data
$ratings = $con->query("SELECT * FROM rating_system ORDER BY scale ASC");

$data = [];
$tableRows = '';
$chartData = [];
$chartColors = [];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Analysis</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css"> <!-- Custom CSS -->
    <style>
        /* General Body Styling */
        body {
            background-color: #f4f7fc;
            font-family: 'Arial', sans-serif;
        }

        /* Container and Card Styling */
        .container {
            margin-top: 50px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            font-size: 1.5rem;
        }

        .card-body {
            background-color: #ffffff;
            padding: 30px;
        }

        /* Table Styling */
        .table th {
            background-color: #007bff;
            color: white;
            text-align: left;
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table tbody tr:hover {
            background-color: #f9f9f9;
        }

        /* Button Styling */
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .chart-container {
            margin-top: 40px;
            width: 80%;
            margin: auto;
        }

        .form-group label {
            font-weight: bold;
            color: #007bff;
        }

        select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        select:focus {
            outline: none;
            border-color: #007bff;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb-item a {
            color: #007bff;
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group select,
        .form-group button {
            width: 100%;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-group {
                margin-bottom: 15px;
            }

            .card-body {
                padding: 15px;
            }

            .breadcrumb {
                font-size: 14px;
            }

            .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">
       
        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Skill Analysis</h1>
        </div>

         <!-- Breadcrumb Navigation -->
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="#"><i class="fas fa-upload"></i> Employees Skill Level</a></li>
                <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-building"></i> Employees Skill Level</li>
            </ol>
        </nav>

        
        <!-- Card with Form and Chart/Table View -->
        <div class="card">
            <div class="card-header">Skill Level</div>
            <div class="card-body">
                <!-- Form for Selecting Criteria -->
                <form method="POST" class="row g-3">
                    <!-- Skill Category Dropdown -->
                    <div class="col-md-4 form-group">
                        <label for="skill_category">Skill Category:</label>
                        <select name="skill_category" id="skill_category" required>
                            <option value="">--Select Skill Category--</option>
                            <?php while ($row = $categories->fetch_assoc()) { ?>
                                <option value="<?= $row['category_id'] ?>"><?= $row['category_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Skill Name Dropdown -->
                    <div class="col-md-4 form-group">
                        <label for="skill_name">Skill Name:</label>
                        <select name="skill_name" id="skill_name" required>
                            <option value="">--Select Skill Name--</option>
                            <?php while ($row = $skills->fetch_assoc()) { ?>
                                <option value="<?= $row['skill_name'] ?>"><?= $row['skill_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Department Dropdown -->
                    <div class="col-md-4 form-group">
                        <label for="department">Department:</label>
                        <select name="department" id="department" required>
                            <option value="">--Select Department--</option>
                            <?php while ($row = $departments->fetch_assoc()) { ?>
                                <option value="<?= $row['department_code'] ?>"><?= $row['department_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- View Option Dropdown -->
                    <div class="col-md-4 form-group">
                        <label for="view_option">View:</label>
                        <select name="view_option" id="view_option" required>
                            <option value="">--Select View--</option>
                            <option value="table">Table View</option>
                            <option value="graph">Graph View</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12">
                        <button type="submit" name="generate" class="btn-primary">Generate</button>
                    </div>
                </form>

                <?php
                $viewOption = null;

                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
                    $skillCategory = $_POST['skill_category'] ?? null;
                    $skillName = $_POST['skill_name'] ?? null;
                    $department = $_POST['department'] ?? null;
                    $viewOption = $_POST['view_option'] ?? null;

                    if (empty($viewOption)) {
                        echo "<p>Please select a valid view option.</p>";
                    } else {
                        $query = "
                SELECT 
                    e.first_name, 
                    e.last_name, 
                    sm.manager_rating, 
                    rs.definition, 
                    rs.color,
                    rs.scale -- Assuming the 'scale' field exists in rating_system table
                FROM 
                    skillmaster sm
                JOIN 
                    employee e ON sm.employee_code = e.employee_code
                JOIN 
                    rating_system rs ON sm.manager_rating = rs.definition
                WHERE 
                    sm.skill_name = ? 
                    AND e.department_code = ? 
                    AND sm.skill_category_id = ?
            ";

                        $stmt = $con->prepare($query);
                        $stmt->bind_param("sss", $skillName, $department, $skillCategory);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        $data = [];
                        $tableRows = '';
                        $chartData = [];
                        $chartLabels = []; // To store employee names
                        $chartColors = [];

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $ratingName = $row['definition'];
                                $ratingColor = $row['color'];
                                $managerRating = (int) $row['manager_rating']; // Ensure it's an integer
                                $scale = (int) $row['scale']; // Assuming scale is numeric

                                $data[] = [
                                    'name' => $row['first_name'] . ' ' . $row['last_name'],
                                    'rating' => $ratingName,
                                    'color' => $ratingColor
                                ];

                                // Prepare table rows
                                $tableRows .= "
                        <tr>
                            <td>{$row['first_name']} {$row['last_name']}</td>
                            <td>{$ratingName}</td>
                            <td>{$ratingColor}</td>
                        </tr>
                    ";

                                // Prepare chart data
                                $chartData[] = $scale; // Use scale value for chart data (instead of manager_rating)
                                $chartLabels[] = $row['first_name'] . ' ' . $row['last_name']; // Employee names
                                $chartColors[] = $ratingColor;
                            }
                        }

                        // Generate Graph View
                        if ($viewOption === 'graph') {
                            echo "<div class='chart-container'>
                        <canvas id='ratingChart'></canvas>
                    </div>";
                        }

                        // Generate Table View
                        if ($viewOption === 'table') {
                            echo "<table class='table'>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Manager Rating</th>
                                <th>Rating Definition</th>
                            </tr>
                        </thead>
                        <tbody>
                            $tableRows
                        </tbody>
                    </table>";
                        }
                    }
                }
                ?>
                <!-- Chart.js CDN -->
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                <script>
                    // Ensure Chart.js is initialized after the DOM is fully loaded
                    window.onload = function() {
                        const ctx = document.getElementById('ratingChart').getContext('2d');

                        const ratingChart = new Chart(ctx, {
                            type: 'bar', // Change type to 'bar' for bar chart
                            data: {
                                labels: <?php echo json_encode($chartLabels); ?>, // Employee names on X-axis
                                datasets: [{
                                    label: 'Manager Rating',
                                    data: <?php echo json_encode($chartData); ?>, // Manager ratings (using scale)
                                    backgroundColor: <?php echo json_encode($chartColors); ?>, // Matching colors for each rating
                                    borderColor: <?php echo json_encode($chartColors); ?>, // Border color same as bar color
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        min: 0, // Minimum value for y-axis
                                        max: 4, // Maximum value for y-axis (adjust as per scale range)
                                        ticks: {
                                            stepSize: 1, // Step size for the scale (0 to 4)
                                        }
                                    }
                                },
                                plugins: {
                                    // Add data labels to show ratings on top of bars
                                    datalabels: {
                                        anchor: 'end',
                                        align: 'top',
                                        formatter: function(value, context) {
                                            return context.chart.data.labels[context.dataIndex] + ': ' + value;
                                        }
                                    }
                                }
                            }
                        });
                    }
                </script>


            </div>
        </div>
    </div>
    

   
    <?php
    // Include database connection
    include '../footer.php';

    ?>
</body>


</html>
<?php
// Include database connection

include '../header.php';
include '../db.php';

// Fetch all skill categories for the dropdown
$categoryQuery = "SELECT category_id, category_name FROM skill_category";
$categoryResult = $con->query($categoryQuery);
$categories = [];
while ($row = $categoryResult->fetch_assoc()) {
    $categories[] = $row;
}

// Initialize variables for form selection and report data
$skillCategory = isset($_POST['skill_category']) ? $_POST['skill_category'] : '';
$skillName = isset($_POST['skill_name']) ? $_POST['skill_name'] : '';
$viewType = isset($_POST['view_type']) ? $_POST['view_type'] : 'table';  // Default to table view
$departmentData = [];
$labels = [];
$values = [];

// Fetch report data if skill category and skill name are selected
if ($skillCategory && $skillName) {
    $query = "
        SELECT d.department_code, d.department_name, COUNT(DISTINCT e.employee_code) as employee_count
        FROM department d
        INNER JOIN employee e ON d.department_code = e.department_code
        INNER JOIN skillmaster s ON s.employee_code = e.employee_code 
            AND s.skill_category_id = ? 
            AND s.skill_name = ?
        GROUP BY d.department_code";

    $stmt = $con->prepare($query);
    $stmt->bind_param('is', $skillCategory, $skillName);
    $stmt->execute();
    $result = $stmt->get_result();

    // Prepare data for table and chart
    while ($row = $result->fetch_assoc()) {
        $departmentData[] = $row;
        $labels[] = $row['department_name'];
        $values[] = (int)$row['employee_count'];
    }
}

// AJAX request handling for loading skills based on selected category
if (isset($_POST['load_skills']) && isset($_POST['category_id'])) {
    $categoryId = $_POST['category_id'];

    // Query to get skill names for the selected category
    $query = "SELECT DISTINCT skill_name FROM skillmaster WHERE skill_category_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Return options for skill_name dropdown
    $options = '<option value="">Select Skill</option>';
    while ($row = $result->fetch_assoc()) {
        $options .= '<option value="' . htmlspecialchars($row['skill_name']) . '">' . htmlspecialchars($row['skill_name']) . '</option>';
    }
    echo $options;
    exit; // End the script after returning the options to prevent further code execution
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Employee Skill Count by Department</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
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

        .card-body {
            background-color: #ffffff;
            padding: 2rem;
        }

        .table th {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            text-align: left;
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
        }

        .chart-container {
            margin-top: 30px;
        }

        .active-toggle {
            cursor: pointer;
        }

        .form-row .form-group {
            margin-right: 20px;
        }
    </style>


</head>

<body>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Employee Skill Count by Department</h1>
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="#"><i class="fas fa-upload"></i> Import</a></li>
                <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-building"></i> Department Master</li>
            </ol>
        </nav>
        <div class="card-body">
            <div class="card mt-4">
                <div class="card-header">Skill Count</div>
                <div class="card-body">
                    <!-- Form for selecting skill category, skill name, and view type -->
                    <form method="post" action="" class="mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="skill_category" class="form-label">Skill Category:</label>
                                <select id="skill_category" name="skill_category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['category_id'] ?>" <?= $category['category_id'] == $skillCategory ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['category_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="skill_name" class="form-label">Skill Name:</label>
                                <select id="skill_name" name="skill_name" class="form-select" required>
                                    <option value="">Select Skill</option>
                                    <?php if ($skillCategory && $skillName): ?>
                                        <option value="<?= htmlspecialchars($skillName) ?>" selected><?= htmlspecialchars($skillName) ?></option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="view_type" class="form-label">View Type:</label>
                                <select id="view_type" name="view_type" class="form-select">
                                    <option value="table" <?= $viewType == 'table' ? 'selected' : '' ?>>Table View</option>
                                    <option value="graph" <?= $viewType == 'graph' ? 'selected' : '' ?>>Graph View</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </form>

                    <!-- Display Report -->
                    <?php if ($departmentData): ?>
                        <div class="card mt-4">
                            <div class="card-header">Employee Skill Count Report</div>
                            <div class="card-body">

                                <?php if ($viewType == 'table'): ?>
                                    <!-- Table View -->
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Department</th>
                                                <th>Employee Count</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($departmentData as $data): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($data['department_name']) ?></td>
                                                    <td><?= htmlspecialchars($data['employee_count']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php elseif ($viewType == 'graph'): ?>
                                    <!-- Graph View -->
                                    <div class="chart-container">
                                        <canvas id="skillChart" width="400" height="200"></canvas>
                                    </div>

                                    <script>
                                        const ctx = document.getElementById('skillChart').getContext('2d');
                                        const skillChart = new Chart(ctx, {
                                            type: 'bar',
                                            data: {
                                                labels: <?= json_encode($labels) ?>,
                                                datasets: [{
                                                    label: 'Employee Count',
                                                    data: <?= json_encode($values) ?>,
                                                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                                    borderColor: 'rgba(75, 192, 192, 1)',
                                                    borderWidth: 1
                                                }]
                                            },
                                            options: {
                                                scales: {
                                                    y: {
                                                        beginAtZero: true
                                                    }
                                                }
                                            }
                                        });
                                    </script>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p>Select a skill category and skill name to generate the report.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle AJAX request for loading skills based on selected category
        $('#skill_category').change(function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    type: 'POST',
                    url: '',
                    data: {
                        load_skills: 1,
                        category_id: categoryId
                    },
                    success: function(response) {
                        $('#skill_name').html(response); // Update the skill name dropdown
                    }
                });
            }
        });
    </script>


    <?php
    include '../footer.php';
    ?>
</body>

</html>
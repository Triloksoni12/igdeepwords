<?php
include('../db.php');  // Including the db.php for database connection

// Fetch rating system from the database
$ratingQuery = "SELECT * FROM rating_system";
$ratingResult = mysqli_query($con, $ratingQuery);
$ratingSystem = [];
while ($row = mysqli_fetch_assoc($ratingResult)) {
    $ratingSystem[] = $row;
}

// Fetch categories, skills, and departments
$categoriesQuery = "SELECT * FROM skill_category";
$categoriesResult = mysqli_query($con, $categoriesQuery);

$departmentsQuery = "SELECT * FROM department";
$departmentsResult = mysqli_query($con, $departmentsQuery);

$skillsQuery = "SELECT * FROM skills";
$skillsResult = mysqli_query($con, $skillsQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category_id'];
    $skill_id = $_POST['skill_id'];
    $department_code = $_POST['department_code'];

    // Fetch the selected report data
    $query = "
        SELECT
            s.skill_name,
            s.skill_category_id,
            sm.skill_definition,
            s.department_code,
            sr.rating,
            sr.manager_rating,
            s.created_at
        FROM
            skills s
        LEFT JOIN
            skillmaster sm ON sm.skill_name = s.skill_name AND sm.department_code = s.department_code
        LEFT JOIN
            skill_ratings sr ON sr.skill_id = s.skill_id
        WHERE
            s.skill_category_id = '$category_id' 
            AND s.skill_id = '$skill_id'
            AND s.department_code = '$department_code'
        ORDER BY
            s.skill_name;
    ";

    $result = mysqli_query($con, $query);

    // Prepare the data for the graph
    $skillNames = [];
    $ratings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $skillNames[] = $row['skill_name'];
        $ratings[] = $row['manager_rating'];
    }
}
?>

<!-- HTML Form for filters -->
<form method="POST" action="skill_report.php">
    <label for="category_id">Skill Category</label>
    <select name="category_id" id="category_id" required>
        <?php
        while ($row = mysqli_fetch_assoc($categoriesResult)) {
            echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
        }
        ?>
    </select>

    <label for="skill_id">Skill</label>
    <select name="skill_id" id="skill_id" required>
        <?php
        while ($row = mysqli_fetch_assoc($skillsResult)) {
            echo "<option value='{$row['skill_id']}'>{$row['skill_name']}</option>";
        }
        ?>
    </select>

    <label for="department_code">Department</label>
    <select name="department_code" id="department_code" required>
        <?php
        while ($row = mysqli_fetch_assoc($departmentsResult)) {
            echo "<option value='{$row['department_code']}'>{$row['department_name']}</option>";
        }
        ?>
    </select>

    <button type="submit">Generate Report</button>
</form>

<!-- Table Display -->
<?php if ($_SERVER['REQUEST_METHOD'] == 'POST') { ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Skill Name</th>
                <th>Definition</th>
                <th>Manager Rating</th>
                <th>Rating</th>
                <th>Date Created</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                // Get the color based on manager rating from rating system
                $ratingColor = getRatingColor($row['manager_rating'], $ratingSystem);
                echo "<tr>
                        <td>{$row['skill_name']}</td>
                        <td>{$row['skill_definition']}</td>
                        <td style='background-color: {$ratingColor};'>{$row['manager_rating']}</td>
                        <td>{$row['rating']}</td>
                        <td>{$row['created_at']}</td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Chart Display -->
    <canvas id="skillChart" width="400" height="200"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const skillNames = <?php echo json_encode($skillNames); ?>;
        const ratings = <?php echo json_encode($ratings); ?>;

        const ctx = document.getElementById('skillChart').getContext('2d');
        const skillChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: skillNames,
                datasets: [{
                    label: 'Manager Rating',
                    data: ratings,
                    backgroundColor: ratings.map(rating => getRatingColor(rating)), // Color based on rating
                    borderColor: ratings.map(rating => getRatingColor(rating)),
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

        function getRatingColor(rating) {
            if (rating >= 4) {
                return '#28a745';  // Excellent (Green)
            } else if (rating >= 3) {
                return '#ffc107';  // Good (Yellow)
            } else {
                return '#dc3545';  // Poor (Red)
            }
        }
    </script>
<?php } ?>

<?php
// Function to get the color based on rating from the rating system
function getRatingColor($rating, $ratingSystem) {
    foreach ($ratingSystem as $system) {
        if ($rating >= $system['min_rating'] && $rating <= $system['max_rating']) {
            return $system['color_code'];
        }
    }
    return '#dc3545';  // Default color (Red) if no match
}
?>

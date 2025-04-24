<?php
include '../header.php';
include '../db.php';

// Database connection check
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize variables
$employeeSelected = $_POST['employee'] ?? '';
$skillSelected = $_POST['skill'] ?? '';
$skills = [];
$chartData = [];
$quarters = [];
$proficiencyLevels = [];
$employee_code = '';

// Fetch employees
$employees = [];
$employeesQuery = "SELECT id, first_name, employee_code FROM employee";
$empResult = mysqli_query($con, $employeesQuery);
while ($row = mysqli_fetch_assoc($empResult)) {
    $employees[] = $row;
}

// Get employee code if employee is selected
if (!empty($employeeSelected)) {
    $stmt = $con->prepare("SELECT employee_code FROM employee WHERE id = ?");
    $stmt->bind_param("i", $employeeSelected);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $employee_code = $row['employee_code'];
    }
    $stmt->close();
}

// Fetch skills for selected employee
if (!empty($employee_code)) {
    $skillQuery = "SELECT DISTINCT skill_name FROM rate_proficiency WHERE employee_code = ?";
    $stmt = $con->prepare($skillQuery);
    $stmt->bind_param("s", $employee_code);
    $stmt->execute();
    $skillResult = $stmt->get_result();
    
    while ($row = $skillResult->fetch_assoc()) {
        $skills[] = $row;
    }
    $stmt->close();
}

// Fetch proficiency data
// Fetch proficiency data
if (!empty($employee_code) && !empty($skillSelected)) {
    $dataQuery = "SELECT rp.proficiency_level, DATE_FORMAT(rp.created_at, '%Y-Q%q') as quarter 
                  FROM rate_proficiency rp
                  INNER JOIN (
                      SELECT MAX(created_at) as max_date
                      FROM rate_proficiency
                      WHERE employee_code = ? AND skill_name = ?
                      GROUP BY YEAR(created_at), QUARTER(created_at)
                  ) sub ON rp.created_at = sub.max_date
                  WHERE rp.employee_code = ? AND rp.skill_name = ?
                  ORDER BY rp.created_at";
   $stmt = $con->prepare($dataQuery);
   $stmt->bind_param("ssss", $employee_code, $skillSelected, $employee_code, $skillSelected);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $quarters[] = $row['quarter'];
        $proficiencyLevels[] = match ($row['proficiency_level']) {
            'Beginner' => 3,
            'Intermediate' => 6,
            'Expert' => 9,
            default => 0,
        };
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Proficiency</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --bg-primary: #0f172a;
            --border-primary: rgba(148, 163, 184, 0.2);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: #e2e8f0;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-primary);
            border-radius: 12px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .chart-container {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.1) 0%, rgba(15, 23, 42, 0.5) 100%);
        }

        .gradient-bg {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.2) 0%, rgba(15, 23, 42, 0.7) 100%);
        }

        .select-box {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .select-box:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2);
        }

        .animate-glow {
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { box-shadow: 0 0 5px rgba(56, 189, 248, 0.2); }
            to { box-shadow: 0 0 20px rgba(56, 189, 248, 0.4); }
        }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8">
    <div class="max-w-7xl mx-auto space-y-8">
        <!-- Breadcrumb Navigation -->
        <div class="glass-card p-4 gradient-bg">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="dashboard.php" class="text-blue-300 hover:text-blue-100 transition">Home</a>
                <span class="text-slate-500">/</span>
                <span class="text-blue-300">Skill Analysis</span>
                <span class="text-slate-500">/</span>
                <span class="text-blue-400 font-medium">Proficiency Dashboard</span>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Instruction Panel -->
            <div class="glass-card p-6 lg:col-span-1 gradient-bg">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 4.677V3a1 1 0 112 0v1.323l2.445.978-.798 2.594a1 1 0 01-1.895.013L10.82 5.12 10 4.677V3a1 1 0 011-1zm-3 7a1 1 0 011 1v3.586l1.707-1.707a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414L7 13.586V10a1 1 0 011-1z"/>
                    </svg>
                    Dashboard Guide
                </h2>
                <ul class="space-y-3 text-slate-300">
                    <li class="flex items-start gap-2">
                        <span class="text-blue-400">1.</span>
                        Select an employee from the dropdown
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-400">2.</span>
                        Choose a skill to analyze
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-400">3.</span>
                        View interactive proficiency timeline
                    </li>
                </ul>
            </div>

            <!-- Selection Panel -->
            <div class="glass-card p-6 lg:col-span-3 gradient-bg">
                <form method="POST" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Employee</label>
                            <select name="employee" onchange="this.form.submit()" 
                                    class="select-box w-full p-3 rounded-lg focus:ring-2 focus:ring-blue-400">
                                <option value="">Select Employee</option>
                                <?php foreach ($employees as $employee) : ?>
                                <option value="<?= htmlspecialchars($employee['id']) ?>" 
                                    <?= $employeeSelected == $employee['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($employee['first_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Skill</label>
                            <select name="skill" class="select-box w-full p-3 rounded-lg" 
                                <?= empty($employeeSelected) ? 'disabled' : '' ?>>
                                <option value="">Select Skill</option>
                                <?php foreach ($skills as $skill) : ?>
                                    <option value="<?= htmlspecialchars($skill['skill_name']) ?>" 
                                        <?= $skillSelected == $skill['skill_name'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($skill['skill_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" 
                            class="w-full py-3 px-6 bg-blue-600 hover:bg-blue-700 rounded-lg font-medium transition-all">
                        Generate Insight
                    </button>
                </form>
                <?php if (!empty($proficiencyLevels)) : ?>
                <div class="glass-card p-6 chart-container animate-glow mt-10">
                    <div class="relative h-96">
                        <canvas id="proficiencyChart"></canvas>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chart Type Selection -->
        <?php if (!empty($proficiencyLevels)) : ?>
        <div class="glass-card p-4">
            <div class="flex overflow-x-auto space-x-1">
                <button data-chart-type="bar" class="chart-tab px-4 py-2 rounded-lg font-medium bg-blue-600 text-white">
                    Bar Chart
                </button>
                <button data-chart-type="line" class="chart-tab px-4 py-2 rounded-lg font-medium">
                    Line Chart
                </button>
                <button data-chart-type="pie" class="chart-tab px-4 py-2 rounded-lg font-medium">
                    Pie Chart
                </button>
                <button data-chart-type="doughnut" class="chart-tab px-4 py-2 rounded-lg font-medium">
                    Doughnut
                </button>
                <button data-chart-type="radar" class="chart-tab px-4 py-2 rounded-lg font-medium">
                    Radar Chart
                </button>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
    <?php if (!empty($proficiencyLevels)) : ?>
        let currentChart = null;
        let currentChartType = 'bar';
        const chartData = {
            labels: <?= json_encode($quarters) ?>,
            datasets: [{
                label: 'Proficiency Level',
                data: <?= json_encode($proficiencyLevels) ?>,
                borderColor: '#38bdf8',
                backgroundColor: [
                    '#60a5fa', '#818cf8', '#a78bfa',
                    '#f472b6', '#facc15', '#34d399'
                ],
                borderWidth: 2,
                pointRadius: 5,
                pointBackgroundColor: '#38bdf8',
                tension: 0.4,
                fill: true
            }]
        };

        function createChart(type) {
            const ctx = document.getElementById('proficiencyChart').getContext('2d');
            if (currentChart) currentChart.destroy();
            currentChart = new Chart(ctx, {
                type: type,
                data: chartData,
                options: getChartOptions(type)
            });
        }

        function getChartOptions(type) {
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e2e8f0',
                            font: { weight: '500' }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#e2e8f0',
                        bodyColor: '#e2e8f0',
                        borderColor: 'rgba(56, 189, 248, 0.5)',
                        borderWidth: 1,
                        callbacks: {
                            label: function (context) {
                                const value = context.raw;
                                let status = '';
                                if (value <= 3) status = '🌱 Beginner';
                                else if (value <= 6) status = '⚡ Intermediate';
                                else status = '🚀 Expert';
                                return `${status}: ${value}/10`;
                            }
                        }
                    }
                }
            };

            if (['line', 'bar'].includes(type)) {
                commonOptions.scales = {
                    x: {
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: { color: '#e2e8f0' }
                    },
                    y: {
                        min: 0,
                        max: 10,
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: {
                            color: '#e2e8f0',
                            callback: function (value) {
                                const levels = {
                                    0: 'New', 3: 'Beginner',
                                    6: 'Intermediate', 9: 'Expert', 10: 'Master'
                                };
                                return levels[value] || '';
                            }
                        }
                    }
                };
            }

            if (type === 'radar') {
                commonOptions.scales = {
                    r: {
                        angleLines: { color: 'rgba(148, 163, 184, 0.1)' },
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        pointLabels: { color: '#e2e8f0' },
                        ticks: {
                            backdropColor: 'rgba(15, 23, 42, 0.7)',
                            color: '#e2e8f0',
                            stepSize: 2
                        }
                    }
                };
            }

            if (['pie', 'doughnut'].includes(type)) {
                commonOptions.plugins.tooltip.callbacks.label = function (context) {
                    const label = context.label || '';
                    const value = context.raw;
                    let status = '';
                    if (value <= 3) status = 'Beginner';
                    else if (value <= 6) status = 'Intermediate';
                    else status = 'Expert';
                    return `${label}: ${status} (${value}/10)`;
                };
            }

            return commonOptions;
        }

        document.querySelectorAll('.chart-tab').forEach(button => {
            button.addEventListener('click', () => {
                const type = button.dataset.chartType;
                currentChartType = type;

                document.querySelectorAll('.chart-tab').forEach(btn => {
                    btn.classList.remove('bg-blue-600', 'text-white');
                });
                button.classList.add('bg-blue-600', 'text-white');

                createChart(type);
            });
        });

        // Initialize default chart
        window.onload = () => createChart(currentChartType);
    <?php endif; ?>
    </script>

</body>
</html>
<?php
mysqli_close($con);
?>
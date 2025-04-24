<?php
include '../db.php'; // Ensure this sets $connection
include '../header.php';
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Certificate Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .chart-container { transition: all 0.3s ease; }
        .skill-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
        }
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23d1d5db' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
        }
        .glow { box-shadow: 0 0 15px rgba(59, 130, 246, 0.5); }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-blue-400 mb-2">Employee Certificate Report</h1>
            <p class="text-gray-400">Generate detailed reports on employee certifications and skills</p>
        </header>

        <div class="bg-gray-800 rounded-lg shadow-xl p-6 mb-8 fade-in">
            <h2 class="text-xl font-semibold text-blue-300 mb-4">Report Filters</h2>
            
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-300 mb-1">Department</label>
                    <select name="department" id="department" class="w-full bg-gray-700 border border-gray-600 rounded-md py-2 px-3 text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Departments</option>
                        <?php
                        $dept_query = "SELECT department_code, department_name FROM department";
                        $dept_result = mysqli_query($connection, $dept_query);
                        while ($dept_row = mysqli_fetch_assoc($dept_result)) {
                            $selected = ($_POST['department'] == $dept_row['department_code']) ? 'selected' : '';
                            echo "<option value='{$dept_row['department_code']}' $selected>{$dept_row['department_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div>
                    <label for="certification" class="block text-sm font-medium text-gray-300 mb-1">Certification</label>
                    <select name="certification" id="certification" class="w-full bg-gray-700 border border-gray-600 rounded-md py-2 px-3 text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Certifications</option>
                        <?php
                        $cert_query = "SELECT DISTINCT certification_name FROM certifications";
                        $cert_result = mysqli_query($connection, $cert_query);
                        while ($cert_row = mysqli_fetch_assoc($cert_result)) {
                            $selected = ($_POST['certification'] == $cert_row['certification_name']) ? 'selected' : '';
                            echo "<option value='{$cert_row['certification_name']}' $selected>{$cert_row['certification_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                    <select name="status" id="status" class="w-full bg-gray-700 border border-gray-600 rounded-md py-2 px-3 text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        <option value="Active" <?= ($_POST['status'] == 'Active') ? 'selected' : '' ?>>Active</option>
                        <option value="Expired" <?= ($_POST['status'] == 'Expired') ? 'selected' : '' ?>>Expired</option>
                        <option value="Expiring Soon" <?= ($_POST['status'] == 'Expiring Soon') ? 'selected' : '' ?>>Expiring Soon</option>
                    </select>
                </div>
                
                <div class="md:col-span-3 flex justify-end space-x-4">
                    <button type="submit" name="generate" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 flex items-center">
                        <i class="fas fa-chart-bar mr-2"></i> Generate Report
                    </button>
                    <button type="button" id="resetBtn" class="bg-gray-600 hover:bg-gray-500 text-white font-medium py-2 px-6 rounded-md transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 flex items-center">
                        <i class="fas fa-redo mr-2"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <?php if (isset($_POST['generate'])): ?>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-blue-300">Report Results</h2>
            <div class="flex space-x-2">
                <button id="tableViewBtn" class="bg-blue-600 text-white px-4 py-2 rounded-l-md transition duration-300">
                    <i class="fas fa-table mr-1"></i> Table
                </button>
                <button id="chartViewBtn" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-r-md transition duration-300">
                    <i class="fas fa-chart-pie mr-1"></i> Chart
                </button>
            </div>
        </div>

        <div id="table-view" class="fade-in">
            <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden mb-8">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Employee</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Department</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Certification</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Valid Until</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Proficiency</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            <?php
                            $query = "SELECT 
                                e.first_name, e.last_name, 
                                d.department_name,
                                c.certification_name, 
                                c.validity,
                                CASE 
                                    WHEN c.lifetime_validity = 1 THEN 'Lifetime'
                                    WHEN c.validity < CURDATE() THEN 'Expired'
                                    WHEN DATEDIFF(c.validity, CURDATE()) <= 30 THEN 'Expiring Soon'
                                    ELSE 'Active'
                                END as status,
                                r.proficiency_level
                            FROM certifications c
                            JOIN employee e ON c.employee_code = e.employee_code
                            JOIN department d ON e.department_code = d.department_code
                            LEFT JOIN rate_proficiency r ON c.employee_code = r.employee_code AND c.certification_name = r.skill_name
                            WHERE 1=1";

                            if (!empty($_POST['department'])) {
                                $query .= " AND e.department_code = '" . mysqli_real_escape_string($connection, $_POST['department']) . "'";
                            }

                            if (!empty($_POST['certification'])) {
                                $query .= " AND c.certification_name = '" . mysqli_real_escape_string($connection, $_POST['certification']) . "'";
                            }

                            if (!empty($_POST['status'])) {
                                switch ($_POST['status']) {
                                    case 'Active':
                                        $query .= " AND (c.lifetime_validity = 1 OR c.validity >= CURDATE())";
                                        break;
                                    case 'Expired':
                                        $query .= " AND c.lifetime_validity = 0 AND c.validity < CURDATE()";
                                        break;
                                    case 'Expiring Soon':
                                        $query .= " AND c.lifetime_validity = 0 AND c.validity BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
                                        break;
                                }
                            }

                            $query .= " ORDER BY e.last_name, e.first_name, c.certification_name";
                            $result = mysqli_query($connection, $query);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $status_class = match($row['status']) {
                                        'Expired' => 'bg-red-900 text-red-100',
                                        'Expiring Soon' => 'bg-yellow-800 text-yellow-100',
                                        default => 'bg-green-900 text-green-100'
                                    };
                                    
                                    $proficiency = $row['proficiency_level'] ?? 'N/A';
                                    echo "<tr class='hover:bg-gray-750 transition duration-150'>";
                                    echo "<td class='px-6 py-4 whitespace-nowrap text-gray-200'>{$row['first_name']} {$row['last_name']}</td>";
                                    echo "<td class='px-6 py-4 whitespace-nowrap text-gray-300'>{$row['department_name']}</td>";
                                    echo "<td class='px-6 py-4 whitespace-nowrap text-gray-200 font-medium'>{$row['certification_name']}</td>";
                                    echo "<td class='px-6 py-4 whitespace-nowrap text-gray-400'>" . ($row['lifetime_validity'] ? 'Lifetime' : $row['validity']) . "</td>";
                                    echo "<td class='px-6 py-4 whitespace-nowrap'><span class='px-2 py-1 rounded-full text-xs font-medium {$status_class}'>{$row['status']}</span></td>";
                                    echo "<td class='px-6 py-4 whitespace-nowrap'><span class='skill-badge bg-blue-600'>{$proficiency}</span></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='px-6 py-4 text-center text-gray-400'>No records found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="chart-view" class="hidden fade-in">
            <div class="bg-gray-800 rounded-lg shadow-xl p-6 mb-8">
                <div class="chart-container" style="position: relative; height:400px; width:100%">
                    <canvas id="certChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <div class="flex flex-wrap justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-lg font-medium text-blue-300">Report Summary</h3>
                    <p class="text-gray-400">Generated on <?= date('Y-m-d H:i:s') ?></p>
                </div>
                <div class="flex space-x-4">
                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition duration-300 flex items-center">
                        <i class="fas fa-download mr-2"></i> Export CSV
                    </button>
                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition duration-300 flex items-center">
                        <i class="fas fa-print mr-2"></i> Print
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <?php
                // Summary queries
                $active_query = "SELECT COUNT(*) as count FROM certifications 
                WHERE lifetime_validity = 1 OR validity >= CURDATE()";
                
                $expiring_query = "SELECT COUNT(*) as count FROM certifications 
                WHERE lifetime_validity = 0 
                AND validity BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
                
                $expired_query = "SELECT COUNT(*) as count FROM certifications 
                WHERE lifetime_validity = 0 AND validity < CURDATE()";

                // Apply filters
                foreach ([&$active_query, &$expiring_query, &$expired_query] as &$q) {
                    if (!empty($_POST['department'])) {
                        $q .= " AND employee_code IN (SELECT employee_code FROM employee WHERE department_code = '" . mysqli_real_escape_string($connection, $_POST['department']) . "')";
                    }
                    if (!empty($_POST['certification'])) {
                        $q .= " AND certification_name = '" . mysqli_real_escape_string($connection, $_POST['certification']) . "'";
                    }
                }

                $active_result = mysqli_query($connection, $active_query);
                $active = mysqli_fetch_assoc($active_result)['count'];

                $expiring_result = mysqli_query($connection, $expiring_query);
                $expiring = mysqli_fetch_assoc($expiring_result)['count'];

                $expired_result = mysqli_query($connection, $expired_query);
                $expired = mysqli_fetch_assoc($expired_result)['count'];
                ?>
                
                <div class="bg-gray-750 p-4 rounded-lg border-l-4 border-blue-500">
                    <h4 class="text-gray-300 font-medium mb-2">Active Certifications</h4>
                    <p class="text-3xl font-bold text-blue-400"><?= $active ?></p>
                </div>
                
                <div class="bg-gray-750 p-4 rounded-lg border-l-4 border-yellow-500">
                    <h4 class="text-gray-300 font-medium mb-2">Expiring Soon</h4>
                    <p class="text-3xl font-bold text-yellow-400"><?= $expiring ?></p>
                </div>
                
                <div class="bg-gray-750 p-4 rounded-lg border-l-4 border-red-500">
                    <h4 class="text-gray-300 font-medium mb-2">Expired</h4>
                    <p class="text-3xl font-bold text-red-400"><?= $expired ?></p>
                </div>
            </div>
        </div>

        <script>
            // View Toggle
            document.getElementById('tableViewBtn').addEventListener('click', () => {
                document.getElementById('table-view').classList.remove('hidden');
                document.getElementById('chart-view').classList.add('hidden');
                tableViewBtn.classList.add('bg-blue-600');
                chartViewBtn.classList.remove('bg-blue-600');
            });

            document.getElementById('chartViewBtn').addEventListener('click', () => {
                document.getElementById('table-view').classList.add('hidden');
                document.getElementById('chart-view').classList.remove('hidden');
                chartViewBtn.classList.add('bg-blue-600');
                tableViewBtn.classList.remove('bg-blue-600');
                renderChart();
            });

            // Reset Form
            document.getElementById('resetBtn').addEventListener('click', () => {
                document.querySelector('form').reset();
            });

            // Chart Initialization
            function renderChart() {
                const ctx = document.getElementById('certChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Expiring Soon', 'Expired'],
                        datasets: [{
                            data: [<?= $active ?>, <?= $expiring ?>, <?= $expired ?>],
                            backgroundColor: [
                                'rgba(74, 222, 128, 0.7)',
                                'rgba(250, 204, 21, 0.7)',
                                'rgba(248, 113, 113, 0.7)'
                            ],
                            borderColor: [
                                'rgba(74, 222, 128, 1)',
                                'rgba(250, 204, 21, 1)',
                                'rgba(248, 113, 113, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right' },
                            tooltip: {
                                backgroundColor: 'rgba(17, 24, 39, 0.9)',
                                callbacks: {
                                    label: (context) => {
                                        const total = context.dataset.data.reduce((a, b) => a + b);
                                        const value = context.raw;
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${context.label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        cutout: '60%'
                    }
                });
            }
        </script>
        <?php endif; ?>
    </div>
</body>
</html>
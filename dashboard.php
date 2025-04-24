<?php
session_start();
include 'header.php';

// Database connection
$host = "localhost";
$user = "root";
$password = "root";
$dbname = "iconnectdb";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data for stats cards
$total_employees_query = "SELECT COUNT(*) as total FROM employee";
$total_employees_result = $conn->query($total_employees_query);
$total_employees = $total_employees_result->fetch_assoc()['total'];

$active_today_query = "SELECT COUNT(*) as active FROM employee WHERE is_active = 1";
$active_today_result = $conn->query($active_today_query);
$active_today = $active_today_result->fetch_assoc()['active'];

$on_leave_query = "SELECT COUNT(*) as on_leave FROM employee WHERE is_active = 0";
$on_leave_result = $conn->query($on_leave_query);
$on_leave = $on_leave_result->fetch_assoc()['on_leave'];

$open_positions_query = "SELECT COUNT(*) as open FROM opportunities ";
$open_positions_result = $conn->query($open_positions_query);
$open_positions = $open_positions_result->fetch_assoc()['open'];

// Fetch gender ratio data
// $gender_query = "SELECT gender FROM employee";
// $gender_result = $conn->query($gender_query);
// $gender_data = ['Male' => 0, 'Female' => 0, 'Other' => 0];
// while ($row = $gender_result->fetch_assoc()) {
//     if (strtolower($row['gender']) == 'male') $gender_data['Male'] = $row['count'];
//     elseif (strtolower($row['gender']) == 'female') $gender_data['Female'] = $row['count'];
    
// }
// $total_gender = array_sum($gender_data);
// $gender_percentages = [
//     'Male' => $total_gender ? round(($gender_data['Male'] / $total_gender) * 100) : 0,
//     'Female' => $total_gender ? round(($gender_data['Female'] / $total_gender) * 100) : 0,
//     'Other' => $total_gender ? round(($gender_data['Other'] / $total_gender) * 100) : 0
// ];

// Fetch attendance trend data (mock monthly data for 7 months)
// $attendance_query = "SELECT MONTH(attendance_date) as month, AVG(attendance_status) * 100 as rate 
//                     FROM workhistory 
//                     WHERE YEAR(attendance_date) = 2025 
//                     GROUP BY MONTH(attendance_date) 
//                     ORDER BY MONTH(attendance_date) LIMIT 7";
// $attendance_result = $conn->query($attendance_query);
// $attendance_data = array_fill(1, 7, 90); // Default values
// while ($row = $attendance_result->fetch_assoc()) {
//     $attendance_data[$row['month']] = round($row['rate']);
// }

// Fetch department distribution data
$department_query = "SELECT d.department_name, COUNT(e.employee_code) as count 
                    FROM department d 
                    LEFT JOIN employee e ON d.department_code = e.department_code 
                    GROUP BY d.department_name";
$department_result = $conn->query($department_query);
$department_labels = [];
$department_counts = [];
while ($row = $department_result->fetch_assoc()) {
    $department_labels[] = $row['department_name'];
    $department_counts[] = $row['count'];
}

// Fetch salary range data
// $salary_query = "SELECT 
//     CASE 
//         WHEN salary < 30000 THEN '< $30k'
//         WHEN salary BETWEEN 30000 AND 50000 THEN '$30k - $50k'
//         WHEN salary BETWEEN 50001 AND 80000 THEN '$50k - $80k'
//         WHEN salary BETWEEN 80001 AND 100000 THEN '$80k - $100k'
//         ELSE '> $100k'
//     END as range, 
//     COUNT(*) as count 
//     FROM employee 
//     GROUP BY range 
//     ORDER BY FIELD(range, '< $30k', '$30k - $50k', '$50k - $80k', '$80k - $100k', '> $100k')";
// $salary_result = $conn->query($salary_query);
// $salary_labels = ['< $30k', '$30k - $50k', '$50k - $80k', '$80k - $100k', '> $100k'];
// $salary_counts = array_fill(0, 5, 0);
// while ($row = $salary_result->fetch_assoc()) {
//     $index = array_search($row['range'], $salary_labels);
//     if ($index !== false) $salary_counts[$index] = $row['count'];
// }

// Fetch recent activities (mock data with timestamps)
// $activities_query = "SELECT activity_description, activity_timestamp 
//                     FROM activities 
//                     ORDER BY activity_timestamp DESC LIMIT 5";
// $activities_result = $conn->query($activities_query);
// $activities = [];
// if ($activities_result->num_rows == 0) {
//     // Fallback mock data if table is empty
//     $activities = [
//         ['description' => '5 new employees joined', 'timestamp' => 'Today, 10:45 AM', 'icon' => 'fa-user-plus', 'color' => 'blue'],
//         ['description' => 'Employee of the month announced', 'timestamp' => 'Today, 09:30 AM', 'icon' => 'fa-award', 'color' => 'green'],
//         ['description' => '3 leave requests approved', 'timestamp' => 'Yesterday, 04:15 PM', 'icon' => 'fa-calendar-times', 'color' => 'yellow'],
//         ['description' => 'New company policy announced', 'timestamp' => 'Yesterday, 02:00 PM', 'icon' => 'fa-bullhorn', 'color' => 'purple'],
//         ['description' => '2 positions became urgent', 'timestamp' => 'Yesterday, 11:20 AM', 'icon' => 'fa-exclamation-triangle', 'color' => 'red']
//     ];
// } else {
//     while ($row = $activities_result->fetch_assoc()) {
//         $activities[] = [
//             'description' => $row['activity_description'],
//             'timestamp' => date('M d, Y, h:i A', strtotime($row['activity_timestamp'])),
//             'icon' => 'fa-info-circle', // Default icon
//             'color' => 'blue' // Default color
//         ];
//     }
// }

// Fetch top performers
// $top_performers_query = "SELECT e.first_name, e.last_name, e.email, d.department_name, r.rating_score 
//                         FROM employee e 
//                         JOIN department d ON e.department_code = d.department_code 
//                         JOIN rating_system r ON e.employee_code = r.employee_code 
//                         ORDER BY r.rating_score DESC LIMIT 5";
// $top_performers_result = $conn->query($top_performers_query);
// $top_performers = [];
// while ($row = $top_performers_result->fetch_assoc()) {
//     $score = $row['rating_score'];
//     $status = $score >= 95 ? 'Excellent' : ($score >= 90 ? 'Great' : 'Good');
//     $status_color = $score >= 95 ? 'green' : ($score >= 90 ? 'blue' : 'yellow');
//     $top_performers[] = [
//         'name' => $row['first_name'] . ' ' . $row['last_name'],
//         'email' => $row['email'],
//         'department' => $row['department_name'],
//         'score' => $score,
//         'status' => $status,
//         'status_color' => $status_color
//     ];
// }

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRM & EMS Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/examples/js/controls/OrbitControls.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .threejs-container {
            width: 100%;
            height: 300px;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }
        .threejs-container canvas {
            display: block;
        }
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        .nav-item-collapsed {
            justify-content: center;
        }
        .nav-item-expanded {
            justify-content: flex-start;
            padding-left: 1rem;
        }
        .content {
            transition: margin-left 0.3s ease;
        }
        .glow {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
            }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed top-0 left-0 w-64 h-full bg-white shadow-lg transition-all duration-300 z-40">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">HRM & EMS</h2>
                <nav>
                    <ul class="space-y-2">
                        <li>
                            <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 hover:bg-gray-100 p-2 rounded-lg nav-item-expanded">
                                <i class="fas fa-tachometer-alt mr-3"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 hover:bg-gray-100 p-2 rounded-lg nav-item-expanded">
                                <i class="fas fa-users mr-3"></i>
                                <span>Employees</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 hover:bg-gray-100 p-2 rounded-lg nav-item-expanded">
                                <i class="fas fa-briefcase mr-3"></i>
                                <span>Opportunities</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 hover:bg-gray-100 p-2 rounded-lg nav-item-expanded">
                                <i class="fas fa-chart-pie mr-3"></i>
                                <span>Analytics</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 hover:bg-gray-100 p-2 rounded-lg nav-item-expanded">
                                <i class="fas fa-cog mr-3"></i>
                                <span>Settings</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div id="content" class="content ml-64 flex-1 p-8">
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">HRM & EMS Dashboard</h1>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <button class="relative p-2 text-gray-600 hover:text-gray-800">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Employees</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_employees; ?></h3>
                            <p class="text-green-500 text-sm mt-1"><i class="fas fa-arrow-up mr-1"></i> 12.5% from last month</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-users text-blue-500 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Active Today</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $active_today; ?></h3>
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-arrow-down mr-1"></i> 3.2% from yesterday</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-user-check text-green-500 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">On Leave</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $on_leave; ?></h3>
                            <p class="text-yellow-500 text-sm mt-1"><i class="fas fa-arrow-up mr-1"></i> 8.7% from last week</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-umbrella-beach text-yellow-500 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Open Positions</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $open_positions; ?></h3>
                            <p class="text-blue-500 text-sm mt-1"><i class="fas fa-circle mr-1"></i> 8 urgent</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-briefcase text-purple-500 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3D Visualization and Main Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Employee Distribution</h2>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 bg-blue-100 text-blue-600 rounded-lg text-sm">Department</button>
                            <button class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-sm">Location</button>
                            <button class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-sm">Role</button>
                        </div>
                    </div>
                    <div class="threejs-container" id="threejs-container"></div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Gender Ratio</h2>
                    <div class="chart-container">
                        <canvas id="genderChart"></canvas>
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div class="text-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mx-auto"></div>
                            <p class="text-sm text-gray-600 mt-1">Male</p>
                            <p class="font-semibold"><?php echo $gender_percentages['Male']; ?>%</p>
                        </div>
                        <div class="text-center">
                            <div class="w-3 h-3 bg-pink-500 rounded-full mx-auto"></div>
                            <p class="text-sm text-gray-600 mt-1">Female</p>
                            <p class="font-semibold"><?php echo $gender_percentages['Female']; ?>%</p>
                        </div>
                        <div class="text-center">
                            <div class="w-3 h-3 bg-purple-500 rounded-full mx-auto"></div>
                            <p class="text-sm text-gray-600 mt-1">Other</p>
                            <p class="font-semibold"><?php echo $gender_percentages['Other']; ?>%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Charts and Data -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Attendance Trend</h2>
                    <div class="chart-container">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Department Distribution</h2>
                    <div class="chart-container">
                        <canvas id="departmentChart"></canvas>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Salary Range</h2>
                    <div class="chart-container">
                        <canvas id="salaryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Activities and Top Performers -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Recent Activities</h2>
                    <div class="space-y-4">
                        <?php foreach ($activities as $activity): ?>
                        <div class="flex items-start">
                            <div class="bg-<?php echo $activity['color']; ?>-100 p-2 rounded-full mr-3">
                                <i class="fas <?php echo $activity['icon']; ?> text-<?php echo $activity['color']; ?>-500"></i>
                            </div>
                            <div>
                                <p class="font-medium"><?php echo htmlspecialchars($activity['description']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($activity['timestamp']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6 card-hover transition-all duration-300">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Top Performers</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($top_performers as $performer): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-full" src="https://randomuser.me/api/portraits/men/<?php echo rand(1, 99); ?>.jpg" alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($performer['name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($performer['email']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo htmlspecialchars($performer['department']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?php echo $performer['status_color']; ?>-100 text-<?php echo $performer['status_color']; ?>-800"><?php echo $performer['score']; ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="text-<?php echo $performer['status_color']; ?>-600 font-medium"><?php echo $performer['status']; ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar Toggle (optional functionality)
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        let isCollapsed = false;

        // Three.js Visualization
        const initThreeJS = () => {
            const threeContainer = document.getElementById('threejs-container');
            
            while (threeContainer.firstChild) {
                threeContainer.removeChild(threeContainer.firstChild);
            }
            
            const scene = new THREE.Scene();
            scene.background = new THREE.Color(0xf8fafc);
            
            const camera = new THREE.PerspectiveCamera(
                75, 
                threeContainer.clientWidth / threeContainer.clientHeight, 
                0.1, 
                1000
            );
            camera.position.z = 5;
            
            const renderer = new THREE.WebGLRenderer({ antialias: true });
            renderer.setSize(threeContainer.clientWidth, threeContainer.clientHeight);
            renderer.setPixelRatio(window.devicePixelRatio);
            threeContainer.appendChild(renderer.domElement);
            
            const controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.dampingFactor = 0.05;
            controls.minDistance = 3;
            controls.maxDistance = 10;
            
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
            scene.add(ambientLight);
            
            const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
            directionalLight.position.set(1, 1, 1);
            scene.add(directionalLight);
            
            // Create department buildings dynamically
           // Create department buildings dynamically
const departments = <?php 
    // Ensure arrays are defined and not empty
    if (empty($department_labels) || empty($department_counts) || !is_array($department_labels) || !is_array($department_counts)) {
        echo json_encode([]);
    } else {
        $max_count = max($department_counts) ?: 1; // Avoid division by zero
        $dept_data = array_map(function($label, $count) use ($max_count) {
            // Define base positions and colors
            $base_positions = [
                ['x' => -2, 'z' => 0],
                ['x' => 0, 'z' => -2],
                ['x' => 2, 'z' => 0],
                ['x' => 0, 'z' => 2],
                ['x' => 0, 'z' => 0]
            ];
            $base_colors = [0x3b82f6, 0x10b981, 0xf59e0b, 0x8b5cf6, 0xec4899];
            
            // Dynamically expand positions and colors if needed
            static $index = 0;
            $num_positions = count($base_positions);
            $num_colors = count($base_colors);
            
            // If we have more departments, create new positions by scaling
            $pos_index = $index % $num_positions;
            if ($index >= $num_positions) {
                $scale = 1 + floor($index / $num_positions) * 2;
                $pos = [
                    'x' => $base_positions[$pos_index]['x'] * $scale,
                    'z' => $base_positions[$pos_index]['z'] * $scale
                ];
            } else {
                $pos = $base_positions[$pos_index];
            }
            
            $color = $base_colors[$index % $num_colors];
            $index++;
            
            return [
                'name' => $label,
                'color' => $color,
                'size' => 0.5 + ($count / $max_count) * 1.2,
                'position' => ['x' => $pos['x'], 'y' => 0, 'z' => $pos['z']]
            ];
        }, $department_labels, $department_counts);
        
        // Ensure proper JSON encoding with error handling
        echo json_encode($dept_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
    }
?>;

// Debug: Log departments to console to verify data
console.log('Departments data:', departments);

// If departments is empty, add a default department to avoid breaking the visualization
if (!Array.isArray(departments) || departments.length === 0) {
    departments = [{
        name: 'No Data',
        color: 0xcccccc,
        size: 1.0,
        position: { x: 0, y: 0, z: 0 }
    }];
}
            
            const buildings = [];
            
            departments.forEach(dept => {
                const geometry = new THREE.BoxGeometry(dept.size, dept.size, dept.size);
                const material = new THREE.MeshPhongMaterial({ 
                    color: dept.color,
                    transparent: true,
                    opacity: 0.9,
                    shininess: 100
                });
                const building = new THREE.Mesh(geometry, material);
                building.position.set(dept.position.x, dept.position.y, dept.position.z);
                scene.add(building);
                buildings.push(building);
            });
            
            const particleCount = 200;
            const particles = new THREE.BufferGeometry();
            const particlePositions = new Float32Array(particleCount * 3);
            const particleColors = new Float32Array(particleCount * 3);
            
            for (let i = 0; i < particleCount; i++) {
                const buildingIndex = Math.floor(Math.random() * buildings.length);
                const building = buildings[buildingIndex];
                
                particlePositions[i * 3] = building.position.x + (Math.random() - 0.5) * 3;
                particlePositions[i * 3 + 1] = Math.random() * 3;
                particlePositions[i * 3 + 2] = building.position.z + (Math.random() - 0.5) * 3;
                
                particleColors[i * 3] = departments[buildingIndex].color >> 16 & 255 / 255;
                particleColors[i * 3 + 1] = departments[buildingIndex].color >> 8 & 255 / 255;
                particleColors[i * 3 + 2] = departments[buildingIndex].color & 255 / 255;
            }
            
            particles.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
            particles.setAttribute('color', new THREE.BufferAttribute(particleColors, 3));
            
            const particleMaterial = new THREE.PointsMaterial({
                size: 0.1,
                vertexColors: true,
                transparent: true,
                opacity: 0.8
            });
            
            const particleSystem = new THREE.Points(particles, particleMaterial);
            scene.add(particleSystem);
            
            const animate = () => {
                requestAnimationFrame(animate);
                
                buildings.forEach(building => {
                    building.rotation.y += 0.005;
                });
                
                const positions = particles.attributes.position.array;
                for (let i = 0; i < particleCount; i++) {
                    positions[i * 3 + 1] += (Math.random() - 0.5) * 0.02;
                    if (positions[i * 3 + 1] > 3) positions[i * 3 + 1] = 0;
                    if (positions[i * 3 + 1] < 0) positions[i * 3 + 1] = 3;
                }
                particles.attributes.position.needsUpdate = true;
                
                controls.update();
                renderer.render(scene, camera);
            };
            
            animate();
            
            const handleResize = () => {
                camera.aspect = threeContainer.clientWidth / threeContainer.clientHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(threeContainer.clientWidth, threeContainer.clientHeight);
            };
            
            window.addEventListener('resize', handleResize);
            
            return () => {
                window.removeEventListener('resize', handleResize);
                threeContainer.removeChild(renderer.domElement);
            };
        };

        // Chart.js Initialization
        document.addEventListener('DOMContentLoaded', () => {
            initThreeJS();
            
            // Gender Ratio Chart (Doughnut)
            const genderCtx = document.getElementById('genderChart').getContext('2d');
            new Chart(genderCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Male', 'Female', 'Other'],
                    datasets: [{
                        data: [<?php echo $gender_percentages['Male']; ?>, <?php echo $gender_percentages['Female']; ?>, <?php echo $gender_percentages['Other']; ?>],
                        backgroundColor: ['#3b82f6', '#ec4899', '#8b5cf6'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
            
            // Attendance Trend Chart (Line)
            const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
            new Chart(attendanceCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Attendance Rate',
                        data: [<?php echo implode(',', array_slice($attendance_data, 1, 7)); ?>],
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderColor: '#3b82f6',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#3b82f6',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 12,
                            displayColors: false,
                            callbacks: { label: context => ' ' + context.parsed.y + '%' }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 90,
                            max: 100,
                            grid: { drawBorder: false, color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { stepSize: 2, callback: value => value + '%' }
                        },
                        x: { grid: { display: false, drawBorder: false } }
                    }
                }
            });
            
            // Department Distribution Chart (Bar)
            const departmentCtx = document.getElementById('departmentChart').getContext('2d');
            new Chart(departmentCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($department_labels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($department_counts); ?>,
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#6366f1', '#14b8a6'],
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 12,
                            displayColors: false,
                            callbacks: { label: context => ' ' + context.parsed.y + ' employees' }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { drawBorder: false, color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { stepSize: 50 }
                        },
                        x: { grid: { display: false, drawBorder: false } }
                    }
                }
            });
            
            // Salary Range Chart (Horizontal Bar)
            const salaryCtx = document.getElementById('salaryChart').getContext('2d');
            new Chart(salaryCtx, {
                type: 'bar',
                data: {
                    labels: ['< $30k', '$30k - $50k', '$50k - $80k', '$80k - $100k', '> $100k'],
                    datasets: [{
                        data: <?php echo json_encode($salary_counts); ?>,
                        backgroundColor: ['#93c5fd', '#60a5fa', '#3b82f6', '#2563eb', '#1d4ed8'],
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 12,
                            displayColors: false,
                            callbacks: { label: context => ' ' + context.parsed.x + ' employees' }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { drawBorder: false, color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: { stepSize: 100 }
                        },
                        y: { grid: { display: false, drawBorder: false } }
                    }
                }
            });
        });
    </script>
</body>
</html>
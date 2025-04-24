<?php
ob_start();
include'../header.php';
include('../db.php');

// Initialize search variables
$searchTitle = $_POST['title'] ?? $_GET['title'] ?? '';
$searchLocation = $_POST['location'] ?? $_GET['location'] ?? '';
$searchDepartment = $_POST['department'] ?? $_GET['department'] ?? '';

// Handle reset
if (isset($_GET['reset'])) {
    $searchTitle = '';
    $searchLocation = '';
    $searchDepartment = '';
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Fetch locations and departments for dropdowns
$locations = $con->query("SELECT location_code, location_name FROM location");
// Fetch unique departments, trimming and standardizing case to avoid duplicates
$departments = $con->query("SELECT DISTINCT department_code, TRIM(LOWER(department_name)) AS department_name FROM department");
// Store seen department names to avoid duplicates in rendering
$seenDepartments = [];

// Fetch roles for role names
$roles = [];
$rolesResult = $con->query("SELECT role_id, role_name FROM roles");
while ($role = $rolesResult->fetch_assoc()) {
    $roles[$role['role_id']] = $role['role_name'];
}

// Initialize pagination variables
$perPage = isset($_GET['limit']) ? (int)$_GET['limit'] : 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Initialize sorting variables
$sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'employee_code';
$sortOrder = isset($_GET['order']) ? $_GET['order'] : 'ASC';
$validColumns = ['employee_code', 'first_name', 'role_id', 'manager_id', 'is_active'];
if (!in_array($sortColumn, $validColumns)) {
    $sortColumn = 'employee_code';
}
$sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';

// Construct SQL query
$sql = "SELECT e.employee_code, e.first_name, e.last_name, e.email, e.role_id, e.title, e.manager_id, e.is_active, e.location_code, e.department_code,
        (SELECT CONCAT(first_name, ' ', last_name) FROM employee WHERE employee_code = e.reporting_manager_code) AS manager_name 
        FROM employee e";
$whereClause = "";
$params = [];
if ($searchTitle) {
    $whereClause .= " WHERE (e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ? OR e.email LIKE ? OR e.title LIKE ?)";
    $params = array_fill(0, 5, "%$searchTitle%");
}
if ($searchLocation) {
    $whereClause .= ($whereClause ? " AND" : " WHERE") . " e.location_code = ?";
    $params[] = $searchLocation;
}
if ($searchDepartment) {
    $whereClause .= ($whereClause ? " AND" : " WHERE") . " e.department_code = ?";
    $params[] = $searchDepartment;
}

// Get total records
$countSql = "SELECT COUNT(*) as total FROM employee e" . $whereClause;
$countStmt = $con->prepare($countSql);
if ($params) {
    $countStmt->bind_param(str_repeat('s', count($params)), ...$params);
}
$countStmt->execute();
$totalRecords = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Fetch employees
$sql .= $whereClause . " ORDER BY $sortColumn $sortOrder LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;
$stmt = $con->prepare($sql);
if ($params) {
    $types = str_repeat('s', count($params) - 2) . 'ii';
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$employees = [];
while ($row = $result->fetch_assoc()) {
    $employees[] = [
        'employee_code' => htmlspecialchars($row['employee_code']),
        'first_name' => htmlspecialchars($row['first_name']),
        'last_name' => htmlspecialchars($row['last_name']),
        'email' => htmlspecialchars($row['email']),
        'role_name' => htmlspecialchars($roles[$row['role_id']] ?? 'N/A'),
        'title' => htmlspecialchars($row['title']),
        'manager' => htmlspecialchars($row['manager_name'] ?? 'N/A'),
        'is_active' => $row['is_active'],
        'location_code' => htmlspecialchars($row['location_code']),
        'department_code' => htmlspecialchars($row['department_code']),
    ];
}

// Handle AJAX status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
    header('Content-Type: application/json');
    if (!isset($_POST['id']) || !isset($_POST['is_active'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        exit;
    }
    $id = $_POST['id'];
    $is_active = (int)$_POST['is_active'];
    $update_sql = "UPDATE employee SET is_active = ? WHERE employee_code = ?";
    $update_stmt = $con->prepare($update_sql);
    if (!$update_stmt) {
        error_log("Prepare failed: " . $con->error);
        echo json_encode(['success' => false, 'message' => 'Database prepare error']);
        exit;
    }
    $update_stmt->bind_param("is", $is_active, $id);
    $success = $update_stmt->execute();
    $response = ['success' => $success];
    if (!$success) {
        $response['message'] = $update_stmt->error ?: 'Unknown database error';
        error_log("Update failed: " . $response['message']);
    }
    echo json_encode($response);
    exit;
}

// Display messages
$successMessage = $_SESSION['success'] ?? '';
$errorMessage = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employees</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.11.4/dist/gsap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hover-glow:hover {
            box-shadow: 0 0 15px rgba(96, 165, 250, 0.7);
            transition: box-shadow 0.3s ease;
        }

        .table-row {
            transition: all 0.3s ease;
        }

        .table-row:hover {
            background: rgba(51, 65, 85, 0.5);
            transform: translateX(5px);
        }

        .pagination-btn {
            transition: all 0.3s ease;
            align-items: right;
        }

        .pagination-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.3);
        }

        .pagination-btn.active {
            background: rgba(96, 165, 250, 0.2);
            border: 1px solid rgba(96, 165, 250, 0.5);
        }

        .breadcrumb-item {
            position: relative;
            transition: all 0.3s ease;
        }

        .breadcrumb-item:hover {
            color: #93c5fd;
        }

        .breadcrumb-item:not(:last-child):after {
            content: ">";
            margin: 0 8px;
            color: #64748b;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(96, 165, 250, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(96, 165, 250, 0); }
            100% { box-shadow: 0 0 0 0 rgba(96, 165, 250, 0); }
        }

        .floating-card {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 1; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal {
            transition: all 0.3s ease;
            opacity: 1;
            visibility: hidden;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            transform: scale(0.9);
            transition: all 0.3s ease;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(100px);
            opacity: 1;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .toast.error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .alert-success {
            background-color: rgba(22, 163, 74, 0.8);
            border-color: rgba(22, 163, 74, 0.9);
        }

        .alert-danger {
            background-color: rgba(220, 38, 38, 0.8);
            border-color: rgba(220, 38, 38, 0.9);
        }

        .toggle-checkbox:checked {
            background-color: #3b82f6;
        }

        .rotate-animation {
            transition: transform 0.3s ease;
        }

        .rotate-animation:hover {
            transform: rotate(180deg);
        }
        .flex-col {
   
    align-items: self-end;
    
}
    </style>
</head>
<body>
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header Section -->
        <div class="glass-card rounded-xl p-6 mb-8 fade-in">
            <div class="flex items-center">
                <div class="flex items-center text-sm">
                    <a href="../dashboard.php" class="breadcrumb-item">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                    <a href="#" class="breadcrumb-item">
                        <i class="fas fa-users mr-1"></i> Employee Management
                    </a>
                    <span class="breadcrumb-item font-semibold text-blue-300">
                        <i class="fas fa-user-cog mr-1"></i> Manage Employees
                    </span>
                </div>
            </div>
            <h1 class="text-3xl font-bold mt-4">Manage Employees</h1>
            <p class="text-slate-300 mt-2">View and manage your employee records</p>
        </div>

        <!-- Messages Container -->
        <div id="messagesContainer">
            <?php if ($successMessage): ?>
                <div class="glass-card rounded-xl p-4 mb-6 fade-in alert-success">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 text-white"></i>
                            <span><?= htmlspecialchars($successMessage) ?></span>
                        </div>
                        <button type="button" class="text-white" onclick="this.parentElement.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="glass-card rounded-xl p-4 mb-6 fade-in alert-danger">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-3 text-white"></i>
                            <span><?= htmlspecialchars($errorMessage) ?></span>
                        </div>
                        <button type="button" class="text-white" onclick="this.parentElement.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Employee Table and Filters -->
        <div class="glass-card rounded-xl p-6 mb-8 overflow-hidden fade-in floating-card">
            <!-- Filters Bar -->
            <form method="GET" action="">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                    <div class="relative w-full md:w-1/3">
                        <input type="text" name="title" id="searchInput" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 pl-10 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Search employees..." value="<?= htmlspecialchars($searchTitle) ?>">
                        <i class="fas fa-search absolute left-3 top-3 text-slate-400"></i>
                    </div>
                    <div class="flex space-x-4 w-full md:w-auto">
                        <select name="location" id="locationFilter" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Locations</option>
                            <?php while ($loc = $locations->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($loc['location_code']) ?>" <?= $searchLocation == $loc['location_code'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($loc['location_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <select name="department" id="departmentFilter" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Departments</option>
                            <?php while ($dept = $departments->fetch_assoc()): ?>
                                <?php 
                                $deptName = htmlspecialchars($dept['department_name']);
                                // Skip if this department name has already been seen
                                if (in_array($deptName, $seenDepartments)) {
                                    continue;
                                }
                                $seenDepartments[] = $deptName;
                                ?>
                                <option value="<?= htmlspecialchars($dept['department_code']) ?>" <?= $searchDepartment == $dept['department_code'] ? 'selected' : '' ?>>
                                    <?= $deptName ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                        <button type="submit" name="reset" value="reset" class="bg-slate-600 hover:bg-slate-500 text-white px-4 py-2 rounded-lg transition-all">
                            <i class="fas fa-sync-alt mr-2"></i>Reset
                        </button>
                    </div>
                </div>
                <input type="hidden" name="page" value="<?= $page ?>">
                <input type="hidden" name="sort" value="<?= $sortColumn ?>">
                <input type="hidden" name="order" value="<?= $sortOrder ?>">
                <input type="hidden" name="limit" value="<?= $perPage ?>">
            </form>

            <!-- Employee Table -->
           
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-700 text-slate-300">
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?page=<?= $page ?>&sort=employee_code&order=<?= ($sortColumn == 'employee_code' && $sortOrder == 'ASC') ? 'DESC' : 'ASC' ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="flex items-center">
                                    Employee Code
                                    <i class="fas <?= ($sortColumn == 'employee_code') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort' ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?page=<?= $page ?>&sort=first_name&order=<?= ($sortColumn == 'first_name' && $sortOrder == 'ASC') ? 'DESC' : 'ASC' ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="flex items-center">
                                    Name
                                    <i class="fas <?= ($sortColumn == 'first_name') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort' ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left">Email</th>
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?page=<?= $page ?>&sort=role_id&order=<?= ($sortColumn == 'role_id' && $sortOrder == 'ASC') ? 'DESC' : 'ASC' ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="flex items-center">
                                    Role
                                    <i class="fas <?= ($sortColumn == 'role_id') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort' ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left">Title</th>
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?page=<?= $page ?>&sort=manager_id&order=<?= ($sortColumn == 'manager_id' && $sortOrder == 'ASC') ? 'DESC' : 'ASC' ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="flex items-center">
                                    Manager
                                    <i class="fas <?= ($sortColumn == 'manager_id') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort' ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <?php foreach ($employees as $employee): ?>
                            <tr class="table-row">
                                <td class="py-4 px-4"><?= $employee['employee_code'] ?></td>
                                <td class="py-4 px-4"><?= $employee['first_name'] . ' ' . $employee['last_name'] ?></td>
                                <td class="py-4 px-4">
                                    <a href="mailto:<?= $employee['email'] ?>" class="text-blue-400 hover:text-blue-300"><?= $employee['email'] ?></a>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2 py-1 rounded-full text-xs <?= $employee['role_name'] == 'Manager' ? 'bg-blue-900 text-blue-300' : 'bg-gray-700 text-gray-300' ?>">
                                        <?= $employee['role_name'] ?>
                                    </span>
                                </td>
                                <td class="py-4 px-4"><?= $employee['title'] ?></td>
                                <td class="py-4 px-4">
                                    <?php if ($employee['manager'] == 'N/A'): ?>
                                        N/A
                                    <?php else: ?>
                                        <button class="text-blue-400 hover:text-blue-300 manager-btn" data-manager="<?= $employee['manager'] ?>">
                                            <?= $employee['manager'] ?>
                                        </button>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-4">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="toggle-checkbox sr-only peer" <?= $employee['is_active'] ? 'checked' : '' ?> data-id="<?= $employee['employee_code'] ?>">
                                        <div class="w-11 h-6 bg-gray-700 rounded-full peer-checked:bg-blue-600 transition-all"></div>
                                        <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5"></div>
                                    </label>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <button class="view-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm transition-all" data-id="<?= $employee['employee_code'] ?>">
                                            <i class="fas fa-eye mr-1"></i>View
                                        </button>
                                        <button class="edit-btn bg-slate-600 hover:bg-slate-500 text-white px-3 py-1 rounded-lg text-sm transition-all" data-id="<?= $employee['employee_code'] ?>">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($employees)): ?>
                            <tr class="no-results">
                                <td colspan="8" class="py-4 px-4 text-center">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
         

            <!-- Pagination -->
            <div class="flex flex-col  mt-6 space-y-4">
                <div class="flex space-x-2">
                    <a href="?page=<?= max($page - 1, 1); ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="pagination-btn bg-slate-800 hover:bg-slate-700 text-white w-10 h-10 rounded-lg flex items-center justify-center <?= ($page <= 1) ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&sort=<?= $sortColumn ?>&order=<?= $sortOrder; ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="pagination-btn bg-slate-800 hover:bg-slate-700 text-white w-10 h-10 rounded-lg flex items-center justify-center <?= ($i === $page) ? 'active' : ''; ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    <a href="?page=<?= min($page + 1, $totalPages); ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>&title=<?= urlencode($searchTitle) ?>&location=<?= urlencode($searchLocation) ?>&department=<?= urlencode($searchDepartment) ?>&limit=<?= $perPage ?>" class="pagination-btn bg-slate-800 hover:bg-slate-700 text-white w-10 h-10 rounded-lg flex items-center justify-center <?= ($page >= $totalPages) ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-sm text-slate-400">
                        Showing <?= ($offset + 1) ?> to <?= min($offset + $perPage, $totalRecords) ?> of <?= $totalRecords ?> entries
                    </div>
                    <select id="pageSize" class="bg-slate-800 border border-slate-700 rounded-lg px-3 py-1 focus:outline-none">
                        <option value="10" <?= $perPage == 10 ? 'selected' : '' ?>>10 per page</option>
                        <option value="25" <?= $perPage == 25 ? 'selected' : '' ?>>25 per page</option>
                        <option value="50" <?= $perPage == 50 ? 'selected' : '' ?>>50 per page</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Employee Detail Modal -->
        <div id="employeeModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="modal-content glass-card rounded-xl p-6 w-full max-w-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold" id="modalTitle">Employee Details</h3>
                    <button id="closeModal" class="text-slate-400 hover:text-white">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="modalContent"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toast Notification
            function showToast(message, type) {
                const toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                document.body.appendChild(toastContainer);
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                const icons = {
                    success: '<i class="fas fa-check-circle"></i>',
                    error: '<i class="fas fa-exclamation-circle"></i>'
                };
                toast.innerHTML = `${icons[type]} ${message}`;
                toastContainer.appendChild(toast);
                setTimeout(() => toast.classList.add('show'), 10);
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // GSAP Animations for Table Rows
            gsap.from(".table-row", {
                opacity: 1,
                y: 20,
                duration: 0.5,
                stagger: 0.1,
                ease: "power2.out",
                delay: 0.3
            });

            // Page Size Selector
            document.getElementById('pageSize').addEventListener('change', function() {
                const params = new URLSearchParams(window.location.search);
                params.set('limit', this.value);
                params.set('page', '1');
                window.location.search = params.toString();
            });

            // Modal Interactions
            const modal = document.getElementById('employeeModal');
            document.getElementById('closeModal').addEventListener('click', () => {
                gsap.to(modal, { opacity: 1, duration: 0.3, onComplete: () => modal.classList.remove('active') });
            });

            // Event Delegation
            document.addEventListener('click', function(e) {
                // Toggle Status
                const toggleCheckbox = e.target.closest('.toggle-checkbox');
                if (toggleCheckbox) {
                    const employeeId = toggleCheckbox.dataset.id;
                    const newStatus = toggleCheckbox.checked ? 1 : 0;
                    fetch('toggle_status.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `id=${encodeURIComponent(employeeId)}&is_active=${newStatus}`
})
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Status updated successfully', 'success');
                        } else {
                            showToast('Error updating status: ' + (data.message || 'Unknown error'), 'error');
                            toggleCheckbox.checked = !newStatus; // Revert UI
                        }
                    })
                    .catch(error => {
                        showToast('Error: ' + error.message, 'error');
                        toggleCheckbox.checked = !newStatus; // Revert UI
                    });
                }

                // View Button
                if (e.target.closest('.view-btn')) {
                    const employeeId = e.target.closest('.view-btn').dataset.id;
                    fetch(`get_employee_details.php?id=${encodeURIComponent(employeeId)}`)
                        .then(response => response.json())
                        .then(employee => {
                            if (!employee) {
                                showToast('Employee not found', 'error');
                                return;
                            }
                            document.getElementById('modalTitle').textContent = `Employee Details: ${employee.first_name} ${employee.last_name}`;
                            document.getElementById('modalContent').innerHTML = `
                                <div class='grid grid-cols-1 md:grid-cols-2 gap-6'>
                                    <div class='bg-slate-800 rounded-lg p-4'>
                                        <h4 class='text-lg font-medium mb-4 border-b border-slate-700 pb-2'>Basic Information</h4>
                                        <div class='space-y-3'>
                                            <p><span class='text-slate-400'>Employee Code:</span> ${employee.employee_code}</p>
                                            <p><span class='text-slate-400'>Name:</span> ${employee.first_name} ${employee.last_name}</p>
                                            <p><span class='text-slate-400'>Email:</span> <a href='mailto:${employee.email}' class='text-blue-400'>${employee.email}</a></p>
                                            <p><span class='text-slate-400'>Role:</span> <span class='${employee.role_name === 'Manager' ? 'text-blue-400' : 'text-slate-300'}'>${employee.role_name}</span></p>
                                            <p><span class='text-slate-400'>Title:</span> ${employee.title}</p>
                                        </div>
                                    </div>
                                    <div class='bg-slate-800 rounded-lg p-4'>
                                        <h4 class='text-lg font-medium mb-4 border-b border-slate-700 pb-2'>Employment Details</h4>
                                        <div class='space-y-3'>
                                            <p><span class='text-slate-400'>Department:</span> ${employee.department_name}</p>
                                            <p><span class='text-slate-400'>Location:</span> ${employee.location_name}</p>
                                            <p><span class='text-slate-400'>Manager:</span> ${employee.manager_name === 'N/A' ? 'N/A' : employee.manager_name}</p>
                                            <p><span class='text-slate-400'>Status:</span> <span class='${employee.is_active ? 'text-green-400' : 'text-red-400'}'>${employee.is_active ? 'Active' : 'Inactive'}</span></p>
                                        </div>
                                    </div>
                                </div>
                            `;
                            modal.classList.add('active');
                            gsap.from(".modal-content", { scale: 0.9, opacity: 1, duration: 0.3, ease: "power2.out" });
                        })
                        .catch(error => showToast('Error fetching details: ' + error.message, 'error'));
                }

                // Edit Button
                if (e.target.closest('.edit-btn')) {
                    const employeeId = e.target.closest('.edit-btn').dataset.id;
                    window.location.href = `editEmployee.php?id=${encodeURIComponent(employeeId)}`;
                }

                // Manager Button
                if (e.target.closest('.manager-btn')) {
                    const managerName = e.target.closest('.manager-btn').dataset.manager;
                    fetch(`get_manager_details.php?name=${encodeURIComponent(managerName)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (!data.manager) {
                                showToast('Manager not found', 'error');
                                return;
                            }
                            const manager = data.manager;
                            document.getElementById('modalTitle').textContent = `Manager Details: ${managerName}`;
                            document.getElementById('modalContent').innerHTML = `
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-slate-800 rounded-lg p-4">
                                        <div class="flex items-center mb-4">
                                            <div class="w-16 h-16 rounded-full bg-blue-900 flex items-center justify-center text-2xl font-bold mr-4">
                                                ${manager.first_name.charAt(0)}${manager.last_name.charAt(0)}
                                            </div>
                                            <div>
                                                <h4 class="text-xl font-medium">${manager.first_name} ${manager.last_name}</h4>
                                                <p class="text-blue-400">${manager.title}</p>
                                            </div>
                                        </div>
                                        <div class="space-y-2">
                                            <p><i class="fas fa-envelope text-slate-400 mr-2"></i> <a href="mailto:${manager.email}" class="text-blue-400">${manager.email}</a></p>
                                            <p><i class="fas fa-map-marker-alt text-slate-400 mr-2"></i> ${manager.location_name}</p>
                                        </div>
                                    </div>
                                    <div class="bg-slate-800 rounded-lg p-4">
                                        <h4 class="text-lg font-medium mb-4 border-b border-slate-700 pb-2">Team Information</h4>
                                        <div class="space-y-3">
                                            <p><span class="text-slate-400">Department:</span> ${manager.department_name}</p>
                                            <p><span class="text-slate-400">Team Size:</span> ${data.direct_reports.length} direct reports</p>
                                            <p><span class="text-slate-400">Status:</span> <span class="text-green-400">Active</span></p>
                                        </div>
                                        <h4 class="text-lg font-medium mt-6 mb-4 border-b border-slate-700 pb-2">Direct Reports</h4>
                                        <ul class="space-y-2">
                                            ${data.direct_reports.length > 0 ? data.direct_reports.map(emp => `
                                                <li class="flex items-center">
                                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-xs font-bold mr-2">
                                                        ${emp.first_name.charAt(0)}${emp.last_name.charAt(0)}
                                                    </div>
                                                    <span>${emp.first_name} ${emp.last_name}</span>
                                                </li>
                                            `).join('') : '<li class="text-slate-400">No direct reports</li>'}
                                        </ul>
                                    </div>
                                </div>
                            `;
                            modal.classList.add('active');
                            gsap.from(".modal-content", { scale: 0.9, opacity: 0, duration: 0.3, ease: "power2.out" });
                        })
                        .catch(error => showToast('Error fetching manager details: ' + error.message, 'error'));
                }
            });
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>
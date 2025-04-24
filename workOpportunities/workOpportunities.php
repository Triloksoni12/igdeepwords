<?php
// Include header
// include '../headers/header3.php';
include '../header.php';
// Database connection
include '../db.php';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle sorting
    $sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'end_date';
    $sortOrder = isset($_GET['order']) && in_array($_GET['order'], ['ASC', 'DESC']) ? $_GET['order'] : 'DESC';
    $allowedSortColumns = ['title', 'location', 'department', 'duration', 'start_date', 'end_date', 'active'];
    if (!in_array($sortColumn, $allowedSortColumns)) {
        $sortColumn = 'end_date';
    }

    // Prepare the SQL query based on search parameters
    $query = "SELECT * FROM opportunities WHERE 1=1";
    $params = [];

    // Check if search parameters are set
    if (isset($_GET['title']) && !empty($_GET['title'])) {
        $query .= " AND title LIKE :title";
        $params[':title'] = '%' . $_GET['title'] . '%';
    }
    if (isset($_GET['location']) && !empty($_GET['location'])) {
        $query .= " AND location = :location";
        $params[':location'] = $_GET['location'];
    }
    if (isset($_GET['department']) && !empty($_GET['department'])) {
        $query .= " AND department = :department";
        $params[':department'] = $_GET['department'];
    }

    // Add sorting to query
    $query .= " ORDER BY $sortColumn $sortOrder";

    // Prepare and execute the opportunities query
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $opportunities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch distinct departments for the dropdown
    $departmentQuery = "SELECT DISTINCT department FROM opportunities";
    $departmentStmt = $pdo->prepare($departmentQuery);
    $departmentStmt->execute();
    $departments = $departmentStmt->fetchAll(PDO::FETCH_COLUMN);

    // Fetch distinct locations for the dropdown
    $locationQuery = "SELECT DISTINCT location FROM opportunities";
    $locationStmt = $pdo->prepare($locationQuery);
    $locationStmt->execute();
    $locations = $locationStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Opportunities</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 1.5rem 2rem;
            transition: margin-left 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }
        
        .container {
            max-width: 1280px;
            margin: 0 auto;
        }
        
        .glass-panel {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(94, 234, 212, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            border-radius: 12px;
        }
        
        .breadcrumb-trail {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .breadcrumb-trail:hover {
            color: #38bdf8;
        }
        
        .breadcrumb-trail:hover::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #38bdf8, #22d3ee);
            animation: underline 0.3s ease forwards;
        }
        
        @keyframes underline {
            from { width: 0; }
            to { width: 100%; }
        }
        
        .title-animation {
            animation: slideFade 1s ease forwards;
        }
        
        @keyframes slideFade {
            from { 
                opacity: 0;
                transform: translateY(-20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .panel-animation {
            animation: slideUp 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(40px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .table-row {
            transition: all 0.3s ease;
        }
        
        .table-row:hover {
            background: rgba(56, 189, 248, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.2);
        }
        
        .apply-btn, .action-btn {
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .apply-btn:hover, .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
        }
        
        .apply-btn::after, .action-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(30deg);
            transition: all 0.3s ease;
        }
        
        .apply-btn:hover::after, .action-btn:hover::after {
            left: 100%;
        }
        
        .tooltip {
            visibility: hidden;
            opacity: 0;
            transition: all 0.3s ease;
            transform: translateY(10px);
        }
        
        .apply-btn:hover .tooltip, .action-btn:hover .tooltip {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
        }
        
        .input-focus-effect:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            border-color: #38bdf8;
        }
        
        .neon-text {
            background: linear-gradient(90deg, #38bdf8, #22d3ee);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .alert-glass {
            background: rgba(16, 185, 129, 0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        
        .badge-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }
        
        .badge-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
        <!-- Session Message -->
        <?php
        if (isset($_SESSION['message'])) {
            echo '<div id="sessionAlert" class="alert-glass p-4 mb-6 rounded-lg flex justify-between items-center panel-animation">
                    <span>' . htmlspecialchars($_SESSION['message']) . '</span>
                    <button id="closeAlert" class="text-green-300 hover:text-green-400">
                        <i class="fas fa-times"></i>
                    </button>
                  </div>';
            unset($_SESSION['message']);
        }
        ?>

        <!-- Header Section -->
        <header class="mb-8">
            <nav class="flex items-center space-x-2 text-sm mb-4">
                <a href="../dashboard.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-home mr-1"></i>Home
                </a>
                <span class="text-slate-500">></span>
                <span class="breadcrumb-trail text-blue-400">
                    <i class="fas fa-briefcase mr-1"></i>Work Opportunities
                </span>
            </nav>
            <div class="flex justify-between items-center">
                <h1 class="text-3xl md:text-4xl font-bold neon-text title-animation">Work Opportunities</h1>
                <a href="addOppurtunity.php" class="glass-panel px-4 py-2 flex items-center space-x-2 hover:bg-slate-800/50 transition">
                    <i class="fas fa-plus text-blue-400"></i>
                    <span>Add Opportunity</span>
                </a>
            </div>
        </header>

        <!-- Search Form -->
        <div class="glass-panel p-6 mb-8 panel-animation">
            <h2 class="text-xl font-bold neon-text mb-4">Search Opportunities</h2>
            <form action="workOpportunities.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-300 mb-1">Title</label>
                    <input type="text" id="title" name="title" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" placeholder="Search by title" value="<?php echo isset($_GET['title']) ? htmlspecialchars($_GET['title']) : ''; ?>">
                </div>
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-300 mb-1">Location</label>
                    <select id="location" name="location" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition">
                        <option value="">Select Location</option>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?php echo htmlspecialchars($location); ?>" <?php echo (isset($_GET['location']) && $_GET['location'] === $location) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($location); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-300 mb-1">Department</label>
                    <select id="department" name="department" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition">
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>" <?php echo (isset($_GET['department']) && $_GET['department'] === $department) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($department); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="apply-btn px-4 py-2 rounded-lg text-white flex-1">
                        <i class="fas fa-search mr-1"></i> Search
                    </button>
                    <button type="button" onclick="window.location='workOpportunities.php';" class="glass-panel px-4 py-2 hover:bg-slate-800/50 transition flex-1">
                        <i class="fas fa-times mr-1"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Opportunities Table -->
        <div class="glass-panel p-6 panel-animation">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold neon-text">Available Opportunities</h2>
                <span class="text-sm text-slate-400">Showing <?php echo count($opportunities); ?> results</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-slate-400 border-b border-slate-700/50">
                            <th class="pb-3 pl-2">
                                <a href="?sort=title&order=<?php echo ($sortColumn == 'title' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    Title <i class="fas <?php echo ($sortColumn == 'title') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3">
                                <a href="?sort=location&order=<?php echo ($sortColumn == 'location' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    Location <i class="fas <?php echo ($sortColumn == 'location') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3">
                                <a href="?sort=department&order=<?php echo ($sortColumn == 'department' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    Department <i class="fas <?php echo ($sortColumn == 'department') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3">
                                <a href="?sort=duration&order=<?php echo ($sortColumn == 'duration' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    Duration <i class="fas <?php echo ($sortColumn == 'duration') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3">
                                <a href="?sort=start_date&order=<?php echo ($sortColumn == 'start_date' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    Start Date <i class="fas <?php echo ($sortColumn == 'start_date') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3">
                                <a href="?sort=end_date&order=<?php echo ($sortColumn == 'end_date' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    End Date <i class="fas <?php echo ($sortColumn == 'end_date') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3">
                                <a href="?sort=active&order=<?php echo ($sortColumn == 'active' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="text-slate-400 hover:text-blue-400">
                                    Active <i class="fas <?php echo ($sortColumn == 'active') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?>"></i>
                                </a>
                            </th>
                            <th class="pb-3 pr-2 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        <?php if (!empty($opportunities)): ?>
                            <?php 
                            $currentDate = date('Y-m-d');
                            foreach ($opportunities as $opportunity): 
                            ?>
                                <tr class="table-row">
                                    <td class="py-4 pl-2"><?php echo htmlspecialchars($opportunity['title']); ?></td>
                                    <td class="py-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-map-marker-alt text-blue-400"></i>
                                            <span><?php echo htmlspecialchars($opportunity['location']); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4"><?php echo htmlspecialchars($opportunity['department']); ?></td>
                                    <td class="py-4"><?php echo htmlspecialchars($opportunity['duration']); ?></td>
                                    <td class="py-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="far fa-calendar-alt text-blue-400"></i>
                                            <span><?php echo htmlspecialchars($opportunity['start_date']); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="far fa-calendar-alt text-blue-400"></i>
                                            <span><?php echo htmlspecialchars($opportunity['end_date']); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <?php if ($currentDate > $opportunity['end_date']): ?>
                                            <span class="badge-danger inline-block px-2 py-1 text-white rounded-full text-xs">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge-success inline-block px-2 py-1 text-white rounded-full text-xs">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 pr-2 text-right">
                                        <?php if ($currentDate > $opportunity['end_date'] && $opportunity['active'] == 0): ?>
                                            <span class="text-red-400">Closed</span>
                                        <?php else: ?>
                                            <form action="apply_form.php" method="GET" style="display:inline;">
                                                <input type="hidden" name="opportunity_id" value="<?php echo htmlspecialchars($opportunity['id']); ?>">
                                                <button type="submit" class="apply-btn px-3 py-1 rounded-md text-white relative mr-1">
                                                    Apply
                                                    <div class="tooltip absolute -top-8 left-1/2 transform -translate-x-1/2 bg-slate-800 text-xs px-2 py-1 rounded whitespace-nowrap">
                                                        Apply Now
                                                    </div>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form action="delete_opportunity.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($opportunity['id']); ?>">
                                            <button type="submit" class="action-btn bg-red-600 hover:bg-red-500 px-3 py-1 rounded-md text-white relative mr-1">
                                                Delete
                                                <div class="tooltip absolute -top-8 left-1/2 transform -translate-x-1/2 bg-slate-800 text-xs px-2 py-1 rounded whitespace-nowrap">
                                                    Delete Opportunity
                                                </div>
                                            </button>
                                        </form>
                                        <form action="view_Opportunities.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($opportunity['id']); ?>">
                                            <button type="submit" class="action-btn bg-blue-600 hover:bg-blue-500 px-3 py-1 rounded-md text-white relative">
                                                View
                                                <div class="tooltip absolute -top-8 left-1/2 transform -translate-x-1/2 bg-slate-800 text-xs px-2 py-1 rounded whitespace-nowrap">
                                                    View Details
                                                </div>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="py-4 pl-2 text-center text-slate-400">No record found. Please modify the search criteria and try again.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- <?php
    // Include footer
    include '../footer.php';
    ?> -->

    <script>
        // Close session alert
        const closeAlert = document.getElementById('closeAlert');
        if (closeAlert) {
            closeAlert.addEventListener('click', () => {
                const alert = document.getElementById('sessionAlert');
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }
    </script>
</body>
</html>
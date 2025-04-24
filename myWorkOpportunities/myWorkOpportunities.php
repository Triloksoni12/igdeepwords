<?php
// Start session
// session_start();

// // Check if user is logged in, if not, redirect to login
// if (!isset($_SESSION['username'])) {
//     header('Location: login.php');
//     exit;
// }

// Include header and database connection
include '../header.php';
include '../db.php';

// Pagination settings
$recordsPerPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Ensure page is at least 1
$offset = ($page - 1) * $recordsPerPage;

// Filter settings
$deptFilter = isset($_GET['dept']) ? mysqli_real_escape_string($con, $_GET['dept']) : '';
$locFilter = isset($_GET['loc']) ? mysqli_real_escape_string($con, $_GET['loc']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Define sort options
$sortOptions = [
    'newest' => ['label' => 'Newest First', 'sql' => 'end_date DESC'],
    'deadline' => ['label' => 'Deadline', 'sql' => 'end_date ASC'],
    'positions' => ['label' => 'Most Positions', 'sql' => 'Positions DESC']
];

// Build the query with filters
$queryConditions = ['active = 1'];
$params = [];
if ($deptFilter) {
    $queryConditions[] = 'department = ?';
    $params[] = $deptFilter;
}
if ($locFilter) {
    $queryConditions[] = 'Location = ?';
    $params[] = $locFilter;
}

// Count total records for pagination
$countQuery = "SELECT COUNT(*) AS total FROM opportunities";
if ($queryConditions) {
    $countQuery .= " WHERE " . implode(' AND ', $queryConditions);
}
$stmt = mysqli_prepare($con, $countQuery);
if ($params) {
    mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
}
mysqli_stmt_execute($stmt);
$totalRecordsResult = mysqli_stmt_get_result($stmt);
$totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
$totalRecords = $totalRecordsRow['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);
mysqli_stmt_close($stmt);

// Fetch opportunities with pagination and filters
$query = "SELECT title AS job_title, department AS Department, Location, end_date AS apply_before, duration, Positions AS positions, id AS job_id 
          FROM opportunities";
if ($queryConditions) {
    $query .= " WHERE " . implode(' AND ', $queryConditions);
}
$sortSql = isset($sortOptions[$sort]) ? $sortOptions[$sort]['sql'] : 'end_date DESC';
$query .= " ORDER BY $sortSql LIMIT ? OFFSET ?";
$params[] = $recordsPerPage;
$params[] = $offset;

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 2) . 'ii', ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$work_opportunities = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Fetch unique departments and locations
$deptQuery = "SELECT DISTINCT department FROM opportunities WHERE active = 1 ORDER BY department";
$locQuery = "SELECT DISTINCT Location FROM opportunities WHERE active = 1 ORDER BY Location";
$deptsResult = mysqli_query($con, $deptQuery);
$locsResult = mysqli_query($con, $locQuery);
$departments = mysqli_fetch_all($deptsResult, MYSQLI_ASSOC);
$locations = mysqli_fetch_all($locsResult, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Work Opportunities</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Inter:wght@300;400;500;600;700&display=swap');
        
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
        
        .breadcrumb-item {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .breadcrumb-item:hover {
            color: #38bdf8;
        }
        
        .breadcrumb-item:hover::after {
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
        
        .apply-btn {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
        }
        
        .apply-btn::after {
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
        
        .apply-btn:hover::after {
            left: 100%;
        }
        
        .tooltip {
            visibility: hidden;
            opacity: 0;
            transition: all 0.3s ease;
            transform: translateY(10px);
        }
        
        .apply-btn:hover .tooltip {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
        }
        
        .progress-bar {
            height: 6px;
            border-radius: 3px;
            background: rgba(226, 232, 240, 0.2);
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #38bdf8, #22d3ee);
            border-radius: 3px;
            transition: width 0.5s ease;
        }
        
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(5px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            transform: scale(0.8);
            transition: all 0.3s ease;
        }
        
        .modal-overlay.active .modal-content {
            transform: scale(1);
        }
        
        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .close-btn:hover {
            color: #38bdf8;
            transform: rotate(90deg);
        }
        
        .tab-btn {
            transition: all 0.3s ease;
        }
        
        .tab-btn.active {
            color: #38bdf8;
            border-bottom: 2px solid #38bdf8;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .dropdown-content {
            display: none;
            transition: all 0.3s ease;
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
            animation: slideDown 0.3s ease forwards;
        }
        
        @keyframes slideDown {
            from { 
                opacity: 0;
                transform: translateY(-10px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .neon-text {
            background: linear-gradient(90deg, #38bdf8, #22d3ee);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .pagination-btn {
            transition: all 0.3s ease;
        }
        
        .pagination-btn:hover:not(.disabled) {
            background: rgba(56, 189, 248, 0.2);
            transform: translateY(-2px);
        }
        
        .pagination-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
        <!-- Header Section -->
        <header class="mb-8">
            <nav class="flex items-center space-x-2 text-sm mb-4">
                <a href="../dashboard.php" class="breadcrumb-item text-slate-300 hover:text-blue-400">
                    <i class="fas fa-home mr-1"></i>Home
                </a>
                <span class="text-slate-500">></span>
                <span class="breadcrumb-item text-blue-400">
                    <i class="fas fa-briefcase mr-1"></i>My Work Opportunities
                </span>
            </nav>
            <h1 class="text-3xl md:text-4xl font-bold neon-text title-animation">My Work Opportunities</h1>
        </header>

        <!-- Filters Section -->
        <div class="flex flex-wrap gap-4 mb-6">
            <div class="dropdown relative">
                <button class="glass-panel px-4 py-2 flex items-center space-x-2 hover:bg-slate-800/50 transition">
                    <i class="fas fa-filter text-blue-400"></i>
                    <span><?php echo $deptFilter ? htmlspecialchars($deptFilter) : 'Department'; ?></span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div class="dropdown-content absolute left-0 mt-2 w-48 glass-panel z-10">
                    <a href="?page=1&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="block p-2 hover:bg-slate-700/50 cursor-pointer">All Departments</a>
                    <?php foreach ($departments as $dept): ?>
                        <a href="?page=1&dept=<?php echo urlencode($dept['department']); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="block p-2 hover:bg-slate-700/50 cursor-pointer"><?php echo htmlspecialchars($dept['department']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="dropdown relative">
                <button class="glass-panel px-4 py-2 flex items-center space-x-2 hover:bg-slate-800/50 transition">
                    <i class="fas fa-map-marker-alt text-blue-400"></i>
                    <span><?php echo $locFilter ? htmlspecialchars($locFilter) : 'Location'; ?></span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div class="dropdown-content absolute left-0 mt-2 w-48 glass-panel z-10">
                    <a href="?page=1&dept=<?php echo urlencode($deptFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="block p-2 hover:bg-slate-700/50 cursor-pointer">All Locations</a>
                    <?php foreach ($locations as $loc): ?>
                        <a href="?page=1&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($loc['Location']); ?>&sort=<?php echo urlencode($sort); ?>" class="block p-2 hover:bg-slate-700/50 cursor-pointer"><?php echo htmlspecialchars($loc['Location']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="dropdown relative">
                <button class="glass-panel px-4 py-2 flex items-center space-x-2 hover:bg-slate-800/50 transition">
                    <i class="fas fa-sort-amount-down text-blue-400"></i>
                    <span><?php echo isset($sortOptions[$sort]) ? $sortOptions[$sort]['label'] : 'Sort By'; ?></span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div class="dropdown-content absolute left-0 mt-2 w-48 glass-panel z-10">
                    <?php foreach ($sortOptions as $key => $option): ?>
                        <a href="?page=1&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($key); ?>" class="block p-2 hover:bg-slate-700/50 cursor-pointer"><?php echo htmlspecialchars($option['label']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="?page=1" class="glass-panel px-4 py-2 flex items-center space-x-2 hover:bg-slate-800/50 transition">
                <i class="fas fa-times text-red-400"></i>
                <span>Clear Filters</span>
            </a>
        </div>

        <!-- Opportunities Panel -->
        <div class="glass-panel p-6 mb-8 panel-animation">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold neon-text">Available Opportunities</h2>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-slate-400">
                        Showing <?php echo $totalRecords > 0 ? ($offset + 1) : 0; ?> to <?php echo min($offset + count($work_opportunities), $totalRecords); ?> of <?php echo $totalRecords; ?> results
                    </span>
                    <button class="glass-panel px-3 py-1 text-sm hover:bg-slate-800/50 transition">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <!-- Opportunities Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-slate-400 border-b border-slate-700/50">
                            <th class="pb-3 pl-2 w-3/12">Job/Assignments</th>
                            <th class="pb-3 w-2/12">Department</th>
                            <th class="pb-3 w-2/12">Location</th>
                            <th class="pb-3 w-2/12">Apply Before</th>
                            <th class="pb-3 w-2/12">Duration</th>
                            <th class="pb-3 w-1/12">Positions</th>
                            <th class="pb-3 pr-2 min-w-[100px] text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        <?php if (empty($work_opportunities)): ?>
                            <tr>
                                <td colspan="7" class="py-4 pl-2 text-center text-slate-400">No opportunities available right now.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($work_opportunities as $index => $opportunity): ?>
                                <tr class="table-row">
                                    <td class="py-4 pl-2">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center">
                                                <i class="fas fa-briefcase text-blue-400"></i>
                                            </div>
                                            <div>
                                                <div class="font-medium"><?php echo htmlspecialchars($opportunity['job_title'], ENT_QUOTES, 'UTF-8'); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4"><?php echo htmlspecialchars($opportunity['Department'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-map-marker-alt text-blue-400"></i>
                                            <span><?php echo htmlspecialchars($opportunity['Location'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center space-x-1">
                                            <i class="far fa-calendar-alt text-blue-400"></i>
                                            <span><?php echo htmlspecialchars($opportunity['apply_before'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex flex-col space-y-1">
                                            <span><?php echo htmlspecialchars($opportunity['duration'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <div class="progress-bar w-full">
                                                <div class="progress-fill" style="width: <?php echo min(100, ($index + 1) * 20); ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span class="inline-block px-2 py-1 bg-blue-500/20 text-blue-400 rounded-full text-xs"><?php echo htmlspecialchars($opportunity['positions'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <td class="py-4 pr-2 text-right">
                                        <form action="../workOpportunities/apply_form.php" method="GET" style="display:inline;">
                                            <input type="hidden" name="opportunity_id" value="<?php echo $opportunity['job_id']; ?>">
                                            <button type="submit" class="apply-btn px-4 py-2 rounded-md text-white relative">
                                                Apply
                                                <div class="tooltip absolute -top-8 left-1/2 transform -translate-x-1/2 bg-slate-800 text-xs px-2 py-1 rounded whitespace-nowrap">
                                                    Click to Apply Instantly
                                                </div>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-6">
                <div class="flex space-x-2">
                    <a href="?page=<?php echo max(1, $page - 1); ?>&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="pagination-btn glass-panel px-3 py-1 <?php echo $page <= 1 ? 'disabled' : 'hover:bg-slate-800/50'; ?> transition">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1): ?>
                        <a href="?page=1&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="pagination-btn glass-panel px-3 py-1 hover:bg-slate-800/50 transition">1</a>
                        <?php if ($startPage > 2): ?>
                            <span class="glass-panel px-3 py-1 text-slate-400">...</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="pagination-btn glass-panel px-3 py-1 <?php echo $i == $page ? 'bg-blue-500/20 text-blue-400' : 'hover:bg-slate-800/50'; ?> transition"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    
                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <span class="glass-panel px-3 py-1 text-slate-400">...</span>
                        <?php endif; ?>
                        <a href="?page=<?php echo $totalPages; ?>&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="pagination-btn glass-panel px-3 py-1 hover:bg-slate-800/50 transition"><?php echo $totalPages; ?></a>
                    <?php endif; ?>
                    
                    <a href="?page=<?php echo min($totalPages, $page + 1); ?>&dept=<?php echo urlencode($deptFilter); ?>&loc=<?php echo urlencode($locFilter); ?>&sort=<?php echo urlencode($sort); ?>" class="pagination-btn glass-panel px-3 py-1 <?php echo $page >= $totalPages ? 'disabled' : 'hover:bg-slate-800/50'; ?> transition">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Application Modal -->
        <div class="modal-overlay" id="applicationModal">
            <div class="modal-content glass-panel p-6 max-w-2xl w-full relative">
                <div class="close-btn text-xl" id="closeModal">
                    <i class="fas fa-times"></i>
                </div>
                
                <h2 class="text-2xl font-bold neon-text mb-6">Apply for Position</h2>
                
                <!-- Tabs -->
                <div class="flex border-b border-slate-700/50 mb-6">
                    <button class="tab-btn px-4 py-2 active" data-tab="basic">Basic Info</button>
                    <button class="tab-btn px-4 py-2" data-tab="experience">Experience</button>
                    <button class="tab-btn px-4 py-2" data-tab="documents">Documents</button>
                </div>
                
                <!-- Tab Contents -->
                <div class="tab-content active" id="basic">
                    <form class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-slate-400 mb-1">First Name</label>
                                <input type="text" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                            </div>
                            <div>
                                <label class="block text-sm text-slate-400 mb-1">Last Name</label>
                                <input type="text" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Email</label>
                            <input type="email" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Phone</label>
                            <input type="tel" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Cover Letter</label>
                            <textarea class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400 h-24"></textarea>
                        </div>
                    </form>
                </div>
                
                <div class="tab-content" id="experience">
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Years of Experience</label>
                            <select class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                                <option>Select</option>
                                <option>0-2 years</option>
                                <option>2-5 years</option>
                                <option>5+ years</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Current Position</label>
                            <input type="text" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">LinkedIn Profile</label>
                            <input type="url" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Portfolio/Website</label>
                            <input type="url" class="w-full glass-panel px-3 py-2 border border-slate-700/50 rounded focus:outline-none focus:ring-1 focus:ring-blue-400">
                        </div>
                    </form>
                </div>
                
                <div class="tab-content" id="documents">
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Resume</label>
                            <div class="glass-panel px-3 py-8 border-2 border-dashed border-slate-700/50 rounded flex flex-col items-center justify-center">
                                <i class="fas fa-cloud-upload-alt text-2xl text-blue-400 mb-2"></i>
                                <p class="text-sm">Drag & drop your resume here</p>
                                <p class="text-xs text-slate-500 mt-1">or</p>
                                <button class="mt-2 px-3 py-1 bg-blue-500/20 text-blue-400 rounded text-sm">Browse Files</button>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Additional Documents</label>
                            <div class="glass-panel px-3 py-8 border-2 border-dashed border-slate-700/50 rounded flex flex-col items-center justify-center">
                                <i class="fas fa-cloud-upload-alt text-2xl text-blue-400 mb-2"></i>
                                <p class="text-sm">Drag & drop additional files here</p>
                                <p class="text-xs text-slate-500 mt-1">or</p>
                                <button class="mt-2 px-3 py-1 bg-blue-500/20 text-blue-400 rounded text-sm">Browse Files</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button class="glass-panel px-4 py-2 hover:bg-slate-800/50 transition">Cancel</button>
                    <button class="apply-btn px-4 py-2 rounded-md text-white">Submit Application</button>
                </div>
            </div>
        </div>
    </div>

    <!-- <?php
    // Include footer
    include '../footer.php';
    ?> -->

    <script>
        // Toggle modal (placeholder, as Apply button uses form submission)
        const modal = document.getElementById('applicationModal');
        const closeModal = document.getElementById('closeModal');
        
        closeModal.addEventListener('click', () => {
            modal.classList.remove('active');
        });
        
        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabId = button.getAttribute('data-tab');
                
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                button.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Dropdown functionality
        const dropdowns = document.querySelectorAll('.dropdown');
        
        dropdowns.forEach(dropdown => {
            const button = dropdown.querySelector('button');
            const content = dropdown.querySelector('.dropdown-content');
            
            button.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = content.style.display === 'block';
                document.querySelectorAll('.dropdown-content').forEach(c => c.style.display = 'none');
                content.style.display = isVisible ? 'none' : 'block';
            });
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-content').forEach(content => {
                    content.style.display = 'none';
                });
            }
        });
    </script>
</body>
</html>
<?php
// Include header and database connection
include '../header.php';
include '../db.php';

// Sanitize GET parameters to prevent SQL injection
$skills_name = isset($_GET['skill_name']) ? mysqli_real_escape_string($con, $_GET['skill_name']) : '';
$skills_category = isset($_GET['skill_category']) ? mysqli_real_escape_string($con, $_GET['skill_category']) : '';
$department = isset($_GET['department']) ? mysqli_real_escape_string($con, $_GET['department']) : '';

$recordsPerPage = 10; // Number of records per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Count total records with filters
$whereClauses = [];
if (!empty($skills_name)) {
    $whereClauses[] = "skills.skill_name LIKE '%$skills_name%'";
}
if (!empty($skills_category)) {
    $whereClauses[] = "skill_category.category_id = '$skills_category'";
}
if (!empty($department)) {
    $whereClauses[] = "department.department_code = '$department'";
}

$whereSql = !empty($whereClauses) ? 'WHERE ' . implode(' OR ', $whereClauses) : '';
$totalRecordsQuery = "SELECT COUNT(*) AS total FROM skills
    LEFT JOIN department ON skills.department_code = department.department_code
    LEFT JOIN skill_category ON skills.skill_category_name = skill_category.category_id
    $whereSql";
$totalRecordsResult = mysqli_query($con, $totalRecordsQuery);
$totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
$totalRecords = $totalRecordsRow['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);

// SQL query to fetch filtered data
$query = "
    SELECT 
        skills.skill_name, 
        skills.is_active, 
        skills.department_code,
        skills.skill_category_name,
        department.department_name,
        department.function_name, 
        department.business_unit_name, 
        skill_category.category_name AS skill_category_name
    FROM skills
    LEFT JOIN department ON skills.department_code = department.department_code
    LEFT JOIN skill_category ON skills.skill_category_name = skill_category.category_id
    $whereSql
    LIMIT $offset, $recordsPerPage
";

// Execute the query
$skillsres = mysqli_query($con, $query);

// Fetch department and category data for dropdowns
$departmentQuery = 'SELECT * FROM department';
$departmentRes = mysqli_query($con, $departmentQuery);

$departments = [];
while ($row = mysqli_fetch_assoc($departmentRes)) {
    $departments[$row['department_code']] = $row['department_name'];
}

$catename = "SELECT * FROM skill_category";
$catename_res = mysqli_query($con, $catename);

$skill_category = [];
while ($cate = mysqli_fetch_assoc($catename_res)) {
    $skill_category[$cate['category_id']] = $cate['category_name'];
}

// Function to generate URLs safely
function url($path) {
    return htmlspecialchars($path);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills Management Control Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cyberblue: '#00f0ff',
                        cyberpurple: '#bd00ff',
                        cyberpink: '#ff00c1',
                        darkglass: 'rgba(15, 23, 42, 0.7)',
                        glassborder: 'rgba(255, 255, 255, 0.1)'
                    },
                    boxShadow: {
                        'glass': '0 8px 32px 0 rgba(0, 240, 255, 0.15)',
                        'neon': '0 0 10px #00f0ff, 0 0 20px #00f0ff, 0 0 30px #00f0ff',
                        'neon-sm': '0 0 5px #00f0ff, 0 0 10px #00f0ff'
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 5s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'typewriter': 'typewriter 1s steps(16) forwards',
                        'caret': 'caret 1s steps(1) infinite'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        typewriter: {
                            'from': { width: '0' },
                            'to': { width: '100%' }
                        },
                        caret: {
                            'from, to': { 'border-color': 'transparent' },
                            '50%': { 'border-color': '#00f0ff' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .glass-panel {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(0, 240, 255, 0.15);
        }
        
        .glass-input {
            background: rgba(15, 23, 42, 0.3);
            border: 1px solid rgba(0, 240, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .glass-input:focus {
            outline: none;
            border-color: #00f0ff;
            box-shadow: 0 0 0 2px rgba(0, 240, 255, 0.3);
        }
        
        .neon-button {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .neon-button:hover {
            box-shadow: 0 0 10px #00f0ff, 0 0 20px #00f0ff, 0 0 30px #00f0ff;
        }
        
        .neon-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%, -50%);
            transform-origin: 50% 50%;
        }
        
        .neon-button:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }
        
        .breadcrumb-item {
            position: relative;
        }
        
        .breadcrumb-item:not(:last-child)::after {
            content: '>';
            margin: 0 10px;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .breadcrumb-item:hover {
            color: #00f0ff;
            text-shadow: 0 0 5px #00f0ff;
        }
        
        .breadcrumb-item:hover::after {
            color: #00f0ff;
        }
        
        .skill-row:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 240, 255, 0.3);
            border-color: rgba(0, 240, 255, 0.5);
        }
        
        .toggle-checkbox:checked {
            right: 0;
            border-color: #00f0ff;
            background-color: #00f0ff;
        }
        
        .toggle-checkbox:checked + .toggle-label {
            background-color: rgba(0, 240, 255, 0.2);
        }
        
        .pagination-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 240, 255, 0.3);
        }
        
        .pagination-button.active {
            background-color: #00f0ff;
            color: #0f172a;
            font-weight: bold;
        }

        /* Sidebar alignment adjustments */
        .main-content {
            /* margin-left: 250px; Adjust to match your sidebar width */
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0; /* Reset margin for mobile if sidebar collapses */
            }
        }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            min-width: 250px;
            background: rgba(15, 23, 42, 0.9);
            color: white;
            padding: 16px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 240, 255, 0.2);
            display: none;
            z-index: 1000;
        }
        .toast.success {
            border-left: 4px solid #00f0ff;
        }
        .toast.error {
            border-left: 4px solid #ff00c1;
        }
        .toast.show {
            display: block;
            animation: slideIn 0.5s ease forwards, slideOut 0.5s ease 3s forwards;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <!-- Main Content Wrapper -->
    <div class="main-content p-4 md:p-8">
        <!-- Header -->
        <header class="mb-8">
            <div class="flex items-center space-x-2 text-sm text-gray-300 mb-4">
                <a href="../dashboard.php" class="breadcrumb-item cursor-pointer hover:text-cyberblue">Home</a>
                <span class="breadcrumb-item cursor-pointer hover:text-cyberblue">Skills Management</span>
                <span class="breadcrumb-item text-cyberblue">Skill Categories</span>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold mb-2 neon-text relative">
                <span class="inline-block overflow-hidden whitespace-nowrap border-r-2 border-cyberblue" style="animation: typewriter 1s steps(16) forwards, caret 1s steps(1) infinite;">
                    Skills Management
                </span>
            </h1>
            <p class="text-gray-400">Monitor and manage all organizational skills in one place</p>
        </header>
        
        <!-- Search Panel -->
        <div class="glass-panel p-6 mb-8 transform transition-all duration-500 hover:scale-[1.005]">
            <h2 class="text-xl font-semibold mb-4 text-cyberblue">Search Skills</h2>
            
            <form method="GET" action="filterquery.php">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Skill Name</label>
                        <input type="text" name="skill_name" class="w-full glass-input rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-cyberblue" placeholder="Enter skill name" value="<?= htmlspecialchars($skills_name) ?>">
                    </div>
                    
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Skill Category</label>
                        <div class="relative">
                            <select name="skill_category" class="w-full glass-input rounded-lg px-4 py-2 text-white appearance-none focus:ring-2 focus:ring-cyberblue">
                                <option value="">Select Skill Category</option>
                                <?php foreach ($skill_category as $id => $name): ?>
                                    <option value="<?= htmlspecialchars($id); ?>" <?= $skills_category == $id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Department</label>
                        <div class="relative">
                            <select name="department" class="w-full glass-input rounded-lg px-4 py-2 text-white appearance-none focus:ring-2 focus:ring-cyberblue">
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $code => $name): ?>
                                    <option value="<?= htmlspecialchars($code); ?>" <?= $department == $code ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="reset" class="px-6 py-2 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:border-gray-400 transition-all">
                        Cancel
                    </button>
                    <button type="submit" class="neon-button px-6 py-2 bg-cyberblue bg-opacity-20 border border-cyberblue rounded-lg text-cyberblue font-medium hover:bg-opacity-30">
                        <i class="fas fa-search mr-2"></i> Search
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Skills List -->
        <div class="glass-panel p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-cyberblue">Skills List</h2>
                <div>
                    <a href="export.php">
                        <button class="neon-button px-4 py-2 bg-cyberblue bg-opacity-20 border border-cyberblue rounded-lg text-cyberblue text-sm hover:bg-opacity-30">
                            <i class="fas fa-file-export mr-2"></i> Export to Excel
                        </button>
                    </a>
                    <!-- <a href="addSkill.php">
                        <button class="neon-button px-4 py-2 bg-cyberblue bg-opacity-20 border border-cyberblue rounded-lg text-cyberblue text-sm hover:bg-opacity-30">
                            <i class="fas fa-plus mr-2"></i> Add Skill
                        </button>
                    </a> -->
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700 text-left text-gray-300">
                            <th class="pb-3 pl-2">Skill Category</th>
                            <th class="pb-3">Skill Name</th>
                            <th class="pb-3">Department</th>
                            <th class="pb-3">Function</th>
                            <th class="pb-3">Business Unit</th>
                            <th class="pb-3">Active</th>
                            <th class="pb-3 pr-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($skillsres) > 0): ?>
                            <?php while ($skill = mysqli_fetch_assoc($skillsres)): ?>
                                <tr class="skill-row border-b border-gray-800 hover:border-cyberblue transition-all duration-300">
                                    <td class="py-4 pl-2"><?= htmlspecialchars($skill['skill_category_name']) ?></td>
                                    <td class="py-4"><?= htmlspecialchars($skill['skill_name']) ?></td>
                                    <td class="py-4"><?= isset($skill['department_name']) ? htmlspecialchars($skill['department_name']) : "Unknown Department" ?></td>
                                    <td class="py-4"><?= isset($skill['function_name']) ? htmlspecialchars($skill['function_name']) : "Unknown Function" ?></td>
                                    <td class="py-4"><?= isset($skill['business_unit_name']) ? htmlspecialchars($skill['business_unit_name']) : "Unknown Business Unit" ?></td>
                                    <td class="py-4">
                                        <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                            <input type="checkbox" id="toggle-<?= htmlspecialchars($skill['skill_name']) ?>" 
                                                   data-skill-name="<?= htmlspecialchars($skill['skill_name']) ?>" 
                                                   <?= $skill['is_active'] ? 'checked' : '' ?> 
                                                   class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                            <label for="toggle-<?= htmlspecialchars($skill['skill_name']) ?>" 
                                                   class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-2">
                                        <a href="editSkill.php?id=<?= urlencode($skill['skill_name']) ?>">
                                            <button class="text-cyberblue hover:text-white p-2 rounded-full hover:bg-cyberblue hover:bg-opacity-20 transition-all">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="py-4 text-center text-cyberpink">No matches found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="flex justify-center mt-8">
                <div class="flex space-x-2">
                    <a href="?page=<?= max(1, $page - 1) ?>&skill_name=<?= urlencode($skills_name) ?>&skill_category=<?= urlencode($skills_category) ?>&department=<?= urlencode($department) ?>">
                        <button class="pagination-button w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:border-cyberblue transition-all <?= $page <= 1 ? 'opacity-50 cursor-not-allowed' : '' ?>">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    </a>
                    
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1): ?>
                        <a href="?page=1&skill_name=<?= urlencode($skills_name) ?>&skill_category=<?= urlencode($skills_category) ?>&department=<?= urlencode($department) ?>">
                            <button class="pagination-button w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:border-cyberblue transition-all">1</button>
                        </a>
                        <?php if ($startPage > 2): ?>
                            <span class="w-10 h-10 flex items-center justify-center">...</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="?page=<?= $i ?>&skill_name=<?= urlencode($skills_name) ?>&skill_category=<?= urlencode($skills_category) ?>&department=<?= urlencode($department) ?>">
                            <button class="pagination-button w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:border-cyberblue transition-all <?= $i == $page ? 'active' : '' ?>">
                                <?= $i ?>
                            </button>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <span class="w-10 h-10 flex items-center justify-center">...</span>
                        <?php endif; ?>
                        <a href="?page=<?= $totalPages ?>&skill_name=<?= urlencode($skills_name) ?>&skill_category=<?= urlencode($skills_category) ?>&department=<?= urlencode($department) ?>">
                            <button class="pagination-button w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:border-cyberblue transition-all">
                                <?= $totalPages ?>
                            </button>
                        </a>
                    <?php endif; ?>
                    
                    <a href="?page=<?= min($totalPages, $page + 1) ?>&skill_name=<?= urlencode($skills_name) ?>&skill_category=<?= urlencode($skills_category) ?>&department=<?= urlencode($department) ?>">
                        <button class="pagination-button w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center hover:border-cyberblue transition-all <?= $page >= $totalPages ? 'opacity-50 cursor-not-allowed' : '' ?>">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- <?php include '../footer.php'; ?> -->
    
    <script>
        // Typewriter effect for title
        const title = document.querySelector('h1 span');
        setTimeout(() => {
            title.style.animation = 'none';
            title.style.borderRight = 'none';
        }, 1100);

        // Toggle active status
        document.querySelectorAll('.toggle-checkbox').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const skillName = this.dataset.skillName;
                const isActive = this.checked ? 1 : 0;
                const toast = document.getElementById('toast');

                fetch('toggleSkill.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `skill_name=${encodeURIComponent(skillName)}&is_active=${isActive}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toast.className = 'toast success show';
                        toast.textContent = `Skill "${skillName}" ${isActive ? 'activated' : 'deactivated'} successfully.`;
                    } else {
                        toast.className = 'toast error show';
                        toast.textContent = `Error: ${data.message}`;
                        this.checked = !isActive; // Revert toggle on error
                    }
                })
                .catch(error => {
                    toast.className = 'toast error show';
                    toast.textContent = 'Network error occurred.';
                    this.checked = !isActive; // Revert toggle on error
                });
            });
        });
    </script>
</body>
</html>
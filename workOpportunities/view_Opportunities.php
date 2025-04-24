<?php
include '../header.php';
include '../db.php';

// Fetch a single record
$id = $_POST['id']; // Replace this with dynamic logic if needed (e.g., from GET or POST)
$query = "SELECT * FROM opportunities WHERE id = ?"; // Use prepared statement for safety
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$opportunity = mysqli_fetch_assoc($result);

// Fetch distinct locations for dropdown
$locations = [];
$locationQuery = "SELECT DISTINCT location FROM opportunities";
$locationResult = mysqli_query($con, $locationQuery);
if ($locationResult) {
    $locations = mysqli_fetch_all($locationResult, MYSQLI_NUM);
    $locations = array_column($locations, 0);
}

// Fetch distinct departments for dropdowns
$departments = [];
$deptQuery = "SELECT DISTINCT business_unit_name, function_name, department_code, department_name FROM department";
$deptResult = mysqli_query($con, $deptQuery);
if ($deptResult) {
    $departments = mysqli_fetch_all($deptResult, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Opportunity</title>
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
        
        .glow-border {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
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
        
        .input-focus-effect:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            border-color: #38bdf8;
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
        
        .custom-checkbox {
            position: relative;
            cursor: pointer;
        }
        
        .custom-checkbox input {
            opacity: 0;
            position: absolute;
        }
        
        .custom-checkbox .checkmark {
            width: 20px;
            height: 20px;
            background: #1e3a8a;
            border: 2px solid #38bdf8;
            border-radius: 4px;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .custom-checkbox input:checked ~ .checkmark {
            background: #38bdf8;
        }
        
        .custom-checkbox .checkmark:after {
            content: '';
            position: absolute;
            display: none;
            left: 7px;
            top: 3px;
            width: 6px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        
        .custom-checkbox input:checked ~ .checkmark:after {
            display: block;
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
                <a href="../index.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-home mr-1"></i>Home
                </a>
                <span class="text-slate-500">></span>
                <a href="workOpportunities.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-briefcase mr-1"></i>Work Opportunities
                </a>
                <span class="text-slate-500">></span>
                <span class="breadcrumb-trail text-blue-400">
                    <i class="fas fa-edit mr-1"></i>Edit Opportunity
                </span>
            </nav>
            <h1 class="text-3xl md:text-4xl font-bold neon-text title-animation">Edit Opportunity</h1>
        </header>

        <!-- Error if No Opportunity -->
        <?php if (!$opportunity): ?>
            <div class="glass-panel p-6 mb-8 panel-animation text-center">
                <h2 class="text-xl font-bold text-red-400">Opportunity Not Found</h2>
                <p class="text-slate-400">No opportunity found with the provided ID.</p>
                <a href="workOpportunities.php" class="apply-btn px-4 py-2 rounded-lg text-white mt-4 inline-block">Back to Opportunities</a>
            </div>
        <?php else: ?>

        <!-- Edit Form -->
        <form id="editOpportunityForm" action="update_opportunity.php" method="POST" enctype="multipart/form-data">
            <!-- Opportunity Information -->
            <div class="glass-panel p-6 mb-8 panel-animation">
                <h2 class="text-xl font-bold neon-text mb-4">Opportunity Information</h2>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($opportunity['id'] ?? ''); ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-1">Title *</label>
                        <input type="text" id="title" name="title" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($opportunity['title'] ?? ''); ?>" maxlength="30" required>
                    </div>
                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-1">Description *</label>
                        <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" maxlength="255" required><?php echo htmlspecialchars($opportunity['description'] ?? ''); ?></textarea>
                    </div>
                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-300 mb-1">Location *</label>
                        <select id="location" name="location" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Location</option>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo ($opportunity['location'] ?? '') == $loc ? 'selected' : ''; ?>><?php echo htmlspecialchars($loc); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Number of Positions -->
                    <div>
                        <label for="positions" class="block text-sm font-medium text-gray-300 mb-1">Number of Positions *</label>
                        <input type="number" id="positions" name="positions" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($opportunity['positions'] ?? ''); ?>" maxlength="3" required>
                    </div>
                    <!-- Duration -->
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-300 mb-1">Duration *</label>
                        <select id="duration" name="duration" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Duration</option>
                            <option value="3 Months" <?php echo ($opportunity['duration'] ?? '') == '3 Months' ? 'selected' : ''; ?>>3 Months</option>
                            <option value="6 Months" <?php echo ($opportunity['duration'] ?? '') == '6 Months' ? 'selected' : ''; ?>>6 Months</option>
                        </select>
                    </div>
                    <!-- Mobility -->
                    <div>
                        <label for="mobility" class="block text-sm font-medium text-gray-300 mb-1">Mobility *</label>
                        <select id="mobility" name="mobility" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Mobility</option>
                            <option value="Remote" <?php echo ($opportunity['mobility'] ?? '') == 'Remote' ? 'selected' : ''; ?>>Remote</option>
                            <option value="Onsite" <?php echo ($opportunity['mobility'] ?? '') == 'Onsite' ? 'selected' : ''; ?>>Onsite</option>
                        </select>
                    </div>
                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-300 mb-1">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($opportunity['start_date'] ?? ''); ?>" required>
                    </div>
                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-300 mb-1">End Date *</label>
                        <input type="date" id="end_date" name="end_date" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($opportunity['end_date'] ?? ''); ?>" required>
                    </div>
                    <!-- Experience -->
                    <div>
                        <label for="experience" class="block text-sm font-medium text-gray-300 mb-1">Experience *</label>
                        <select id="experience" name="experience" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Experience</option>
                            <option value="Junior" <?php echo ($opportunity['experience'] ?? '') == 'Junior' ? 'selected' : ''; ?>>Junior</option>
                            <option value="Mid-level" <?php echo ($opportunity['experience'] ?? '') == 'Mid-level' ? 'selected' : ''; ?>>Mid-level</option>
                            <option value="Senior" <?php echo ($opportunity['experience'] ?? '') == 'Senior' ? 'selected' : ''; ?>>Senior</option>
                        </select>
                    </div>
                    <!-- Active -->
                    <div class="flex items-center">
                        <label class="custom-checkbox">
                            <input type="checkbox" id="active" name="active" <?php echo ($opportunity['active'] ?? 0) ? 'checked' : ''; ?>>
                            <span class="checkmark"></span>
                            <span class="ml-2 text-sm font-medium text-gray-300">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Department & Skill Information -->
            <div class="glass-panel p-6 mb-8 panel-animation">
                <h2 class="text-xl font-bold neon-text mb-4">Department & Skill Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Business Unit -->
                    <div>
                        <label for="business_unit" class="block text-sm font-medium text-gray-300 mb-1">Business Unit</label>
                        <select id="business_unit" name="business_unit" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition">
                            <option value="">Select Business Unit</option>
                            <?php 
                            $unique_business_units = array_unique(array_column($departments, 'business_unit_name'));
                            foreach ($unique_business_units as $bu): ?>
                                <option value="<?php echo htmlspecialchars($bu); ?>" <?php echo ($opportunity['business_unit'] ?? '') == $bu ? 'selected' : ''; ?>><?php echo htmlspecialchars($bu); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Function -->
                    <div>
                        <label for="function" class="block text-sm font-medium text-gray-300 mb-1">Function</label>
                        <select id="function" name="function" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition">
                            <option value="">Select Function</option>
                            <?php 
                            $unique_functions = array_unique(array_column($departments, 'function_name'));
                            foreach ($unique_functions as $func): ?>
                                <option value="<?php echo htmlspecialchars($func); ?>" <?php echo ($opportunity['function'] ?? '') == $func ? 'selected' : ''; ?>><?php echo htmlspecialchars($func); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Department -->
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-300 mb-1">Department</label>
                        <select id="department" name="department" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition">
                            <option value="">Select Department</option>
                            <?php 
                            $unique_depts = array_unique(array_column($departments, 'department_name'));
                            foreach ($unique_depts as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept); ?>" <?php echo ($opportunity['department'] ?? '') == $dept ? 'selected' : ''; ?>><?php echo htmlspecialchars($dept); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Qualifications -->
            <div class="glass-panel p-6 mb-8 panel-animation">
                <h2 class="text-xl font-bold neon-text mb-4">Qualifications</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Qualification -->
                    <div>
                        <label for="qualification" class="block text-sm font-medium text-gray-300 mb-1">Qualification</label>
                        <input type="text" id="qualification" name="qualification" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($opportunity['qualification'] ?? ''); ?>">
                    </div>
                    <!-- Specializations -->
                    <div>
                        <label for="specializations" class="block text-sm font-medium text-gray-300 mb-1">Specializations</label>
                        <input type="text" id="specializations" name="specializations" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($opportunity['specializations'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-end">
                <button type="submit" class="apply-btn px-6 py-3 rounded-lg font-medium text-white glow-border">
                    Update Opportunity
                </button>
            </div>
        </form>
        <?php endif; ?>
    </div>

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

        // Client-side date validation
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const form = document.getElementById('editOpportunityForm');

        form.addEventListener('submit', (e) => {
            if (startDate.value && endDate.value && startDate.value > endDate.value) {
                e.preventDefault();
                alert('End Date must be after Start Date.');
            }
        });
    </script>
</body>
</html>
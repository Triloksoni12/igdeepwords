<?php
include '../header.php';
include '../db.php';

// Fetch locations
$locations = [];
$query = "SELECT location_code, location_name FROM location";
$result = mysqli_query($con, $query);
if ($result) {
    $locations = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $location_error = "Failed to fetch locations: " . mysqli_error($con);
}

// Fetch business units, functions, and departments
$departments = [];
$query = "SELECT DISTINCT business_unit_name, function_name, department_code, department_name FROM department";
$result = mysqli_query($con, $query);
if ($result) {
    $departments = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $department_error = "Failed to fetch departments: " . mysqli_error($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Opportunity</title>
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
        
        .custom-file-label {
            background: #1e3a8a;
            border: 2px solid #38bdf8;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .custom-file-label:hover {
            background: #38bdf8;
            color: white;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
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
                    <i class="fas fa-plus mr-1"></i>Add Opportunity
                </span>
            </nav>
            <h1 class="text-3xl md:text-4xl font-bold neon-text title-animation">Add Opportunity</h1>
        </header>

        <!-- Error Handling -->
        <?php if (isset($location_error) || isset($department_error)): ?>
            <div class="glass-panel p-6 mb-8 panel-animation text-center">
                <h2 class="text-xl font-bold text-red-400">Error</h2>
                <p class="text-slate-400"><?php echo htmlspecialchars($location_error ?? $department_error); ?></p>
                <a href="../index.php" class="apply-btn px-4 py-2 rounded-lg text-white mt-4 inline-block">Back to Home</a>
            </div>
        <?php else: ?>

        <!-- Add Opportunity Form -->
        <form id="addOpportunityForm" action="submit_oppurtunities.php" method="POST" enctype="multipart/form-data">
            <!-- Opportunity Information -->
            <div class="glass-panel p-6 mb-8 panel-animation">
                <h2 class="text-xl font-bold neon-text mb-4">Opportunity Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-1">Title *</label>
                        <input type="text" id="title" name="title" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" maxlength="30" required>
                        <p class="text-xs text-slate-400 mt-1">Max 30 characters.</p>
                    </div>
                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-1">Description *</label>
                        <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" maxlength="255" required></textarea>
                        <p class="text-xs text-slate-400 mt-1">Max 255 characters.</p>
                    </div>
                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-300 mb-1">Location *</label>
                        <select id="location" name="location" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Location</option>
                            <?php foreach ($locations as $location): ?>
                                <option value="<?php echo htmlspecialchars($location['location_code']); ?>"><?php echo htmlspecialchars($location['location_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Number of Positions -->
                    <div>
                        <label for="positions" class="block text-sm font-medium text-gray-300 mb-1">Number of Positions *</label>
                        <input type="number" id="positions" name="positions" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" min="1" max="999" required>
                        <p class="text-xs text-slate-400 mt-1">Max 3 digits.</p>
                    </div>
                    <!-- Duration -->
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-300 mb-1">Duration *</label>
                        <select id="duration" name="duration" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Duration</option>
                            <option value="3 Months">3 Months</option>
                            <option value="6 Months">6 Months</option>
                        </select>
                    </div>
                    <!-- Mobility -->
                    <div>
                        <label for="mobility" class="block text-sm font-medium text-gray-300 mb-1">Mobility *</label>
                        <select id="mobility" name="mobility" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Mobility</option>
                            <option value="Remote">Remote</option>
                            <option value="Onsite">Onsite</option>
                        </select>
                    </div>
                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-300 mb-1">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                    </div>
                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-300 mb-1">End Date *</label>
                        <input type="date" id="end_date" name="end_date" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                    </div>
                    <!-- Experience -->
                    <div>
                        <label for="experience" class="block text-sm font-medium text-gray-300 mb-1">Experience *</label>
                        <select id="experience" name="experience" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Experience</option>
                            <option value="Junior">Junior</option>
                            <option value="Mid-level">Mid-level</option>
                            <option value="Senior">Senior</option>
                        </select>
                    </div>
                    <!-- Active -->
                    <div class="flex items-center">
                        <label class="custom-checkbox">
                            <input type="checkbox" id="active" name="active">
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
                        <label for="business_unit" class="block text-sm font-medium text-gray-300 mb-1">Business Unit *</label>
                        <select id="business_unit" name="business_unit" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Business Unit</option>
                            <?php 
                            $unique_business_units = array_unique(array_column($departments, 'business_unit_name'));
                            foreach ($unique_business_units as $bu): ?>
                                <option value="<?php echo htmlspecialchars($bu); ?>"><?php echo htmlspecialchars($bu); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Function -->
                    <div>
                        <label for="function" class="block text-sm font-medium text-gray-300 mb-1">Function *</label>
                        <select id="function" name="function" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Function</option>
                            <?php 
                            $unique_functions = array_unique(array_column($departments, 'function_name'));
                            foreach ($unique_functions as $func): ?>
                                <option value="<?php echo htmlspecialchars($func); ?>"><?php echo htmlspecialchars($func); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Department -->
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-300 mb-1">Department *</label>
                        <select id="department" name="department" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept['department_code']); ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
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
                        <label for="qualification" class="block text-sm font-medium text-gray-300 mb-1">Qualification *</label>
                        <select id="qualification" name="qualification" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Qualification</option>
                            <option value="Associate of">Associate of</option>
                            <option value="Associate of Applied Art">Associate of Applied Art</option>
                            <option value="Associate of Applied Science">Associate of Applied Science</option>
                            <option value="Bachelor's Degree">Bachelor's Degree</option>
                            <option value="Master's Degree">Master's Degree</option>
                        </select>
                    </div>
                    <!-- Specialization -->
                    <div>
                        <label for="specialization" class="block text-sm font-medium text-gray-300 mb-1">Specialization *</label>
                        <select id="specialization" name="specialization" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Specialization</option>
                            <option value="B.Tech">B.Tech</option>
                            <option value="M.Tech">M.Tech</option>
                            <option value="B.Sc">B.Sc</option>
                            <option value="M.Sc">M.Sc</option>
                            <option value="MBA">MBA</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Attachment & Note -->
            <div class="glass-panel p-6 mb-8 panel-animation">
                <h2 class="text-xl font-bold neon-text mb-4">Attachment & Note</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Specification File -->
                    <div>
                        <label for="specification_file" class="block text-sm font-medium text-gray-300 mb-1">Specification File *</label>
                        <div class="relative">
                            <input type="file" id="specification_file" name="specification_file" class="hidden" accept=".pdf,.doc,.docx,.txt" required onchange="this.nextElementSibling.querySelector('span').textContent = this.files[0]?.name || 'Choose file'">
                            <label for="specification_file" class="custom-file-label inline-flex items-center">
                                <span class="truncate max-w-[200px]">Choose file</span>
                                <i class="fas fa-upload ml-2"></i>
                            </label>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Supported formats: PDF, DOC, DOCX, TXT. Max size: 5MB.</p>
                    </div>
                    <!-- Note -->
                    <div>
                        <label for="note" class="block text-sm font-medium text-gray-300 mb-1">Note *</label>
                        <textarea id="note" name="note" rows="3" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" placeholder="Add your note here..." required></textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-end">
                <button type="submit" class="apply-btn px-6 py-3 rounded-lg font-medium text-white glow-border">
                    Submit Opportunity
                </button>
            </div>
        </form>
        <?php endif; ?>
    </div>
<!-- 
    <?php include '../footer.php'; ?> -->

    <script>
        // Client-side validation
        const form = document.getElementById('addOpportunityForm');
        form.addEventListener('submit', (e) => {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const fileInput = document.getElementById('specification_file');
            const maxFileSize = 5 * 1024 * 1024; // 5MB

            if (startDate && endDate && startDate > endDate) {
                e.preventDefault();
                alert('End Date must be after Start Date.');
                return;
            }

            if (fileInput.files.length > 0 && fileInput.files[0].size > maxFileSize) {
                e.preventDefault();
                alert('Specification file must be less than 5MB.');
                return;
            }
        });
    </script>
</body>
</html>
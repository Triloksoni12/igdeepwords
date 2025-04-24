<?php
include '../header.php';
include '../db.php';

$id = 1; 

// Query to fetch organization details
$query = "SELECT * FROM organization WHERE id = ?"; // Use prepared statement for safety
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$has_data = false;

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $has_data = true;
    } else {
        $error_message = "No organization found with the given ID.";
    }
} else {
    $error_message = "Query failed: " . mysqli_error($con);
}

// Predefined countries (replace with database query if available)
$countries = ['United States', 'Canada', 'United Kingdom', 'Australia', 'India'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Basic Information</title>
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
        
        
        
        @keyframes underline {
            from { width: 0; }
            to { width: 100%; }
        }
        
        .input-focus-effect:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            border-color: #38bdf8;
        }
        
        .apply-btn, .action-btn {
            background-color: #1e3a8a;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        
        
        .apply-btn::after, .action-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 200%;
            height: 200%;
          
        }
        
        .apply-btn:hover::after, .action-btn:hover::after {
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
        
        .domain-field {
            transition: all 0.3s ease;
        }
        
        .domain-field:hover {
            transform: translateX(5px);
        }
        
        .custom-file-label {
            background: #1e3a8a;
            
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
       
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
        
        <!-- Header Section -->
        <header class="mb-8">
            <nav class="flex items-center space-x-2 text-sm mb-4">
            <br>
            <br>
                <a href="../dashboard.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-home mr-1"></i>Home
                </a>
                <span class="text-slate-500">></span>
                <a href="basicinformation.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-building mr-1"></i>View Organization
                </a>
                <span class="text-slate-500">></span>
                <a href="basicinformation.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-info-circle mr-1"></i>Basic Information
                </a>
                <span class="text-slate-500">></span>
                <span class="breadcrumb-trail text-blue-400">
                    <i class="fas fa-edit mr-1"></i>Edit Basic Information
                </span>
            </nav><br>
            <br>
            <h1 class="text-3xl md:text-4xl font-bold ">Edit Basic Information</h1>
        </header>

        <!-- Error Handling -->
        <?php if (!$has_data): ?>
            <div class="glass-panel p-6 mb-8 panel-animation text-center">
                <h2 class="text-xl font-bold text-red-400">No Organization Found</h2>
                <p class="text-slate-400"><?php echo htmlspecialchars($error_message); ?></p>
                <a href="../dashboard.php" class="apply-btn px-4 py-2 rounded-lg text-white mt-4 inline-block">Back to Dashboard</a>
            </div>
        <?php else: ?>

        <!-- Edit Form -->
        <div class="glass-panel p-6 glow-border mb-8 panel-animation">
            <h2 class="text-xl font-bold neon-text mb-6">Update Organization Details</h2>
            <form action="submitorganization.php" method="POST" enctype="multipart/form-data" id="orgForm">
                <!-- Organization Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Organization Name *</label>
                        <input type="text" id="name" name="name" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['name']); ?>" maxlength="50" required>
                    </div>
                    <div>
                        <label for="employees" class="block text-sm font-medium text-gray-300 mb-1">Employees *</label>
                        <input type="number" id="employees" name="employees" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['employees']); ?>" max="99999" required>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300 mb-1">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['phone']); ?>" maxlength="16" placeholder="123-456-7890" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email *</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['email']); ?>" maxlength="80" required>
                    </div>
                </div>

                <!-- Address Details -->
                <h3 class="text-lg font-bold neon-text mb-4">Address Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="md:col-span-2">
                        <label for="address_line1" class="block text-sm font-medium text-gray-300 mb-1">Address Line 1 *</label>
                        <input type="text" id="address_line1" name="address_line1" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['address_line1']); ?>" maxlength="100" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="address_line2" class="block text-sm font-medium text-gray-300 mb-1">Address Line 2</label>
                        <input type="text" id="address_line2" name="address_line2" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['address_line2']); ?>" maxlength="100">
                    </div>
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-300 mb-1">Country *</label>
                        <select id="country" name="country" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select Country</option>
                            <?php foreach ($countries as $country): ?>
                                <option value="<?php echo htmlspecialchars($country); ?>" <?php echo ($row['country'] == $country) ? 'selected' : ''; ?>><?php echo htmlspecialchars($country); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-300 mb-1">State *</label>
                        <input type="text" id="state" name="state" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['state']); ?>" maxlength="20" required>
                    </div>
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-300 mb-1">City *</label>
                        <input type="text" id="city" name="city" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['city']); ?>" maxlength="30" required>
                    </div>
                    <div>
                        <label for="zip_code" class="block text-sm font-medium text-gray-300 mb-1">Zip Code *</label>
                        <input type="text" id="zip_code" name="zip_code" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['zip_code']); ?>" maxlength="10" required>
                    </div>
                </div>

                <!-- Contact Details -->
                <h3 class="text-lg font-bold neon-text mb-4">Contact Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="contact_person" class="block text-sm font-medium text-gray-300 mb-1">Contact Person *</label>
                        <input type="text" id="contact_person" name="contact_person" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['contact_person']); ?>" maxlength="50" required>
                    </div>
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-1">Title *</label>
                        <input type="text" id="title" name="title" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['title']); ?>" maxlength="30" required>
                    </div>
                </div>

                <!-- Additional Information -->
                <h3 class="text-lg font-bold neon-text mb-4">Additional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="md:col-span-2">
                        <label for="website" class="block text-sm font-medium text-gray-300 mb-1">Website *</label>
                        <input type="url" id="website" name="website" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($row['website']); ?>" maxlength="100" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="organization_logo" class="block text-sm font-medium text-gray-300 mb-1">Organization Logo</label>
                        <div class="relative">
                            <input type="file" id="organization_logo" name="organization_logo" class="hidden" accept=".png, .jpg, .jpeg, .gif" onchange="this.nextElementSibling.querySelector('span').textContent = this.files[0]?.name || 'Choose file'">
                            <label for="organization_logo" class="custom-file-label inline-flex items-center">
                                <span class="truncate max-w-[200px]">Choose file</span>
                                <i class="fas fa-upload ml-2"></i>
                            </label>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Supported formats: .png, .jpg, .jpeg, .gif. Max size: 1MB, Max dimensions: 300x130 px.</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Communication Mode *</label>
                        <div class="flex space-x-4">
                            <label class="custom-checkbox">
                                <input type="checkbox" name="communication_mode[]" value="Mail" <?php echo (in_array('Mail', explode(',', $row['communication_mode'] ?: '')) ? 'checked' : ''); ?>>
                                <span class="checkmark"></span>
                                <span class="ml-2 text-sm">Mail</span>
                            </label>
                            <label class="custom-checkbox">
                                <input type="checkbox" name="communication_mode[]" value="Chat" <?php echo (in_array('Chat', explode(',', $row['communication_mode'] ?: '')) ? 'checked' : ''); ?>>
                                <span class="checkmark"></span>
                                <span class="ml-2 text-sm">Chat</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Domains -->
                <h3 class="text-lg font-bold neon-text mb-4">Domains *</h3>
                <div id="domains_container" class="mb-6">
                    <?php
                    $domains = $row['domains'] ? explode(',', $row['domains']) : [''];
                    foreach ($domains as $domain):
                    ?>
                        <div class="domain-field flex items-center space-x-2 mb-2">
                            <input type="text" name="domains[]" class="flex-1 px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" value="<?php echo htmlspecialchars($domain); ?>" placeholder="Enter domain" maxlength="50">
                            <button type="button" class="action-btn bg-red-600 hover:bg-red-500 px-3 py-1 rounded-lg text-white remove-domain">Delete</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="action-btn bg-blue-600  px-4 py-2 rounded-lg text-white mb-6" id="add_more_domains">
                    <i class="fas fa-plus mr-1"></i> Add Domain
                </button>

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="apply-btn px-6 py-3 rounded-lg  ">
                        Submit Changes
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <!-- <?php include '../footer.php'; ?> -->

    <script>
        // Add domain field
        document.getElementById('add_more_domains').addEventListener('click', () => {
            const container = document.getElementById('domains_container');
            const div = document.createElement('div');
            div.className = 'domain-field flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="domains[]" class="flex-1 px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" placeholder="Enter domain" maxlength="50">
                <button type="button" class="action-btn bg-red-600 hover:bg-red-500 px-3 py-1 rounded-lg text-white remove-domain">Delete</button>
            `;
            container.appendChild(div);
        });

        // Remove domain field
        document.getElementById('domains_container').addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-domain')) {
                e.target.closest('.domain-field').remove();
            }
        });

        // Client-side validation
        const form = document.getElementById('orgForm');
        form.addEventListener('submit', (e) => {
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            const website = document.getElementById('website').value;
            const phoneRegex = /^\+?[\d\s-]{7,16}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const urlRegex = /^(https?:\/\/)?([\w-]+\.)+[\w-]+(\/[\w-./?%&=]*)?$/;

            if (!phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number (7-16 digits, optional +, spaces, or dashes).');
                return;
            }
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return;
            }
            if (!urlRegex.test(website)) {
                e.preventDefault();
                alert('Please enter a valid website URL.');
                return;
            }
        });
    </script>
</body>
</html>
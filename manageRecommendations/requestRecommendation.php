<?php
include '../header.php';
include '../db.php';

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$error = '';
$success = '';

// Fetch employees from the database
$employees = [];
$result = $con->query("SELECT id, first_name, last_name FROM employee");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
} else {
    $error = 'No employees found in the database.';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = $_POST['employee'];
    $note = trim($_POST['note']);

    // Simple validation
    if ($employee_id == 'Please Select' || empty($note)) {
        $error = 'Please fill out all required fields!';
    } elseif (strlen($note) > 500) {
        $error = 'Note should not exceed 500 characters!';
    } else {
        // Insert recommendation into the database
        $stmt = $con->prepare("INSERT INTO recommendations (employee_code, note, status, created_at) VALUES (?, ?, 'Pending', NOW())");
        $stmt->bind_param("is", $employee_id, $note);

        if ($stmt->execute()) {
            $success = 'Your recommendation request has been submitted successfully!';
            $_POST = array();
            header("Location: viewRecommendation.php");
            exit();
        } else {
            $error = 'Error submitting your request. Please try again.';
        }

        $stmt->close();
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Recommendation</title>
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
        
        .alert-glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(94, 234, 212, 0.2);
            border-radius: 8px;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
        <!-- Header Section -->
        <header class="mb-8">
            <nav class="flex items-center space-x-2 text-sm mb-4">
                <a href="../dashboard.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-home mr-1"></i>Home
                </a>
                <span class="text-slate-500">></span>
                <a href="viewRecommendation.php" class="breadcrumb-trail text-slate-300 hover:text-blue-400">
                    <i class="fas fa-star mr-1"></i>Recommendations
                </a>
                <span class="text-slate-500">></span>
                <span class="breadcrumb-trail text-blue-400">
                    <i class="fas fa-plus mr-1"></i>Request Recommendation
                </span>
            </nav>
            <h1 class="text-3xl md:text-4xl font-bold neon-text title-animation">Request Recommendation</h1>
        </header>

        <!-- Error/Success Messages -->
        <?php if (!empty($error)): ?>
            <div class="alert-glass p-4 mb-6 text-red-400 border border-red-500 panel-animation">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert-glass p-4 mb-6 text-green-400 border border-green-500 panel-animation">
                <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <!-- Recommendation Form -->
        <div class="glass-panel p-6 glow-border mb-8 panel-animation">
            <h2 class="text-xl font-bold neon-text mb-6">Submit a Recommendation Request</h2>
            <form method="POST" action="" id="recommendationForm">
                <div class="grid grid-cols-1 gap-4">
                    <!-- Employee Select -->
                    <div>
                        <label for="employeeSelect" class="block text-sm font-medium text-gray-300 mb-1">Employee <span class="text-red-400">*</span></label>
                        <select id="employeeSelect" name="employee" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" required>
                            <option value="">Select an Employee</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?php echo htmlspecialchars($emp['id']); ?>" <?php echo isset($_POST['employee']) && $_POST['employee'] == $emp['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Note Textarea -->
                    <div>
                        <label for="noteTextarea" class="block text-sm font-medium text-gray-300 mb-1">Note <span class="text-red-400">*</span></label>
                        <textarea id="noteTextarea" name="note" rows="5" class="w-full px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" maxlength="500" required><?php echo isset($_POST['note']) ? htmlspecialchars($_POST['note']) : ''; ?></textarea>
                        <p class="text-xs text-slate-400 mt-1">Characters: <span id="noteCharCount">0</span>/500</p>
                    </div>
                </div>
                <!-- Submit Button -->
                <div class="text-end mt-6">
                    <button type="submit" class="apply-btn px-6 py-3 rounded-lg font-medium text-white glow-border">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- <?php include '../footer.php'; ?> -->

    <script>
        // Character counter for note textarea
        const noteTextarea = document.getElementById('noteTextarea');
        const noteCharCount = document.getElementById('noteCharCount');
        
        noteTextarea.addEventListener('input', () => {
            noteCharCount.textContent = noteTextarea.value.length;
        });

        // Initialize character count
        noteCharCount.textContent = noteTextarea.value.length;

        // Client-side validation
        const form = document.getElementById('recommendationForm');
        form.addEventListener('submit', (e) => {
            const employeeSelect = document.getElementById('employeeSelect').value;
            const note = noteTextarea.value.trim();

            if (!employeeSelect || !note) {
                e.preventDefault();
                alert('Please fill out all required fields!');
            }
        });
    </script>
</body>
</html>
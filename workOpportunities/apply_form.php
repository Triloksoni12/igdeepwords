<?php
session_start();
include '../db.php';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch opportunity details based on the ID passed in the URL
    if (isset($_GET['opportunity_id'])) {
        $opportunity_id = $_GET['opportunity_id'];
        $stmt = $pdo->prepare("SELECT * FROM opportunities WHERE id = :id");
        $stmt->execute([':id' => $opportunity_id]);
        $opportunity = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        // Redirect if no opportunity ID is provided
        header("Location: workOpportunities.php");
        exit();
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?php echo htmlspecialchars($opportunity['title']); ?></title>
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
        
        .file-input-label {
            transition: all 0.3s ease;
        }
        
        .file-input-label:hover {
            transform: translateY(-2px);
            background: rgba(56, 189, 248, 0.1);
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
        
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
            50% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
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
            transition: all 0.3s ease;
        }
        
        .close-btn:hover {
            color: #38bdf8;
            transform: rotate(90deg);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .neon-text {
            background: linear-gradient(90deg, #38bdf8, #22d3ee);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
        <!-- Breadcrumb Navigation -->
        <div class="flex items-center space-x-2 mb-8 text-sm">
            <a href="../dashboard.php" class="breadcrumb-trail flex items-center text-blue-300 hover:text-white transition">
                <i class="fas fa-home mr-1"></i>Home
            </a>
            <span class="text-gray-400">></span>
            <a href="workOpportunities.php" class="breadcrumb-trail flex items-center text-blue-300 hover:text-white transition">
                <i class="fas fa-briefcase mr-1"></i>My Work Opportunities
            </a>
            <span class="text-gray-400">></span>
            <span class="breadcrumb-trail flex items-center text-white font-medium">
                <i class="fas fa-file-alt mr-1"></i>Apply for "<?php echo htmlspecialchars($opportunity['title']); ?>"
            </span>
        </div>

        <!-- Form Container -->
        <div class="max-w-2xl mx-auto">
            <!-- Form Header -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl md:text-4xl font-bold neon-text">
                    Apply for <span class="text-blue-300">"<?php echo htmlspecialchars($opportunity['title']); ?>"</span>
                </h1>
            </div>

            <!-- Glass Panel Form -->
            <div class="glass-panel glow-border rounded-xl p-6 md:p-8 mb-8 transition-all duration-300 hover:shadow-lg">
                <form id="applicationForm" action="submit_application.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="opportunity_id" value="<?php echo htmlspecialchars($opportunity['id']); ?>">
                    
                    <!-- Name Field -->
                    <div class="mb-6">
                        <label for="applicant_name" class="block text-sm font-medium text-gray-300 mb-1">Your Name</label>
                        <input type="text" id="applicant_name" name="applicant_name" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" placeholder="John Doe" required>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-6">
                        <label for="applicant_email" class="block text-sm font-medium text-gray-300 mb-1">Your Email</label>
                        <input type="email" id="applicant_email" name="applicant_email" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-blue-500 input-focus-effect transition" placeholder="john@example.com" required>
                    </div>

                    <!-- Resume Upload -->
                    <div class="mb-8">
                        <label for="resume" class="block text-sm font-medium text-gray-300 mb-2">Upload Resume</label>
                        <div class="file-input-label">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-600 rounded-lg cursor-pointer bg-gray-800 hover:bg-gray-700 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fas fa-cloud-upload-alt w-10 h-10 mb-3 text-gray-400"></i>
                                    <p class="mb-2 text-sm text-gray-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                    <p class="text-xs text-gray-500">PDF, DOC, DOCX (MAX. 5MB)</p>
                                </div>
                                <input id="resume" name="resume" type="file" class="hidden" accept=".pdf,.doc,.docx" required>
                            </label>
                        </div>
                        <div id="filePreview" class="mt-2 text-sm text-gray-300 hidden">
                            Selected file: <span id="fileName" class="font-medium"></span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" id="submitBtn" class="apply-btn px-8 py-3 rounded-lg font-medium text-white pulse-animation focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal-overlay">
        <div class="modal-content glass-panel glow-border rounded-xl p-8 max-w-md mx-4 text-center">
            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check w-10 h-10 text-white"></i>
            </div>
            <h3 class="text-2xl font-bold neon-text mb-2">Application Submitted!</h3>
            <p class="text-gray-300 mb-6">✅ Your application for <?php echo htmlspecialchars($opportunity['title']); ?> was submitted successfully!</p>
            <button id="closeModal" class="close-btn px-6 py-2 bg-blue-600 rounded-lg font-medium text-white hover:bg-blue-500 transition">
                Close
            </button>
        </div>
    </div>

    <script>
        // File input preview
        const resumeInput = document.getElementById('resume');
        const filePreview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');

        resumeInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                fileName.textContent = this.files[0].name;
                filePreview.classList.remove('hidden');
            } else {
                filePreview.classList.add('hidden');
            }
        });

        // Form submission
        const form = document.getElementById('applicationForm');
        const submitBtn = document.getElementById('submitBtn');
        const successModal = document.getElementById('successModal');
        const closeModal = document.getElementById('closeModal');

        form.addEventListener('submit', function(e) {
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <i class="fas fa-spinner fa-spin mr-2"></i>
                Processing...
            `;
            // Form submits to submit_application.php; modal shown by server response if needed
        });

        // Close modal
        closeModal.addEventListener('click', function() {
            successModal.classList.remove('active');
        });

        // Note: Success modal is hidden by default and should be triggered by submit_application.php redirect with a query param if needed
    </script>
</body>
</html>
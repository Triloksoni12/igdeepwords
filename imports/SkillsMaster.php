<?php
ob_start();

include('../header.php');
include('../db.php');

$maxSkillNameLength = 50;
$maxDepartmentCodeLength = 15;
$maxSkillCategoryLength = 50;

$successMessage = isset($_SESSION['successMessage']) ? $_SESSION['successMessage'] : "";
$errorMessage = isset($_SESSION['errorMessages']) ? implode('<br>', $_SESSION['errorMessages']) : "";
unset($_SESSION['successMessage']);
unset($_SESSION['errorMessages']);

$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$sortColumn = isset($_GET['sort']) ? $_GET['sort'] : 'department_code';
$sortOrder = isset($_GET['order']) ? $_GET['order'] : 'ASC';

$validSortColumns = ['department_code', 'skill_category', 'skill_name', 'created_at'];
if (!in_array($sortColumn, $validSortColumns)) {
    $sortColumn = 'department_code';
}
$sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';

$totalQuery = "SELECT COUNT(*) as total FROM skills";
$totalResult = mysqli_query($con, $totalQuery);
if (!$totalResult) {
    $_SESSION['errorMessages'] = ["Database error: " . mysqli_error($con)];
    header("Location: error.php");
    exit;
}
$totalRow = mysqli_fetch_assoc($totalResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $perPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Master</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.11.4/dist/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            overflow-x: hidden;
            min-height: 100vh;
            grid-row: 2;
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hover-glow:hover {
            box-shadow: 0 0 15px rgba(96, 165, 250, 0.7);
            transition: box-shadow 0.3s ease;
        }

        .file-upload-area {
            border: 2px dashed rgba(148, 163, 184, 0.3);
            transition: all 0.3s ease;
        }

        .file-upload-area:hover {
            border-color: rgba(96, 165, 250, 0.7);
            background: rgba(30, 41, 59, 0.5);
        }

        .file-upload-area.dragover {
            border-color: rgba(96, 165, 250, 1);
            background: rgba(30, 41, 59, 0.7);
        }

        .pagination-btn {
            transition: all 0.3s ease;
        }

        .pagination-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(96, 165, 250, 0.3);
        }

        .pagination-btn.active {
            background: rgba(96, 165, 250, 0.2);
            border: 1px solid rgba(96, 165, 250, 0.5);
        }

        .table-row {
            transition: all 0.3s ease;
        }

        .table-row[style*="display: none"] {
            display: none !important;
        }

        .table-row:hover {
            background: rgba(51, 65, 85, 0.5);
            transform: translateX(5px);
        }

        .container {
            grid-column: 2;
            padding: min(30px, 7%);
            overflow-y: auto;
        }

        #threejs-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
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

        .rotate-animation {
            transition: transform 0.3s ease;
        }

        .rotate-animation:hover {
            transform: rotate(180deg);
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

        .alert-success {
            background-color: rgba(22, 163, 74, 0.8);
            border-color: rgba(22, 163, 74, 0.9);
        }

        .alert-danger {
            background-color: rgba(220, 38, 38, 0.8);
            border-color: rgba(220, 38, 38, 0.9);
        }

        #importButton:disabled {
            background-color: #6b7280;
            cursor: not-allowed;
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
                        <i class="fas fa-upload mr-1"></i> Import
                    </a>
                    <span class="breadcrumb-item font-semibold text-blue-300">
                        <i class="fas fa-cogs mr-1"></i> Skill Master
                    </span>
                </div>
            </div>
            <h1 class="text-3xl font-bold mt-4">Skill Master</h1>
            <p class="text-slate-300 mt-2">Upload and manage your skill data</p>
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

        <!-- Import Card Section -->
        <div class="glass-card rounded-xl p-6 mb-8 floating-card relative overflow-hidden fade-in">
            <form id="importForm" enctype="multipart/form-data" method="POST">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- File Upload -->
                    <div class="glass-card rounded-lg p-6 flex flex-col items-center justify-center hover-glow transition-all hover:-translate-y-1 file-upload-area" id="fileUploadArea">
                        <i class="fas fa-cloud-upload-alt text-4xl text-blue-400 mb-4" id="uploadIcon"></i>
                        <p class="text-center mb-3" id="uploadText">Drag & drop your file here</p>
                        <p class="text-sm text-slate-400 mb-4">or</p>
                        <label for="fileInput" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg cursor-pointer transition-colors">
                            Browse Files
                        </label>
                        <input type="file" name="importFile" id="fileInput" class="hidden" accept=".csv,.xlsx,.xls">
                        <p class="text-xs text-slate-400 mt-4">Supports: CSV, XLSX (Max 5MB)</p>
                    </div>

                    <!-- Import Button -->
                    <div class="glass-card rounded-lg p-6 flex flex-col items-center justify-center hover-glow transition-all hover:-translate-y-1">
                        <i class="fas fa-database text-4xl text-purple-400 mb-4"></i>
                        <p class="text-center mb-4">Ready to import your data</p>
                        <button type="submit" id="importButton" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg transition-all pulse-animation font-semibold" disabled>
                            <i class="fas fa-upload mr-2"></i>Import Skills
                        </button>
                    </div>

                    <!-- Download Format -->
                    <div class="glass-card rounded-lg p-6 flex flex-col items-center justify-center hover-glow transition-all hover:-translate-y-1">
                        <i class="fas fa-file-download text-4xl text-green-400 mb-4"></i>
                        <p class="text-center mb-4">Download the template file</p>
                        <a href="../downloadfiles/skills_template.xlsx" download class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition-all">
                            <i class="fas fa-download mr-2"></i>Download Format
                        </a>
                        <p class="text-xs text-slate-400 mt-4">Includes required format</p>
                    </div>
                </div>
            </form>
        </div>

        <!-- Instructions Panel -->
        <div class="glass-card rounded-xl p-6 mb-8 overflow-hidden fade-in">
            <div class="flex justify-between items-center cursor-pointer" id="instructionsToggle">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-info-circle mr-3 text-cyan-400"></i>
                    Import Instructions
                </h2>
                <i class="fas fa-chevron-down text-slate-400 transition-transform duration-300" id="instructionsIcon"></i>
            </div>
            <div class="mt-4 text-slate-300 hidden" id="instructionsContent">
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <span class="bg-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-3 mt-1">1</span>
                        <span>Departments master should always be imported prior to importing the skills master data.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-3 mt-1">2</span>
                        <span>Skill Category values must match one of: Technical, Behavioural, Knowledge.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-3 mt-1">3</span>
                        <span>Department code for each skill must exist in the system.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-blue-600 rounded-full w-5 h-5 flex items-center justify-center text-xs mr-3 mt-1">4</span>
                        <span>All fields are mandatory except Skill Definition.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Skill Table -->
        <div class="glass-card rounded-xl p-6 mb-8 overflow-hidden fade-in">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-table mr-3 text-emerald-400"></i>
                    Skill List
                </h2>
                <div class="flex items-center">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Search skills..." class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        <i class="fas fa-search absolute left-3 top-3 text-slate-400"></i>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-700 text-slate-300">
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?sort=department_code&order=<?= ($sortColumn == 'department_code' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="flex items-center">
                                    Department Code
                                    <i class="fas <?= ($sortColumn == 'department_code') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?sort=skill_category&order=<?= ($sortColumn == 'skill_category' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="flex items-center">
                                    Skill Category
                                    <i class="fas <?= ($sortColumn == 'skill_category') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?sort=skill_name&order=<?= ($sortColumn == 'skill_name' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="flex items-center">
                                    Skill Name
                                    <i class="fas <?= ($sortColumn == 'skill_name') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-left cursor-pointer hover:text-blue-400">
                                <a href="?sort=created_at&order=<?= ($sortColumn == 'created_at' && $sortOrder == 'ASC') ? 'DESC' : 'ASC'; ?>" class="flex items-center">
                                    Created At
                                    <i class="fas <?= ($sortColumn == 'created_at') ? ($sortOrder == 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort'; ?> ml-2 text-xs rotate-animation"></i>
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <?php
                        $query = "SELECT s.department_code, sc.category_name AS skill_category, s.skill_name, s.created_at 
                                FROM skills s
                                JOIN skill_category sc ON s.skill_category_name = sc.category_id
                                ORDER BY $sortColumn $sortOrder 
                                LIMIT $perPage OFFSET $offset";
                        $result = mysqli_query($con, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr class="table-row">';
                                echo '<td class="py-4 px-4">' . htmlspecialchars($row['department_code']) . '</td>';
                                echo '<td class="py-4 px-4">' . htmlspecialchars($row['skill_category']) . '</td>';
                                echo '<td class="py-4 px-4">' . htmlspecialchars($row['skill_name']) . '</td>';
                                echo '<td class="py-4 px-4">' . htmlspecialchars($row['created_at']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr class="no-results"><td colspan="4" class="py-4 px-4 text-center">No skills found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex justify-between items-center mt-6">
                <div class="text-sm text-slate-400">
                    Showing <?= ($offset + 1) ?> to <?= min($offset + $perPage, $totalRecords) ?> of <?= $totalRecords ?> entries
                </div>
                <div class="flex space-x-2">
                    <a href="?page=<?= max($page - 1, 1); ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>" class="pagination-btn bg-slate-800 hover:bg-slate-700 text-white w-10 h-10 rounded-lg flex items-center justify-center <?= ($page <= 1) ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&sort=<?= $sortColumn ?>&order=<?= $sortOrder; ?>" class="pagination-btn bg-slate-800 hover:bg-slate-700 text-white w-10 h-10 rounded-lg flex items-center justify-center <?= ($i === $page) ? 'active' : ''; ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    <a href="?page=<?= min($page + 1, $totalPages); ?>&sort=<?= $sortColumn; ?>&order=<?= $sortOrder; ?>" class="pagination-btn bg-slate-800 hover:bg-slate-700 text-white w-10 h-10 rounded-lg flex items-center justify-center <?= ($page >= $totalPages) ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Three.js Background Animation
            const container = document.getElementById('threejs-container');
            if (container && typeof THREE !== 'undefined') {
                const scene = new THREE.Scene();
                const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
                const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
                renderer.setSize(window.innerWidth, window.innerHeight);
                container.appendChild(renderer.domElement);
                const particlesGeometry = new THREE.BufferGeometry();
                const particleCount = 500;
                const posArray = new Float32Array(particleCount * 3);
                for (let i = 0; i < particleCount * 3; i++) {
                    posArray[i] = (Math.random() - 0.5) * 10;
                }
                particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
                const particlesMaterial = new THREE.PointsMaterial({
                    size: 0.02,
                    color: 0x3b82f6,
                    transparent: true,
                    opacity: 0.8
                });
                const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
                scene.add(particlesMesh);
                camera.position.z = 3;
                function animate() {
                    requestAnimationFrame(animate);
                    particlesMesh.rotation.x += 0.0005;
                    particlesMesh.rotation.y += 0.0005;
                    renderer.render(scene, camera);
                }
                animate();
                window.addEventListener('resize', function() {
                    camera.aspect = window.innerWidth / window.innerHeight;
                    camera.updateProjectionMatrix();
                    renderer.setSize(window.innerWidth, window.innerHeight);
                });
                document.addEventListener('mousemove', function(e) {
                    const x = e.clientX / window.innerWidth;
                    const y = e.clientY / window.innerHeight;
                    particlesMesh.rotation.x = y * 0.1;
                    particlesMesh.rotation.y = x * 0.1;
                });
            } else {
                console.warn('Three.js container or library not found. Skipping animation.');
            }

            // File upload interactions
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileInput = document.getElementById('fileInput');
            const uploadIcon = document.getElementById('uploadIcon');
            const uploadText = document.getElementById('uploadText');
            const importButton = document.getElementById('importButton');
            const importForm = document.getElementById('importForm');

            if (!fileUploadArea || !fileInput || !uploadIcon || !uploadText || !importButton || !importForm) {
                console.error('One or more DOM elements are missing:', {
                    fileUploadArea, fileInput, uploadIcon, uploadText, importButton, importForm
                });
                alert('Page setup error. Please contact support.');
                return;
            }

            fileUploadArea.addEventListener('click', function(e) {
                if (!e.target.closest('label')) {
                    console.log('File upload area clicked, triggering file input');
                    fileInput.click();
                }
            });

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                fileUploadArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                fileUploadArea.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                fileUploadArea.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                fileUploadArea.classList.add('dragover');
            }

            function unhighlight() {
                fileUploadArea.classList.remove('dragover');
            }

            fileUploadArea.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                console.log('Files dropped:', files);
                if (files.length) {
                    fileInput.files = files;
                    handleFiles(files);
                }
            }

            fileInput.addEventListener('change', function() {
                console.log('File input changed:', this.files);
                handleFiles(this.files);
            });

            function handleFiles(files) {
                if (files.length) {
                    const fileName = files[0].name;
                    const validExtensions = ['csv', 'xlsx', 'xls'];
                    const fileExtension = fileName.split('.').pop().toLowerCase();
                    if (!validExtensions.includes(fileExtension)) {
                        alert('Invalid file type. Please upload a CSV, XLSX, or XLS file.');
                        fileInput.value = '';
                        resetUploadUI();
                        return;
                    }
                    if (files[0].size > 5 * 1024 * 1024) {
                        alert('File size exceeds 5MB limit.');
                        fileInput.value = '';
                        resetUploadUI();
                        return;
                    }
                    console.log('Valid file selected:', fileName);
                    uploadIcon.classList.remove('fa-cloud-upload-alt', 'text-blue-400');
                    uploadIcon.classList.add('fa-file-alt', 'text-green-400');
                    uploadText.textContent = fileName;
                    importButton.disabled = false;
                } else {
                    resetUploadUI();
                }
            }

            function resetUploadUI() {
                console.log('Resetting upload UI');
                uploadIcon.classList.remove('fa-file-alt', 'text-green-400');
                uploadIcon.classList.add('fa-cloud-upload-alt', 'text-blue-400');
                uploadText.textContent = 'Drag & drop your file here';
                importButton.disabled = true;
                fileInput.value = '';
            }

            importForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!fileInput.files.length) {
                    alert('Please select a file to import.');
                    return;
                }
                console.log('Import form submitted, processing file');
                processFile(fileInput.files[0]);
            });

            function processFile(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    try {
                        if (typeof XLSX === 'undefined') {
                            throw new Error('SheetJS library not loaded');
                        }
                        const data = new Uint8Array(e.target.result);
                        const workbook = XLSX.read(data, { type: 'array' });
                        const worksheet = workbook.Sheets[workbook.SheetNames[0]];
                        const jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1 });
                        console.log('Parsed JSON Data:', jsonData);

                        // Validate headers
                        const expectedHeaders = ['Department Code', 'Skill Category', 'Skill Name', 'Skill Definition'];
                        if (JSON.stringify(jsonData[0]) !== JSON.stringify(expectedHeaders)) {
                            alert('Invalid headers. Expected: ' + expectedHeaders.join(', '));
                            resetUploadUI();
                            return;
                        }

                        // Validate data
                        const rows = jsonData.slice(1).filter(row => row.some(cell => cell != null && cell !== ''));
                        console.log('Filtered Rows:', rows);
                        if (rows.length === 0) {
                            alert('No valid data found in the file');
                            resetUploadUI();
                            return;
                        }

                        // Validate each row
                        const validCategories = ['technical', 'behavioural', 'knowledge'];
                        for (let i = 0; i < rows.length; i++) {
                            const row = rows[i];
                            if (!row[0] || !row[1] || !row[2]) {
                                alert(`Row ${i + 2}: Missing Department Code, Skill Category, or Skill Name`);
                                resetUploadUI();
                                return;
                            }
                            const skillCategory = String(row[1]).toLowerCase();
                            if (!validCategories.includes(skillCategory)) {
                                alert(`Row ${i + 2}: Invalid Skill Category. Must be one of: Technical, Behavioural, Knowledge`);
                                resetUploadUI();
                                return;
                            }
                            // Normalize category case for server
                            rows[i][1] = skillCategory.charAt(0).toUpperCase() + skillCategory.slice(1);
                        }

                        // Dynamic import URL
                        const importUrl = window.location.pathname.includes('admin') 
                            ? 'imports2.php' 
                            : '/imports/imports2.php';
                        console.log('Fetch URL:', importUrl);

                        console.log('Sending data to server:', rows);
                        fetch(importUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ rows, type: 'skill' })
                        })
                        .then(response => {
                            console.log('Response status:', response.status);
                            console.log('Response headers:', [...response.headers.entries()]);
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.text();
                        })
                        .then(text => {
                            console.log('Raw Server Response:', text);
                            try {
                                const result = JSON.parse(text);
                                console.log('Parsed Server Response:', result);
                                if (result.success) {
                                    alert(result.message);
                                } else {
                                    console.error('Import errors:', result.message);
                                    alert('Import failed: ' + result.message);
                                }
                            } catch (e) {
                                console.error('JSON Parse Error:', e, 'Raw Response:', text);
                                alert('Server response error: Invalid JSON');
                            }
                            window.location.reload();
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            alert('Error during import: ' + error.message);
                            window.location.reload();
                        });
                    } catch (err) {
                        console.error('File processing error:', err);
                        alert('Error processing file: ' + err.message);
                        resetUploadUI();
                    }
                };
                reader.onerror = function(e) {
                    console.error('File reader error:', e);
                    alert('Error reading file');
                    resetUploadUI();
                };
                reader.readAsArrayBuffer(file);
            }

            // Instructions panel toggle
            const instructionsToggle = document.getElementById('instructionsToggle');
            const instructionsContent = document.getElementById('instructionsContent');
            const instructionsIcon = document.getElementById('instructionsIcon');

            instructionsToggle.addEventListener('click', function() {
                instructionsContent.classList.toggle('hidden');
                instructionsIcon.classList.toggle('rotate-180');
                if (instructionsContent.classList.contains('hidden')) {
                    gsap.to(instructionsContent, { height: 0, duration: 0.3, ease: "power1.inOut" });
                } else {
                    gsap.from(instructionsContent, { height: 0, duration: 0.3, ease: "power1.inOut" });
                }
            });

            // GSAP animations for table rows
            gsap.from(".table-row", {
                opacity: 1,
                y: 20,
                duration: 0.5,
                stagger: 0.1,
                ease: "power2.out",
                delay: 0.3
            });

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const tableRows = document.querySelectorAll('.table-row');
            const noResultsRow = document.querySelector('.no-results');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.trim().toLowerCase();
                let visibleRows = 0;

                tableRows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    const rowText = Array.from(cells)
                        .map(cell => cell.textContent.toLowerCase())
                        .join(' ');
                    if (searchTerm === '' || rowText.includes(searchTerm)) {
                        row.style.display = '';
                        visibleRows++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (noResultsRow) {
                    noResultsRow.style.display = visibleRows > 0 ? 'none' : '';
                }
            });
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>
<?php
// Start output buffering at the very beginning
ob_start();

include '../db.php';

// Handle AJAX requests
if (isset($_GET['action'])) {
    // Set JSON header and prevent caching
    header('Content-Type: application/json');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    try {
        $response = [];
        
        switch ($_GET['action']) {
            case 'get_skills':
                $sql = "SELECT DISTINCT skill_name FROM rate_proficiency ORDER BY skill_name";
                $result = $con->query($sql);
                
                if (!$result) {
                    throw new Exception("Database error: " . $con->error);
                }
                
                $data = [];
                while ($row = $result->fetch_assoc()) {
                    $data[] = $row['skill_name'];
                }
                
                $response = [ $data ];
                break;
                
            case 'get_comparison':
                $skill_name = $_GET['skill_name'] ?? '';
                if (empty($skill_name)) {
                    throw new Exception("Skill name is required");
                }

                $sql = "SELECT 
                    d.department_name,
                    AVG(
                        CASE 
                            WHEN rp.proficiency_level = 'Beginner' THEN 1
                            WHEN rp.proficiency_level = 'Intermediate' THEN 2
                            WHEN rp.proficiency_level = 'Advanced' THEN 3
                            WHEN rp.proficiency_level = 'Expert' THEN 4
                            ELSE 0
                        END
                    ) AS avg_proficiency,
                    GROUP_CONCAT(CONCAT(e.first_name, ' ', e.last_name)) AS employees
                FROM 
                    employee e
                INNER JOIN 
                    rate_proficiency rp ON rp.employee_code = e.employee_code
                INNER JOIN 
                    department d ON d.department_code = e.department_code
                WHERE 
                    rp.skill_name = ?
                GROUP BY 
                    d.department_name";

                $stmt = $con->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Failed to prepare SQL: " . $con->error);
                }

                $stmt->bind_param("s", $skill_name);
                if (!$stmt->execute()) {
                    throw new Exception("Query execution failed: " . $stmt->error);
                }

                $result = $stmt->get_result();
                $data = [];
                while ($row = $result->fetch_assoc()) {
                    $row['employees'] = explode(',', $row['employees']);
                    $data[] = $row;
                }

                $response = [
                    'success' => true,
                    'data' => $data
                ];
                break;
                
            case 'get_top_performers':
                $skill_name = $_GET['skill_name'] ?? '';
                if (empty($skill_name)) {
                    throw new Exception("Skill name is required");
                }

                $sql = "SELECT 
                    CONCAT(e.first_name, ' ', e.last_name) AS name,
                    d.department_name AS department,
                    CASE 
                        WHEN rp.proficiency_level = 'Beginner' THEN 1
                        WHEN rp.proficiency_level = 'Intermediate' THEN 2
                        WHEN rp.proficiency_level = 'Advanced' THEN 3
                        WHEN rp.proficiency_level = 'Expert' THEN 4
                        ELSE 0
                    END AS proficiency
                FROM 
                    employee e
                INNER JOIN 
                    rate_proficiency rp ON rp.employee_code = e.employee_code
                INNER JOIN 
                    department d ON d.department_code = e.department_code
                WHERE 
                    rp.skill_name = ?
                ORDER BY 
                    proficiency DESC
                LIMIT 3";

                $stmt = $con->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Failed to prepare SQL: " . $con->error);
                }

                $stmt->bind_param("s", $skill_name);
                if (!$stmt->execute()) {
                    throw new Exception("Query execution failed: " . $stmt->error);
                }

                $result = $stmt->get_result();
                $data = [];
                while ($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }

                $response = [
                    'success' => true,
                    'data' => $data
                ];
                break;
                
            default:
                throw new Exception("Invalid action specified");
        }
        
        // Clean output buffer and send JSON response
        ob_end_clean();
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
        
    } catch (Exception $e) {
        // Clean output buffer and send error response
        ob_end_clean();
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
        exit;
    }
}

// If not an AJAX request, continue with normal page rendering
ob_end_flush();
include '../header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Comparison Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --bg-primary: #0f172a;
            --border-primary: rgba(148, 163, 184, 0.2);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: #e2e8f0;
        }
        
        .glass-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-primary);
            border-radius: 12px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .chart-container {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.1) 0%, rgba(15, 23, 42, 0.5) 100%);
            transition: opacity 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            height: 400px;
            width: 100%;
        }
        
        .chart-container.loading {
            opacity: 0.5;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.2) 0%, rgba(15, 23, 42, 0.7) 100%);
        }
        
        .select-box {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #e2e8f0;
        }
        
        .select-box:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2);
        }
        
        .animate-glow {
            animation: glow 2s ease-in-out infinite alternate;
        }
        
        @keyframes glow {
            from { box-shadow: 0 0 5px rgba(56, 189, 248, 0.2); }
            to { box-shadow: 0 0 20px rgba(56, 189, 248, 0.4); }
        }
        
        .proficiency-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .proficiency-badge.beginner {
            background-color: rgba(254, 243, 199, 0.2);
            color: #fef3c7;
            border: 1px solid rgba(254, 243, 199, 0.3);
        }
        
        .proficiency-badge.intermediate {
            background-color: rgba(219, 234, 254, 0.2);
            color: #dbeafe;
            border: 1px solid rgba(219, 234, 254, 0.3);
        }
        
        .proficiency-badge.advanced {
            background-color: rgba(220, 252, 231, 0.2);
            color: #dcfce7;
            border: 1px solid rgba(220, 252, 231, 0.3);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        .breadcrumb-item:not(:last-child)::after {
            content: ">";
            margin: 0 8px;
            color: #94a3b8;
        }
        
        .loading-spinner {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .chart-type-btn {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--border-primary);
            color: #e2e8f0;
            transition: all 0.2s ease;
        }
        
        .chart-type-btn:hover {
            background: rgba(56, 189, 248, 0.2);
            border-color: #38bdf8;
        }
        
        .chart-type-btn.active {
            background: rgba(56, 189, 248, 0.3);
            border-color: #38bdf8;
            color: #38bdf8;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.3);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.5);
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-sky-400 mb-2">Skill Gap Analysis</h1>
            <div class="flex items-center text-slate-300 breadcrumbs">
                <span class="breadcrumb-item"><a href="#" class="hover:text-sky-400">Home</a></span>
                <span class="breadcrumb-item"><a href="#" class="hover:text-sky-400">Skill Gap Reports</a></span>
                <span class="breadcrumb-item font-medium text-sky-400">Skills Comparison</span>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <div class="glass-card p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                <h2 class="text-xl font-semibold text-slate-200 mb-4 md:mb-0">Department Skill Comparison</h2>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Chart Type Selector -->
                    <div class="flex items-center space-x-1 bg-slate-800/50 rounded-lg p-1">
                        <button type="button" class="chart-type-btn active px-3 py-1 rounded-md text-sm" data-type="bar">
                            <i class="fas fa-chart-bar mr-1"></i> Bar
                        </button>
                        <button type="button" class="chart-type-btn px-3 py-1 rounded-md text-sm" data-type="line">
                            <i class="fas fa-chart-line mr-1"></i> Line
                        </button>
                        <button type="button" class="chart-type-btn px-3 py-1 rounded-md text-sm" data-type="pie">
                            <i class="fas fa-chart-pie mr-1"></i> Pie
                        </button>
                        <button type="button" class="chart-type-btn px-3 py-1 rounded-md text-sm" data-type="radar">
                            <i class="fas fa-chart-radar mr-1"></i> Radar
                        </button>
                    </div>
                    
                    <!-- Skill Selector -->
                    <div class="relative">
                        <select id="skillSelect" class="select-box appearance-none w-full sm:w-64 py-2 px-4 pr-8 rounded-lg leading-tight focus:outline-none">
                            <option value="" selected disabled>Select a skill...</option>
                            <!-- Options will be populated by JavaScript -->
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-400">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Chart Container -->
            <div class="chart-container">
                <div id="loadingSpinner" class="loading-spinner">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-sky-500"></div>
                </div>
                <canvas id="skillComparisonChart"></canvas>
            </div>
            
            <!-- No Data Message -->
            <div id="noDataMessage" class="hidden text-center py-12">
                <i class="fas fa-chart-bar text-4xl text-slate-600 mb-4"></i>
                <h3 class="text-xl font-medium text-slate-400 mb-2">No Data Available</h3>
                <p class="text-slate-500">Select a skill from the dropdown to view department comparisons.</p>
            </div>
        </div>
        
        <!-- Top Performers Section -->
        <div id="topPerformersSection" class="hidden glass-card p-6">
            <h2 class="text-xl font-semibold text-slate-200 mb-6">Top Performers</h2>
            <div id="topPerformersGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Top performers will be populated here -->
            </div>
        </div>
    </div>

    <script>
        // Global chart reference
        let skillComparisonChart = null;
        let currentChartType = 'bar';
        let currentSkill = '';
        
        function populateSkillDropdown() {
    const skillSelect = $('#skillSelect');
    
    $.ajax({
        url: 'skills_comp.php?action=get_skills',
        dataType: 'json',
        contentType: 'application/json',
        success: function(response) {
            // Clear existing options except the first one
            skillSelect.find('option:not(:first)').remove();
            
            // Check if response is valid
            if (!response) {
                console.error('Empty response received');
                showError('No data received from server');
                return;
            }
            
            // Handle error response
            if (response.error) {
                console.error('Server error:', response.error);
                showError(response.error);
                return;
            }
            
            // Ensure response is an array
            if (!Array.isArray(response)) {
                console.error('Expected array but got:', typeof response, response);
                showError('Invalid data format');
                return;
            }
            
            // Add skills to dropdown
            response.forEach(skill => {
                skillSelect.append($('<option>', {
                    value: skill,
                    text: skill
                }));
            });
        },
        error: function(xhr, status, error) {
            let errorMsg = "Failed to load skills";
            
            // Try to get more detailed error info
            if (xhr.responseText) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.error) errorMsg = response.error;
                } catch (e) {
                    // If we can't parse as JSON, show first 100 chars of raw response
                    errorMsg += `. Server response: ${xhr.responseText.substring(0, 100)}...`;
                }
            }
            
            console.error('AJAX Error:', status, error, xhr.responseText);
            showError(errorMsg);
        }
    });
}

        $(document).ready(function() {
            // Populate skill dropdown
            populateSkillDropdown();
            
            // Set up event listener for skill selection
            $('#skillSelect').change(function() {
                const selectedSkill = $(this).val();
                if (selectedSkill) {
                    currentSkill = selectedSkill;
                    fetchAndRenderChart(selectedSkill);
                }
            });
            
            // Set up event listeners for chart type buttons
            $('.chart-type-btn').click(function() {
                const chartType = $(this).data('type');
                if (chartType !== currentChartType) {
                    // Update active button
                    $('.chart-type-btn').removeClass('active');
                    $(this).addClass('active');
                    
                    // Update chart type
                    currentChartType = chartType;
                    
                    // Re-render chart if we have data
                    if (currentSkill) {
                        fetchAndRenderChart(currentSkill);
                    }
                }
            });
        });
        
       
        
        function fetchAndRenderChart(skillName) {
            showLoading(true);
            
            // Fetch comparison data
            $.get(`skills_comp.php?action=get_comparison&skill_name=${encodeURIComponent(skillName)}`, function(data) {
                if (data.error) {
                    showError(data.error);
                    return;
                }
                
                if (data.length === 0) {
                    showNoData();
                    return;
                }
                
                renderChart(data, skillName);
                
                // Fetch top performers
                $.get(`skills_comp.php?action=get_top_performers&skill_name=${encodeURIComponent(skillName)}`, function(performers) {
                    if (performers.error) {
                        console.error("Failed to load top performers:", performers.error);
                        renderTopPerformers([], skillName);
                    } else {
                        renderTopPerformers(performers, skillName);
                    }
                });
                
            }).fail(function() {
                showError("Failed to load comparison data");
            }).always(function() {
                showLoading(false);
            });
        }
        
        function renderChart(data, skillName) {
            // Hide no data message
            $('#noDataMessage').addClass('hidden');
            $('#topPerformersSection').removeClass('hidden');
            
            // Prepare chart data
            const departments = data.map(item => item.department_name);
            const proficiencies = data.map(item => item.avg_proficiency);
            const employeeCounts = data.map(item => item.employees.length);
            
            // Generate colors based on proficiency
            const backgroundColors = proficiencies.map(prof => {
                const hue = Math.floor(prof * 25); // 0-100 hue range for 0-4 proficiency
                return `hsla(${hue}, 80%, 60%, 0.7)`;
            });
            
            const borderColors = proficiencies.map(prof => {
                const hue = Math.floor(prof * 25);
                return `hsla(${hue}, 80%, 40%, 1)`;
            });
            
            // Get canvas context
            const ctx = document.getElementById('skillComparisonChart').getContext('2d');
            
            // Destroy previous chart if it exists
            if (skillComparisonChart) {
                skillComparisonChart.destroy();
            }
            
            // Common chart options
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            afterLabel: function(context) {
                                const index = context.dataIndex;
                                const employees = data[index].employees;
                                return `Employees: ${employees.join(', ')}`;
                            }
                        }
                    },
                    legend: {
                        display: currentChartType === 'pie' || currentChartType === 'radar',
                        labels: {
                            color: '#e2e8f0'
                        }
                    },
                    title: {
                        display: true,
                        text: `Department Comparison: ${skillName}`,
                        font: {
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#e2e8f0'
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            };
            
            // Scale options for non-pie charts
            if (currentChartType !== 'pie') {
                commonOptions.scales = {
                    y: {
                        beginAtZero: true,
                        max: 4,
                        title: {
                            display: true,
                            text: 'Proficiency Level (0-4)',
                            font: {
                                weight: 'bold'
                            },
                            color: '#e2e8f0'
                        },
                        ticks: {
                            color: '#94a3b8'
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Departments',
                            font: {
                                weight: 'bold'
                            },
                            color: '#e2e8f0'
                        },
                        ticks: {
                            color: '#94a3b8'
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)'
                        }
                    }
                };
                
                if (currentChartType === 'radar') {
                    commonOptions.scales.r = {
                        angleLines: {
                            color: 'rgba(148, 163, 184, 0.2)'
                        },
                        pointLabels: {
                            color: '#e2e8f0'
                        },
                        ticks: {
                            backdropColor: 'rgba(15, 23, 42, 0.8)',
                            color: '#94a3b8'
                        }
                    };
                }
            }
            
            // Create new chart based on selected type
            switch(currentChartType) {
                case 'bar':
                    skillComparisonChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: departments,
                            datasets: [{
                                label: `Average Proficiency (${skillName})`,
                                data: proficiencies,
                                backgroundColor: backgroundColors,
                                borderColor: borderColors,
                                borderWidth: 1,
                                hoverBackgroundColor: borderColors,
                                hoverBorderWidth: 2
                            }]
                        },
                        options: commonOptions
                    });
                    break;
                    
                case 'line':
                    skillComparisonChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: departments,
                            datasets: [{
                                label: `Average Proficiency (${skillName})`,
                                data: proficiencies,
                                backgroundColor: 'rgba(56, 189, 248, 0.1)',
                                borderColor: 'rgba(56, 189, 248, 0.8)',
                                borderWidth: 2,
                                pointBackgroundColor: borderColors,
                                pointBorderColor: '#fff',
                                pointHoverRadius: 6,
                                pointHoverBorderWidth: 2,
                                tension: 0.3,
                                fill: true
                            }]
                        },
                        options: commonOptions
                    });
                    break;
                    
                case 'pie':
                    skillComparisonChart = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: departments,
                            datasets: [{
                                data: proficiencies,
                                backgroundColor: backgroundColors,
                                borderColor: 'rgba(15, 23, 42, 0.8)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            ...commonOptions,
                            plugins: {
                                ...commonOptions.plugins,
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.raw || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = Math.round((value / total) * 100);
                                            return `${label}: ${value} (${percentage}%)`;
                                        },
                                        afterLabel: function(context) {
                                            const index = context.dataIndex;
                                            const employees = data[index].employees;
                                            return `Employees: ${employees.join(', ')}`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                    break;
                    
                case 'radar':
                    skillComparisonChart = new Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: departments,
                            datasets: [{
                                label: `Average Proficiency (${skillName})`,
                                data: proficiencies,
                                backgroundColor: 'rgba(56, 189, 248, 0.2)',
                                borderColor: 'rgba(56, 189, 248, 0.8)',
                                pointBackgroundColor: 'rgba(56, 189, 248, 0.8)',
                                pointBorderColor: '#fff',
                                pointHoverRadius: 6,
                                pointHoverBorderWidth: 2,
                                borderWidth: 2
                            }]
                        },
                        options: commonOptions
                    });
                    break;
            }
        }
        
        function renderTopPerformers(performers, skillName) {
            const container = $('#topPerformersGrid');
            container.empty();
            
            if (performers.length === 0) {
                container.html(`
                    <div class="col-span-full text-center py-8">
                        <i class="fas fa-user-tie text-3xl text-slate-600 mb-2"></i>
                        <p class="text-slate-500">No top performers data available for ${skillName}</p>
                    </div>
                `);
                return;
            }
            
            performers.forEach(performer => {
                const proficiencyPercent = (performer.proficiency / 4) * 100;
                let proficiencyClass = 'beginner';
                if (performer.proficiency >= 2) proficiencyClass = 'intermediate';
                if (performer.proficiency >= 3) proficiencyClass = 'advanced';
                
                container.append(`
                    <div class="glass-card p-4 border border-slate-700 hover:border-sky-500 transition-colors fade-in">
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 rounded-full bg-sky-900/30 flex items-center justify-center text-sky-400 font-bold mr-3">
                                ${performer.name.split(' ').map(n => n[0]).join('')}
                            </div>
                            <div>
                                <h3 class="font-medium text-slate-200">${performer.name}</h3>
                                <p class="text-sm text-slate-400">${performer.department}</p>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-slate-300">${skillName}</span>
                                <span class="text-slate-400">${performer.proficiency.toFixed(1)}/4.0</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-2.5">
                                <div class="bg-sky-500 h-2.5 rounded-full" style="width: ${proficiencyPercent}%"></div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="proficiency-badge ${proficiencyClass}">
                                ${proficiencyClass.charAt(0).toUpperCase() + proficiencyClass.slice(1)}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-900/30 text-sky-400">
                                Top Performer
                            </span>
                        </div>
                    </div>
                `);
            });
        }
        
        function showLoading(show) {
            if (show) {
                $('#loadingSpinner').css('display', 'block');
                $('.chart-container').addClass('loading');
            } else {
                $('#loadingSpinner').css('display', 'none');
                $('.chart-container').removeClass('loading');
            }
        }
        
        function showNoData() {
            // Destroy chart if it exists
            if (skillComparisonChart) {
                skillComparisonChart.destroy();
                skillComparisonChart = null;
            }
            
            // Show no data message
            $('#noDataMessage').removeClass('hidden');
            $('#topPerformersSection').addClass('hidden');
        }
        
        function showError(message = 'An error occurred while fetching data') {
            // Destroy chart if it exists
            if (skillComparisonChart) {
                skillComparisonChart.destroy();
                skillComparisonChart = null;
            }
            
            // Show error message
            $('#noDataMessage').removeClass('hidden');
            $('#noDataMessage h3').text('Error Loading Data');
            $('#noDataMessage p').text(message);
            $('#topPerformersSection').addClass('hidden');
        }
    </script>
</body>
</html>
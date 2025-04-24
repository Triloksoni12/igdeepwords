<?php include '../header.php';
include '../db.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Comparison - forecasthr</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        :root {
            --border-primary: rgba(148, 163, 184, 0.2);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
        }

        .text-muted {
            --bs-text-opacity: 1;
            color: rgb(246 247 247) !important;
        }

        .table>:not(caption)>*>* {
            padding: .5rem .5rem;
            color: var(--bs-table-color-state, var(--bs-table-color-type, #ffffff));
            background-color: #101a2e;
            border-bottom-width: var(--bs-border-width);
            box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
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
            border-radius: 12px;
            overflow: hidden;
            height: 400px;
            position: relative;
        }

        .gradient-bg {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.2) 0%, rgba(15, 23, 42, 0.7) 100%);
        }

        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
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

        .select-box {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header -->
        <header class="glass-card shadow-sm mt-3 mb-4">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h1 class="h2 mb-0 text-white">Employee Skill Comparison</h1>
                        <p class="text-muted mb-0">Visual comparison of employee competencies</p>
                    </div>
                </div>
                <!-- Breadcrumb Navigation -->
                <div class="glass-card p-4 gradient-bg">
                    <nav class="flex items-center space-x-2 text-sm">
                        <a href="../dashboard.php" class="text-blue-300 hover:text-blue-100 transition">Home</a>
                        <span class="text-slate-500">/</span>
                        <span class="text-blue-300">Skill Gap Report</span>
                        <span class="text-slate-500">/</span>
                        <span class="text-blue-400 font-medium">Employee Comparison</span>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container">
            <!-- Controls -->
            <div class="glass-card p-4 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <h2 class="h5 mb-0 text-white">Visualization Settings</h2>
                        <small class="text-muted">Select comparison parameters</small>
                    </div>
                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <select id="chartType" class="form-select">
                                    <option value="bar">Bar Chart</option>
                                    <option value="line">Line Chart</option>
                                    <option value="radar">Radar Chart</option>
                                    <option value="pie">Pie Chart</option>
                                    <option value="doughnut">Doughnut Chart</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select id="employeeFilter" class="form-select">
                                    <option value="all">All Employees</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="glass-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0 text-white">Skill Visualization</h2>
                    <div class="btn-group">
                        <button id="exportPNG" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-download me-2"></i>PNG
                        </button>
                        
                    </div>
                </div>
                <div class="chart-container">
                    <div class="loading-overlay" id="loadingIndicator">
                        <div class="spinner-border text-primary"></div>
                    </div>
                    <canvas id="skillChart"></canvas>
                </div>
            </div>

            <!-- Data Table -->
            <div class="glass-card overflow-hidden mb-4">
                <div class="p-3 border-bottom">
                    <h2 class="h5 mb-0 text-white">Detailed Skill Analysis</h2>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Total Skills</th>
                                <th>Average Proficiency</th>
                                <th>Top Skill</th>
                            </tr>
                        </thead>
                        <tbody id="skillDataBody">
                            <!-- Data populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        let employeeChart = null;
        let chartData = null;
        let allEmployees = [];
        const colorCache = {};

        $(document).ready(function() {
            initializeDashboard();
            $('#chartType').change(() => renderChart($('#chartType').val()));
            $('#employeeFilter').change(() => filterEmployees());
            $('#exportPNG').click(exportAsPNG);
            $('#exportPDF').click(exportAsPDF);
        });

        function showError(message) {
            alert(message); // Simple fallback
            console.error(message);
        }

        function initializeDashboard() {
            showLoading(true);
            $.ajax({
                url: 'get_employee_comparison.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response && Array.isArray(response) && response.length > 0) {
                        processResponseData(response);
                    } else {
                        showError('No employee data available');
                    }
                    showLoading(false);
                },
                error: function(xhr) {
                    showError('Error loading data: ' + xhr.statusText);
                    showLoading(false);
                }
            });
        }

        function processResponseData(rawData) {
            allEmployees = [...new Set(rawData.map(e => `${e.first_name} ${e.last_name}`))];
            const skills = [...new Set(rawData.map(e => e.skill_name))];

            chartData = {
                labels: skills,
                datasets: allEmployees.map(employee => {
                    const empData = rawData.filter(e => `${e.first_name} ${e.last_name}` === employee);
                    return {
                        label: employee,
                        data: skills.map(skill => {
                            const match = empData.find(e => e.skill_name === skill);
                            return match ? proficiencyToNumber(match.proficiency_level) : 0;
                        }),
                        backgroundColor: generateColor(),
                        borderColor: 'rgba(255, 255, 255, 0.2)',
                        borderWidth: 1
                    };
                })
            };

            populateEmployeeFilter();
            populateDataTable(rawData);
            renderChart('bar');
        }

        function renderChart(type) {
            const ctx = document.getElementById('skillChart').getContext('2d');
            if(employeeChart) employeeChart.destroy();

            const options = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        bodyColor: '#e2e8f0',
                        callbacks: {
                            label: (context) => {
                                const label = context.dataset.label || '';
                                const value = context.raw;
                                return `${label}: ${value} (${numberToProficiency(value)})`;
                            }
                        }
                    }
                },
                scales: {
                    ...(type === 'radar' ? {
                        r: {
                            beginAtZero: true,
                            max: 5,
                            ticks: {
                                stepSize: 1,
                                callback: (value) => numberToProficiency(value)
                            }
                        }
                    } : {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            ticks: {
                                callback: (value) => numberToProficiency(value)
                            }
                        }
                    })
                }
            };

            employeeChart = new Chart(ctx, {
                type: type,
                data: chartData,
                options: options
            });
        }

        function filterEmployees() {
            const selected = $('#employeeFilter').val();
            if(selected === 'all') {
                renderChart($('#chartType').val());
            } else {
                const filteredData = {
                    ...chartData,
                    datasets: chartData.datasets.filter(d => d.label === selected)
                };
                if(employeeChart) employeeChart.destroy();
                employeeChart = new Chart(document.getElementById('skillChart'), {
                    type: $('#chartType').val(),
                    data: filteredData,
                    options: employeeChart.options
                });
            }
        }

        function populateEmployeeFilter() {
            $('#employeeFilter').empty().append('<option value="all">All Employees</option>');
            allEmployees.forEach(emp => {
                $('#employeeFilter').append(`<option value="${emp}">${emp}</option>`);
            });
        }

        function populateDataTable(data) {
            $('#skillDataBody').empty().html(data.map(item => `
                <tr>
                    <td>${item.first_name} ${item.last_name}</td>
                    <td>${item.skill_name}</td>
                    <td>
                        <div class="progress bg-dark" style="height: 20px;">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: ${(proficiencyToNumber(item.proficiency_level)/5)*100}%" 
                                 aria-valuenow="${proficiencyToNumber(item.proficiency_level)}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="5">
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="proficiency-badge ${item.proficiency_level.toLowerCase()}">
                            ${item.proficiency_level}
                        </span>
                    </td>
                </tr>
            `).join(''));
        }

        function proficiencyToNumber(level) {
            const levels = { 'Beginner': 1, 'Intermediate': 3, 'Advanced': 5 };
            return levels[level] || 0;
        }

        function numberToProficiency(num) {
            const levels = { 1: 'Beginner', 3: 'Intermediate', 5: 'Advanced' };
            return levels[num] || '';
        }

        function generateColor() {
            return `hsl(${Math.random() * 360}, 70%, 50%, 0.7)`;
        }

        function showLoading(show) {
            $('#loadingIndicator').toggle(show);
        }

        function exportAsPNG() {
            if(employeeChart) {
                const link = document.createElement('a');
                link.download = 'skill-comparison.png';
                link.href = document.getElementById('skillChart').toDataURL();
                link.click();
            }
        }

        function exportAsPDF() {
            alert('PDF export requires additional libraries');
        }
    </script>
</body>
</html>

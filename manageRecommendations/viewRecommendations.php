<?php
include '../header.php';
include '../db.php';

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Fetch recommendations from the database
$team_recommendations = [];
$self_recommendations = [];

$result = $con->query("
    SELECT r.*, e.first_name, e.last_name 
    FROM recommendations r 
    JOIN employee e ON r.employee_code = e.id
");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $team_recommendations[] = $row; // All recommendations to team, as per original logic
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Recommendations</title>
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
        
        .tab-btn {
            background: rgba(15, 23, 42, 0.8);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .tab-btn:hover, .tab-btn.active {
            background: rgba(59, 130, 246, 0.2);
            border-color: #38bdf8;
            color: #38bdf8;
        }
        
        .table-neon {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
        }
        
        .table-neon th {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(94, 234, 212, 0.3);
            padding: 12px;
            position: sticky;
            top: 0;
            z-index: 10;
            color: #e2e8f0;
        }
        
        .table-neon td {
            border: 1px solid rgba(94, 234, 212, 0.2);
            padding: 12px;
            color: #cbd5e1;
        }
        
        .table-neon tr:hover {
            background: rgba(59, 130, 246, 0.2);
            transition: background 0.3s ease;
        }
        
        .alert-glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(94, 234, 212, 0.2);
            border-radius: 8px;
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
        
        @media (max-width: 640px) {
            .table-container {
                overflow-x: auto;
            }
            
            .tab-btn {
                width: 100%;
                margin-bottom: 8px;
            }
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
                <span class="breadcrumb-trail text-blue-400">
                    <i class="fas fa-star mr-1"></i>Recommendations
                </span>
            </nav>
            <h1 class="text-3xl md:text-4xl font-bold neon-text title-animation">View Recommendations</h1>
        </header>

        <!-- Recommendations Tabs -->
        <div class="glass-panel p-6 glow-border mb-8 panel-animation">
            <h2 class="text-xl font-bold neon-text mb-4">Recommendation Overview</h2>
            <!-- Tab Navigation -->
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4 mb-6">
                <button class="tab-btn px-4 py-2 rounded-lg text-white active" data-tab="team">Team</button>
                <button class="tab-btn px-4 py-2 rounded-lg text-white" data-tab="self">Self</button>
            </div>

            <!-- Tab Content -->
            <div id="tab-content">
                <!-- Team Recommendations -->
                <div id="team" class="tab-pane">
                    <div class="table-container">
                        <table class="table-neon">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Note</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($team_recommendations)): ?>
                                    <?php foreach ($team_recommendations as $recommendation): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($recommendation['first_name'] . ' ' . $recommendation['last_name']); ?></td>
                                            <td><?php echo htmlspecialchars($recommendation['note']); ?></td>
                                            <td><?php echo htmlspecialchars($recommendation['status']); ?></td>
                                            <td><?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($recommendation['created_at']))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <div class="alert-glass p-4 text-slate-400">
                                                <i class="fas fa-info-circle mr-2"></i>No Team Recommendations Found
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Self Recommendations -->
                <div id="self" class="tab-pane hidden">
                    <div class="table-container">
                        <table class="table-neon">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Note</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($self_recommendations)): ?>
                                    <?php foreach ($self_recommendations as $recommendation): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($recommendation['first_name'] . ' ' . $recommendation['last_name']); ?></td>
                                            <td><?php echo htmlspecialchars($recommendation['note']); ?></td>
                                            <td><?php echo htmlspecialchars($recommendation['status']); ?></td>
                                            <td><?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($recommendation['created_at']))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <div class="alert-glass p-4 text-slate-400">
                                                <i class="fas fa-info-circle mr-2"></i>No Self Recommendations Found
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <?php include '../footer.php'; ?> -->

    <script>
        // Tab switching logic
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tab = button.getAttribute('data-tab');

                // Update active button
                tabButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                // Update active pane
                tabPanes.forEach(pane => pane.classList.add('hidden'));
                document.getElementById(tab).classList.remove('hidden');
            });
        });
    </script>
</body>
</html>
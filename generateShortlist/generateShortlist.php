<?php
include '../header.php';
include '../db.php';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Fetch all applications with additional fields
  $stmt = $pdo->prepare("SELECT *, 
                        CASE 
                            WHEN score >= 80 THEN 'Active'
                            WHEN score BETWEEN 50 AND 79 THEN 'In Review'
                            ELSE 'Rejected'
                        END as status 
                        FROM applications");
  $stmt->execute();
  $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Shortlist | Futuristic Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Keep the existing style section -->
    <!-- ... (existing styles remain unchanged) ... -->
</head>
<body class="relative overflow-x-hidden">
    <!-- Floating background elements -->
    <!-- ... (existing background elements remain) ... -->

    <div class="container mx-auto px-4 py-8 relative z-10">
        <!-- Header with breadcrumb -->
        <div class="mb-8">
            <div class="flex items-center text-sm text-slate-400 mb-2">
                <a href="/forcastMainproject4/dashboard.php" class="breadcrumb-item hover:text-blue-300 cursor-pointer">Home</a>
                <span class="breadcrumb-item text-blue-300">Generate Shortlist</span>
            </div>
            <h1 class="text-4xl font-bold mb-2 title-glow">
                <span class="inline-block">Generate Shortlist</span>
            </h1>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full mt-2"></div>
        </div>

        <!-- Main applicant table -->
        <div class="glass-panel rounded-xl overflow-hidden neon-border">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="sticky top-0 z-10">
                        <!-- ... (existing table headers remain) ... -->
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <?php foreach ($applications as $index => $application): ?>
                        <tr class="table-row hover:bg-slate-800 hover:bg-opacity-50 staggered-row" 
                            style="animation-delay: <?= $index * 0.1 ?>s">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-900 flex items-center justify-center mr-3">
                                        <span class="text-blue-300 font-medium">
                                            <?= strtoupper(substr($application['applicant_name'], 0, 2)) ?>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-slate-100">
                                            <?= htmlspecialchars($application['applicant_name']) ?>
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            <?= htmlspecialchars($application['position_applied']) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-300">
                                    <?= htmlspecialchars($application['applicant_email']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="../uploads/<?= htmlspecialchars($application['resume_file']) ?>" 
                                       class="resume-link text-sm text-blue-300 hover:text-blue-200 action-btn" 
                                       target="_blank">
                                        View Resume
                                    </a>
                                    <a href="../uploads/<?= htmlspecialchars($application['resume_file']) ?>" 
                                       download 
                                       class="fas fa-download text-blue-400 text-sm cursor-pointer download-icon">
                                    </a>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-16 bg-slate-700 rounded-full h-2 mr-2">
                                        <div class="h-2 rounded-full <?= $application['score'] >= 50 ? 'bg-green-400' : 'bg-red-400' ?>" 
                                             style="width: <?= $application['score'] ?>%"></div>
                                    </div>
                                    <span class="text-sm font-medium <?= $application['score'] >= 50 ? 'text-green-400' : 'text-red-400' ?>">
                                        <?= $application['score'] ?>%
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-chip <?= $application['status'] === 'Active' ? 'status-active' : ($application['status'] === 'In Review' ? 'status-inactive' : 'status-inactive') ?>">
                                    <?= $application['status'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end items-center gap-3">
                                    <!-- Action buttons remain unchanged -->
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination and other elements remain -->
        <!-- ... (rest of the HTML remains unchanged) ... -->
    </div>

    <!-- Script section remains unchanged -->
    <!-- ... (existing scripts remain) ... -->
</body>
</html>
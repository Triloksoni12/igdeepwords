<?php
// Include necessary files
include '../db.php';

// Fetch employees based on reporting manager
function fetchEmployees($parentId = null) {
    global $con;
    
    $query = "SELECT e.employee_code, e.first_name, e.last_name, e.reporting_manager_code, e.role_id, r.role_name 
              FROM employee e
              LEFT JOIN roles r ON e.role_id = r.role_id
              WHERE e.is_active = 1";
              
    $query .= $parentId ? " AND e.reporting_manager_code = ?" : " AND e.reporting_manager_code IS NULL";
    
    $stmt = $con->prepare($query);
    if ($parentId) {
        $stmt->bind_param("s", $parentId);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Fetch all employees for the dropdown
function fetchAllEmployees() {
    global $con;
    $query = "SELECT employee_code, CONCAT(first_name, ' ', last_name) AS full_name 
              FROM employee 
              WHERE is_active = 1 AND role_id != 4";
    return $con->query($query)->fetch_all(MYSQLI_ASSOC);
}

// Process form submission
$selectedEmployee = filter_input(INPUT_POST, 'employee_code', FILTER_SANITIZE_STRING);

// Recursive function for org chart nodes
function createNode($node, $level = 0) {
    $roleColor = getRoleColor($node['role_name']);
    $iconClass = getRoleIcon($node['role_name']);
    $children = fetchEmployees($node['employee_code']);
    $hasChildren = !empty($children);
    
    // Node container
    echo "<div class='connector-line'>";
    echo "<div class='org-node bg-slate-700 border-l-4 {$roleColor['border']} rounded-lg p-4 shadow-md hover:bg-slate-600 transition-colors" . ($hasChildren ? " cursor-pointer" : "") . "'>";
    echo "<div class='flex items-start'>";
    
    // Avatar
    echo "<div class='flex-shrink-0 h-10 w-10 rounded-full bg-slate-600 flex items-center justify-center text-white'>";
    echo "<i class='{$iconClass} text-lg'></i>";
    echo "</div>";
    
    // Employee info
    echo "<div class='ml-3'>";
    echo "<h3 class='font-medium'><a href='../employeeManagement/viewEmployee.php?id={$node['employee_code']}' class='text-white hover:text-blue-300 transition-colors'>{$node['first_name']} {$node['last_name']}</a></h3>";
    echo "<p class='{$roleColor['text']} text-sm'>{$node['role_name']}</p>";
    echo "<div class='mt-1 flex justify-between items-center'>";
    echo "<span class='text-xs bg-slate-900 text-white px-2 py-0.5 rounded'>Full-time</span>";
    
    // Toggle button for children
    if ($hasChildren) {
        echo "<button class='toggle-icon text-slate-400 hover:text-white'>";
        echo "<i class='fas fa-chevron-right text-xs'></i>";
        echo "</button>";
    }
    
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    
    // Children container
    if ($hasChildren) {
        echo "<div class='children-container hidden mt-4 ml-8'>";
        echo "<div class='space-y-4'>";
        foreach ($children as $child) {
            createNode($child, $level + 1);
        }
        echo "</div>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Helper function to assign colors based on role
function getRoleColor($role_name) {
    $role = strtolower($role_name);
    if (strpos($role, 'ceo') !== false || strpos($role, 'chief') !== false) {
        return ['border' => 'border-blue-500', 'text' => 'text-blue-300'];
    } elseif (strpos($role, 'director') !== false) {
        return ['border' => 'border-purple-500', 'text' => 'text-purple-300'];
    } elseif (strpos($role, 'manager') !== false) {
        return ['border' => 'border-amber-500', 'text' => 'text-amber-300'];
    } else {
        return ['border' => 'border-emerald-500', 'text' => 'text-emerald-300'];
    }
}

// Helper function to assign icons based on role
function getRoleIcon($role_name) {
    $role = strtolower($role_name);
    if (strpos($role, 'ceo') !== false || strpos($role, 'chief') !== false) {
        return 'fas fa-user-tie';
    } elseif (strpos($role, 'director') !== false) {
        return 'fas fa-user-cog';
    } elseif (strpos($role, 'manager') !== false) {
        return 'fas fa-user-shield';
    } else {
        return 'fas fa-user';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Organizational Chart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .org-node {
            transition: all 0.3s ease-in-out;
            animation: fadeIn 0.3s ease-out forwards;
        }
        
        .children-container {
            transition: all 0.3s ease-in-out;
            overflow: hidden;
        }
        
        .toggle-icon {
            transition: transform 0.3s ease;
        }
        
        .toggle-icon.rotated {
            transform: rotate(90deg);
        }
        
        .connector-line {
            position: relative;
        }
        
        .connector-line::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            width: 2px;
            height: 15px;
            background-color: #475569;
            transform: translateX(-50%);
        }
        
        select {
            background-image: none !important;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 font-['Inter'] min-h-screen p-4 md:p-8">
    <div class="max-w-7xl mx-auto">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Organization Structure</h1>
            <p class="text-slate-400">Interactive hierarchy of your team members</p>
            
            <div class="flex items-center mt-6 space-x-4">
                <form method="POST" action="" class="relative">
                    <select name="employee_code" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2 pr-8 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none">
                        <option value="" disabled <?php echo !$selectedEmployee ? 'selected' : ''; ?>>Select an Employee</option>
                        <?php
                        foreach (fetchAllEmployees() as $employee) {
                            $selected = ($selectedEmployee === $employee['employee_code']) ? 'selected' : '';
                            echo "<option value='{$employee['employee_code']}' $selected>{$employee['full_name']}</option>";
                        }
                        ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-400">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </form>
                
                <button type="submit" form="employeeForm" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Show Chart
                </button>
            </div>
        </header>

        <div class="bg-slate-800 rounded-xl p-6 shadow-lg">
            <?php if ($selectedEmployee): ?>
                <?php
                $rootEmployees = fetchEmployees($selectedEmployee);
                if ($rootEmployees): ?>
                    <div class="flex justify-center">
                        <div class="w-full max-w-5xl">
                            <div class="grid grid-cols-1 md:grid-cols-<?php echo min(count($rootEmployees), 3); ?> gap-6">
                                <?php foreach ($rootEmployees as $root): ?>
                                    <?php createNode($root); ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-center text-slate-400">No subordinates found for the selected employee.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-center text-slate-400">Please select an employee to view the organization chart.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle child nodes when clicking on a parent node
            document.querySelectorAll('.toggle-icon').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const parentNode = this.closest('.connector-line');
                    const childrenContainer = parentNode.querySelector('.children-container');
                    
                    if (childrenContainer) {
                        childrenContainer.classList.toggle('hidden');
                        this.classList.toggle('rotated');
                    }
                });
            });
            
            // Also allow clicking anywhere on the node to expand/collapse
            document.querySelectorAll('.org-node').forEach(node => {
                if (node.querySelector('.toggle-icon')) {
                    node.addEventListener('click', function(e) {
                        if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'I' && e.target.tagName !== 'A') {
                            const toggleButton = this.querySelector('.toggle-icon');
                            if (toggleButton) {
                                toggleButton.click();
                            }
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
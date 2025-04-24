<?php
// Include header
include '../header.php';
include '../db.php';

$recordsPerPage = 10; // Number of records per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Count total records
$totalRecordsQuery = "SELECT COUNT(*) AS total FROM skill_category";
$totalRecordsResult = mysqli_query($con, $totalRecordsQuery);
$totalRecordsRow = mysqli_fetch_assoc($totalRecordsResult);
$totalRecords = $totalRecordsRow['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);

// Fetch skill categories with pagination
$skill_cate = "SELECT * FROM skill_category LIMIT $offset, $recordsPerPage";
$skill_cate_res = mysqli_query($con, $skill_cate);

// Function to generate URLs
function url($path)
{
    return htmlspecialchars($path);
}

// Prepare categories array for JavaScript
$categories = [];
if (mysqli_num_rows($skill_cate_res) > 0) {
    while ($category = mysqli_fetch_assoc($skill_cate_res)) {
        $categories[] = [
            'id' => $category['category_id'],
            'name' => $category['category_name'],
            'slug' => $category['category_slug'],
            'status' => isset($category['is_active']) ? ($category['is_active'] ? 'active' : 'inactive') : 'active',
            'created' => $category['date_created'],
            'modified' => $category['date_modified'] ?: 'N/A'
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skill Categories</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }
        
        .main-content {
            margin-left: 250px; /* Adjust to match sidebar width */
            padding: 1.5rem 2rem; /* Consistent padding */
            transition: margin-left 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0; /* Reset margin when sidebar collapses */
                padding: 1rem;
            }
        }
        
        .glass-panel {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            border-radius: 1rem;
        }
        
        .glow-border {
            position: relative;
        }
        
        .glow-border::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, rgba(56, 182, 255, 0.7) 0%, rgba(124, 58, 237, 0.7) 100%);
            border-radius: 4px 4px 0 0;
            z-index: -1;
        }
        
        .breadcrumb-item {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .breadcrumb-item:hover {
            text-shadow: 0 0 8px rgba(250, 250, 250, 0.7);
        }
        
        .breadcrumb-item::after {
            content: '>';
            margin: 0 8px;
            color: #64748b;
        }
        
        .breadcrumb-item:last-child::after {
            content: '';
        }
        
        .table-row {
            transition: all 0.3s ease;
            border-left: 2px solid transparent;
        }
        
        .table-row:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border-left: 2px solid #3b82f6;
        }
        
        .action-btn {
            display: inline-block;
            opacity: 1;
            visibility: visible;
            padding: 0.5rem;
            font-size: 1.125rem; /* text-lg */
            z-index: 10;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            transform: scale(1.1);
            text-shadow: 0 0 8px rgba(56, 182, 255, 0.7);
        }
        
        .pagination-btn {
            transition: all 0.3s ease;
        }
        
        .pagination-btn:hover {
            background: rgba(56, 182, 255, 0.1);
            transform: translateY(-2px);
        }
        
        .add-btn {
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(56, 182, 255, 0.5);
        }
        
        .add-btn:hover {
            transform: scale(1.05) rotate(90deg);
            box-shadow: 0 0 25px rgba(56, 182, 255, 0.8);
        }
        
        .modal-overlay {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        
        .modal-content {
            animation: fadeIn 0.3s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .input-field {
            background: rgba(30, 41, 59, 0.5);
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(56, 182, 255, 0.2);
        }
        
        .status-chip {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background: rgba(22, 163, 74, 0.2);
            color: #4ade80;
        }
        
        .status-inactive {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
        
        .tooltip {
            position: relative;
            display: inline-block;
        }
        
        .tooltip-text {
            visibility: hidden;
            width: 120px;
            background-color: #1e293b;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 20;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
            border: 1px solid #334155;
        }
        
        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

        /* Ensure modals are centered and responsive */
        .modal-content {
            max-width: 90%;
            width: 500px;
        }

        @media (max-width: 640px) {
            .modal-content {
                width: 95%;
                max-width: none;
            }
        }

        /* Limit table width for large screens */
        .container {
            max-width: 1280px;
            margin: 0 auto;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Main Content Wrapper -->
    <div class="main-content container">
        <!-- Header Section -->
        <div class="mb-10">
            <div class="flex items-center text-sm mb-4">
                <a href="../dashboard.php" class="breadcrumb-item">
                    Home
                </a>
                <span class="breadcrumb-item ">
                    Skills Management
                </span>
                <span class="breadcrumb-item text-indigo-300">
                    </i>Skill Categories
                </span>
            </div>
            <h1 class="text-3xl      ">
                <span>Manage Skill Categories</span>
            </h1>
        </div>
        
        <!-- Main Panel -->
        <div class="glass-panel glow-border rounded-xl p-6 mb-10 relative overflow-hidden shadow-lg">
            <div class="flex justify-between items-center mb-6">
                <div class="relative w-full max-w-xs">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" id="search-input" class="input-field w-full pl-10 pr-4 py-2 rounded-lg border border-slate-700 focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="Search categories...">
                </div>
                
                <button id="add-category-btn" class="add-btn flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-xl">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="text-left text-slate-300 border-b border-slate-700">
                            <th class="pb-3 px-4 w-1/12">S.No.</th>
                            <th class="pb-3 px-4 w-3/12">Category Name</th>
                            <th class="pb-3 px-4 w-3/12">Category Slug</th>
                            <th class="pb-3 px-4 w-2/12">Status</th>
                            <th class="pb-3 px-4 w-2/12">Date Created</th>
                            <th class="pb-3 px-4 w-2/12">Date Modified</th>
                            <th class="pb-3 px-4 min-w-[120px] text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categories-table-body">
                        <!-- Table rows populated by JavaScript -->
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="flex justify-between items-center mt-6 pt-4 border-t border-slate-700">
                <div class="text-sm text-slate-400" id="pagination-info">
                    Showing <span class="font-medium text-slate-300">1</span> to <span class="font-medium text-slate-300"><?php echo min($recordsPerPage, $totalRecords); ?></span> of <span class="font-medium text-slate-300"><?php echo $totalRecords; ?></span> entries
                </div>
                <div class="flex space-x-2">
                    <a href="?page=<?php echo max(1, $page - 1); ?>" class="pagination-btn flex items-center justify-center w-8 h-8 rounded-md border border-slate-700 text-slate-300 hover:bg-slate-800 <?php echo $page <= 1 ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </a>
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1): ?>
                        <a href="?page=1" class="pagination-btn flex items-center justify-center w-8 h-8 rounded-md border border-slate-700 text-slate-300 hover:bg-slate-800">1</a>
                        <?php if ($startPage > 2): ?>
                            <span class="flex items-center justify-center w-8 h-8 text-slate-400">...</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="pagination-btn flex items-center justify-center w-8 h-8 rounded-md border border-slate-700 text-slate-300 hover:bg-slate-800 <?php echo $i == $page ? 'bg-blue-500 text-white' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    
                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <span class="flex items-center justify-center w-8 h-8 text-slate-400">...</span>
                        <?php endif; ?>
                        <a href="?page=<?php echo $totalPages; ?>" class="pagination-btn flex items-center justify-center w-8 h-8 rounded-md border border-slate-700 text-slate-300 hover:bg-slate-800"><?php echo $totalPages; ?></a>
                    <?php endif; ?>
                    
                    <a href="?page=<?php echo min($totalPages, $page + 1); ?>" class="pagination-btn flex items-center justify-center w-8 h-8 rounded-md border border-slate-700 text-slate-300 hover:bg-slate-800 <?php echo $page >= $totalPages ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Add Category Modal -->
        <div id="add-category-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden modal-overlay">
            <div class="glass-panel rounded-xl p-6 modal-content shadow-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-slate-100">Add New Category</h2>
                    <button id="close-add-modal" class="text-slate-400 hover:text-slate-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="add-category-form" class="space-y-4">
                    <div>
                        <label for="category-name" class="block text-sm font-medium text-slate-300 mb-1">Category Name</label>
                        <input type="text" id="category-name" class="input-field w-full px-4 py-2 rounded-lg border border-slate-700" placeholder="Enter category name" required>
                    </div>
                    
                    <div>
                        <label for="category-slug" class="block text-sm font-medium text-slate-300 mb-1">Category Slug</label>
                        <input type="text" id="category-slug" class="input-field w-full px-4 py-2 rounded-lg border border-slate-700" placeholder="Enter category slug" required>
                    </div>
                    
                    <div>
                        <label for="category-status" class="block text-sm font-medium text-slate-300 mb-1">Status</label>
                        <select id="category-status" class="input-field w-full px-4 py-2 rounded-lg border border-slate-700">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-2">
                        <button type="button" id="cancel-add" class="px-4 py-2 rounded-lg border border-slate-700 text-slate-300 hover:bg-slate-800">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white hover:from-blue-600 hover:to-indigo-700">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Edit Category Modal -->
        <div id="edit-category-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden modal-overlay">
            <div class="glass-panel rounded-xl p-6 modal-content shadow-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-slate-100">Edit Category</h2>
                    <button id="close-edit-modal" class="text-slate-400 hover:text-slate-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="edit-category-form" class="space-y-4">
                    <input type="hidden" id="edit-category-id">
                    
                    <div>
                        <label for="edit-category-name" class="block text-sm font-medium text-slate-300 mb-1">Category Name</label>
                        <input type="text" id="edit-category-name" class="input-field w-full px-4 py-2 rounded-lg border border-slate-700" placeholder="Enter category name" required>
                    </div>
                    
                    <div>
                        <label for="edit-category-slug" class="block text-sm font-medium text-slate-300 mb-1">Category Slug</label>
                        <input type="text" id="edit-category-slug" class="input-field w-full px-4 py-2 rounded-lg border border-slate-700" placeholder="Enter category slug" required>
                    </div>
                    
                    <div>
                        <label for="edit-category-status" class="block text-sm font-medium text-slate-300 mb-1">Status</label>
                        <select id="edit-category-status" class="input-field w-full px-4 py-2 rounded-lg border border-slate-700">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-2">
                        <button type="button" id="cancel-edit" class="px-4 py-2 rounded-lg border border-slate-700 text-slate-300 hover:bg-slate-800">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white hover:from-blue-600 hover:to-indigo-700">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Delete Confirmation Modal -->
        <div id="delete-confirm-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden modal-overlay">
            <div class="glass-panel rounded-xl p-6 modal-content shadow-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-slate-100">Confirm Deletion</h2>
                    <button id="close-delete-modal" class="text-slate-400 hover:text-slate-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="mb-6">
                    <p class="text-slate-300">Are you sure you want to delete this category? This action cannot be undone.</p>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button id="cancel-delete" class="px-4 py-2 rounded-lg border border-slate-700 text-slate-300 hover:bg-slate-800">Cancel</button>
                    <button id="confirm-delete" class="px-4 py-2 rounded-lg bg-gradient-to-r from-red-500 to-pink-600 text-white hover:from-red-600 hover:to-pink-700">Delete</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- <?php // include '../footer.php'; ?> -->
    
    <script>
        // Categories data from PHP
        let categories = <?php echo json_encode($categories); ?>;
        
        // DOM elements
        const tableBody = document.getElementById('categories-table-body');
        const addCategoryBtn = document.getElementById('add-category-btn');
        const addCategoryModal = document.getElementById('add-category-modal');
        const closeAddModal = document.getElementById('close-add-modal');
        const cancelAdd = document.getElementById('cancel-add');
        const addCategoryForm = document.getElementById('add-category-form');
        
        const editCategoryModal = document.getElementById('edit-category-modal');
        const closeEditModal = document.getElementById('close-edit-modal');
        const cancelEdit = document.getElementById('cancel-edit');
        const editCategoryForm = document.getElementById('edit-category-form');
        
        const deleteConfirmModal = document.getElementById('delete-confirm-modal');
        const closeDeleteModal = document.getElementById('close-delete-modal');
        const cancelDelete = document.getElementById('cancel-delete');
        const confirmDelete = document.getElementById('confirm-delete');
        
        const searchInput = document.getElementById('search-input');
        
        // Current category to edit/delete
        let currentCategoryId = null;
        
        // Render table with filtering
        function renderTable(filter = '') {
            tableBody.innerHTML = '';
            
            const filteredCategories = categories.filter(category => 
                category.name.toLowerCase().includes(filter.toLowerCase()) ||
                category.slug.toLowerCase().includes(filter.toLowerCase())
            );
            
            if (filteredCategories.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="7" class="px-4 py-3 text-center text-slate-400">No categories found.</td></tr>`;
                return;
            }
            
            filteredCategories.forEach((category, index) => {
                const row = document.createElement('tr');
                row.className = `table-row ${index % 2 === 0 ? 'bg-slate-800/30' : 'bg-slate-800/50'} hover:bg-slate-800/70`;
                
                row.innerHTML = `
                    <td class="px-4 py-3">${<?php echo $offset; ?> + index + 1}</td>
                    <td class="px-4 py-3 font-medium">${category.name}</td>
                    <td class="px-4 py-3 text-slate-400">${category.slug}</td>
                    <td class="px-4 py-3">
                        <span class="status-chip ${category.status === 'active' ? 'status-active' : 'status-inactive'}">
                            ${category.status.charAt(0).toUpperCase() + category.status.slice(1)}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-400">${category.created}</td>
                    <td class="px-4 py-3 text-slate-400">${category.modified}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end space-x-2">
                            <button class="tooltip action-btn edit-btn text-blue-400 hover:text-blue-300" data-id="${category.id}">
                                <i class="fas fa-pencil"></i>
                                <span class="tooltip-text">Edit Category</span>
                            </button>
                            <button class="tooltip action-btn delete-btn text-red-400 hover:text-red-300" data-id="${category.id}">
                                <i class="fas fa-trash"></i>
                                <span class="tooltip-text">Delete Category</span>
                            </button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
            
            // Add event listeners to edit and delete buttons
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.getAttribute('data-id');
                    openEditModal(id);
                });
            });
            
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.getAttribute('data-id');
                    openDeleteModal(id);
                });
            });
            
            // Update pagination info
            const paginationInfo = document.getElementById('pagination-info');
            paginationInfo.innerHTML = `Showing <span class="font-medium text-slate-300">${<?php echo $offset; ?> + 1}</span> to <span class="font-medium text-slate-300">${Math.min(<?php echo $offset; ?> + filteredCategories.length, <?php echo $totalRecords; ?>)}</span> of <span class="font-medium text-slate-300"><?php echo $totalRecords; ?></span> entries`;
        }
        
        // Search input handler
        searchInput.addEventListener('input', (e) => {
            renderTable(e.target.value);
        });
        
        // Open add category modal
        addCategoryBtn.addEventListener('click', () => {
            addCategoryModal.classList.remove('hidden');
        });
        
        // Close add category modal
        function closeAddCategoryModal() {
            addCategoryModal.classList.add('hidden');
            addCategoryForm.reset();
        }
        
        closeAddModal.addEventListener('click', closeAddCategoryModal);
        cancelAdd.addEventListener('click', closeAddCategoryModal);
        
        // Handle add category form submission (client-side simulation)
        addCategoryForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const name = document.getElementById('category-name').value;
            const slug = document.getElementById('category-slug').value;
            const status = document.getElementById('category-status').value;
            
            // Generate a new ID (client-side only)
            const newId = categories.length > 0 ? Math.max(...categories.map(c => parseInt(c.id))) + 1 : 1;
            
            // Add the new category
            const newCategory = {
                id: newId.toString(),
                name,
                slug,
                status,
                created: new Date().toISOString().split('T')[0],
                modified: new Date().toISOString().split('T')[0]
            };
            
            categories.unshift(newCategory);
            renderTable();
            closeAddCategoryModal();
            
            alert('Category added successfully! (Note: This is a client-side simulation.)');
        });
        
        // Open edit category modal
        function openEditModal(id) {
            const category = categories.find(c => c.id == id);
            if (!category) return;
            
            currentCategoryId = id;
            
            document.getElementById('edit-category-id').value = id;
            document.getElementById('edit-category-name').value = category.name;
            document.getElementById('edit-category-slug').value = category.slug;
            document.getElementById('edit-category-status').value = category.status;
            
            editCategoryModal.classList.remove('hidden');
        }
        
        // Close edit category modal
        function closeEditCategoryModal() {
            editCategoryModal.classList.add('hidden');
            currentCategoryId = null;
        }
        
        closeEditModal.addEventListener('click', closeEditCategoryModal);
        cancelEdit.addEventListener('click', closeEditCategoryModal);
        
        // Handle edit category form submission (client-side simulation)
        editCategoryForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const id = document.getElementById('edit-category-id').value;
            const name = document.getElementById('edit-category-name').value;
            const slug = document.getElementById('edit-category-slug').value;
            const status = document.getElementById('edit-category-status').value;
            
            const categoryIndex = categories.findIndex(c => c.id == id);
            if (categoryIndex !== -1) {
                categories[categoryIndex] = {
                    ...categories[categoryIndex],
                    name,
                    slug,
                    status,
                    modified: new Date().toISOString().split('T')[0]
                };
                
                renderTable();
                closeEditCategoryModal();
                
                alert('Category updated successfully! (Note: This is a client-side simulation.)');
            }
        });
        
        // Open delete confirmation modal
        function openDeleteModal(id) {
            currentCategoryId = id;
            deleteConfirmModal.classList.remove('hidden');
        }
        
        // Close delete confirmation modal
        function closeDeleteConfirmModal() {
            deleteConfirmModal.classList.add('hidden');
            currentCategoryId = null;
        }
        
        closeDeleteModal.addEventListener('click', closeDeleteConfirmModal);
        cancelDelete.addEventListener('click', closeDeleteConfirmModal);
        
        // Handle delete confirmation (client-side simulation)
        confirmDelete.addEventListener('click', () => {
            if (!currentCategoryId) return;
            
            const categoryIndex = categories.findIndex(c => c.id == currentCategoryId);
            if (categoryIndex !== -1) {
                categories.splice(categoryIndex, 1);
                renderTable();
                closeDeleteConfirmModal();
                
                alert('Category deleted successfully! (Note: This is a client-side simulation.)');
            }
        });
        
        // Typewriter effect for page title
        function typeWriter(element, text, i = 0) {
            if (i < text.length) {
                element.innerHTML += text.charAt(i);
                i++;
                setTimeout(() => typeWriter(element, text, i), 50);
            }
        }
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', () => {
            renderTable();
            
            // Start typewriter effect
            const titleElement = document.getElementById('page-title');
            const titleText = titleElement.textContent;
            titleElement.textContent = '';
            typeWriter(titleElement, titleText);
        });
    </script>
</body>
</html>
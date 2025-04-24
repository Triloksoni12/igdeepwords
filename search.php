<?php
// Include header
include 'header3.php';
include 'db.php';

// Check the connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Initialize an empty array for results
$results = [];

// Check if the search query is set
if (isset($_GET['query']) && !empty($_GET['query'])) {
    $searchQuery = $_GET['query'];
    
    // Prepare the SQL query to search in multiple fields and tables
    $query = "SELECT * FROM opportunities WHERE title LIKE ? OR location LIKE ? OR department LIKE ?
              UNION
              SELECT * FROM employees WHERE name LIKE ? OR position LIKE ? OR department LIKE ?
              UNION
              SELECT * FROM projects WHERE project_name LIKE ? OR description LIKE ? OR status LIKE ?";
    
    // Prepare the statement
    $stmt = $con->prepare($query);
    
    // Bind parameters
    $likeQuery = '%' . $searchQuery . '%';
    $stmt->bind_param('sssssssss', $likeQuery, $likeQuery, $likeQuery, $likeQuery, $likeQuery, $likeQuery, $likeQuery, $likeQuery, $likeQuery);
    
    // Execute the statement
    $stmt->execute();
    
    // Fetch the results
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);
    
    // Close the statement
    $stmt->close();
}

// Close the connection
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <!-- Add your CSS here -->
</head>
<body>

<div class="container">
    <h1>Search Results</h1>
    
    <?php if (isset($_GET['query']) && !empty($_GET['query'])): ?>
        <p>Results for: <strong><?php echo htmlspecialchars($_GET['query']); ?></strong></p>

        <?php if (!empty($results)): ?>
            <ul class="list-group">
                <?php foreach ($results as $item): ?>
                    <li class="list-group-item">
                        <h5><?php echo htmlspecialchars($item['title'] ?? $item['name'] ?? $item['project_name']); ?></h5>
                        <p>Location: <?php echo htmlspecialchars($item['location'] ?? 'N/A'); ?></p>
                        <p>Department: <?php echo htmlspecialchars($item['department'] ?? 'N/A'); ?></p>
                        <p>Position: <?php echo htmlspecialchars($item['position'] ?? 'N/A'); ?></p>
                        <p>Description: <?php echo htmlspecialchars($item['description'] ?? 'N/A'); ?></p>
                        <p>Status: <?php echo htmlspecialchars($item['status'] ?? 'N/A'); ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No results found.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Please enter a search query.</p>
    <?php endif; ?>
</div>

</body>
</html>
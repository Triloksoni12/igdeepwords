<?php
include '../db.php';  // Include your database connection

if (isset($_GET['category_id'])) {
    $categoryId = $_GET['category_id'];

    // Fetch skills based on category
    $query = "SELECT skill_name FROM skills WHERE skill_category_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $skills = [];
    while ($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }

    echo json_encode($skills);
}
?>

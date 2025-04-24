<?php
session_start(); // Start the session

// Database connection
// Database connection
include '../db.php';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if ID is set in POST request
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        // Prepare the SQL delete statement
        $stmt = $pdo->prepare("DELETE FROM opportunities WHERE id = :id");
        $stmt->bindParam(':id', $id);
        
        // Execute the delete statement
        if ($stmt->execute()) {
            $_SESSION['message'] = "Opportunity deleted successfully."; // Set success message
        } else {
            $_SESSION['message'] = "Error deleting opportunity."; // Set error message
        }
    } else {
        $_SESSION['message'] = "No ID provided."; // Handle no ID case
    }

    // Redirect back to the work opportunities page after deletion
    header('Location: workOpportunities.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['message'] = "Error: " . $e->getMessage(); // Set error message
    header('Location: workOpportunities.php');
    exit;
}
?>
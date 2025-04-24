<?php
session_start();

// Database connection
include '../db.php';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['opportunity_id'])) {
        $opportunity_id = $_POST['opportunity_id'];

        // Assuming you have a table named 'applications' to store applications
        $stmt = $pdo->prepare("INSERT INTO applications (employee_id, opportunity_id) VALUES (:employee_id, :opportunity_id)");
        $stmt->execute([
            ':employee_id' => $_SESSION['employee_id'], // Assuming you store employee ID in session
            ':opportunity_id' => $opportunity_id
        ]);

        $_SESSION['message'] = "Successfully applied for the opportunity!";
    } else {
        $_SESSION['message'] = "Failed to apply for the opportunity.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Redirect back to the opportunities page
header("Location: work_opportunities.php");
exit();
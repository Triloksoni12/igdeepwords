<?php
session_start();
include '../db.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $opportunity_id = $_POST['opportunity_id'];
        $applicant_name = $_POST['applicant_name'];
        $applicant_email = $_POST['applicant_email'];
        $resume = $_FILES['resume'];

        // Validate file upload
        if ($resume['error'] !== UPLOAD_ERR_OK) {
            die("Error: File upload failed with error code " . $resume['error']);
        }

        // Ensure the uploads directory exists
        $uploadsDir = __DIR__ . '/../uploads/';
        if (!file_exists($uploadsDir)) {
            if (!mkdir($uploadsDir, 0755, true)) {
                die("Failed to create directory: $uploadsDir");
            }
        }

        // Validate file type
        $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!in_array($resume['type'], $allowedTypes)) {
            die("Error: Invalid file type. Please upload a PDF or Word document.");
        }

        // Validate file size (Max 2MB)
        $maxFileSize = 2 * 1024 * 1024;
        if ($resume['size'] > $maxFileSize) {
            die("Error: File size exceeds 2MB.");
        }

        // Prevent file overwrite by using a unique filename
        $fileExtension = pathinfo($resume['name'], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid('resume_', true) . '.' . $fileExtension;
        $resumePath = $uploadsDir . $uniqueFileName;

        // Move the uploaded file
        if (move_uploaded_file($resume['tmp_name'], $resumePath)) {
            // Insert data into database
            $stmt = $pdo->prepare("INSERT INTO applications (opportunity_id, applicant_name, applicant_email, resume_path) VALUES (:opportunity_id, :applicant_name, :applicant_email, :resume_path)");
            $stmt->execute([
                ':opportunity_id' => $opportunity_id,
                ':applicant_name' => $applicant_name,
                ':applicant_email' => $applicant_email,
                ':resume_path' => $uniqueFileName,
            ]);

            header("Location: ../workOpportunities/workOpportunities.php");
            exit();
        } else {
            echo "Error: Failed to move the uploaded file. Please check permissions.";
        }
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

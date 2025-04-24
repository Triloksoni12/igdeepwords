<?php
// Database connection
// Database connection
include '../db.php';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare SQL statement
    $stmt = $pdo->prepare("INSERT INTO opportunities (title, description, location, positions, duration, mobility, start_date, end_date, experience, active, business_unit, `function`, department, qualification, specialization, specification_file, note) 
                            VALUES (:title, :description, :location, :positions, :duration, :mobility, :start_date, :end_date, :experience, :active, :business_unit, :function, :department, :qualification, :specialization, :specification_file, :note)");

    // Assign POST values to variables
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $positions = $_POST['positions'];
    $duration = $_POST['duration'];
    $mobility = $_POST['mobility'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $experience = $_POST['experience'];
    $active = isset($_POST['active']) ? 1 : 0; // Checkbox handling
    $business_unit = $_POST['business_unit'];
    $function = $_POST['function'];
    $department = $_POST['department']; // Ensure this is set correctly
    $qualification = $_POST['qualification'];
    $specialization = $_POST['specialization'];

    // Debugging: Print department value
    echo "Department: " . htmlspecialchars($department) . "<br>";

    // Handle file upload
    if (isset($_FILES['specification_file'])) {
        if ($_FILES['specification_file']['error'] == UPLOAD_ERR_OK) {
            $specification_file = $_FILES['specification_file']['name'];
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            move_uploaded_file($_FILES["specification_file"]["tmp_name"], $target_dir . basename($specification_file));
        } else {
            echo "File upload error: " . $_FILES['specification_file']['error'];
            exit;
        }
    } else {
        echo "No file uploaded.";
        exit;
    }

    $note = $_POST['note'];

    // Bind parameters
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':positions', $positions);
    $stmt->bindParam(':duration', $duration);
    $stmt->bindParam(':mobility', $mobility);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':experience', $experience);
    $stmt->bindParam(':active', $active);
    $stmt->bindParam(':business_unit', $business_unit);
    $stmt->bindParam(':function', $function);
    $stmt->bindParam(':department', $department);
    $stmt->bindParam(':qualification', $qualification);
    $stmt->bindParam(':specialization', $specialization);
    $stmt->bindParam(':specification_file', $specification_file);
    $stmt->bindParam(':note', $note);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to the work opportunities page after successful insertion
        header('Location: workOpportunities.php');
        exit;
    } else {
        echo "Error executing query.";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
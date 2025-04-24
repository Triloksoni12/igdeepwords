<?php
// Include database connection
include '../db.php';

// Function to sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

// Retrieve and sanitize form data
$name = sanitizeInput($_POST['name']);
$employees = (int) sanitizeInput($_POST['employees']);
$phone = sanitizeInput($_POST['phone']);
$email = sanitizeInput($_POST['email']);
$address_line1 = sanitizeInput($_POST['address_line1']);
$address_line2 = sanitizeInput($_POST['address_line2']);
$country = sanitizeInput($_POST['country']);
$state = sanitizeInput($_POST['state']);
$city = sanitizeInput($_POST['city']);
$zip_code = sanitizeInput($_POST['zip_code']);
$contact_person = sanitizeInput($_POST['contact_person']);
$title = sanitizeInput($_POST['title']);
$website = sanitizeInput($_POST['website']);
$domains = implode(',', $_POST['domains'] ?? []);
$communication_mode = implode(',', $_POST['communication_mode'] ?? []);

try {
    // Update the first organization found in the database
    $stmt = $con->prepare("
        UPDATE organization SET 
            name = ?, 
            employees = ?, 
            phone = ?, 
            email = ?, 
            address_line1 = ?, 
            address_line2 = ?, 
            country = ?, 
            state = ?, 
            city = ?, 
            zip_code = ?, 
            contact_person = ?, 
            title = ?, 
            website = ?, 
            domains = ?, 
            communication_mode = ?
        LIMIT 1
    ");

    // Bind parameters
    $stmt->bind_param(
        'sisssssssssssss',
        $name,
        $employees,
        $phone,
        $email,
        $address_line1,
        $address_line2,
        $country,
        $state,
        $city,
        $zip_code,
        $contact_person,
        $title,
        $website,
        $domains,
        $communication_mode
    );

    // Execute the statement
    $stmt->execute();

    // Redirect back to the display page
    header('Location: basicinformation.php'); // Redirect to the basic information page
    exit();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

// Close statement and connection
$stmt->close();
$con->close();
?>
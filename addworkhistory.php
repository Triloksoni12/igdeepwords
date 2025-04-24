<?php

include'db.php';
    // Retrieving data from the form
    $title = $_POST['title'];
    $company_name = $_POST['companyName'];
    $start_date = $_POST['startDate'];
    $end_date = $_POST['endDate'];
    $is_current = isset($_POST['isCurrent']) ? 1 : 0; // Use 1 for 'yes' and 0 for 'no'
 // Checkbox handling (1 for checked, 0 for unchecked)

    // Database connection

    // Check connection
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // SQL query with properly formatted string values
    $q = "INSERT INTO workhistory (title, company_name, start_date, end_date, is_current) VALUES ('$title', '$company_name', '$start_date', '$end_date', '$is_current')";

    // Executing the query
    $res = mysqli_query($con, $q);

    // Feedback to the user
    if ($res) {
        echo "<script>alert('Save');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
    }

    // Closing the connection
    mysqli_close($con);
?>

<?php
// Include the database connection file
include '../db.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch submitted data
    $scales = $_POST['scale'];
    $definitions = $_POST['definition'];
    $descriptions = $_POST['description'];
    $colors = $_POST['color'];

    // Loop through each entry and update the database
    foreach ($scales as $index => $scale) {
        $definition = mysqli_real_escape_string($con, $definitions[$index]);
        $description = mysqli_real_escape_string($con, $descriptions[$index]);
        $color = mysqli_real_escape_string($con, $colors[$index]);

        // Update query
        $query = "UPDATE rating_system SET definition='$definition', description='$description', color='$color' WHERE scale='$scale'";

        if (!mysqli_query($con, $query)) {
            echo "Error updating record: " . mysqli_error($con);
        }
    }

    // Redirect back to the edit page or another page after saving
    header('Location: ratingscale.php'); // Change this to your actual page
    exit();
} else {
    echo "Invalid request method.";
}

// Close the database connection
mysqli_close($con);
?>

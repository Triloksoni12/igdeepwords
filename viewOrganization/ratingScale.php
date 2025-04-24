<?php
// Include header
include '../headers/header3.php';
include '../db.php';
include '../header.php';

// Fetch rating scale data from the database
$query = "SELECT * FROM rating_system";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rating Scale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css"> <!-- Custom CSS -->

    <style>
        body {
            background-color: #f8f9fa;
            /* Light background for the page */
            font-family: Arial, sans-serif;
            
        }

        .container {
            margin-top: 30px;
            /* Add space above the container */
        }

        .card {
            border-radius: 15px;
            /* Rounded corners for the card */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            /* Soft shadow */
            margin-top: 20px;
            border: 1px solid #ddd;
            overflow: hidden;
            background-color: #fff;
        }

        .card-header {
            background-color: #007bff;
            /* Bootstrap primary color */
            color: white;
            /* White text for header */
            border-top-left-radius: 15px;
            /* Rounded corners */
            border-top-right-radius: 15px;
            /* Rounded corners */
            padding: 15px;
            /* Padding for better spacing */
        }

        .table th a {
            color: white;
            /* Set link color to white */
        }

        .header-link {
            color: white;
            /* Set link color to white */
            text-decoration: none;
            /* Remove underline */
        }

        .header-link:hover {
            text-decoration: underline;
            /* Optional: underline on hover */
        }

        .table th {
            background-color: #007bff;
            /* Bootstrap primary color for table header */
            color: white;
            /* White text for table header */
            cursor: pointer;
            /* Indicate sortable columns */
            padding: 15px;
            text-align: left;
            /* Align text to the left */
        }

        .active-toggle {
            cursor: pointer;
            /* Pointer for checkbox */
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
            /* Adjust button padding */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .color-box {
            width: 20px;
            height: 20px;
            display: inline-block;
            margin-right: 10px;
        }

        .edit-btn,
        .save-btn {
            margin: 20px 0;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            text-align: center;
            border-radius: 5px;
        }

        .edit-btn:hover,
        .save-btn:hover {
            background-color: #0056b3;
        }

        .editable {
            display: none;
        }

        .text-end {
            text-align: right;
        }
    </style>

    <script>
        function toggleEdit() {
            const tableView = document.getElementById('table-view');
            const editView = document.getElementById('edit-view');
            const editButton = document.getElementById('edit-button');
            const saveButton = document.getElementById('save-button');

            // Toggle visibility for table view and edit view
            tableView.style.display = tableView.style.display === 'none' ? 'table' : 'none';
            editView.style.display = editView.style.display === 'none' ? 'block' : 'none';

            // Toggle visibility for edit and save buttons
            editButton.style.display = editButton.style.display === 'none' ? 'inline-block' : 'none';
            saveButton.style.display = saveButton.style.display === 'none' ? 'inline-block' : 'none';
        }
    </script>
</head>

<body>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Rating Scale</h1>
        </div>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="#"><i class="fas fa-building"></i> View Organization</a></li>
                <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-star"></i> Rating Scale</li>
            </ol>
        </nav>


        <!-- Opportunity Information Section -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center header-bg">
                <h4 class="mb-0">Rating Scale</h4>
            </div>
            <div class="card-body">
                <!-- Display Table -->
                <div id="table-view">
                    <table>
                        <thead>
                            <tr>
                                <th>Scale</th>
                                <th>Definition</th>
                                <th>Skill Response Description</th>
                                <th>Scale Color Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['scale']); ?></td>
                                    <td><?php echo htmlspecialchars($row['definition']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td>
                                        <span class="color-box"
                                            style="background-color: <?php echo htmlspecialchars($row['color']); ?>;"></span>
                                        <?php echo htmlspecialchars($row['color']); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Edit Form -->
                <div id="edit-view" class="editable" style="display: none;">
                    <form method="POST" action="save_ratingscale.php">
                        <table>
                            <thead>
                                <tr>
                                    <th>Scale</th>
                                    <th>Definition</th>
                                    <th>Skill Response Description</th>
                                    <th>Scale Color Code</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Reset result pointer and fetch again for editing form
                                mysqli_data_seek($result, 0);
                                while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                    <tr>
                                        <td><input type="number" name="scale[]"
                                                value="<?php echo htmlspecialchars($row['scale']); ?>" readonly></td>
                                        <td><input type="text" name="definition[]"
                                                value="<?php echo htmlspecialchars($row['definition']); ?>"></td>
                                        <td><input type="text" name="description[]"
                                                value="<?php echo htmlspecialchars($row['description']); ?>"></td>
                                        <td><input type="text" name="color[]"
                                                value="<?php echo htmlspecialchars($row['color']); ?>"
                                                style="background-color: <?php echo htmlspecialchars($row['color']); ?>;">
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <div class="text-end">
                            <button type="submit" id="save-button" class="save-btn" style="display: none;">Save
                                Changes</button>
                        </div>
                    </form>
                </div>

                <!-- Edit Button -->
                <div class="row">
                    <div class="col-md-12 text-end">
                        <button id="edit-button" class="btn btn-dark" onclick="toggleEdit()">Edit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Include footer
    include '../footer.php';
    ?>

    <script src="../app.js"></script>
</body>

</html>

<?php
// Close the database connection
mysqli_close($con);
?>

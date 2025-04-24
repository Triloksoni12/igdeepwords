<?php
session_start();
if (!isset($_SESSION['graph_user_data'])) {
    header("Location: ../login.php");
    exit;
}
$userData = $_SESSION['graph_user_data'];
$username = $userData['displayName'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
<style>
        #navbarhead{
            position: fixed;
            top: 0;
            width: 100%;
            height: 8.8%;
            z-index: 1030;
        }

        body {
            padding-top: 70px;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .profile-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            background-color: #6c757d;
            border-radius: 50%;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        form[role="search"] {
            max-width: 600px;
            width: 100%;
        }
    </style>
</head>

<body>
<!-- Navbar HTML only, no DOCTYPE or HTML tag -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="navbarhead">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">ForecastHR</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <!-- Search bar -->
            <form class="d-flex mx-lg-auto mt-3 mt-lg-0" role="search" action="../search.php" method="GET">
                <input class="form-control me-2" type="search" name="query" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-light" type="submit">Search</button>
            </form>

            <!-- Profile dropdown -->
            <div class="dropdown ms-lg-auto mt-3 mt-lg-0">
                <button class="btn btn-dark dropdown-toggle d-flex align-items-center" id="profileDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="profile-icon" style="width: 35px; height: 35px; background-color: #6c757d; border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center;">
                        <?php echo strtoupper(substr($username, 0, 1)); ?>
                    </div>
                    <span class="ms-2"><?php echo htmlspecialchars($username); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="../my-profile.php">My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../logout.php">Log out</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
</body>
</html>

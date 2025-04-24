<?php

// session_start();
include 'db.php';
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check email and password in the database
    $q = "SELECT * FROM employee WHERE email = '$username' AND password = '$password'";
    $res = mysqli_query($con, $q);

    if (mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);

        // Store session data
        $_SESSION['employee_code'] = $row['employee_code'];
        $_SESSION['username'] = $row['first_name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role_id'] = $row['role_id'];

        echo "
        <script>
            console.log('data received');
            window.location = 'dashboard.php';
        </script>";
        exit();
    } else {
        $error_message = "Invalid email or password!";
    }
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #005db7, #ffffff);

        }

        .container-fluid {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 900px;
            height: 80vh;
            display: flex;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 20px;
            overflow: hidden;
            transform: scale(0.9);
            transition: transform 0.4s ease;
        }

        .login-card:hover {
            transform: scale(1);
        }

        .login-left {
            background-color: #ffffff;
            padding: 40px;
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            opacity: 0;
            animation: fadeInLeft 1s forwards;
        }

        .login-left h2 {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #3a86ff;
            opacity: 0;
            animation: fadeIn 0.8s 0.3s forwards;
        }

        .login-left .form-group {
            width: 100%;
        }

        .login-left .form-control {
            background-color: #f7f8fa;
            border: none;
            border-radius: 5px;
            height: 45px;
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        .login-left .form-control:focus {
            background-color: #e9f0ff;
            box-shadow: 0 0 8px rgba(58, 134, 255, 0.3);
        }

        .login-left .btn-primary {
            background-color: #3a86ff;
            border: none;
            border-radius: 5px;
            height: 45px;
            width: 100%;
            transition: background-color 0.3s;
        }

        .login-left .btn-primary:hover {
            background-color: #2d5fbf;
        }

        .login-left .forgot-password {
            color: #3a86ff;
            font-size: 14px;
            text-decoration: none;
            float: right;
            margin-top: 15px;
            transition: color 0.3s;
        }

        .login-left .forgot-password:hover {
            color: #2d5fbf;
        }

        .error {
            color: red;
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
            padding: 5px;
            border-radius: 5px;
            text-align: center;
        }

        /* Info Section Styling */
        .info-section {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 0;
            overflow: hidden;
        }

        .info-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: opacity 0.5s ease-in-out;
        }

        /* Keyframes for Animation */
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-card {
                flex-direction: column;
                height: auto;
            }

            .login-left {
                width: 100%;
                padding: 20px;
            }

            .info-section {
                width: 100%;
                height: 250px;
            }

            .info-section img {
                height: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="login-card">
            <!-- Left Side (Login Form) -->
            <div class="login-left">
                <h2>Welcome to ForecastHR</h2>
                <form action="" method="post">
                    <div class="form-group">
                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Username or email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                            required>
                        <a href="forgotPassword.php" class="forgot-password">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                    <p class="error"><?php echo $error_message; ?></p>
                </form>
            </div>

            <!-- Right Side (Information Section) -->
            <div class="info-section">
                <img src="loginimg.jpeg" alt="HR Illustration">
            </div>
        </div>
    </div>

</body>

</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Dummy validation for demonstration purposes
    // Typically, you would check if the email exists in your database and then send a reset link
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Success message (simulate email sent)
        $message = "An email with password reset instructions has been sent to " . $email;
        echo "<script>alert('$message');</script>";
    } else {
        $error_message = "Invalid email address!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(120deg, #005db7, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            font-family: Arial, sans-serif;
        }

        .container-fluid {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .forgot-card {
            width: 100%;
            max-width: 600px;
            background-color: #fff;
            padding: 40px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 20px;
            text-align: center;
            animation: bounceIn 1s ease;
        }

        h2 {
            color: #3a86ff;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: bold;
        }

        .input-field {
            margin-bottom: 20px;
        }

        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            transition: all 0.3s ease;
        }

        /* Hover effect for input */
        input[type="email"]:hover {
            border-color: #f12711;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #3a86ff;
            border: none;
            color: white;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        /* Glowing hover effect for the submit button */
        input[type="submit"]:hover {
            background: linear-gradient(90deg, #80bdff, #007bff, #0056b3);
            box-shadow: 0 0 10px #007bff, 0 0 10px #80bdff, 0 0 10px #0056b3;
        }

        /* Bounce-in animation for the container */
        @keyframes bounceIn {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            60% {
                transform: scale(1.1);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        /* Error message styling */
        .error {
            color: red;
            font-size: 14px;
            margin-top: 15px;
            border-radius: 5px;
            padding: 10px;
        }

        .back-to-login {
            margin-top: 10px;
            display: block;
            color: #3a86ff;
            text-decoration: none;
        }

        .back-to-login:hover {
            text-decoration: underline;
        }

        /* Responsive Design for smaller screens */
        @media (max-width: 768px) {
            .forgot-card {
                padding: 20px;
            }

            input[type="submit"] {
                font-size: 16px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="forgot-card">
            <h2>Forgot Password</h2>
            <p>Enter your email to receive password reset instructions</p>
            <form action="forgot_password.php" method="post">
                <div class="input-field">
                    <input type="email" id="email" name="email" placeholder="Email Address" required>
                </div>
                <input type="submit" value="Send Instructions">
                <a href="login.php" class="back-to-login">Back to Login</a>
                <p class="error"><?php if (isset($error_message))
                    echo $error_message; ?></p>
            </form>
        </div>
    </div>
</body>

</html>
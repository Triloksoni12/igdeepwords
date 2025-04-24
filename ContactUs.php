<?php


$contactInfo = [
    ["icon" => "map-pin", "title" => "Office Location", "content" => "i-Connectresources International Private Limited,STPI Nehru Nagar (East),Bhilai-490020 Chattisgarh  "],
    ["icon" => "phone", "title" => "Phone Number", "content" => "+1 609-474-0093"],
    ["icon" => "mail", "title" => "Email Address", "content" => "ForecastHR@gmail.com"],
    ["icon" => "clock", "title" => "Business Hours", "content" => "Monday - Friday: 11:00 AM - 7    :00 PM PST"]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Leaflet CSS for the map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"
        crossorigin="anonymous">

   
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #3b82f6;
            --primary-lighter: #60a5fa;
            --secondary: #10b981;
            --accent: #8b5cf6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            /* Prevent horizontal scroll */
        }
        .background {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
            z-index: -1;
            background: linear-gradient(90deg, #020024, #64649f, #00d4ff);
            background-size: 600% 600%;
            /* animation: gradientAnimation 10s ease infinite; */
        }

        .stars {
            position: absolute;
            width: 1px;
            height: 1px;
            background: transparent;
            box-shadow: 0 0 2px #fff, 10px 10px 5px #f0f, 20px 20px 10px #0ff;
            animation: animStars 50s linear infinite;
        }

        .stars:nth-child(2) {
            box-shadow: 0 0 2px #fff, -10px -10px 5px #f0f, -20px -20px 10px #0ff;
            animation-duration: 100s;
        }

        .stars:nth-child(3) {
            box-shadow: 0 0 2px #fff, -5px -5px 2.5px #f0f, -10px -10px 5px #0ff;
            animation-duration: 150s;
        }

        @keyframes animStars {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-2000px);
            }
        }

        /* bubble1s Animation */



        /* Bubbles Animation */
        .bubbles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
        }

        .bubble {
            position: absolute;
            bottom: -100px;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: rise 10s infinite ease-in;
        }

        .bubble:nth-child(2n) {
            width: 60px;
            height: 60px;
            animation-duration: 12s;
            animation-delay: 2s;
        }

        .bubble:nth-child(3n) {
            width: 80px;
            height: 80px;
            animation-duration: 14s;
            animation-delay: 4s;
        }

        .bubble:nth-child(4n) {
            width: 100px;
            height: 100px;
            animation-duration: 16s;
            animation-delay: 6s;
        }

        @keyframes rise {
            0% {
                transform: translateY(0) translateX(0);
            }

            100% {
                transform: translateY(-1200px) translateX(200px);
            }
        }



        .bubbles1 {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
        }

        .bubble1 {
            position: absolute;
            left: 1200px;
            bottom: -100px;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: rise1 15s infinite ease-in;
        }

        .bubble1:nth-child(2n) {
            width: 60px;
            height: 60px;
            animation-duration: 12s;
            animation-delay: 3s;
        }

        .bubble1:nth-child(3n) {
            width: 80px;
            height: 80px;
            animation-duration: 14s;
            animation-delay: 6s;
        }

        .bubble1:nth-child(4n) {
            width: 100px;
            height: 100px;
            animation-duration: 16s;
            animation-delay: 9s;
        }

        @keyframes rise1 {
            0% {
                transform: translateY(0) translateX(0);
            }

            100% {
                transform: translateY(200px) translateX(-1200px);
            }
        }

        .stars {
            position: absolute;
            width: 2px;
            height: 2px;
            background-color: #ffffff;
            box-shadow: 0 0 5px #ffffff;
            opacity: 0;
            animation: twinkle 1.5s infinite;
        }

        @keyframes twinkle {
            0% {
                opacity: 0;
                transform: scale(0.5);
            }

            50% {
                opacity: 1;
                transform: scale(1);
            }

            100% {
                opacity: 0;
                transform: scale(0.5);
            }
        }


        /* Fog Effect */
        .fog {
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(white, rgba(255, 255, 255, 0.1));
            opacity: 0.3;
            background-size: cover;
            background-repeat: no-repeat;
            mask-image: url('https://www.transparenttextures.com/patterns/45-degree-fabric-light.png');
            mask-size: cover;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;

            padding: 20px;
            border-radius: 12px;
            box-shadow: transparent;
            
        }

        .hero {
            background: transparent;
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .navbar {
            width: 100%;
            background: tra
            padding: 10px 20px;
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #80bdff;
        }

        .navbar-nav .nav-link {
            color: white;
            font-weight: 500;
            margin-right: 20px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #80bdff;
            transform: scale(1.05);
        }

        .collapse {
            justify-content: flex-end;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            padding: 4rem 0;
        }

        @media (min-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .contact-info-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .contact-info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .info-icon {
            width: 40px;
            height: 40px;
            padding: 10px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--primary) 100%);
            margin-right: 1rem;
        }

        .info-icon svg {
            width: 100%;
            height: 100%;
            stroke: white;
        }

        .map-container {
            height: 400px;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.875rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            outline: none;
            text-decoration: none;
            background-color: var(--primary);
            color: white;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

       
        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (max-width: 1200px) {
        .container {
            margin: 50px auto;
            max-width: 90%;
        }
    }

    @media (max-width: 992px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }

        .map-container {
            height: 300px;
        }
    }

    @media (max-width: 768px) {
        .hero {
            padding: 3rem 0;
        }

        .hero h1 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .contact-form {
            padding: 1.5rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .container {
            margin: 30px auto;
        }

        .hero h1 {
            font-size: 2rem;
        }

        .contact-info-card {
            flex-direction: column;
            text-align: center;
        }

        .info-icon {
            margin-right: 0;
            margin-bottom: 1rem;
        }

        .map-container {
            height: 250px;
        }
    }

    @media (max-width: 480px) {
        .hero {
            padding: 2rem 0;
        }

        .hero h1 {
            font-size: 1.75rem;
        }

        .hero p {
            font-size: 0.9rem;
        }

        .contact-form {
            padding: 1rem;
        }

        .form-input {
            padding: 0.5rem;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
        }
    }

    .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .z-10 {
            z-index: 10;
        }

        .max-w-4xl {
            max-width: 64rem;
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }

        .text-7xl {
            font-size: 5rem;
        }

        .font-bold {
            font-weight: 700;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .gradient-text {
            background: linear-gradient(90deg, #007BFF, #00C6FF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-xl {
            font-size: 1.25rem;
        }

        .text-muted-foreground {
            color: rgba(224, 224, 224, 0.6);
        }

        .mb-8 {
            margin-bottom: 2rem;
        }

        .space-x-4 {
            margin-left: -1rem;

            > :not([hidden])~ :not([hidden]) {
                margin-left: 1rem;
            }
        }

        .inline-flex {
            display: inline-flex;
        }

        .button {
            background: transparent;
            display: inline-flex;
            align-items: center;
            padding: 12px 24px;
            /* px-6 py-3 */
            font-size: 1.125rem;
            /* text-lg */
            font-weight: 500;
            /* font-medium */
            color: #fff;
            /* text-blue-500 */
            border: 2px solid #3b82f6;
            /* border-2 border-blue-500 */
            border-radius: 0.5rem;
            /* rounded-lg */
            transition: background-color 0.3s, color 0.3s;
        }

        .button:hover {
            background-color: #3b82f6;
            /* hover:bg-blue-500 */
            color: #ffffff;
            /* hover:text-white */
        }


        .items-center {
            align-items: center;
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .py-3 {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .text-lg {
            font-size: 1.125rem;
        }

        .font-medium {
            font-weight: 500;
        }

        .text-white {
            color: white;
        }

        .bg-gradient-to-r {
            background-image: linear-gradient(to right, var(--tw-gradient-stops));
        }

        .from-blue-500 {
            --tw-gradient-from: #1E40AF;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(30, 64, 175, 0));
        }

        .to-blue-700 {
            --tw-gradient-to: #1D4ED8;
        }

        .rounded-lg {
            border-radius: 0.5rem;
        }

        .hover\:from-blue-600:hover {
            --tw-gradient-from: #2563EB;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(37, 99, 235, 0));
        }

        .hover\:to-blue-800:hover {
            --tw-gradient-to: #1E3A8A;
        }

        .border-2 {
            border-width: 2px;
        }

        .border-blue-500 {
            border-color: #1E40AF;
        }

        .hover\:bg-blue-500:hover {
            background-color: #1E40AF;
        }

        .hover\:text-white:hover {
            color: white;
        }

        .mb-12 {
            margin-bottom: 3rem;
        }

        .grid {
            display: grid;
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        .md\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .lg\:grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .gap-8 {
            gap: 2rem;
        }

        .p-6 {
            padding: 1.5rem;
        }

        .hover-scale {
            transition: transform 0.3s ease-in-out;
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }

        .text-4xl {
            font-size: 2.25rem;
        }

        .items-center {
            align-items: center;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .w-12 {
            width: 3rem;
        }

        .h-12 {
            height: 3rem;
        }

        .rounded-full {
            border-radius: 9999px;
        }

        .mr-4 {
            margin-right: 1rem;
        }

        .font-semibold {
            font-weight: 600;
        }

        .text-sm {
            font-size: 0.875rem;
        }

        .italic {
            font-style: italic;
        }

        #contact {
            padding-top: 5rem;
        }



        .max-w-7xl {
            max-width: 80rem;
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .md\:grid-cols-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .border-t {
            border-top-width: 1px;
        }

        .border-muted {
            border-color: rgba(224, 224, 224, 0.1);
        }

        .text-muted-foreground a {
            color: rgba(224, 224, 224, 0.6);
            text-decoration: none;
        }

        .text-muted-foreground a:hover {
            text-decoration: underline;
        }

        /* Glass Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Testimonial Card */
        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
<div class="background">
        <!-- Stars -->
        <div class="stars"></div>
        <div class="stars"></div>
        <div class="stars"></div>
        <div class="stars"></div>
        <div class="stars"></div>

        <!-- White Bubbles -->
        <div class="bubbles">
            <!-- <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div> -->
            <!-- <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div> -->
        </div>

        <!-- Blue Bubbles -->
        <div class="bubble1s1">
            <div class="bubble1"></div>
            <div class="bubble1"></div>
            <div class="bubble1"></div>
            <div class="bubble1"></div>
            <!-- <div class="bubble1"></div>
            <div class="bubble1"></div>
            <div class="bubble1"></div>
            <div class="bubble1"></div> -->
        </div>
    </div>


   <!-- Navbar -->
   <div class="content">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">ForecastHR</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="AboutUs.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact</a></li>
                    <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="min-h-screen">
        <!-- Hero Section -->
        <div class="hero">
            <div class="container">
                <div class="animate__animated animate__fadeIn" style="text-align: center;">
                    <h1 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem;">
                        Contact Us
                    </h1>
                    <p style="font-size: 1.25rem; opacity: 0.9; max-width: 36rem; margin: 0 auto;">
                        Get in touch with our team for any inquiries or support needs
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Grid -->
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="fade-in">
                    <div class="contact-form">
                        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 2rem; color: #1f2937;">
                            Send us a Message
                        </h2>
                        <form id="contactForm" action="#" method="POST">
                            <div class="form-group">
                                <label class="form-label" for="name">Full Name</label>
                                <input type="text" id="name" name="name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="number">Phone</label>
                                <input type="number" id="number" name="number" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="Company">Company</label>
                                <input type="text" id="Company" name="Company" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="message">Message</label>
                                <textarea id="message" name="message" rows="5" class="form-input" required></textarea>
                            </div>
                            <button type="submit" class="btn">
                                Send Message
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" style="margin-left: 0.5rem;">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Info & Map -->
                <div>
                    <!-- Contact Info Cards -->
                    <div class="fade-in" style="margin-bottom: 2rem;">
                        <?php foreach ($contactInfo as $info): ?>
                            <div class="contact-info-card">
                                <div class="info-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <?php if ($info['icon'] === 'map-pin'): ?>
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        <?php elseif ($info['icon'] === 'phone'): ?>
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                            </path>
                                        <?php elseif ($info['icon'] === 'mail'): ?>
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                            </path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        <?php elseif ($info['icon'] === 'clock'): ?>
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        <?php endif; ?>
                                    </svg>
                                </div>
                                <div>
                                    <h3 style="font-weight: 600; color: #374151; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($info['title']); ?>
                                    </h3>
                                    <p style="color: #6b7280;">
                                        <?php echo htmlspecialchars($info['content']); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                   
                    <!-- Map -->
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3719.5318197574493!2d81.3203119752994!3d21.21074968150292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a293d0024db5c0f%3A0xa88e714cb6c4427!2si-Connectresources%20International%20Private%20Limited!5e0!3m2!1sen!2sin!4v1736695781944!5m2!1sen!2sin"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <footer class="relative py-12 px-4 z-10 border-t border-muted">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">HRM System</h3>
                    <p class="text-muted-foreground">Transforming HR management with innovative solutions.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-muted-foreground">
                        <li><a href="#features">Features</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#enterprise">Enterprise</a></li>
                        <li><a href="#security">Security</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-muted-foreground">
                        <li><a href="#about">About</a></li>
                        <li><a href="#careers">Careers</a></li>
                        <li><a href="#blog">Blog</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2 text-muted-foreground">
                        <li><a href="#docs">Documentation</a></li>
                        <li><a href="#api">API Reference</a></li>
                        <li><a href="#support">Support</a></li>
                        <li><a href="#status">Status</a></li>
                    </ul>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Bootstrap components
        $(document).ready(function () {
            // This ensures that the collapse functionality works
            $('[data-bs-toggle="collapse"]').collapse();
        });
    </script>

    <script>


        // Intersection Observer for fade-in animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.fade-in').forEach((element) => {
            observer.observe(element);
        });

        // Form submission handling
        document.getElementById('contactForm').addEventListener('submit', function (event) {
            event.preventDefault();

            // Here you would typically send the form data to the server using AJAX
            // For this example, we'll just show a success message
            Swal.fire({
                icon: 'success',
                title: 'Message Sent!',
                text: 'Your message has been successfully sent. We will get back to you soon!',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                this.reset(); // Reset the form after the alert is closed
            });
        });

        <?php if (isset($success_message)): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?php echo $success_message; ?>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2563eb'
            });
        <?php endif; ?>
    </script>
     <script>
        // Generate Stars Dynamically
        function generateStars() {
            const starContainer = document.querySelector('.background');
            for (let i = 0; i < 50; i++) {
                let star = document.createElement('div');
                star.classList.add('stars');
                star.style.top = `${Math.random() * 100}vh`;
                star.style.left = `${Math.random() * 100}vw`;
                star.style.animationDelay = `${Math.random() * 3}s`;
                starContainer.appendChild(star);
            }
        }

        // Generate Bubbles Dynamically
        function generateBubbles() {
            const bubbleContainer = document.querySelector('.bubbles');
            const bubble1Container = document.querySelector('.bubble1s1');

            for (let i = 0; i < 20; i++) {
                let bubble = document.createElement('div');
                bubble.classList.add('bubble');
                bubble.style.left = `${Math.random() * 100}vw`;
                bubble.style.animationDelay = `${Math.random() * 4}s`;
                bubbleContainer.appendChild(bubble);

                let bubble1 = document.createElement('div');
                bubble1.classList.add('bubble1');
                bubble1.style.left = `${Math.random() * 100}vw`;
                bubble1.style.animationDelay = `${Math.random() * 5}s`;
                bubble1Container.appendChild(bubble1);
            }
        }

        // Initialize the background animation
        generateStars();
        generateBubbles();
    </script>
    <script>
        feather.replace();
    </script>
</body>

</html>

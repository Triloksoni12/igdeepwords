<?php
$features = [
    [
        "icon" => "users",
        "title" => "Employee Management",
        "description" => "Efficiently manage employee profiles with comprehensive tools for adding, editing, and exporting details."
    ],
    [
        "icon" => "file-spreadsheet",
        "title" => "Skill Reports",
        "description" => "Generate detailed reports on employee skills and competencies to make informed decisions."
    ],
    [
        "icon" => "file-input",
        "title" => "Data Import/Export",
        "description" => "Seamlessly import and export data with Excel file support for easy data management."
    ],
    
    [
        "icon" => "briefcase",
        "title" => "Work Opportunities",
        "description" => "Browse and manage internal job opportunities to facilitate career growth."
    ],
    [
        "icon" => "network",
        "title" => "Organization Chart",
        "description" => "Visualize your company structure with dynamic organizational charts."
    ],
    [
        "icon" => "target",
        "title" => "Skill Gap Analysis",
        "description" => "Identify and address skill gaps to optimize workforce capabilities."
    ]
];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ForecastHR</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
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
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
            line-height: 1.6;
        }
        
        .navbar {
            width: 100%;
            background: rgba(0, 0, 0, 0.8);
            padding: 10px 20px;
            position: fixed;
            top: 0;
            z-index: 10;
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

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
            margin-top: 10px;
        }
        
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 5rem 0;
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
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.5;
        }
        
        .hero-content {
    max-width: 48rem;
    margin: 100px auto;
    text-align: center;
    position: relative;
    z-index: 1;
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
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background-color: white;
            color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: #f8fafc;
        }
        
        .btn-outline {
            border: 2px solid white;
            color: white;
            background: transparent;
        }
        
        .btn-outline:hover {
            background-color: rgba(255,255,255,0.1);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 2rem;
            padding: 4rem 0;
        }
        
        @media (min-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .features-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            width: 48px;
            height: 48px;
            padding: 12px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--primary) 100%);
            margin-bottom: 1.5rem;
        }
        
        .feature-icon svg {
            width: 100%;
            height: 100%;
            stroke: white;
        }
        
        .tech-stack {
            background: white;
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .tech-stack::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--primary-light), transparent);
        }
        
        .tech-item {
            display: inline-flex;
            align-items: center;
            background: #f8fafc;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            margin: 0.5rem;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        
        .tech-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: var(--primary-lighter);
        }
        
        .tech-icon {
            width: 24px;
            height: 24px;
            margin-right: 0.75rem;
            color: var(--primary);
        }
        
        .setup-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .setup-card {
            max-width: 48rem;
            margin: 0 auto;
            background: white;
            border-radius: 1.5rem;
            padding: 3rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        }
        
        .code-block {
            background: #1e293b;
            color: #e2e8f0;
            padding: 1.5rem;
            border-radius: 0.75rem;
            font-family: 'Monaco', 'Consolas', monospace;
            margin: 1.5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .code-block::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 65%, rgba(255,255,255,0.05) 100%);
            pointer-events: none;
        }
        




/* Google Font */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

:root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --primary-light: #3b82f6;
    --primary-lighter: #60a5fa;
    --secondary: #10b981;
    --accent: #8b5cf6;
}

/* General Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

/* Benefits Section */
.benefits-section {
    padding: 80px 20px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    text-align: center;
}

.benefits-section .section-title {
    font-size: 42px;
    font-weight: 700;
    color: white;
    margin-bottom: 20px;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.benefits-section .section-description {
    font-size: 18px;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 40px;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.7;
}

/* Card container */
.benefit-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    justify-items: center;
    margin-top: 40px;
}

/* Benefit Card */
.benefit-card {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 6px 30px rgba(0, 0, 0, 0.15);
    text-align: center;
    max-width: 320px;
    height: 100%;
    transition: all 0.3s ease-in-out;
    overflow: hidden;
    background-color: #f8f9fa;
}

.benefit-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
    background-color: #ffffff;
}

/* Benefit Header */
.benefit-header {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
}

/* Icon */
.benefit-icon {
    font-size: 48px;
    color: var(--primary);
    margin-right: 20px;
    transition: transform 0.3s ease-in-out;
}

.benefit-icon:hover {
    transform: rotate(15deg);
}

/* Benefit Title */
.benefit-title {
    font-size: 24px;
    font-weight: 600;
    color: #333333;
    margin: 0;
    letter-spacing: 1px;
    text-transform: capitalize;
}

/* Benefit Content */
.benefit-content {
    padding-top: 20px;
    color: #555555;
    font-size: 16px;
    line-height: 1.8;
}

/* Media Queries */
@media screen and (max-width: 768px) {
    .benefits-section {
        padding: 60px 20px;
    }

    .benefit-cards {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
}

@media screen and (max-width: 480px) {
    .benefit-cards {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .benefit-card {
        padding: 25px;
    }
}




        /* FAQ Section Styling */
.faq {
    padding: 60px 0;
    background-color: #f9f9f9;
    text-align: center;
}

.faq h2 {
    font-size: 2rem;
    margin-bottom: 40px;
    font-family: 'Arial', sans-serif;
}

.faq-item {
    background-color: #ffffff;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    cursor: pointer;
    border-radius: 5px;
    text-align: left;
}

.faq-item:hover {
    transform: translateY(-5px);
}

.faq-item .faq-question {
    display: flex;
    align-items: center;
    font-size: 1.25rem;
    font-weight: bold;
    color: #003366;
    cursor: pointer;
}

.faq-item .toggle-icon {
    margin-right: 15px;
    font-size: 1.5rem;
    color: #003366;
}

.faq-item .answer {
    font-size: 1rem;
    color: #555;
    line-height: 1.5;
    display: block;
    margin-top: 10px;
    padding: 10px 0;
    overflow: hidden;
    max-height: 0; /* Start with height as 0 */
    transition: max-height 0.5s ease-out; /* Smooth animation */
}

.faq-item .answer.show {
    max-height: 1000px; /* Allow answer to expand fully */
}

.faq-item .faq-question:hover {
    color: #0066cc;
}

@media (max-width: 768px) {
    .faq h2 {
        font-size: 1.5rem;
    }

    .faq-item {
        padding: 15px;
    }

    .faq-item .question {
        font-size: 1rem;
    }

    .faq-item .answer {
        font-size: 0.9rem;
    }
}

        .footer {
            background-color: rgba(0, 0, 0, 0.9);
            padding: 15px 0;
            color: #f8f9fa;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .footer-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #80bdff;
        }

        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">ForecastHR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="AboutUs.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact</a></li>
                    <li class="nav-item"><a href="login1.php" class="nav-link">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="min-h-screen">
        <!-- Hero Section -->
        <div class="hero">
            <div class="container">
                <div class="hero-content animate__animated animate__fadeIn">
                    <h1 style="font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; line-height: 1.2;">
                        Modern Employee Management System
                    </h1>
                    <p style="font-size: 1.25rem; margin-bottom: 2.5rem; opacity: 0.9; max-width: 36rem; margin-left: auto; margin-right: auto;">
                        Streamline your HRM operations with our comprehensive ForecastHR solution
                    </p>
                    <div style="display: flex; gap: 1.5rem; justify-content: center;">
                        <button class="btn btn-primary animate-float">
                        <a href="login.php" class="nav-link">Try Demo</a>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 0.5rem;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </button>
                        <button class="btn btn-outline">
                            
                             <a href="#ContactUs" class="nav-link">Contact Sales</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="container" id="features">
            <h2 style="text-align: center; font-size: 2.5rem; font-weight: 700; margin: 4rem 0 2rem; color: #1f2937;">
                Powerful Features Of Forecast HR
            </h2>
            <div class="features-grid">
                <?php foreach ($features as $index => $feature): ?>
                <div class="feature-card fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <?php if ($feature['icon'] === 'users'): ?>
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            <?php elseif ($feature['icon'] === 'file-spreadsheet'): ?>
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M8 13h8"></path><path d="M8 17h8"></path><path d="M8 9h1"></path>
                            <?php elseif ($feature['icon'] === 'user-check'): ?>
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline>
                            <?php elseif ($feature['icon'] === 'file-input'): ?>
                                <path d="M4 22h14a2 2 0 0 0 2-2V7.5L14.5 2H6a2 2 0 0 0-2 2v4"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M2 15h10"></path><path d="M9 18l3-3-3-3"></path>
                            <?php elseif ($feature['icon'] === 'thumbs-up'): ?>
                                <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                            <?php elseif ($feature['icon'] === 'briefcase'): ?>
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            <?php elseif ($feature['icon'] === 'network'): ?>
                                <circle cx="12" cy="12" r="4"></circle><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"></path>
                            <?php elseif ($feature['icon'] === 'target'): ?>
                                <circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle>
                            <?php endif; ?>
                        </svg>
                    </div>
                    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #1f2937;">
                        <?php echo htmlspecialchars($feature['title']); ?>
                    </h3>
                    <p style="color: #6b7280;">
                        <?php echo htmlspecialchars($feature['description']); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Technology Stack -->
       

        <!-- Setup Section
        <div class="setup-section">
            <div class="container">
                <div class="setup-card">
                    <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 1.5rem; color: #1f2937;">Quick Setup</h2>
                    <div class="code-block">
                        <code>composer require your-company/emp-management</code>
                    </div>
                    <p style="color: #4b5563; margin-bottom: 2rem; font-size: 1.125rem;">
                        Get started in minutes with our simple setup process. Configure your environment, 
                        set up authentication, and you're ready to go. Our detailed documentation covers 
                        everything from basic setup to advanced customization.
                    </p>
                    <button class="btn btn-primary" style="background-color: var(--primary); color: white;">
                        View Documentation
                    </button>
                </div>
            </div>

            
        </div> -->



        <section id="benefits" class="benefits-section">
    <div class="container">
        <h2 class="section-title">How ForecastHR Benefits Your Organization</h2>
        <p class="section-description">ForecastHR helps your organization streamline HR processes, optimize workforce, and drive better results. Here's how:</p>
        
        <div class="benefit-cards">
            <!-- Benefit 1 -->
            <div class="benefit-card">
                <div class="benefit-header">
                    <div class="benefit-icon">
                        <i class="fas fa-cogs"></i> <!-- Using Font Awesome 'cogs' icon for Efficiency -->
                    </div>
                    <h3 class="benefit-title">Improve Efficiency</h3>
                </div>
                <div class="benefit-content">
                    <p class="benefit-description">Automate time-consuming HR tasks, reduce errors, and boost productivity by focusing your team's efforts on strategic goals.</p>
                </div>
            </div>

            <!-- Benefit 2 -->
            <div class="benefit-card">
                <div class="benefit-header">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i> <!-- Using Font Awesome 'chart-line' icon for Data Insights -->
                    </div>
                    <h3 class="benefit-title">Enhanced Data Insights</h3>
                </div>
                <div class="benefit-content">
                    <p class="benefit-description">Unlock actionable insights from your workforce data to make informed decisions on employee performance and growth strategies.</p>
                </div>
            </div>

            <!-- Benefit 3 -->
            <div class="benefit-card">
                <div class="benefit-header">
                    <div class="benefit-icon">
                        <i class="fas fa-users-cog"></i> <!-- Using Font Awesome 'users-cog' icon for Employee Development -->
                    </div>
                    <h3 class="benefit-title">Employee Development</h3>
                </div>
                <div class="benefit-content">
                    <p class="benefit-description">Foster employee growth by identifying skill gaps and offering personalized training programs that lead to career progression.</p>
                </div>
            </div>
        </div>
    </div>
</section>






        



    <!-- FAQ Section -->
    <section class="faq">
        <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; font-weight: 700; margin: 4rem 0 2rem; color: #1f2937;">
            Frequently Asked Questions</h2>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span class="toggle-icon">+</span>
                    <h5 class="question">What is ForecastHR?</h5>
                </div>
                <p class="answer">ForecastHR is an advanced HR management platform that uses data-driven insights and forecasting to optimize your workforce, improve employee performance, and support growth through intelligent HR analytics.</p>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span class="toggle-icon">+</span>
                    <h5 class="question">How does ForecastHR help with employee performance?</h5>
                </div>
                <p class="answer">Our platform uses predictive analytics to evaluate employee performance, identify potential skill gaps, and provide actionable insights to help managers make data-driven decisions for performance improvement.</p>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span class="toggle-icon">+</span>
                    <h5 class="question">Can ForecastHR help me with employee retention?</h5>
                </div>
                <p class="answer">Yes! ForecastHR provides powerful retention analytics to identify trends and factors that affect employee satisfaction, enabling you to implement strategies that improve retention and reduce turnover.</p>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span class="toggle-icon">+</span>
                    <h5 class="question">Does ForecastHR support data import/export?</h5>
                </div>
                <p class="answer">Absolutely! ForecastHR supports seamless data import and export through Excel file formats, making it easy to transfer employee data and reports between systems for better management and analysis.</p>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span class="toggle-icon">+</span>
                    <h5 class="question">How can I access internal job opportunities within ForecastHR?</h5>
                </div>
                <p class="answer">You can browse and manage internal job opportunities directly from the ForecastHR dashboard. We provide a central location to explore career growth options within your organization.</p>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span class="toggle-icon">+</span>
                    <h5 class="question">Is there an organizational chart feature in ForecastHR?</h5>
                </div>
                <p class="answer">Yes! Our platform includes dynamic organizational charts that allow you to visualize your company's structure, making it easier to understand team hierarchy and reporting lines.</p>
            </div>
            
        </div>
    </section>

   

    



        <footer class="footer">
        <div class="footer-logo"></div>
        <p>&copy; 2025 ForecastHR. All rights reserved.</p>
    </footer>   
    </div>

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

        // Hover effects for buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('mouseover', () => {
                button.style.transform = 'translateY(-2px)';
            });
            button.addEventListener('mouseout', () => {
                button.style.transform = 'translateY(0)';
            });
        });
    </script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Bootstrap components
        $(document).ready(function() {
            // This ensures that the collapse functionality works
            $('[data-bs-toggle="collapse"]').collapse();
        });
    </script>

<script>
        // JavaScript to handle the toggle effect
        document.querySelectorAll('.faq-item').forEach(item => {
            const toggleIcon = item.querySelector('.toggle-icon');
            const answer = item.querySelector('.answer');
            
            // Initially close all answers
            answer.style.display = 'none';

            item.querySelector('.faq-question').addEventListener('click', () => {
                if (answer.style.display === 'none') {
                    answer.style.display = 'block';
                    toggleIcon.textContent = '-';
                } else {
                    answer.style.display = 'none';
                    toggleIcon.textContent = '+';
                }
            });
        });
        // JavaScript to handle the toggle effect
document.querySelectorAll('.faq-item').forEach(item => {
    const toggleIcon = item.querySelector('.toggle-icon');
    const answer = item.querySelector('.answer');
    
    // Initially, hide the answers
    answer.style.maxHeight = '0';
    
    item.querySelector('.faq-question').addEventListener('click', () => {
        if (answer.style.maxHeight === '0px' || answer.style.maxHeight === '') {
            // Open the answer
            answer.style.maxHeight = answer.scrollHeight + 'px'; // Scroll height for dynamic content height
            toggleIcon.textContent = '-'; // Change icon to minus
        } else {
            // Close the answer
            answer.style.maxHeight = '0'; // Collapse the answer
            toggleIcon.textContent = '+'; // Change icon to plus
        }
    });
});

    </script>




</body>
</html>

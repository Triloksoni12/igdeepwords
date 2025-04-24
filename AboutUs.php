<?php
$stats = [
    ["number" => "10+", "label" => "Years Experience", "icon" => "building-2"],
    ["number" => "500+", "label" => "Clients Worldwide", "icon" => "globe-2"],
    ["number" => "98%", "label" => "Client Satisfaction", "icon" => "heart"],
    ["number" => "24/7", "label" => "Support Available", "icon" => "check-circle"]
];

$values = [
    [
        "icon" => "lightbulb",
        "title" => "Innovation First",
        "description" => "Continuously pushing boundaries to deliver cutting-edge HR solutions that transform workplaces"
    ],
    [
        "icon" => "users",
        "title" => "People-Centric",
        "description" => "Creating solutions that put people first, fostering growth and engagement"
    ],
    [
        "icon" => "award",
        "title" => "Excellence",
        "description" => "Setting the gold standard in HR management with unparalleled service quality"
    ],
    [
        "icon" => "briefcase",
        "title" => "Reliability",
        "description" => "Building trust through consistent, dependable service delivery"
    ]
];

$timeline = [
    [
        "year" => "2014",
        "title" => "Company Founded",
        "description" => "Started with a vision to revolutionize HR management",
        "image" => "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=600"
    ],
    [
        "year" => "2016",
        "title" => "Global Expansion",
        "description" => "Expanded operations to serve international clients",
        "image" => "https://images.unsplash.com/photo-1473186578172-c141e6798cf4?auto=format&fit=crop&q=80&w=600"
    ],
    [
        "year" => "2019",
        "title" => "AI Integration",
        "description" => "Introduced AI-powered HR analytics and insights",
        "image" => "https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&q=80&w=600"
    ],
    [
        "year" => "2023",
        "title" => "Industry Leader",
        "description" => "Recognized as a leading HR management solution provider",
        "image" => "https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&q=80&w=600"
    ]
];

$team = [
    [
        "image" => "https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=400",
        "name" => "David Chen",
        "role" => "CEO & Founder",
        "quote" => "Transforming HR through innovation"
    ],
    [
        "image" => "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400",
        "name" => "Sarah Johnson",
        "role" => "Head of Innovation",
        "quote" => "Building the future of work"
    ],
    [
        "image" => "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=400",
        "name" => "Michael Brown",
        "role" => "Technical Director",
        "quote" => "Excellence through technology"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <ink rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">


<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
    integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
    integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
    integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
    crossorigin="anonymous"></script>

<style>
        /* Custom CSS */
       body {
            font-family: Arial, sans-serif;
            background: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            /* Prevent horizontal scroll */
        }

        /* Background */
        /* Background Animation */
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

        /* Center Box Animation */
        .center-box {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid #fff;
            border-radius: 12px;
            transform: translate(-50%, -50%);
            animation: rotateBox 20s infinite linear;
        }

        @keyframes rotateBox {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }





     
.from-blue-600 {
    --tw-gradient-from: nane;
    /* --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(37, 99, 235, 0)); */
}



.to-purple-600 {
    --tw-gradient-to: #0d6efd;
}

.from-blue-500 {
    --tw-gradient-from: #3b82f6;
    --tw-gradient-stops: #000000, var(--tw-gradient-to, rgba(59, 130, 246, 0));
}



       

        .hero-pattern {
            background: transparent;
                }

        .animate-bounce {
            animation: bounce 1s infinite;
        }

        /* .container {
            margin: 100px 100px;
            max-width: 1200px;
            background: transparent;
        } */


        
        .navbar {
            width: 100%;
            background: transparent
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


        .h1{
    color: #80bdff;

        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 15rem auto;

            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        /* Buttons */
        button {
            background: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .group{
            width: 90%;
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
        }


        .glass-card {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    padding: 20px;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px; /* Added margin between cards */
}
    

/*  */

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(-25%);
                animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
            }

            50% {
                transform: translateY(0);
                animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50">



   <!-- Background Animation -->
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

    <div class="content">
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 to-purple-600 text-white">
            <div class="hero-pattern absolute inset-0 opacity-30"></div>
            <div class="container mx-auto px-4 py-24 relative">
                <div class="max-w-4xl mx-auto text-center">
                    <h1 class="text-5xl md:text-6xl font-bold mb-8 animate__animated animate__fadeIn" style="color: #007BFF">
                        Transforming HR Management
                    </h1>
                    <p class="text-xl md:text-2xl text-blue-100 mb-12 leading-relaxed">
                        Empowering organizations with innovative solutions since 2014
                    </p>
                    <!-- <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <?php foreach ($stats as $stat): ?>
                    <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 transform hover:scale-105 transition-all duration-300 border border-white/20">
                        <i data-lucide="<?php echo $stat['icon']; ?>" class="w-8 h-8 mb-4 mx-auto text-blue-200"></i>
                        <div class="text-4xl font-bold mb-2"><?php echo $stat['number']; ?></div>
                        <div class="text-blue-100"><?php echo $stat['label']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div> -->
                </div>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="relative py-24 overflow-hidden">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto text-center mb-20">
                    <div class="inline-block p-4 bg-blue-100 rounded-2xl mb-6 animate-bounce">
                        <i data-lucide="rocket" class="w-8 h-8 text-blue-600"></i>
                    </div>
                    <h2 class="text-4xl font-bold mb-6 text-white-900">Our Mission</h2>
                    <p class="text-xl text-white-600 leading-relaxed">
                        To revolutionize human resource management through innovative technology,
                        enabling organizations to nurture talent and drive success in the modern workplace.
                    </p>
                </div>

                <!-- Values Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                    <?php foreach ($values as $value): ?>
                        <div class="group bg-tranparnt glass-card rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="<?php echo $value['icon']; ?>" class="w-8 h-8 text-white"></i>
                            </div>
                            <h3 class="text-2xl font-semibold mb-4 text-900" style="color: #007BFF" ><?php echo $value['title']; ?></h3>
                            <p class="text-white-600 leading-relaxed"><?php echo $value['description']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>





        <!-- CTA Section -->
        <div class="bg-gradient-to-br from-blue-600 to-purple-600 text-white py-20">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto text-center">
                    <h2 class="text-4xl font-bold mb-6">Ready to Transform Your HR?</h2>
                    <p class="text-xl text-blue-100 mb-8">
                        Join hundreds of organizations already benefiting from our innovative solutions
                    </p>
                    <button class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-blue-50 transition-colors duration-300 flex items-center gap-2 mx-auto">

                        <a href="login.php" class="nav-link">Get Started Today</a>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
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
                        <li><a href="#security">Security</a></li>rha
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

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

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

    <?php
    include '../header.php';
    include '../db.php';

    $row = [
        'name' => '',
        'employees' => '',
        'phone' => '',
        'email' => '',
        'address_line1' => '',
        'address_line2' => '',
        'country' => '',
        'state' => '',
        'city' => '',
        'zip_code' => '',
        'contact_person' => '',
        'title' => '',
        'website' => '',
        'domains' => '',
        'communication_mode' => ''
    ];

    $query = "SELECT * FROM organization LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
        } else {
            die("No organization found.");
        }
    } else {
        die("Query failed: " . mysqli_error($con));
    }

    $domains = $row['domains'] ? explode(',', $row['domains']) : [];
    $communication_modes = $row['communication_mode'] ? explode(',', $row['communication_mode']) : [];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Organization Profile | Futuristic Dashboard</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://unpkg.com/three@0.132.2/build/three.min.js"></script>
        <script src="https://unpkg.com/gsap@3.11.4/dist/gsap.min.js"></script>
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
            
            body {
                font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #e2e8f0;
                min-height: 100vh;
                overflow-x: hidden;
            }
            
            .glass-panel {
                background: rgba(30, 41, 59, 0.5);
                backdrop-filter: blur(16px) saturate(180%);
                -webkit-backdrop-filter: blur(16px) saturate(180%);
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.36);
                transform-style: preserve-3d;
                transition: all 0.3s ease;
            }
            
            .glass-panel:hover {
                transform: translateY(-5px) rotateX(2deg);
                box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.5);
            }
            
            .field-label {
                position: relative;
                cursor: pointer;
            }
            
            .field-label:hover::after {
                content: attr(data-tooltip);
                position: absolute;
                bottom: 100%;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(15, 23, 42, 0.9);
                color: #e2e8f0;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 12px;
                white-space: nowrap;
                pointer-events: none;
                z-index: 10;
            }
            
            .glow-button {
                position: relative;
                overflow: hidden;
            }
            
            .glow-button::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle, rgba(96, 165, 250, 0.8) 0%, transparent 70%);
                transform: scale(0);
                transition: transform 0.5s ease;
                opacity: 1;
            }
            
            .glow-button:hover::before {
                transform: scale(1);
                opacity: 1;
            }
            
            /* .breadcrumb-item:hover {
                text-shadow: 0 0 8px rgba(226, 232, 240, 0.7);
            } */
            
            .breadcrumb-item:not(:last-child)::after {
                content: '>';
                margin: 0 8px;
                color: #64748b;
            }
            
            #threejs-bg {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -1;
                opacity: 0;
            }
            
            @keyframes float {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-10px);
                }
            }
        </style>
    </head>
    <body>
        <div id="threejs-bg"></div>
        
        <div class="container mx-auto px-4 py-8 max-w-6xl">
            <div class=" p-4 mb-8">
                <div class="flex items-center text-sm">
                    <a href="../dashboard.php" class="breadcrumb-item ">Home</a>
                    <a href="#" class="breadcrumb-item cursor-pointer">View Organization</a>
                    <span class="breadcrumb-item text-blue-400 font-medium">Basic Information</span>
                </div>
            </div>
            
            <div class="glass-panel rounded-2xl overflow-hidden transform transition-all duration-500 hover:shadow-xl">
                <div class="p-6 md:p-8">
                    <div class="flex justify-between items-center mb-8">
                        <h1 class="text-2xl md:text-3xl font-bold ">Organization Profile</h1>
                        <button onclick="window.location.href='edit_basic_info.php'" class="glow-button bg-blue-600 hover:bg-blue-600 text-white px-6 py-2 rounded-full font-medium transition-all duration-300 transform hover:scale-105 flex items-center gap-2">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                            Edit Profile
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Official name of the organization">Organization Name</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['name']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Primary contact number">Phone</label>
                                <div class="text-lg font-medium flex items-center gap-2">
                                    <i data-lucide="phone" class="w-4 h-4 text-blue-400"></i>
                                    <?= htmlspecialchars($row['phone']) ?>
                                </div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Street address">Address Line 1</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['address_line1']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Country of operation">Country</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['country']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="City location">City</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['city']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Primary contact person">Contact Person</label>
                                <div class="text-lg font-medium flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center">
                                        <i data-lucide="user" class="w-4 h-4 text-white"></i>
                                    </div>
                                    <?= htmlspecialchars($row['contact_person']) ?>
                                </div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Official website URL">Website</label>
                                <div class="text-lg font-medium flex items-center gap-2">
                                    <i data-lucide="globe" class="w-4 h-4 text-blue-400"></i>
                                    <a href="<?= htmlspecialchars($row['website']) ?>" class="text-blue-400 hover:underline"><?= htmlspecialchars($row['website']) ?></a>
                                </div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Business domains">Domains</label>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($domains as $domain): ?>
                                        <span class="bg-slate-800 text-blue-400 px-3 py-1 rounded-full text-sm"><?= htmlspecialchars(trim($domain)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Number of employees">Employees</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['employees']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Primary email address">Email</label>
                                <div class="text-lg font-medium flex items-center gap-2">
                                    <i data-lucide="mail" class="w-4 h-4 text-blue-400"></i>
                                    <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="text-blue-400 hover:underline"><?= htmlspecialchars($row['email']) ?></a>
                                </div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Additional address details">Address Line 2</label>
                                <div class="text-lg font-medium"><?= $row['address_line2'] ? htmlspecialchars($row['address_line2']) : 'N/A' ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="State/Province">State</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['state']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Postal/Zip code">Zip Code</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['zip_code']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Organization title/type">Org Title</label>
                                <div class="text-lg font-medium"><?= htmlspecialchars($row['title']) ?></div>
                            </div>
                            
                            <div class="stagger-delay transition-all duration-500 transform hover:scale-[1.02]">
                                <label class="field-label text-sm text-slate-400 mb-1" data-tooltip="Preferred communication methods">Communication Mode</label>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($communication_modes as $mode): 
                                        $icon = match(trim($mode)) {
                                            'Email' => 'mail',
                                            'Slack' => 'message-square',
                                            'Zoom' => 'video',
                                            default => 'phone'
                                        };
                                    ?>
                                    <span class="bg-slate-800 text-blue-400 px-3 py-1 rounded-full text-sm flex items-center gap-1">
                                        <i data-lucide="<?= $icon ?>" class="w-3 h-3"></i>
                                        <?= htmlspecialchars(trim($mode)) ?>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            lucide.createIcons();
            
            const initThreeJS = () => {
                const container = document.getElementById('threejs-bg');
                const width = container.clientWidth;
                const height = container.clientHeight;
                
                const scene = new THREE.Scene();
                const camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 1000);
                const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
                renderer.setSize(width, height);
                container.appendChild(renderer.domElement);
                
                const particlesGeometry = new THREE.BufferGeometry();
                const particleCount = 500;
                
                const posArray = new Float32Array(particleCount * 3);
                for(let i = 0; i < particleCount * 3; i++) {
                    posArray[i] = (Math.random() - 0.5) * 10;
                }
                
                particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
                
                const particlesMaterial = new THREE.PointsMaterial({
                    size: 0.02,
                    color: 0x60a5fa,
                    transparent: true,
                    opacity: 0.8
                });
                
                const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
                scene.add(particlesMesh);
                
                camera.position.z = 3;
                
                function animate() {
                    requestAnimationFrame(animate);
                    
                    particlesMesh.rotation.x += 0.0005;
                    particlesMesh.rotation.y += 0.0005;
                    
                    renderer.render(scene, camera);
                }
                
                animate();
                
                window.addEventListener('resize', () => {
                    const width = container.clientWidth;
                    const height = container.clientHeight;
                    camera.aspect = width / height;
                    camera.updateProjectionMatrix();
                    renderer.setSize(width, height);
                });
            };
            
            const initAnimations = () => {
                gsap.from('.breadcrumb-item', {
                    duration: 0.8,
                    opacity: 1,
                    y: 20,
                    stagger: 0.1,
                    ease: 'power2.out'
                });
                
                gsap.from('.glass-panel', {
                    duration: 1,
                    opacity: 1,
                    y: 50,
                    ease: 'back.out(1.4)'
                });
                
                gsap.from('.stagger-delay', {
                    duration: 0.6,
                    opacity: 1,
                    x: -20,
                    stagger: 0.1,
                    ease: 'power2.out',
                    delay: 0.3
                });
                
                const editButton = document.getElementById('edit-button');
                if(editButton) {
                    editButton.addEventListener('mousemove', (e) => {
                        const rect = e.target.getBoundingClientRect();
                        const x = e.clientX - rect.left;
                        const y = e.clientY - rect.top;
                        editButton.style.setProperty('--mouse-x', `${x}px`);
                        editButton.style.setProperty('--mouse-y', `${y}px`);
                    });
                }
            };
            
            document.addEventListener('DOMContentLoaded', () => {
                initThreeJS();
                initAnimations();
            });
        </script>
    </body>
    </html>

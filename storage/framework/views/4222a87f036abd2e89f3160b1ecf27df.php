<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Seriva - Detail Mood</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(31, 38, 135, 0.15);
        }

        /* Dropdown menu styles */
        #user-dropdown, #mobile-user-dropdown {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 10001 !important;
            position: absolute !important;
        }

        #user-dropdown a, #user-dropdown button, 
        #mobile-user-dropdown a, #mobile-user-dropdown button {
            transition: all 0.2s ease;
        }

        #user-dropdown a:hover, #user-dropdown button:hover,
        #mobile-user-dropdown a:hover, #mobile-user-dropdown button:hover {
            background-color: #f8fafc;
            padding-left: 1.25rem;
        }

        #user-menu-button, #mobile-user-menu-button {
            transition: all 0.3s ease;
        }

        #user-menu-button:hover, #mobile-user-menu-button:hover {
            color: #2D2D4C;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(45, 45, 76, 0.2);
        }
        
        .nav-item {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-item:hover {
            color: #2D2D4C;
        }
        
        .nav-item::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #2D2D4C;
            transition: width 0.3s ease;
        }
        
        .nav-item:hover::after {
            width: 100%;
        }

        /* Mobile menu styles */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 9998;
        }
        
        .mobile-menu.open {
            transform: translateX(0);
        }
        
        /* Hamburger menu animation */
        .hamburger-line {
            transition: all 0.3s ease;
        }
        
        .hamburger.active .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }
        
        .hamburger.active .hamburger-line:nth-child(2) {
            opacity: 0;
        }
        
        .hamburger.active .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }
        
        @media (min-width: 768px) {
            .dashboard-card {
                backdrop-filter: blur(10px);
            }
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        /* Background elements */
        .bg-element {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            z-index: -1;
        }
        
        /* Floating animation for elements */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        /* Text shimmer effect */
        .text-shimmer {
            background: linear-gradient(90deg, #2D2D4C, #4A3F7F, #2D2D4C);
            background-size: 200% 100%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s infinite linear;
        }
        
        @keyframes shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
        
        /* Animation delays */
        .animate-delay-1 { animation-delay: 0.2s; }
        .animate-delay-2 { animation-delay: 0.4s; }
        .animate-delay-3 { animation-delay: 0.6s; }
        .animate-delay-4 { animation-delay: 0.8s; }
        .animate-delay-5 { animation-delay: 1.0s; }
        
        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="bg-element w-64 h-64 bg-purple-300 top-1/4 -left-16 floating animate-delay-1"></div>
        <div class="bg-element w-48 h-48 bg-blue-300 top-1/3 -right-12 floating animate-delay-2"></div>
        <div class="bg-element w-32 h-32 bg-pink-300 bottom-1/4 left-1/4 floating animate-delay-3"></div>
        <div class="bg-element w-40 h-40 bg-indigo-300 bottom-1/3 right-1/4 floating animate-delay-4"></div>
        
        <!-- Additional animated background elements -->
        <div class="absolute top-1/4 left-1/4 w-20 h-20 rounded-full bg-purple-100/20 animate__animated animate__pulse animate__infinite animate__slower floating" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 rounded-full bg-blue-100/20 animate__animated animate__pulse animate__infinite animate__slower floating" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-24 h-24 rounded-full bg-pink-100/15 animate__animated animate__pulse animate__infinite animate__slower floating" style="animation-delay: 1.5s;"></div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md px-4 py-4 md:px-6 relative" style="z-index: 1000;">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center animate__animated animate__fadeInLeft">
                <img src="<?php echo e(asset('img/logo-seriva.png')); ?>" alt="Logo Seriva" class="h-[50px] w-[50px] mr-2">
                <h1 class="text-2xl font-bold text-[#2D2D4C]">Seriva</h1>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex space-x-6">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown">Home</a>
                <a href="<?php echo e(route('mood.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-1">Mood Tracker</a>
                <a href="<?php echo e(route('chatbot.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-2">ChatBot</a>
                <a href="<?php echo e(route('quotes.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-3">Quotes</a>
                <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-4">Edukasi</a>
                <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-5">About Us</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="hamburger flex flex-col justify-center items-center w-8 h-8 space-y-1 mr-4">
                    <span class="hamburger-line block w-6 h-0.5 bg-[#2D2D4C]"></span>
                    <span class="hamburger-line block w-6 h-0.5 bg-[#2D2D4C]"></span>
                    <span class="hamburger-line block w-6 h-0.5 bg-[#2D2D4C]"></span>
                </button>
                
                <!-- Mobile User Profile Button (visible on mobile) -->
                <div class="md:hidden flex items-center space-x-2" style="position: relative; z-index: 10000;">
                    <div class="flex items-center space-x-2 cursor-pointer" id="mobile-user-menu-button">
                        <div class="w-8 h-8 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white pulse">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                    </div>
                    
                    <!-- Mobile Dropdown Menu -->
                    <div id="mobile-user-dropdown" class="absolute right-0 top-12 w-48 bg-white rounded-lg shadow-lg py-2 hidden" style="z-index: 10001; position: absolute;">
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user-edit mr-2"></i>Edit Profile
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Desktop User Profile dengan Dropdown -->
            <div class="hidden md:flex items-center space-x-4" style="position: relative; z-index: 10000;">
                <div class="flex items-center space-x-2 cursor-pointer" id="user-menu-button">
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white pulse">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="text-shimmer"><?php echo e($user->name); ?></span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </div>
                
                <!-- Dropdown Menu -->
                <div id="user-dropdown" class="absolute right-0 top-14 w-48 bg-white rounded-lg shadow-lg py-2 hidden" style="z-index: 10001; position: absolute;">
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user-edit mr-2"></i>Edit Profile
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50 md:hidden">
        <div class="p-6">
            <h2 class="text-xl font-bold text-[#2D2D4C] mb-8">Menu</h2>
            <div class="flex flex-col space-y-6">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C]">Home</a>
                <a href="<?php echo e(route('mood.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Mood Tracker</a>
                <a href="<?php echo e(route('chatbot.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">ChatBot</a>
                <a href="<?php echo e(route('quotes.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Quotes</a>
                <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Edukasi</a>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="text-[#2D2D4C]">Rifky</span>
                </div>
                <div class="flex flex-col space-y-2">
                    <a href="#" class="flex items-center text-gray-700 hover:text-[#2D2D4C]">
                        <i class="fas fa-user-edit mr-2"></i>Edit Profile
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="flex items-center text-gray-700 hover:text-[#2D2D4C] w-full text-left">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-6 md:py-8 relative" style="z-index: 1;">
        <!-- Header Section -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp feature-card">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-4">Statistik Mood Bulan Ini</h2>
            <p class="text-gray-600">Visualisasi distribusi mood Anda selama bulan <?php echo e(now()->translatedFormat('F Y')); ?></p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <!-- Pie Chart Section -->
            <div class="dashboard-card p-6 animate__animated animate__fadeInUp animate-delay-1 feature-card">
                <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Distribusi Mood</h3>
                <div class="chart-container">
                    <canvas id="moodPieChart"></canvas>
                </div>
            </div>
            
            <!-- Mood Statistics -->
            <div class="dashboard-card p-6 animate__animated animate__fadeInUp animate-delay-2 feature-card">
                <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Detail Statistik</h3>
                <div class="space-y-4" id="mood-stats">
                    <!-- Stats will be populated by JavaScript -->
                </div>
            </div>
        </div>
        
        <!-- Mood History Section -->
        <div class="dashboard-card p-6 mt-6 md:mt-8 animate__animated animate__fadeInUp animate-delay-3 feature-card">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Riwayat Mood Bulan Ini</h3>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 text-left">Tanggal</th>
                            <th class="px-4 py-2 text-left">Mood</th>
                            <th class="px-4 py-2 text-left">Catatan</th>
                        </tr>
                    </thead>
                    <tbody id="mood-history">
                        <!-- Mood history will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Semua hati berharga.</p>
    </footer>

    <script>
        // Mobile menu functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const hamburger = document.querySelector('.hamburger');
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            hamburger.classList.toggle('active');
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
                mobileMenu.classList.remove('open');
                hamburger.classList.remove('active');
            }
        });

        // User dropdown functionality (desktop)
        const userMenuButton = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown');
        
        if (userMenuButton && userDropdown) {
            userMenuButton.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });
        }

        // Mobile user dropdown functionality
        const mobileUserMenuButton = document.getElementById('mobile-user-menu-button');
        const mobileUserDropdown = document.getElementById('mobile-user-dropdown');
        
        if (mobileUserMenuButton && mobileUserDropdown) {
            mobileUserMenuButton.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileUserDropdown.classList.toggle('hidden');
            });
        }
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (userDropdown && !userDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
            
            if (mobileUserDropdown && !mobileUserDropdown.contains(e.target) && !mobileUserMenuButton.contains(e.target)) {
                mobileUserDropdown.classList.add('hidden');
            }
        });
        
        // Prevent dropdowns from closing when clicking inside them
        if (userDropdown) {
            userDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
        
        if (mobileUserDropdown) {
            mobileUserDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }

        // Mood mapping
        const moodMapping = {
            '1': { name: 'Senang', color: '#C6F6D5', textColor: '#22543D' },
            '2': { name: 'Sedih', color: '#BEE3F8', textColor: '#1A365D' },
            '3': { name: 'Stres', color: '#FED7D7', textColor: '#742A2A' },
            '4': { name: 'Tenang', color: '#E9D8FD', textColor: '#44337A' }
        };

        // Load mood data and render chart
        async function loadMoodData() {
            try {
                const response = await fetch('/mood/monthly-data?month=<?php echo e(now()->format("m")); ?>&year=<?php echo e(now()->format("Y")); ?>');
                const data = await response.json();
                
                renderPieChart(data);
                renderStats(data);
                renderMoodHistory(data.history);
            } catch (error) {
                console.error('Error loading mood data:', error);
            }
        }

        // Render pie chart
        function renderPieChart(data) {
            const ctx = document.getElementById('moodPieChart').getContext('2d');
            
            const chartData = {
                labels: data.labels,
                datasets: [{
                    data: data.values,
                    backgroundColor: data.colors,
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            };
            
            const config = {
                type: 'pie',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    family: "'Poppins', sans-serif"
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            };
            
            new Chart(ctx, config);
        }

        // Render statistics
        function renderStats(data) {
            const statsContainer = document.getElementById('mood-stats');
            const total = data.values.reduce((a, b) => a + b, 0);
            
            let statsHTML = '';
            
            data.labels.forEach((label, index) => {
                const value = data.values[index];
                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                const moodData = moodMapping[data.keys[index]];
                
                statsHTML += `
                    <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: ${moodData.color}20;">
                        <div class="flex items-center">
                            <div class="w-4 h-4 rounded-full mr-3" style="background-color: ${moodData.color};"></div>
                            <span class="font-medium" style="color: ${moodData.textColor};">${label}</span>
                        </div>
                        <div>
                            <span class="font-bold" style="color: ${moodData.textColor};">${value} hari (${percentage}%)</span>
                        </div>
                    </div>
                `;
            });
            
            statsHTML += `
                <div class="bg-gray-100 p-3 rounded-lg">
                    <div class="flex justify-between items-center">
                        <span class="font-medium text-gray-700">Total Hari</span>
                        <span class="font-bold text-gray-900">${total} hari</span>
                    </div>
                </div>
            `;
            
            statsContainer.innerHTML = statsHTML;
        }

        // Render mood history
        function renderMoodHistory(history) {
            const historyContainer = document.getElementById('mood-history');
            
            if (history.length === 0) {
                historyContainer.innerHTML = `
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                            Belum ada data mood untuk bulan ini.
                        </td>
                    </tr>
                `;
                return;
            }
            
            let historyHTML = '';
            
            history.forEach(entry => {
                const moodData = moodMapping[entry.mood];
                const date = new Date(entry.date);
                const formattedDate = date.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                historyHTML += `
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">${formattedDate}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium" 
                                  style="background-color: ${moodData.color}; color: ${moodData.textColor};">
                                ${moodData.name}
                            </span>
                        </td>
                        <td class="px-4 py-3">${entry.note || '-'}</td>
                    </tr>
                `;
            });
            
            historyContainer.innerHTML = historyHTML;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadMoodData();
            
            // Add interactive background elements on mouse move
            document.addEventListener('mousemove', function(e) {
                const floatingElements = document.querySelectorAll('.bg-element');
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                floatingElements.forEach(element => {
                    element.style.transform = `translate(${x * 10 - 5}px, ${y * 10 - 5}px)`;
                });
            });
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\mind-ease\resources\views/mood/index.blade.php ENDPATH**/ ?>
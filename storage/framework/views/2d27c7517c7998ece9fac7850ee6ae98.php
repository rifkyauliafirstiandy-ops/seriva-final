<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Seriva - Tentang Kami</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

        /* Dropdown menu styles - FIXED Z-INDEX */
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
        
        /* Team member cards */
        .team-card {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(31, 38, 135, 0.15);
        }
        
        .team-img {
            transition: all 0.5s ease;
        }
        
        .team-card:hover .team-img {
            transform: scale(1.05);
        }
        
        /* Feature cards */
        .feature-card {
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        /* Background elements */
        .bg-element {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            z-index: -1;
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
        
        /* Floating animation */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Animation delays */
        .animate-delay-1 { animation-delay: 0.2s; }
        .animate-delay-2 { animation-delay: 0.4s; }
        .animate-delay-3 { animation-delay: 0.6s; }
        .animate-delay-4 { animation-delay: 0.8s; }
        .animate-delay-5 { animation-delay: 1.0s; }
        
        /* Mission section - UPDATED */
        .mission-container {
            position: relative;
            padding: 2rem 0;
        }
        
        .mission-item {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .mission-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, #2D2D4C, #4A3F7F);
        }
        
        .mission-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .mission-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        /* Stats counter */
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Timeline */
        .timeline-item {
            position: relative;
            padding-left: 2.5rem;
            margin-bottom: 2rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: 0.75rem;
            top: 1.5rem;
            bottom: -2rem;
            width: 2px;
            background: linear-gradient(to bottom, #2D2D4C, #4A3F7F);
        }
        
        .timeline-item:last-child::after {
            display: none;
        }
        
        /* New styles for enhanced mission section */
        .mission-heading {
            position: relative;
            display: inline-block;
            margin-bottom: 3rem;
        }
        
        .mission-heading::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(to right, #2D2D4C, #4A3F7F);
            border-radius: 3px;
        }
        
        .mission-detail {
            background: rgba(45, 45, 76, 0.03);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .mission-detail-title {
            font-weight: 600;
            color: #2D2D4C;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .mission-detail-title i {
            margin-right: 0.5rem;
            color: #4A3F7F;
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
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-2">ChatBot</a>
                <a href="<?php echo e(route('quotes.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-3">Quotes</a>
                <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-4">Edukasi</a>
                <a href="<?php echo e(route('about.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-5">About Us</a>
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
                        <div class="w-8 h-8 rounded-full bg-[#2DD4C] flex items-center justify-center text-white pulse">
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
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Journal</a>
                <a href="<?php echo e(route('quotes.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Quotes</a>
                <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Edukasi</a>
                <a href="<?php echo e(route('about.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">About Us</a>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="text-[#2D2D4C]"><?php echo e($user->name); ?></span>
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
        <!-- Hero Section -->
        <div class="dashboard-card p-8 mb-8 text-center animate__animated animate__fadeInUp">
            <h1 class="text-4xl md:text-5xl font-bold text-[#2D2D4C] mb-4">Tentang <span class="text-shimmer">Seriva</span></h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Platform kesehatan mental yang membantu Anda melacak mood, mengekspresikan perasaan, dan menemukan ketenangan dalam kehidupan sehari-hari.</p>
        </div>
        
        <!-- Mission Section - UPDATED -->
        <div class="dashboard-card p-8 mb-8 animate__animated animate__fadeInUp animate-delay-1">
            <h2 class="text-3xl font-bold text-[#2D2D4C] mb-2 text-center">Misi Kami</h2>
            <p class="text-gray-600 text-center mb-10 max-w-3xl mx-auto">Di Seriva, kami berkomitmen untuk menciptakan dunia yang lebih sehat mental melalui inovasi teknologi dan pendekatan manusiawi.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mission-container">
                <div class="mission-item">
                    <div class="mission-icon bg-indigo-100 text-indigo-600 mx-auto">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center mb-4 text-[#2D2D4C]">Kesehatan Mental</h3>
                    <p class="text-gray-600 text-center">Meningkatkan kesadaran akan pentingnya kesehatan mental dan memberikan alat untuk mengelolanya.</p>
                    
                    <div class="mission-detail">
                        <div class="mission-detail-title">
                            <i class="fas fa-check-circle"></i>
                            <span>Fokus Kami</span>
                        </div>
                        <p class="text-sm text-gray-600">Membantu pengguna memahami kondisi mental mereka dan memberikan tools untuk perawatan diri.</p>
                    </div>
                </div>
                
                <div class="mission-item">
                    <div class="mission-icon bg-purple-100 text-purple-600 mx-auto">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center mb-4 text-[#2D2D4C]">Dukungan Emosional</h3>
                    <p class="text-gray-600 text-center">Memberikan dukungan emosional melalui fitur pelacakan mood, journaling, dan kutipan inspiratif.</p>
                    
                    <div class="mission-detail">
                        <div class="mission-detail-title">
                            <i class="fas fa-check-circle"></i>
                            <span>Fokus Kami</span>
                        </div>
                        <p class="text-sm text-gray-600">Menciptakan lingkungan yang aman dan suportif untuk ekspresi emosional dan refleksi diri.</p>
                    </div>
                </div>
                
                <div class="mission-item">
                    <div class="mission-icon bg-blue-100 text-blue-600 mx-auto">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center mb-4 text-[#2D2D4C]">Edukasi & Pemberdayaan</h3>
                    <p class="text-gray-600 text-center">Menyediakan sumber edukasi tentang kesehatan mental dan strategi mengatasi stres.</p>
                    
                    <div class="mission-detail">
                        <div class="mission-detail-title">
                            <i class="fas fa-check-circle"></i>
                            <span>Fokus Kami</span>
                        </div>
                        <p class="text-sm text-gray-600">Memberikan pengetahuan dan keterampilan yang diperlukan untuk mengelola kesehatan mental sehari-hari.</p>
                    </div>
                </div>
                
                <div class="mission-item">
                    <div class="mission-icon bg-pink-100 text-pink-600 mx-auto">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center mb-4 text-[#2D2D4C]">Privasi & Keamanan</h3>
                    <p class="text-gray-600 text-center">Memastikan data dan pengalaman pribadi pengguna terlindungi dengan standar keamanan tertinggi.</p>
                    
                    <div class="mission-detail">
                        <div class="mission-detail-title">
                            <i class="fas fa-check-circle"></i>
                            <span>Fokus Kami</span>
                        </div>
                        <p class="text-sm text-gray-600">Menerapkan enkripsi end-to-end dan kebijakan privasi yang ketat untuk melindungi informasi sensitif.</p>
                    </div>
                </div>
                
                <div class="mission-item">
                    <div class="mission-icon bg-green-100 text-green-600 mx-auto">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center mb-4 text-[#2D2D4C]">Aksesibilitas</h3>
                    <p class="text-gray-600 text-center">Menjadikan layanan kesehatan mental dapat diakses oleh semua orang, kapan saja dan di mana saja.</p>
                    
                    <div class="mission-detail">
                        <div class="mission-detail-title">
                            <i class="fas fa-check-circle"></i>
                            <span>Fokus Kami</span>
                        </div>
                        <p class="text-sm text-gray-600">Mengembangkan platform yang mudah digunakan dan terjangkau bagi berbagai kalangan.</p>
                    </div>
                </div>
                
                <div class="mission-item">
                    <div class="mission-icon bg-yellow-100 text-yellow-600 mx-auto">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-center mb-4 text-[#2D2D4C]">Komunitas</h3>
                    <p class="text-gray-600 text-center">Membangun komunitas yang saling mendukung untuk berbagi pengalaman dan pemulihan bersama.</p>
                    
                    <div class="mission-detail">
                        <div class="mission-detail-title">
                            <i class="fas fa-check-circle"></i>
                            <span>Fokus Kami</span>
                        </div>
                        <p class="text-sm text-gray-600">Menghubungkan individu dengan cerita dan pengalaman serupa untuk mengurangi rasa kesepian.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Section -->
        <div class="dashboard-card p-6 mb-8 animate__animated animate__fadeInUp animate-delay-2">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="feature-card p-4">
                    <div class="stat-number" id="user-count">5000+</div>
                    <p class="text-gray-600">Pengguna</p>
                </div>
                <div class="feature-card p-4">
                    <div class="stat-number" id="mood-count">25000+</div>
                    <p class="text-gray-600">Mood Dicatat</p>
                </div>
                <div class="feature-card p-4">
                    <div class="stat-number" id="journal-count">12000+</div>
                    <p class="text-gray-600">Journal</p>
                </div>
                <div class="feature-card p-4">
                    <div class="stat-number" id="quote-count">1000+</div>
                    <p class="text-gray-600">Kutipan Inspiratif</p>
                </div>
            </div>
        </div>
        
<!-- Team Section -->
<div class="dashboard-card p-6 mb-8 animate__animated animate__fadeInUp animate-delay-3">
    <h2 class="text-2xl font-bold text-[#2D2D4C] mb-6 text-center">Tim Kami</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="team-card text-center p-4 rounded-lg bg-white">
            <div class="overflow-hidden rounded-full w-32 h-32 mx-auto mb-4">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Team Member" class="team-img w-full h-full object-cover">
            </div>
            <h3 class="text-xl font-semibold">Sarah Johnson</h3>
            <p class="text-indigo-600 mb-2">Psikolog Klinis</p>
            <p class="text-gray-600 text-sm">Spesialis dalam terapi kognitif-perilaku dengan pengalaman 10 tahun.</p>
        </div>
        <div class="team-card text-center p-4 rounded-lg bg-white">
            <div class="overflow-hidden rounded-full w-32 h-32 mx-auto mb-4">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Team Member" class="team-img w-full h-full object-cover">
            </div>
            <h3 class="text-xl font-semibold">Michael Chen</h3>
            <p class="text-indigo-600 mb-2">Pengembang Utama</p>
            <p class="text-gray-600 text-sm">Ahli dalam pengembangan aplikasi kesehatan dengan fokus pada UX.</p>
        </div>
        <div class="team-card text-center p-4 rounded-lg bg-white">
            <div class="overflow-hidden rounded-full w-32 h-32 mx-auto mb-4">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Team Member" class="team-img w-full h-full object-cover">
            </div>
            <h3 class="text-xl font-semibold">Emily Rodriguez</h3>
            <p class="text-indigo-600 mb-2">Spesialis Konten</p>
            <p class="text-gray-600 text-sm">Menciptakan konten edukatif dan inspiratif untuk kesehatan mental.</p>
        </div>
    </div>
</div>
        
        <!-- Timeline Section -->
        <div class="dashboard-card p-6 mb-8 animate__animated animate__fadeInUp animate-delay-4">
            <h2 class="text-2xl font-bold text-[#2D2D4C] mb-6 text-center">Perjalanan Kami</h2>
            <div class="max-w-3xl mx-auto">
                <div class="timeline-item">
                    <h3 class="text-xl font-semibold">2021 - Awal Mula</h3>
                    <p class="text-gray-600">Seriva dimulai sebagai proyek penelitian tentang dampak pelacakan mood terhadap kesehatan mental.</p>
                </div>
                <div class="timeline-item">
                    <h3 class="text-xl font-semibold">2022 - Pengembangan Platform</h3>
                    <p class="text-gray-600">Kami mengembangkan platform dengan fitur journaling, pelacakan mood, dan kutipan inspiratif.</p>
                </div>
                <div class="timeline-item">
                    <h3 class="text-xl font-semibold">2023 - Peluncuran Beta</h3>
                    <p class="text-gray-600">Seriva diluncurkan ke publik dengan 1000 pengguna pertama dan menerima umpan balik yang berharga.</p>
                </div>
                <div class="timeline-item">
                    <h3 class="text-xl font-semibold">2024 - Ekspansi Fitur</h3>
                    <p class="text-gray-600">Menambahkan fitur edukasi, chatbot, dan komunitas untuk mendukung pengguna lebih baik.</p>
                </div>
            </div>
        </div>
        
<!-- Contact Section -->
<div class="dashboard-card p-6 animate__animated animate__fadeInUp animate-delay-5">
    <h2 class="text-2xl font-bold text-[#2D2D4C] mb-6 text-center">Hubungi Kami</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <form id="contact-form" action="https://formspree.io/f/xeoljdjz" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 mb-2">Nama</label>
                    <input type="text" id="name" name="name" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div class="mb-4">
                    <label for="message" class="block text-gray-700 mb-2">Pesan</label>
                    <textarea id="message" name="message" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required></textarea>
                </div>
                <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg w-full">
                    Kirim Pesan
                </button>
            </form>
            <!-- Loading indicator (hidden by default) -->
            <div id="form-loading" class="hidden mt-4 text-center">
                <div class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Mengirim pesan...</span>
                </div>
            </div>
            <!-- Success message (hidden by default) -->
            <div id="form-success" class="hidden mt-4 p-4 bg-green-100 text-green-700 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i>
                <span>Terima kasih! Pesan Anda telah dikirim. Kami akan menghubungi Anda segera.</span>
            </div>
            <!-- Error message (hidden by default) -->
            <div id="form-error" class="hidden mt-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span>Maaf, terjadi kesalahan. Silakan coba lagi.</span>
            </div>
        </div>
        <div>
            <div class="bg-white p-6 rounded-lg h-full">
                <h3 class="text-xl font-semibold mb-4">Informasi Kontak</h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-indigo-600 mt-1 mr-3"></i>
                        <p class="text-gray-600">Jl. Raya Percobaan No. 65, Bandung, Indonesia</p>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-indigo-600 mr-3"></i>
                        <p class="text-gray-600">seriva.shb@gmail.com</p>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-indigo-600 mr-3"></i>
                        <p class="text-gray-600">+62 21 1234 5678</p>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-indigo-600 mr-3"></i>
                        <p class="text-gray-600">Senin - Jumat: 07:00 - 15:00</p>
                    </div>
                </div>
                <div class="mt-6">
                    <h4 class="font-semibold mb-2">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
    
    // Animated counter for stats
    function animateCounter(elementId, finalValue, duration) {
        let startTime = null;
        const element = document.getElementById(elementId);
        const initialValue = 0;
        
        function updateCounter(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const currentValue = Math.floor(progress * (finalValue - initialValue) + initialValue);
            element.textContent = currentValue.toLocaleString() + '+';
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            }
        }
        
        requestAnimationFrame(updateCounter);
    }
    
// Contact form submission dengan AJAX
document.getElementById('contact-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Dapatkan elemen UI
    const form = this;
    const submitButton = form.querySelector('button[type="submit"]');
    const loadingIndicator = document.getElementById('form-loading');
    const successMessage = document.getElementById('form-success');
    const errorMessage = document.getElementById('form-error');
    
    // Sembunyikan pesan sebelumnya
    successMessage.classList.add('hidden');
    errorMessage.classList.add('hidden');
    
    // Tampilkan loading indicator
    loadingIndicator.classList.remove('hidden');
    submitButton.disabled = true;
    
    // Kumpulkan data form
    const formData = new FormData(form);
    
    try {
        // Kirim data ke Formspree menggunakan fetch API
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        });
        
        if (response.ok) {
            // Tampilkan pesan sukses
            successMessage.classList.remove('hidden');
            form.reset();
        } else {
            // Tampilkan pesan error
            errorMessage.classList.remove('hidden');
        }
    } catch (error) {
        // Tampilkan pesan error
        errorMessage.classList.remove('hidden');
    } finally {
        // Sembunyikan loading indicator
        loadingIndicator.classList.add('hidden');
        submitButton.disabled = false;
    }
});
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
        // Start counter animations
        setTimeout(() => animateCounter('user-count', 5000, 2000), 500);
        setTimeout(() => animateCounter('mood-count', 25000, 2000), 1000);
        setTimeout(() => animateCounter('journal-count', 12000, 2000), 1500);
        setTimeout(() => animateCounter('quote-count', 1000, 2000), 2000);
        
        // Add animation classes to elements
        document.querySelectorAll('.animate__animated').forEach((el, index) => {
            el.style.animationDelay = `${index * 0.1}s`;
        });
        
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
</html><?php /**PATH C:\xampp\htdocs\Innoventure\mind-ease\mind-ease\resources\views/about/index.blade.php ENDPATH**/ ?>
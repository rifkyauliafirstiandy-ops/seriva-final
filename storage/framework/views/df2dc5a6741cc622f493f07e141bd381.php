<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Seriva - Dashboard</title>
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
            z-index: 10001 !important; /* Fixed: Much higher z-index */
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
        
        .mood-btn {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        /* Reminder popup styles */
        #reminder-popup {
            transition: all 0.5s ease;
            max-width: 90%;
            width: auto;
            z-index: 1000; /* Ensure reminder popup has proper z-index */
        }
        
        .mood-btn:hover, .mood-btn.active {
            transform: translateY(-5px);
            border-color: #2D2D4C;
            box-shadow: 0 8px 15px rgba(45, 45, 76, 0.1);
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
        
        .calendar-day {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .calendar-day:hover {
            background-color: #f1f5f9;
            transform: scale(1.05);
        }
        
        .quote-card {
            background: linear-gradient(135deg, #BFA2DB, #A7C7E7);
            transition: all 0.3s ease;
        }
        
        .quote-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(31, 38, 135, 0.2);
        }
        
        /* Mobile menu styles */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 9998; /* Ensure mobile menu has proper z-index */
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
        
        .mood-senang { background-color: #C6F6D5; color: #22543D; }
        .mood-sedih { background-color: #BEE3F8; color: #1A365D; }
        .mood-stres { background-color: #FED7D7; color: #742A2A; }
        .mood-tenang { background-color: #E9D8FD; color: #44337A; }
        
        /* Modal styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        
        .modal-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            z-index: 1001;
        }
        
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }
        
        .journal-item {
            border-left: 4px solid #2D2D4C;
            padding-left: 1rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .journal-item:hover {
            transform: translateX(5px);
        }
        
        .journal-date {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }
        
        .journal-content {
            color: #374151;
            line-height: 1.6;
        }
        
        .journal-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .btn-edit, .btn-delete {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }
        
        .btn-edit {
            background-color: #e5e7eb;
            color: #374151;
        }
        
        .btn-edit:hover {
            background-color: #d1d5db;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background-color: #fee2e2;
            color: #dc2626;
        }
        
        .btn-delete:hover {
            background-color: #fecaca;
            transform: translateY(-2px);
        }
        
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #6b7280;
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
        
        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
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
        
        /* Animation delays */
        .animate-delay-1 { animation-delay: 0.2s; }
        .animate-delay-2 { animation-delay: 0.4s; }
        .animate-delay-3 { animation-delay: 0.6s; }
        .animate-delay-4 { animation-delay: 0.8s; }
        .animate-delay-5 { animation-delay: 1.0s; }
        
        /* New animations from example */
        .btn-hover-effect {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-hover-effect::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.6s ease;
        }

        .btn-hover-effect:hover::before {
            left: 100%;
        }

        .pulse-slow {
            animation: pulse 4s ease-in-out infinite;
        }

        .inout:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        
        /* Feature card animations */
        .feature-card {
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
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
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown ">Home</a>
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

    <!-- Reminder Popup -->
    <div id="reminder-popup" class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-indigo-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 opacity-0 -translate-y-4">
        <div class="flex items-center">
            <i class="fas fa-heart mr-3"></i>
            <p id="motivation-text" class="text-sm font-medium"></p>
        </div>
    </div>

    <!-- Success Message Popup -->
    <div id="success-popup" class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 opacity-0 -translate-y-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <p id="success-text" class="text-sm font-medium"></p>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50 md:hidden">
        <div class="p-6">
            <h2 class="text-xl font-bold text-[#2D2D4C] mb-8">Menu</h2>
            <div class="flex flex-col space-y-6">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C]">Home</a>
                <a href="<?php echo e(route('mood.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Mood Tracker</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Journal</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Quotes</a>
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
        <!-- Welcome Section -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp" style="position: relative; z-index: 1;">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-4">Halo <?php echo e($user->name); ?>, bagaimana perasaanmu hari ini?</h2>
            
            <!-- Mood Selection -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <button class="mood-btn p-4 rounded-lg flex flex-col items-center mood-senang feature-card" data-mood="Senang">
                    <i class="fas fa-smile text-2xl mb-2"></i>
                    <span>Senang</span>
                </button>
                <button class="mood-btn p-4 rounded-lg flex flex-col items-center mood-sedih feature-card" data-mood="Sedih">
                    <i class="fas fa-sad-tear text-2xl mb-2"></i>
                    <span>Sedih</span>
                </button>
                <button class="mood-btn p-4 rounded-lg flex flex-col items-center mood-stres feature-card" data-mood="Stres">
                    <i class="fas fa-tired text-2xl mb-2"></i>
                    <span>Stres</span>
                </button>
                <button class="mood-btn p-4 rounded-lg flex flex-col items-center mood-tenang feature-card" data-mood="Tenang">
                    <i class="fas fa-meh-blank text-2xl mb-2"></i>
                    <span>Tenang</span>
                </button>
            </div>
            
            <div id="mood-note-container" class="hidden mt-4">
                <textarea id="mood-note" placeholder="Tambahkan catatan (opsional)" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                <button id="save-mood" class="btn-primary text-white px-4 py-2 rounded-lg mt-2 btn-hover-effect pulse-slow">
                    Simpan Mood
                </button>
            </div>
            
            <p class="text-gray-600 mt-4">Pilih suasana hati yang paling menggambarkan perasaanmu saat ini.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <!-- Mood Tracker Section -->
            <div class="dashboard-card p-6 animate__animated animate__fadeInUp animate-delay-1 feature-card" style="position: relative; z-index: 1;">
                <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Mood Tracker</h3>
                
                <!-- Calendar -->
                <div class="grid grid-cols-7 gap-2 mb-4" id="mood-calendar">
                    <!-- Calendar will be populated by JavaScript -->
                </div>
                
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Lihat riwayat lengkap</span>
                    <a href="<?php echo e(route('mood.details.page')); ?>" class="btn-primary text-white px-4 py-2 rounded-lg text-sm btn-hover-effect">
                    Detail
                    </a>
                </div>
            </div>
            
            <!-- Quotes Section -->
            <div class="dashboard-card p-6 quote-card text-white animate__animated animate__fadeInUp animate-delay-2 feature-card" style="position: relative; z-index: 1;">
                <h3 class="text-xl font-bold mb-4">Quotes Hari Ini</h3>
                <p class="text-lg italic mb-4" id="daily-quote">"It's okay not to be okay, as long as you are not giving up."</p>
                <div class="flex justify-between items-center">
                    <span class="text-sm">- Inspirational Quote</span>
                    <button class="bg-white text-[#2D2D4C] px-4 py-2 rounded-lg text-sm btn-hover-effect">
                        <i class="fas fa-share-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Journal Section -->
        <div class="dashboard-card p-6 mt-6 md:mt-8 animate__animated animate__fadeInUp animate-delay-3 feature-card" style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Journal Terbaru</h3>
            
            <div id="journal-container">
                <!-- Journals will be populated by JavaScript -->
            </div>
            
            <button id="open-journal-modal" class="btn-primary text-white px-4 py-2 rounded-lg mt-4 pulse btn-hover-effect">
                <i class="fas fa-book-open mr-2"></i>Kelola Journal
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Semua hati berharga.</p>
    </footer>

    <!-- Journal Modal -->
    <div class="modal-overlay" id="journal-modal">
        <div class="modal-container animate__animated animate__zoomIn">
            <div class="modal-header">
                <h3 class="text-xl font-bold text-[#2D2D4C]">Kelola Journal</h3>
                <button class="close-modal text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Journal Form -->
                <div id="journal-form" class="mb-6">
                    <h4 class="text-lg font-medium text-[#2D2D4C] mb-3">Tambah Journal Baru</h4>
                    <textarea id="journal-content" placeholder="Apa yang ingin kamu tulis hari ini?" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" rows="4"></textarea>
                    <div class="flex justify-end space-x-2 mt-3">
                        <button id="cancel-journal" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600">Batal</button>
                        <button id="save-journal" class="btn-primary text-white px-4 py-2 rounded-lg btn-hover-effect">Simpan</button>
                    </div>
                </div>
                
                <!-- Journal List -->
                <div id="journal-list-container">
                    <h4 class="text-lg font-medium text-[#2D2D4C] mb-3">Journal Saya</h4>
                    <div id="journal-list">
                        <!-- Journals will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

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

    // Mood selection functionality
    let selectedMood = null;
    const moodButtons = document.querySelectorAll('.mood-btn');
    const moodNoteContainer = document.getElementById('mood-note-container');
    const saveMoodButton = document.getElementById('save-mood');
    
    moodButtons.forEach(button => {
        button.addEventListener('click', () => {
            moodButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            selectedMood = button.getAttribute('data-mood');
            moodNoteContainer.classList.remove('hidden');
        });
    });

    // Mood mapping to database values
    const moodMapping = {
        'Senang': '1',
        'Sedih': '2', 
        'Stres': '3',
        'Tenang': '4'
    };

    // Reverse mood mapping for display
    const reverseMoodMapping = {
        '1': 'Senang',
        '2': 'Sedih',
        '3': 'Stres', 
        '4': 'Tenang'
    };

    // Save mood functionality
    saveMoodButton.addEventListener('click', () => {
        if (!selectedMood) {
            showSuccessMessage('Pilih mood terlebih dahulu!');
            return;
        }

        const note = document.getElementById('mood-note').value;
        
        // Convert mood name to database value
        const moodValue = moodMapping[selectedMood];
        
        // Send to server
        saveMoodToServer(moodValue, note);
    });

    // Journal Modal functionality
    const openJournalModalBtn = document.getElementById('open-journal-modal');
    const journalModal = document.getElementById('journal-modal');
    const closeModalBtn = document.querySelector('.close-modal');
    const cancelJournalBtn = document.getElementById('cancel-journal');
    const saveJournalBtn = document.getElementById('save-journal');
    const journalContent = document.getElementById('journal-content');
    
    // Open modal
    openJournalModalBtn.addEventListener('click', () => {
        journalModal.style.display = 'block';
        loadJournalsForModal();
    });
    
    // Close modal
    function closeModal() {
        journalModal.style.display = 'none';
        journalContent.value = '';
    }
    
    closeModalBtn.addEventListener('click', closeModal);
    cancelJournalBtn.addEventListener('click', () => {
        journalContent.value = '';
    });
    
    // Close modal when clicking outside
    journalModal.addEventListener('click', (e) => {
        if (e.target === journalModal) {
            closeModal();
        }
    });
    
    // Save journal
    saveJournalBtn.addEventListener('click', () => {
        const content = journalContent.value;
        if (!content.trim()) {
            showSuccessMessage('Journal tidak boleh kosong!');
            return;
        }
        
        // Send to server
        saveJournalToServer(content);
    });

    // Calendar generation
    function generateCalendar() {
        const calendarEl = document.getElementById('mood-calendar');
        calendarEl.innerHTML = '';
        
        // Add day headers
        const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        days.forEach(day => {
            const dayEl = document.createElement('div');
            dayEl.className = 'text-center text-xs font-medium text-gray-500';
            dayEl.textContent = day;
            calendarEl.appendChild(dayEl);
        });
        
        // Get current date
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth();
        
        // Get first day of month and number of days
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        // Add empty cells for days before first day of month
        for (let i = 0; i < firstDay; i++) {
            const emptyEl = document.createElement('div');
            emptyEl.className = 'p-2 text-center';
            calendarEl.appendChild(emptyEl);
        }
        
        // Add cells for each day of the month
        for (let i = 1; i <= daysInMonth; i++) {
            const dayEl = document.createElement('div');
            dayEl.className = 'calendar-day p-2 text-center rounded-full';
            dayEl.textContent = i;
            
            // Add click event to view mood details
            dayEl.addEventListener('click', () => {
                viewMoodDetails(year, month, i);
            });
            
            calendarEl.appendChild(dayEl);
        }
        
        // Load saved moods to color the calendar
        loadMoodsToCalendar(year, month);
    }
    
    // Save mood to server with AJAX
    function saveMoodToServer(moodValue, note) {
        console.log('Sending to server:', { mood: moodValue, note: note });
        
        // Create form data
        const formData = new FormData();
        formData.append('mood', moodValue);
        formData.append('note', note);
        formData.append('_token', '<?php echo e(csrf_token()); ?>');
        
        // Send AJAX request
        fetch('<?php echo e(route("mood.store")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                showSuccessMessage('Mood berhasil dicatat!');
                moodNoteContainer.classList.add('hidden');
                document.getElementById('mood-note').value = '';
                selectedMood = null;
                moodButtons.forEach(btn => btn.classList.remove('active'));
                
                // Reload calendar to show new mood
                generateCalendar();
            } else {
                showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // Save journal to server with AJAX
    function saveJournalToServer(content) {
        // Create form data
        const formData = new FormData();
        formData.append('content', content);
        formData.append('_token', '<?php echo e(csrf_token()); ?>');
        
        // Send AJAX request
        fetch('<?php echo e(route("journal.store")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage('Journal berhasil disimpan!');
                journalContent.value = '';
                
                // Reload journals in modal and dashboard
                loadJournalsForModal();
                loadJournalsForDashboard();
            } else {
                showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // Load moods to calendar from server
    function loadMoodsToCalendar(year, month) {
        // Fetch moods from server
        fetch(`/mood/calendar?year=${year}&month=${month + 1}`)
        .then(response => response.json())
        .then(moods => {
            const dayElements = document.querySelectorAll('.calendar-day');
            dayElements.forEach(dayEl => {
                const dayNum = parseInt(dayEl.textContent);
                if (moods[dayNum] && reverseMoodMapping[moods[dayNum]]) {
                    dayEl.classList.add(`mood-${reverseMoodMapping[moods[dayNum]].toLowerCase()}`);
                }
            });
        })
        .catch(error => {
            console.error('Error loading moods:', error);
        });
    }
    
    // Load journals for dashboard
    function loadJournalsForDashboard() {
        // Fetch journals from server
        fetch('<?php echo e(route("journal.index")); ?>')
        .then(response => response.json())
        .then(journals => {
            const journalContainer = document.getElementById('journal-container');
            journalContainer.innerHTML = '';
            
            if (journals.length === 0) {
                journalContainer.innerHTML = '<p class="text-gray-600 text-center py-4">Belum ada journal. Mulai menulis untuk mencatat perasaanmu!</p>';
                return;
            }
            
            // Show only the latest 3 journals on dashboard
            const recentJournals = journals.slice(0, 3);
            
            recentJournals.forEach(journal => {
                const journalEl = document.createElement('div');
                journalEl.className = 'border-l-4 border-[#2D2D4C] pl-4 mb-6';
                
                const date = new Date(journal.date);
                const formattedDate = date.toLocaleDateString('id-ID', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                
                journalEl.innerHTML = `
                    <p class="text-gray-600">${journal.content}</p>
                    <span class="text-sm text-gray-500">${formattedDate}</span>
                `;
                
                journalContainer.appendChild(journalEl);
            });
            
            if (journals.length > 3) {
                const moreLink = document.createElement('p');
                moreLink.className = 'text-sm text-indigo-600 text-center';
                moreLink.innerHTML = `<a href="#" class="hover:underline">Lihat ${journals.length - 3} journal lainnya</a>`;
                journalContainer.appendChild(moreLink);
            }
        })
        .catch(error => {
            console.error('Error loading journals:', error);
        });
    }
    
    // Load journals for modal (full list)
    function loadJournalsForModal() {
        // Fetch journals from server
        fetch('<?php echo e(route("journal.index")); ?>')
        .then(response => response.json())
        .then(journals => {
            const journalList = document.getElementById('journal-list');
            journalList.innerHTML = '';
            
            if (journals.length === 0) {
                journalList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-book-open text-4xl mb-4 text-gray-300"></i>
                        <p>Belum ada journal. Mulai menulis untuk mencatat perasaanmu!</p>
                    </div>
                `;
                return;
            }
            
            journals.forEach(journal => {
                const journalItem = document.createElement('div');
                journalItem.className = 'journal-item';
                journalItem.dataset.id = journal.id;
                
                const date = new Date(journal.date);
                const formattedDate = date.toLocaleDateString('id-ID', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                
                journalItem.innerHTML = `
                    <div class="journal-date">${formattedDate}</div>
                    <div class="journal-content">${journal.content}</div>
                    <div class="journal-actions">
                        <button class="btn-edit" data-id="${journal.id}">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </button>
                        <button class="btn-delete" data-id="${journal.id}">
                            <i class="fas fa-trash mr-1"></i>Hapus
                        </button>
                    </div>
                `;
                
                journalList.appendChild(journalItem);
            });
            
            // Add event listeners for edit and delete buttons
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const journalId = e.currentTarget.dataset.id;
                    editJournal(journalId);
                });
            });
            
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const journalId = e.currentTarget.dataset.id;
                    deleteJournal(journalId);
                });
            });
        })
        .catch(error => {
            console.error('Error loading journals:', error);
        });
    }
    
    // Edit journal
    function editJournal(journalId) {
        // Fetch journal details
        fetch(`/journal/${journalId}/edit`)
        .then(response => response.json())
        .then(journal => {
            // Fill the form with journal data
            journalContent.value = journal.content;
            
            // Change save button to update
            saveJournalBtn.textContent = 'Update Journal';
            saveJournalBtn.dataset.editId = journalId;
            
            // Scroll to form
            document.getElementById('journal-form').scrollIntoView({ behavior: 'smooth' });
        })
        .catch(error => {
            console.error('Error loading journal:', error);
            showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // Delete journal
    function deleteJournal(journalId) {
        if (!confirm('Apakah Anda yakin ingin menghapus journal ini?')) {
            return;
        }
        
        // Send delete request
        fetch(`/journal/${journalId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage('Journal berhasil dihapus!');
                // Reload journals in modal and dashboard
                loadJournalsForModal();
                loadJournalsForDashboard();
            } else {
                showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
            }
        })
        .catch(error => {
            console.error('Error deleting journal:', error);
            showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
    
    // View mood details from server
    function viewMoodDetails(year, month, day) {
        // Buat tanggal dalam format lokal tanpa pergeseran zona waktu
        const formattedDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        
        // Fetch mood details from server
        fetch(`/mood/details?date=${formattedDate}`)
        .then(response => response.json())
        .then(moodDetail => {
            if (moodDetail) {
                // Convert database value to mood name
                const moodName = reverseMoodMapping[moodDetail.mood] || moodDetail.mood;
                showSuccessMessage(`Pada tanggal ${day}: ${moodName} - ${moodDetail.note}`);
            } else {
                showSuccessMessage(`Tidak ada data mood untuk tanggal ${day}`);
            }
        })
        .catch(error => {
            console.error('Error loading mood details:', error);
            showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
        });
    }

    // Motivational quotes
    const motivationalQuotes = [
        "Hari ini adalah kesempatan baru untuk menjadi versi terbaik dari dirimu!",
        "Lakukan yang terbaik, hasil akan mengikuti.",
        "Setiap langkah kecil membawa kamu lebih dekat kepada tujuan besarmu.",
        "Percayalah pada prosesnya. Kamu lebih kuat dari yang kamu kira!",
        "Hidup bukan tentang menunggu badai berlalu, tapi tentang belajar menari di tengah hujan.",
        "Jangan bandingkan perjalananmu dengan orang lain. Setiap orang punya waktunya sendiri.",
        "Kegagalan adalah kesempatan untuk memulai lagi dengan lebih pandai.",
        "Yang penting bukan seberapa lambatnya kamu, tapi bahwa kamu tidak berhenti.",
        "Hari buruk hanya sementara. Besok akan lebih cerah!",
        "Kamu layak untuk bahagia dan damai. Ingatlah itu selalu.",
        "Tidak masalah untuk beristirahat, asalkan tidak menyerah.",
        "Setiap tantangan adalah peluang untuk tumbuh dan belajar.",
        "Percayalah, hal-hal baik sedang menantimu di depan.",
        "Kesehatan mentalmu sama pentingnya dengan kesehatan fisik.",
        "Merasa tidak baik-baik saja adalah hal yang wajar. Yang penting adalah bagaimana kamu bangkit kembali.",
        "Kamu tidak sendirian. Selalu ada orang yang pediri dan siap mendukungmu.",
        "Ambil napas dalam-dalam. Kamu sudah melalui hari-hari sulit sebelumnya dan kamu bisa melalui ini juga.",
        "Perasaanmu valid. Beri dirimu izin untuk merasakan apa yang kamu rasakan.",
        "Kebahagiaan bukan tujuan, tetapi perjalanan. Nikmati prosesnya.",
        "Merawat diri sendiri bukanlah kemewahan, melainkan kebutuhan. Luangkan waktu untuk dirimu hari ini."
    ];

    // Reminder popup functionality
    function showReminder() {
        const popup = document.getElementById('reminder-popup');
        const motivationText = document.getElementById('motivation-text');
        
        // Get random motivational quote
        const randomQuote = motivationalQuotes[Math.floor(Math.random() * motivationalQuotes.length)];
        motivationText.textContent = randomQuote;
        
        // Show popup with animation
        popup.classList.remove('opacity-0', '-translate-y-4');
        popup.classList.add('opacity-100', 'translate-y-0');
        
        // Hide after 5 seconds with animation
        setTimeout(() => {
            popup.classList.remove('opacity-100', 'translate-y-0');
            popup.classList.add('opacity-0', '-translate-y-4');
        }, 5000);
    }
    
    // Success message functionality
    function showSuccessMessage(message) {
        const popup = document.getElementById('success-popup');
        const successText = document.getElementById('success-text');
        
        successText.textContent = message;
        
        // Show popup with animation
        popup.classList.remove('opacity-0', '-translate-y-4');
        popup.classList.add('opacity-100', 'translate-y-0');
        
        // Hide after 5 seconds with animation
        setTimeout(() => {
            popup.classList.remove('opacity-100', 'translate-y-0');
            popup.classList.add('opacity-0', '-translate-y-4');
        }, 5000);
    }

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
    
    // Show reminder 2 seconds after page load
    setTimeout(showReminder, 2000);
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
        generateCalendar();
        loadJournalsForDashboard();
        
        // Set daily quote (in a real app, this would come from an API or database)
        const quotes = [
            "It's okay not to be okay, as long as you are not giving up.",
            "Your feelings are valid, even on the hardest days.",
            "Healing is not linear. It's okay to have good and bad days.",
            "You are stronger than you think.",
            "Tidak masalah untuk beristirahat, yang penting jangan menyerah."
        ];
        
        const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];
        document.getElementById('daily-quote').textContent = `"${randomQuote}"`;
        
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
</html><?php /**PATH C:\xampp\htdocs\mind-ease\resources\views/dashboard.blade.php ENDPATH**/ ?>
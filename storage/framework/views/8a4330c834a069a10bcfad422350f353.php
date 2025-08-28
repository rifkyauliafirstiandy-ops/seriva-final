<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seriva - Edukasi Kesehatan Mental</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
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
        
        .mood-btn {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        /* Reminder popup styles */
        #reminder-popup {
            transition: all 0.5s ease;
            max-width: 90%;
            width: auto;
            z-index: 1000;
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
        
        /* EDUKASI SPECIFIC STYLES */
        .knowledge-cloud {
            position: relative;
            min-height: 400px;
            overflow: hidden;
        }
        
        .cloud-sun {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border-radius: 50%;
            box-shadow: 0 0 30px #FFD700;
            z-index: 2;
            animation: sunGlow 3s infinite alternate;
        }
        
        @keyframes sunGlow {
            0% { box-shadow: 0 0 20px #FFD700; }
            100% { box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500; }
        }
        
        .cloud-item {
            position: absolute;
            background: white;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2D2D4C;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 3;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            font-size: 0.8rem;
            padding: 10px 15px;
            font-weight: 500;
        }
        
        .cloud-item:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            z-index: 4;
            background: linear-gradient(135deg, #ffffff, #f1f5f9);
        }
        
        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .article-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }

        .article-card.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .article-image {
            height: 160px;
            background-size: cover;
            background-position: center;
        }
        
        .article-content {
            padding: 1.25rem;
        }
        
        .article-tag {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 0.75rem;
        }
        
        .article-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2D2D4C;
        }
        
        .article-excerpt {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .article-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #9ca3af;
        }
        
        .search-container {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border-radius: 50px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #2D2D4C;
            box-shadow: 0 4px 15px rgba(45, 45, 76, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }
        
        .category-filter {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        
        .category-btn {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background-color: white;
            border: 1px solid #e5e7eb;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .category-btn:hover, .category-btn.active {
            background-color: #2D2D4C;
            color: white;
            border-color: #2D2D4C;
        }
        
        .read-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, #2D2D4C, #4A3F7F);
            transform-origin: left;
            transform: scaleX(0);
            z-index: 9999;
            transition: transform 0.3s ease;
        }
        
        .knowledge-path {
            position: relative;
            padding: 2rem 0;
        }
        
        .path-line {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 4px;
            background: linear-gradient(to bottom, #2D2D4C, #4A3F7F);
            transform: translateX(-50%);
            height: 0;
            transition: height 2s ease;
        }

        .path-line.animate {
            height: 100%;
        }
        
        .path-item {
            position: relative;
            margin: 3rem 0;
            width: 45%;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transition: all 1s ease;
        }

        .path-item:nth-child(odd) {
            transform: translateX(100px);
        }

        .path-item:nth-child(even) {
            transform: translateX(-100px);
        }

        .path-item.animate {
            opacity: 1;
            transform: translateX(0);
        }
        
        .path-item:nth-child(odd) {
            margin-left: auto;
        }
        
        .path-item::before {
            content: '';
            position: absolute;
            top: 50%;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #2D2D4C;
        }
        
        .path-item:nth-child(even)::before {
            right: -50px;
            transform: translateY(-50%);
        }
        
        .path-item:nth-child(odd)::before {
            left: -50px;
            transform: translateY(-50%);
        }
        
        @media (max-width: 768px) {
            .path-line {
                left: 20px;
            }
            
            .path-item {
                width: calc(100% - 60px);
                margin-left: 60px !important;
            }
            
            .path-item::before {
                left: -40px !important;
                right: auto !important;
            }

            .path-item:nth-child(odd),
            .path-item:nth-child(even) {
                transform: translateX(50px);
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Reading Progress Bar -->
    <div class="read-progress" id="read-progress"></div>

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
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown">Home</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-1">Mood Tracker</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-2">ChatBot</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-3">Quotes</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-4">Edukasi</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-5">About Us</a>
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
                        <form method="POST" action="#">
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
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Home</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Mood Tracker</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Journal</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Quotes</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C] border-b-2 border-[#2D2D4C]">Edukasi</a>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="text-[#2D2D4C]">John Doe</span>
                </div>
                <div class="flex flex-col space-y-2">
                    <a href="#" class="flex items-center text-gray-700 hover:text-[#2D2D4C]">
                        <i class="fas fa-user-edit mr-2"></i>Edit Profile
                    </a>
                    <form method="POST" action="#">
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
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp" style="position: relative; z-index: 1;">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-2">Edukasi Kesehatan Mental</h2>
            <p class="text-gray-600 mb-6">Temukan pengetahuan dan sumber daya untuk menjaga kesehatan mentalmu</p>
            
            <!-- Search Bar -->
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="search-input" class="search-input" placeholder="Cari artikel atau topik...">
            </div>
            
            <!-- Category Filter -->
            <div class="category-filter">
                <button class="category-btn active" data-category="all">Semua Topik</button>
                <button class="category-btn" data-category="kecemasan">Kecemasan</button>
                <button class="category-btn" data-category="depresi">Depresi</button>
                <button class="category-btn" data-category="stres">Stres</button>
                <button class="category-btn" data-category="mindfulness">Mindfulness</button>
                <button class="category-btn" data-category="koping">Koping</button>
            </div>
        </div>
        
        <!-- Knowledge Cloud (Unique Feature) -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-1 feature-card" style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Awan Pengetahuan</h3>
            <p class="text-gray-600 mb-6">Jelajahi topik kesehatan mental dengan mengeklik awan pengetahuan</p>
            
            <div class="knowledge-cloud" id="knowledge-cloud">
                <div class="cloud-sun pulse"></div>
                <!-- Cloud items will be generated by JavaScript -->
            </div>
        </div>
        
        <!-- Articles Grid -->
        <div class="mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-2">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Artikel Terbaru</h3>
            
            <div class="article-grid" id="article-grid">
                <!-- Articles will be populated by JavaScript -->
            </div>
        </div>
        
        <!-- Learning Path -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-3 feature-card" style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Jalur Pembelajaran</h3>
            <p class="text-gray-600 mb-6">Ikuti langkah-langkah ini untuk memulai perjalanan kesehatan mentalmu</p>
            
            <div class="knowledge-path">
                <div class="path-line" id="path-line"></div>
                
                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Memahami Dasar Kesehatan Mental</h4>
                    <p class="text-gray-600">Pelajari apa itu kesehatan mental dan mengapa penting untuk menjaganya.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        Pelajari Sekarang
                    </button>
                </div>
                
                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Mengenali Tanda-tanda Stres</h4>
                    <p class="text-gray-600">Ketahui tanda-tanda stres dan kecemasan sebelum menjadi lebih serius.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        Pelajari Sekarang
                    </button>
                </div>
                
                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Teknik Relaksasi & Mindfulness</h4>
                    <p class="text-gray-600">Praktikkan teknik sederhana untuk menenangkan pikiran dan mengurangi kecemasan.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        Pelajari Sekarang
                    </button>
                </div>
                
                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Membangun Resiliensi Mental</h4>
                    <p class="text-gray-600">Kembangkan kemampuan untuk bangkit dari tantangan hidup dengan lebih kuat.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        Pelajari Sekarang
                    </button>
                </div>
                
                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Mencari Bantuan Profesional</h4>
                    <p class="text-gray-600">Ketahui kapan dan bagaimana mencari bantuan dari profesional kesehatan mental.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        Pelajari Sekarang
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Semua hati berharga.</p>
    </footer>

    <!-- Article Detail Modal -->
    <div class="modal-overlay" id="article-modal">
        <div class="modal-container animate__animated animate__zoomIn">
            <div class="modal-header">
                <h3 class="text-xl font-bold text-[#2D2D4C]" id="article-modal-title">Detail Artikel</h3>
                <button class="close-modal text-gray-500 hover:text-gray-700" id="close-article-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="article-modal-content">
                    <!-- Article content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

<script>
    // Sample articles data
    const articlesData = [
        {
            id: 1,
            title: "Memahami Kecemasan: Dari Normal hingga Berlebihan",
            excerpt: "Kecemasan adalah respons alami tubuh terhadap stres. Namun, kapan kecemasan menjadi masalah yang perlu ditangani?",
            category: "kecemasan",
            tags: ["Kecemasan", "Psikologi"],
            readTime: "5 menit",
            image: "linear-gradient(135deg, #667eea 0%, #764ba2 100%)",
            content: "Kecemasan adalah emosi yang sangat manusiawi dan normal. Semua orang pernah merasakan cemas dalam berbagai situasi...",
            author: "Dr. Sarah Mental",
            date: "22 Agustus 2025"
        },
        {
            id: 2,
            title: "Teknik Pernapasan 4-7-8 untuk Menenangkan Pikiran",
            excerpt: "Pelajari teknik pernapasan sederhana yang dapat membantu mengurangi stres dan kecemasan dalam hitungan menit.",
            category: "mindfulness",
            tags: ["Mindfulness", "Relaksasi"],
            readTime: "3 menit",
            image: "linear-gradient(135deg, #f093fb 0%, #f5576c 100%)",
            content: "Teknik pernapasan 4-7-8 adalah salah satu metode relaksasi yang paling efektif dan mudah dipelajari...",
            author: "Prof. Mindful Heart",
            date: "21 Agustus 2025"
        },
        {
            id: 3,
            title: "Mengatasi Perfectionism yang Tidak Sehat",
            excerpt: "Perfectionism bisa menjadi motivator, tapi juga bisa menjadi sumber stres. Bagaimana cara menyeimbangkannya?",
            category: "stres",
            tags: ["Perfectionism", "Self-care"],
            readTime: "7 menit",
            image: "linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)",
            content: "Perfectionism adalah pedang bermata dua. Di satu sisi, ia dapat mendorong kita untuk mencapai standar tinggi...",
            author: "Psikolog Seriva",
            date: "20 Agustus 2025"
        },
        {
            id: 4,
            title: "Membangun Rutinitas Self-Care yang Berkelanjutan",
            excerpt: "Self-care bukan hanya tentang spa dan liburan. Pelajari cara membangun rutinitas perawatan diri yang realistis.",
            category: "koping",
            tags: ["Self-care", "Rutinitas"],
            readTime: "6 menit",
            image: "linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)",
            content: "Self-care sering kali disalahpahami sebagai kemewahan atau kegiatan mahal. Padahal, self-care sejati adalah tentang...",
            author: "Tim Edukasi Seriva",
            date: "19 Agustus 2025"
        },
        {
            id: 5,
            title: "Mengenal Tanda-tanda Depresi pada Remaja",
            excerpt: "Depresi pada remaja sering kali tersamar sebagai 'fase'. Kenali tanda-tandanya untuk memberikan bantuan yang tepat.",
            category: "depresi",
            tags: ["Depresi", "Remaja"],
            readTime: "8 menit",
            image: "linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)",
            content: "Masa remaja adalah periode transisi yang penuh dengan perubahan fisik, emosional, dan sosial...",
            author: "Dr. Teen Psych",
            date: "18 Agustus 2025"
        },
        {
            id: 6,
            title: "Digital Detox: Menyeimbangkan Teknologi dan Kesehatan Mental",
            excerpt: "Teknologi memudahkan hidup kita, tapi apakah kita terlalu bergantung? Pelajari cara melakukan digital detox yang sehat.",
            category: "koping",
            tags: ["Digital Detox", "Keseimbangan"],
            readTime: "5 menit",
            image: "linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%)",
            content: "Di era digital ini, kita hampir tidak pernah lepas dari gadget. Smartphone, laptop, dan tablet telah menjadi...",
            author: "Wellness Coach",
            date: "17 Agustus 2025"
        }
    ];

    // Knowledge cloud topics
    const knowledgeTopics = [
        { text: "Kecemasan", icon: "💭", position: { top: "15%", left: "20%" } },
        { text: "Depresi", icon: "🌧️", position: { top: "10%", right: "25%" } },
        { text: "Stres", icon: "⚡", position: { top: "30%", left: "10%" } },
        { text: "Mindfulness", icon: "🧘", position: { top: "25%", right: "15%" } },
        { text: "Self-Care", icon: "🌱", position: { top: "45%", left: "20%" } },
        { text: "Resiliensi", icon: "💪", position: { top: "40%", right: "20%" } },
        { text: "Komunikasi", icon: "💬", position: { top: "65%", left: "15%" } },
        { text: "Tidur Sehat", icon: "😴", position: { top: "60%", right: "15%" } }
    ];

    // Initialize page
    document.addEventListener('DOMContentLoaded', () => {
        generateKnowledgeCloud();
        displayArticles(articlesData);
        setupEventListeners();
        updateReadingProgress();
        setupScrollAnimations();
    });

    // Generate knowledge cloud
    function generateKnowledgeCloud() {
        const cloudContainer = document.getElementById('knowledge-cloud');
        
        // Add cloud items
        knowledgeTopics.forEach((topic, index) => {
            const cloudEl = document.createElement('div');
            cloudEl.className = 'cloud-item floating';
            cloudEl.style.animationDelay = `${index * 0.3}s`;
            
            // Position the cloud item
            Object.keys(topic.position).forEach(key => {
                cloudEl.style[key] = topic.position[key];
            });
            
            cloudEl.innerHTML = `
                <div class="text-center">
                    <div class="text-lg mb-1">${topic.icon}</div>
                    <div class="text-xs font-medium">${topic.text}</div>
                </div>
            `;
            
            cloudEl.addEventListener('click', () => {
                filterArticlesByCategory(topic.text.toLowerCase());
                showSuccessMessage(`Menampilkan artikel tentang ${topic.text}`);
            });
            
            cloudContainer.appendChild(cloudEl);
        });
    }

    // Display articles
    function displayArticles(articles) {
        const articleGrid = document.getElementById('article-grid');
        articleGrid.innerHTML = '';
        
        if (articles.length === 0) {
            articleGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Tidak ada artikel yang ditemukan</p>
                </div>
            `;
            return;
        }
        
        articles.forEach((article, index) => {
            const articleEl = document.createElement('div');
            articleEl.className = 'article-card';
            articleEl.style.animationDelay = `${index * 0.1}s`;
            
            const tagColors = {
                'Kecemasan': 'bg-yellow-100 text-yellow-800',
                'Depresi': 'bg-blue-100 text-blue-800',
                'Stres': 'bg-red-100 text-red-800',
                'Mindfulness': 'bg-green-100 text-green-800',
                'Self-care': 'bg-purple-100 text-purple-800',
                'Psikologi': 'bg-indigo-100 text-indigo-800',
                'Relaksasi': 'bg-teal-100 text-teal-800',
                'Perfectionism': 'bg-pink-100 text-pink-800',
                'Rutinitas': 'bg-orange-100 text-orange-800',
                'Remaja': 'bg-cyan-100 text-cyan-800',
                'Digital Detox': 'bg-gray-100 text-gray-800',
                'Keseimbangan': 'bg-emerald-100 text-emerald-800'
            };
            
            articleEl.innerHTML = `
                <div class="article-image" style="background: ${article.image}"></div>
                <div class="article-content">
                    <div class="mb-3">
                        ${article.tags.map(tag => 
                            `<span class="article-tag ${tagColors[tag] || 'bg-gray-100 text-gray-800'}">${tag}</span>`
                        ).join(' ')}
                    </div>
                    <h4 class="article-title">${article.title}</h4>
                    <p class="article-excerpt">${article.excerpt}</p>
                    <div class="article-meta">
                        <span><i class="fas fa-clock mr-1"></i>${article.readTime}</span>
                        <button class="btn-primary text-white px-3 py-1 rounded text-xs btn-hover-effect" onclick="openArticle(${article.id})">
                            Baca Selengkapnya
                        </button>
                    </div>
                </div>
            `;
            
            articleGrid.appendChild(articleEl);
        });
    }

    // Setup event listeners
    function setupEventListeners() {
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

        // Search functionality
        const searchInput = document.getElementById('search-input');
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            filterArticles(query);
        });

        // Category filter functionality
        const categoryButtons = document.querySelectorAll('.category-btn');
        categoryButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const category = btn.dataset.category;
                if (category === 'all') {
                    displayArticles(articlesData);
                } else {
                    filterArticlesByCategory(category);
                }
            });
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

        // Article modal close functionality
        const closeArticleModal = document.getElementById('close-article-modal');
        const articleModal = document.getElementById('article-modal');
        
        closeArticleModal.addEventListener('click', () => {
            articleModal.style.display = 'none';
        });
        
        articleModal.addEventListener('click', (e) => {
            if (e.target === articleModal) {
                articleModal.style.display = 'none';
            }
        });
    }

    // Filter articles by search query
    function filterArticles(query) {
        if (!query) {
            displayArticles(articlesData);
            return;
        }
        
        const filteredArticles = articlesData.filter(article => 
            article.title.toLowerCase().includes(query) ||
            article.excerpt.toLowerCase().includes(query) ||
            article.tags.some(tag => tag.toLowerCase().includes(query))
        );
        
        displayArticles(filteredArticles);
    }

    // Filter articles by category
    function filterArticlesByCategory(category) {
        const filteredArticles = articlesData.filter(article => 
            article.category === category ||
            article.tags.some(tag => tag.toLowerCase().includes(category))
        );
        
        displayArticles(filteredArticles);
    }

    // Open article in modal
    function openArticle(articleId) {
        const article = articlesData.find(a => a.id === articleId);
        if (!article) return;
        
        const modal = document.getElementById('article-modal');
        const title = document.getElementById('article-modal-title');
        const content = document.getElementById('article-modal-content');
        
        title.textContent = article.title;
        
        content.innerHTML = `
            <div class="mb-4">
                <div class="article-image rounded-lg mb-4" style="background: ${article.image}; height: 200px;"></div>
                <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                    <span><i class="fas fa-user mr-1"></i>${article.author}</span>
                    <span><i class="fas fa-calendar mr-1"></i>${article.date}</span>
                    <span><i class="fas fa-clock mr-1"></i>${article.readTime}</span>
                </div>
                <div class="mb-4">
                    ${article.tags.map(tag => 
                        `<span class="article-tag bg-blue-100 text-blue-800 mr-2">${tag}</span>`
                    ).join('')}
                </div>
            </div>
            <div class="prose max-w-none">
                <p class="text-gray-700 leading-relaxed">${article.content}</p>
                <br>
                <p class="text-gray-700 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                <br>
                <p class="text-gray-700 leading-relaxed">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
            </div>
        `;
        
        modal.style.display = 'block';
    }

    // Update reading progress
    function updateReadingProgress() {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const maxHeight = document.body.scrollHeight - window.innerHeight;
            const progress = (scrolled / maxHeight) * 100;
            
            document.getElementById('read-progress').style.transform = `scaleX(${progress / 100})`;
        });
    }

    // Setup scroll animations
    function setupScrollAnimations() {
        // Function untuk mendeteksi elemen yang terlihat di viewport
        function isElementInViewport(el) {
            const rect = el.getBoundingClientRect();
            return (
                rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.8 &&
                rect.bottom >= 0
            );
        }

        // Function untuk menangani animasi scroll
        function handleScrollAnimations() {
            // Animasi untuk artikel
            const articleCards = document.querySelectorAll('.article-card:not(.animate)');
            articleCards.forEach(card => {
                if (isElementInViewport(card)) {
                    card.classList.add('animate');
                }
            });

            // Animasi untuk jalur pembelajaran
            const pathItems = document.querySelectorAll('.path-item:not(.animate)');
            const pathLine = document.querySelector('.path-line');
            
            if (pathLine && isElementInViewport(pathLine)) {
                pathLine.classList.add('animate');
                
                // Animasikan item satu per satu dengan delay
                pathItems.forEach((item, index) => {
                    setTimeout(() => {
                        if (isElementInViewport(item)) {
                            item.classList.add('animate');
                        }
                    }, index * 300);
                });
            }
        }

        // Jalankan saat scroll dan saat load
        window.addEventListener('scroll', handleScrollAnimations);
        window.addEventListener('load', handleScrollAnimations);
        
        // Jalankan sekali saat inisialisasi
        setTimeout(handleScrollAnimations, 500);
    }

    // Success message functionality
    function showSuccessMessage(message) {
        const popup = document.getElementById('success-popup');
        const successText = document.getElementById('success-text');
        
        successText.textContent = message;
        
        // Show popup with animation
        popup.classList.remove('opacity-0', '-translate-y-4');
        popup.classList.add('opacity-100', 'translate-y-0');
        
        // Hide after 3 seconds with animation
        setTimeout(() => {
            popup.classList.remove('opacity-100', 'translate-y-0');
            popup.classList.add('opacity-0', '-translate-y-4');
        }, 3000);
    }

    // Educational reminders
    const educationalReminders = [
        "Pengetahuan adalah kekuatan untuk menyembuhkan diri sendiri.",
        "Setiap artikel yang kamu baca adalah investasi untuk kesehatan mentalmu.",
        "Belajar tentang kesehatan mental membantu kamu memahami diri sendiri lebih baik.",
        "Pengetahuan yang kamu peroleh hari ini bisa membantu orang lain di masa depan.",
        "Tidak ada pertanyaan yang bodoh dalam perjalanan belajar kesehatan mental."
    ];

    // Show educational reminder
    function showEducationalReminder() {
        const popup = document.getElementById('reminder-popup');
        const motivationText = document.getElementById('motivation-text');
        
        const randomReminder = educationalReminders[Math.floor(Math.random() * educationalReminders.length)];
        motivationText.textContent = randomReminder;
        
        // Show popup with animation
        popup.classList.remove('opacity-0', '-translate-y-4');
        popup.classList.add('opacity-100', 'translate-y-0');
        
        // Hide after 5 seconds with animation
        setTimeout(() => {
            popup.classList.remove('opacity-100', 'translate-y-0');
            popup.classList.add('opacity-0', '-translate-y-4');
        }, 5000);
    }

    // Show reminder after 3 seconds
    setTimeout(showEducationalReminder, 3000);

    // Interactive background elements on mouse move
    document.addEventListener('mousemove', function(e) {
        const floatingElements = document.querySelectorAll('.bg-element');
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;
        
        floatingElements.forEach(element => {
            element.style.transform = `translate(${x * 10 - 5}px, ${y * 10 - 5}px)`;
        });
    });

</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\mind-ease\resources\views/edukasi/index.blade.php ENDPATH**/ ?>
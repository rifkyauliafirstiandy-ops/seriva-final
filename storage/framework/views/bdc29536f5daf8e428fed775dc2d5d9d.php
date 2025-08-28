<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Seriva - Edit Profil</title>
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
        
        /* Form styles for edit profile */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #2D2D4C;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #2D2D4C;
            box-shadow: 0 0 0 3px rgba(45, 45, 76, 0.1);
        }
        
        .form-error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .danger-zone {
            border: 1px solid #fecaca;
            background-color: #fef2f2;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .danger-title {
            color: #dc2626;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .danger-text {
            color: #7f1d1d;
            margin-bottom: 1rem;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.2);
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
    <main class="max-w-4xl mx-auto px-4 py-6 md:py-8 relative" style="z-index: 1;">
        <!-- Header Section -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp" style="position: relative; z-index: 1;">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-2">Edit Profil</h2>
            <p class="text-gray-600">Kelola informasi profil Anda untuk mengontrol, melindungi, dan mengamankan akun</p>
        </div>
        
        <!-- Profile Form -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-1" style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-6">Informasi Profil</h3>
            
            <form id="profile-form" method="POST" action="<?php echo e(route('profile.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Pengguna</label>
                    <input type="text" id="name" name="name" class="form-input" value="<?php echo e($user->name); ?>" required>
                    <div id="name-error" class="form-error hidden"></div>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-input" value="<?php echo e($user->email); ?>" required>
                    <div id="email-error" class="form-error hidden"></div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" id="save-btn" class="btn-primary text-white px-6 py-2 rounded-lg btn-hover-effect" max="12">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Change Password Form -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-2" style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-6">Ubah Password</h3>
            
            <form id="password-form" method="POST" action="<?php echo e(route('password.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                
                <div class="form-group">
                    <label for="current_password" class="form-label">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" class="form-input" required>
                    <div id="current-password-error" class="form-error hidden"></div>
                </div>
                
                <div class="form-group">
                    <label for="new_password" class="form-label">Password Baru</label>
                    <input type="password" id="new_password" name="new_password" class="form-input" required>
                    <div id="new-password-error" class="form-error hidden"></div>
                </div>
                
                <div class="form-group">
                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-input" required>
                    <div id="confirm-password-error" class="form-error hidden"></div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg btn-hover-effect">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Delete Account Section -->
        <div class="dashboard-card p-6 animate__animated animate__fadeInUp animate-delay-3" style="position: relative; z-index: 1;">
            <div class="danger-zone">
                <h3 class="danger-title">Hapus Akun</h3>
                <p class="danger-text">Setelah Anda menghapus akun, semua resource dan data akan dihapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi yang ingin Anda simpan.</p>
                
                <button id="delete-account-btn" class="btn-danger text-white px-6 py-2 rounded-lg btn-hover-effect">
                    Hapus Akun
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Semua hati berharga.</p>
    </footer>

    <!-- Delete Account Modal -->
    <div class="modal-overlay" id="delete-modal">
        <div class="modal-container animate__animated animate__zoomIn">
            <div class="modal-header">
                <h3 class="text-xl font-bold text-[#2D2D4C]">Hapus Akun</h3>
                <button class="close-modal text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-4">Apakah Anda yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus secara permanen.</p>
                
                <div class="form-group">
                    <label for="delete_password" class="form-label">Masukkan password Anda untuk konfirmasi</label>
                    <input type="password" id="delete_password" name="password" class="form-input" required>
                    <div id="delete-password-error" class="form-error hidden"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="cancel-delete" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600">Batal</button>
                <form id="delete-form" method="POST" action="<?php echo e(route('profile.destroy')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <input type="hidden" name="password" id="final_password">
                    <button type="submit" class="btn-danger text-white px-4 py-2 rounded-lg">Hapus Akun</button>
                </form>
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
    
    // Delete account modal functionality
    const deleteAccountBtn = document.getElementById('delete-account-btn');
    const deleteModal = document.getElementById('delete-modal');
    const cancelDeleteBtn = document.getElementById('cancel-delete');
    const deletePasswordInput = document.getElementById('delete_password');
    const finalPasswordInput = document.getElementById('final_password');
    const closeModalBtn = document.querySelector('.close-modal');
    
    // Open delete modal
    deleteAccountBtn.addEventListener('click', () => {
        deleteModal.style.display = 'block';
    });
    
    // Close delete modal
    function closeDeleteModal() {
        deleteModal.style.display = 'none';
        deletePasswordInput.value = '';
    }
    
    cancelDeleteBtn.addEventListener('click', closeDeleteModal);
    closeModalBtn.addEventListener('click', closeDeleteModal);
    
    // Close modal when clicking outside
    deleteModal.addEventListener('click', (e) => {
        if (e.target === deleteModal) {
            closeDeleteModal();
        }
    });
    
    // Set password for delete form before submission
    document.getElementById('delete-form').addEventListener('submit', (e) => {
        finalPasswordInput.value = deletePasswordInput.value;
    });
    
    // Form validation and submission
    document.getElementById('profile-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        let isValid = true;
        
        // Reset errors
        document.getElementById('name-error').classList.add('hidden');
        document.getElementById('email-error').classList.add('hidden');
        
        if (!name.trim()) {
            document.getElementById('name-error').textContent = 'Nama pengguna harus diisi';
            document.getElementById('name-error').classList.remove('hidden');
            isValid = false;
        }
        
        if (!email.trim()) {
            document.getElementById('email-error').textContent = 'Email harus diisi';
            document.getElementById('email-error').classList.remove('hidden');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            document.getElementById('email-error').textContent = 'Format email tidak valid';
            document.getElementById('email-error').classList.remove('hidden');
            isValid = false;
        }
        
        if (isValid) {
            // Submit form via AJAX
            const formData = new FormData(this);
            
            fetch(this.action, {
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
                    showSuccessMessage('Profil berhasil diperbarui!');
                } else {
                    if (data.errors) {
                        // Display validation errors
                        if (data.errors.name) {
                            document.getElementById('name-error').textContent = data.errors.name[0];
                            document.getElementById('name-error').classList.remove('hidden');
                        }
                        if (data.errors.email) {
                            document.getElementById('email-error').textContent = data.errors.email[0];
                            document.getElementById('email-error').classList.remove('hidden');
                        }
                    } else {
                        showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
            });
        }
    });
    
    // Password form validation and submission
    document.getElementById('password-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        const currentPassword = document.getElementById('current_password').value;
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('new_password_confirmation').value;
        let isValid = true;
        
        // Reset errors
        document.getElementById('current-password-error').classList.add('hidden');
        document.getElementById('new-password-error').classList.add('hidden');
        document.getElementById('confirm-password-error').classList.add('hidden');
        
        if (!currentPassword) {
            document.getElementById('current-password-error').textContent = 'Password saat ini harus diisi';
            document.getElementById('current-password-error').classList.remove('hidden');
            isValid = false;
        }
        
        if (!newPassword) {
            document.getElementById('new-password-error').textContent = 'Password baru harus diisi';
            document.getElementById('new-password-error').classList.remove('hidden');
            isValid = false;
        } else if (newPassword.length < 8) {
            document.getElementById('new-password-error').textContent = 'Password minimal 8 karakter';
            document.getElementById('new-password-error').classList.remove('hidden');
            isValid = false;
        }
        
        if (newPassword !== confirmPassword) {
            document.getElementById('confirm-password-error').textContent = 'Konfirmasi password tidak cocok';
            document.getElementById('confirm-password-error').classList.remove('hidden');
            isValid = false;
        }
        
        if (isValid) {
            // Submit form via AJAX
            const formData = new FormData(this);
            
            fetch(this.action, {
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
                    showSuccessMessage('Password berhasil diubah!');
                    this.reset();
                } else {
                    if (data.errors) {
                        // Display validation errors
                        if (data.errors.current_password) {
                            document.getElementById('current-password-error').textContent = data.errors.current_password[0];
                            document.getElementById('current-password-error').classList.remove('hidden');
                        }
                        if (data.errors.new_password) {
                            document.getElementById('new-password-error').textContent = data.errors.new_password[0];
                            document.getElementById('new-password-error').classList.remove('hidden');
                        }
                    } else if (data.message) {
                        document.getElementById('current-password-error').textContent = data.message;
                        document.getElementById('current-password-error').classList.remove('hidden');
                    } else {
                        showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
            });
        }
    });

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
        "Kamu layak untuk bahagia dan damai. Ingatlah itu selalu."
    ];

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

    // Show reminder 2 seconds after page load
    setTimeout(() => {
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
    }, 2000);
    
    // Add animation classes to elements
    document.addEventListener('DOMContentLoaded', () => {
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

    document.getelementById('save-btn').addEventListener('submit', function(e) {
        e.preventDefault();
        this.disabled = true;
        this.textContent = 'Menyimpan...';
        this.classList.add('opacity-50', 'cursor-not-allowed');
        this.form.submit();
    });

</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\Innoventure\mind-ease\mind-ease\resources\views/profile/edit.blade.php ENDPATH**/ ?>
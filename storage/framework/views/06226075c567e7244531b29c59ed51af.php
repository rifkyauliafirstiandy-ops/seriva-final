<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seriva - Quotes Inspiratif</title>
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
        
        /* Quote card styles */
        .quote-card {
            background: linear-gradient(135deg, #BFA2DB, #A7C7E7);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .quote-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(31, 38, 135, 0.2);
        }
        
        /* Animation delays */
        .animate-delay-1 { animation-delay: 0.2s; }
        .animate-delay-2 { animation-delay: 0.4s; }
        .animate-delay-3 { animation-delay: 0.6s; }
        .animate-delay-4 { animation-delay: 0.8s; }
        .animate-delay-5 { animation-delay: 1.0s; }
        
        /* Button hover effect */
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

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Feature card animations */
        .feature-card {
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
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
        
        /* Quote item styles */
        .quote-item {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .quote-item:hover {
            transform: translateX(5px);
            border-left-color: #2D2D4C;
        }
        
        .author-link {
            transition: all 0.3s ease;
            color: #2D2D4C;
        }
        
        .author-link:hover {
            color: #4A3F7F;
            text-decoration: underline;
        }
        
        /* Filter buttons */
        .filter-btn {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .filter-btn.active, .filter-btn:hover {
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
            color: white;
            border-color: #2D2D4C;
        }
        
        /* Modal styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10002;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            padding: 2rem;
            position: relative;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }
        
        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }
        
        .close-modal {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #2D2D4C;
        }
        
        .author-bio {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }
        
        .loading-bio {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-left-color: #2D2D4C;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .quote-text {
            font-size: 1.25rem;
            line-height: 1.6;
            color: #2D2D4C;
            font-style: italic;
        }
        
        .author-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #4A3F7F;
        }
        
        .bio-text {
            color: #4B5563;
            line-height: 1.6;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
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
        <div class="absolute top-1/4 left-1/4 w-20 h-20 rounded-full bg-purple-100/20 floating" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 rounded-full bg-blue-100/20 floating" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-24 h-24 rounded-full bg-pink-100/15 floating" style="animation-delay: 1.5s;"></div>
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
                        <div class="w-8 h-8 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white pulse-slow">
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
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white pulse-slow">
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
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">About Us</a>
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
        <!-- Header Section -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp" style="position: relative; z-index: 1;">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-2">Kutipan Inspiratif</h2>
            <p class="text-gray-600">Temukan kutipan-kutipan motivasional dari tokoh-tokoh terkenal untuk menginspirasi harimu</p>
            
            <!-- Filter Buttons -->
            <div class="flex flex-wrap gap-3 mt-4">
                <button class="filter-btn active px-4 py-2 rounded-lg" data-category="all">Semua</button>
                <button class="filter-btn px-4 py-2 rounded-lg" data-category="motivation">Motivasi</button>
                <button class="filter-btn px-4 py-2 rounded-lg" data-category="life">Kehidupan</button>
                <button class="filter-btn px-4 py-2 rounded-lg" data-category="success">Kesuksesan</button>
                <button class="filter-btn px-4 py-2 rounded-lg" data-category="wisdom">Kebijaksanaan</button>
            </div>
        </div>
        
        <!-- Quotes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8" id="quotes-container">
            <!-- Quotes will be populated by JavaScript -->
        </div>
        
        <!-- Load More Button -->
        <div class="flex justify-center mt-8">
            <button id="load-more" class="btn-primary text-white px-6 py-3 rounded-lg btn-hover-effect pulse-slow">
                Muat Lebih Banyak
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Semua hati berharga.</p>
    </footer>

    <!-- Success Message Popup -->
    <div id="success-popup" class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 opacity-0 -translate-y-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <p id="success-text" class="text-sm font-medium"></p>
        </div>
    </div>

    <!-- Modal/Popup untuk Detail Quote -->
    <div class="modal-overlay" id="quote-modal">
        <div class="modal-content">
            <button class="close-modal" id="close-modal">
                <i class="fas fa-times"></i>
            </button>
            
            <div id="modal-body">
                <!-- Konten akan diisi oleh JavaScript -->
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

    // Famous quotes database dengan informasi biodata
const famousQuotes = [
        {
            quote: "The only way to do great work is to love what you do.",
            author: "Steve Jobs",
            link: "https://id.wikipedia.org/wiki/Steve_Jobs",
            category: "motivation",
            bio: "Steven Paul Jobs (1955-2011) adalah seorang visioner, penemu, dan pengusaha Amerika Serikat. Ia adalah pendiri, ketua, dan CEO Apple Inc. Jobs diakui secara luas sebagai pelopor revolusi komputer pribadi pada tahun 1970-an dan 1980-an, bersama dengan pendiri Apple lainnya, Steve Wozniak."
        },
        {
            quote: "Life is what happens when you're busy making other plans.",
            author: "John Lennon",
            link: "https://id.wikipedia.org/wiki/John_Lennon",
            category: "life",
            bio: "John Winston Ono Lennon (1940-1980) adalah musisi, penyanyi, penulis lagu, dan aktivis perdamaian Inggris yang terkenal di seluruh dunia sebagai pemimpin band the Beatles. Lennon ditembak mati di pintu masuk apartemennya di New York City pada 8 Desember 1980."
        },
        {
            quote: "Spread love everywhere you go. Let no one ever come to you without leaving happier.",
            author: "Mother Teresa",
            link: "https://id.wikipedia.org/wiki/Bunda_Teresa",
            category: "wisdom",
            bio: "Bunda Teresa (1910-1997), dikenal sebagai Santa Teresa dari Kalkuta, adalah seorang biarawati Katolik Roma keturunan Albania dan India. Ia mendirikan Misionaris Cinta Kasih di Kalkuta, India, pada tahun 1950. Ia menerima Hadiah Nobel Perdamaian pada tahun 1979."
        },
        {
            quote: "The future belongs to those who believe in the beauty of their dreams.",
            author: "Eleanor Roosevelt",
            link: "https://id.wikipedia.org/wiki/Eleanor_Roosevelt",
            category: "motivation",
            bio: "Anna Eleanor Roosevelt (1884-1962) adalah istri Presiden Amerika Serikat Franklin D. Roosevelt dan Ibu Negara Amerika Serikat dari tahun 1933 hingga 1945. Ia menjabat sebagai Delegasi Amerika Serikat untuk Majelis Umum Perserikatan Bangsa-Bangsa dari tahun 1945 hingga 1952."
        },
        {
            quote: "Whoever is happy will make others happy too.",
            author: "Anne Frank",
            link: "https://id.wikipedia.org/wiki/Anne_Frank",
            category: "life",
            bio: "Annelies Marie Frank (1929-1945) adalah seorang penulis buku harian dan korban Holocaust keturunan Jerman-Belanda. Buku hariannya yang ditulis saat bersembunyi dari penganiayaan Nazi telah menjadi salah satu buku paling terkenal di dunia."
        },
        {
            quote: "Do not go where the path may lead, go instead where there is no path and leave a trail.",
            author: "Ralph Waldo Emerson",
            link: "https://id.wikipedia.org/wiki/Ralph_Waldo_Emerson",
            category: "success",
            bio: "Ralph Waldo Emerson (1803-1882) adalah seorang esais, dosen, filsuf, dan penyair Amerika yang memimpin gerakan transendentalisme pada pertengahan abad ke-19. Ia dipandang sebagai champion individualisme dan penyebar pemikiran-pemikiran yang menantang konvensi sosial."
        },
        {
            quote: "You will face many defeats in life, but never let yourself be defeated.",
            author: "Maya Angelou",
            link: "https://id.wikipedia.org/wiki/Maya_Angelou",
            category: "motivation",
            bio: "Maya Angelou (1928-2014) adalah seorang penulis, penyair, penulis lagu, dan aktivis hak-hak sipil Amerika. Ia menerbitkan tujuh autobiografi, tiga buku esai, beberapa buku puisi, dan diakui sebagai juru bicara bagi orang kulit hitam dan perempuan."
        },
        {
            quote: "The greatest glory in living lies not in never falling, but in rising every time we fall.",
            author: "Nelson Mandela",
            link: "https://id.wikipedia.org/wiki/Nelson_Mandela",
            category: "success",
            bio: "Nelson Rolihlahla Mandela (1918-2013) adalah seorang revolusioner anti-apartheid dan politisi Afrika Selatan yang menjabat sebagai Presiden Afrika Selatan dari tahun 1994 hingga 1999. Ia adalah orang Afrika Selatan berkulit hitam pertama yang memegang jabatan tersebut."
        },
        {
            quote: "In the end, it's not the years in your life that count. It's the life in your years.",
            author: "Abraham Lincoln",
            link: "https://id.wikipedia.org/wiki/Abraham_Lincoln",
            category: "life",
            bio: "Abraham Lincoln (1809-1865) adalah seorang negarawan dan pengacara Amerika yang menjabat sebagai presiden ke-16 Amerika Serikat dari tahun 1861 hingga pembunuhannya pada tahun 1865. Lincoln memimpin bangsa melalui Perang Saudara Amerika dan berhasil mempertahankan Union, menghapus perbudakan, dan memodernisasi ekonomi Amerika Serikat."
        },
        {
            quote: "Life is either a daring adventure or nothing at all.",
            author: "Helen Keller",
            link: "https://id.wikipedia.org/wiki/Helen_Keller",
            category: "life",
            bio: "Helen Adams Keller (1880-1968) adalah seorang penulis, aktivis politik, dan dosen Amerika. Ia menjadi tuli dan buta setelah mengalami penyakit pada usia 19 bulan. Keller adalah orang tuli-buta pertama yang mendapatkan gelar Bachelor of Arts."
        },
        {
            quote: "Success is not final, failure is not fatal: It is the courage to continue that counts.",
            author: "Winston Churchill",
            link: "https://id.wikipedia.org/wiki/Winston_Churchill",
            category: "success",
            bio: "Sir Winston Leonard Spencer-Churchill (1874-1965) adalah seorang negarawan, perwira militer, dan penulis Inggris yang menjabat sebagai Perdana Menteri Britania Raya dari tahun 1940 hingga 1945 dan lagi dari tahun 1951 hingga 1955. Churchill memimpin Britania Raya menuju kemenangan dalam Perang Dunia II."
        },
        {
            quote: "The only impossible journey is the one you never begin.",
            author: "Tony Robbins",
            link: "https://id.wikipedia.org/wiki/Tony_Robbins",
            category: "motivation",
            bio: "Anthony Robbins (lahir 1960) adalah seorang coach kehidupan, pembicara motivasi, dan penulis buku bestseller asal Amerika Serikat. Robbins dikenal melalui seminar-seminar pengembangan dirinya yang membantu orang mengatasi ketakutan dan mencapai tujuan hidup mereka."
        },
        {
            quote: "The way to get started is to quit talking and begin doing.",
            author: "Walt Disney",
            link: "https://id.wikipedia.org/wiki/Walt_Disney",
            category: "success",
            bio: "Walter Elias Disney (1901-1966) adalah seorang produser film, sutradara, animator, pengisi suara, dan pengusaha Amerika. Disney adalah tokoh terkemuka dalam industri animasi Amerika dan membantu mengembangkan industri film. Ia mendirikan The Walt Disney Company."
        },
        {
            quote: "Your time is limited, so don't waste it living someone else's life.",
            author: "Steve Jobs",
            link: "https://id.wikipedia.org/wiki/Steve_Jobs",
            category: "wisdom",
            bio: "Steven Paul Jobs (1955-2011) adalah seorang visioner, penemu, dan pengusaha Amerika Serikat. Ia adalah pendiri, ketua, dan CEO Apple Inc. Jobs diakui secara luas sebagai pelopor revolusi komputer pribadi pada tahun 1970-an dan 1980-an, bersama dengan pendiri Apple lainnya, Steve Wozniak."
        },
        {
            quote: "If life were predictable it would cease to be life, and be without flavor.",
            author: "Eleanor Roosevelt",
            link: "https://id.wikipedia.org/wiki/Eleanor_Roosevelt",
            category: "life",
            bio: "Anna Eleanor Roosevelt (1884-1962) adalah istri Presiden Amerika Serikat Franklin D. Roosevelt dan Ibu Negara Amerika Serikat dari tahun 1933 hingga 1945. Ia menjabat sebagai Delegasi Amerika Serikat untuk Majelis Umum Perserikatan Bangsa-Bangsa dari tahun 1945 hingga 1952."
        },
        {
            quote: "If you look at what you have in life, you'll always have more.",
            author: "Oprah Winfrey",
            link: "https://id.wikipedia.org/wiki/Oprah_Winfrey",
            category: "wisdom",
            bio: "Oprah Gail Winfrey (lahir 1954) adalah seorang pembawa acara talk show, produsen televisi, aktris, penulis, dan filantropis Amerika. Ia terkenal karena acara talk show-nya, The Oprah Winfrey Show, yang menjadi program dengan peringkat tertinggi dari jenisnya dalam sejarah televisi Amerika."
        },
        {
            quote: "Life is a succession of lessons which must be lived to be understood.",
            author: "Ralph Waldo Emerson",
            link: "https://id.wikipedia.org/wiki/Ralph_Waldo_Emerson",
            category: "wisdom",
            bio: "Ralph Waldo Emerson (1803-1882) adalah seorang esais, dosen, filsuf, dan penyair Amerika yang memimpin gerakan transendentalisme pada pertengahan abad ke-19. Ia dipandang sebagai champion individualisme dan penyebar pemikiran-pemikiran yang menantang konvensi sosial."
        },
        // 15 NEW QUOTES ADDED BELOW
        {
            quote: "Be yourself; everyone else is already taken.",
            author: "Oscar Wilde",
            link: "https://id.wikipedia.org/wiki/Oscar_Wilde",
            category: "wisdom",
            bio: "Oscar Fingal O'Flahertie Wills Wilde (1854-1900) adalah seorang penulis, penyair, dan dramawan Irlandia. Setelah menulis dalam berbagai bentuk sepanjang tahun 1880-an, ia menjadi salah satu dramawan paling populer di London pada awal 1890-an."
        },
        {
            quote: "Two things are infinite: the universe and human stupidity; and I'm not sure about the universe.",
            author: "Albert Einstein",
            link: "https://id.wikipedia.org/wiki/Albert_Einstein",
            category: "wisdom",
            bio: "Albert Einstein (1879-1955) adalah seorang fisikawan teoretis kelahiran Jerman yang mengembangkan teori relativitas, salah satu dari dua pilar fisika modern. Karyanya juga dikenal karena pengaruhnya terhadap filsafat sains."
        },
        {
            quote: "A room without books is like a body without a soul.",
            author: "Marcus Tullius Cicero",
            link: "https://id.wikipedia.org/wiki/Cicero",
            category: "wisdom",
            bio: "Marcus Tullius Cicero (106-43 SM) adalah seorang negarawan, pengacara, cendekiawan, filsuf, penulis politik, dan orator Romawi yang dianggap sebagai salah satu pembicara terbesar Roma dan prosais Latin terbaik."
        },
        {
            quote: "You only live once, but if you do it right, once is enough.",
            author: "Mae West",
            link: "https://id.wikipedia.org/wiki/Mae_West",
            category: "life",
            bio: "Mae West (1893-1980) adalah seorang aktris, penyanyi, penulis naskah, dan seks simbol Amerika. Dikenal karena kecerdasan dan double entendre-nya, West adalah salah satu artis paling kontroversial pada masanya."
        },
        {
            quote: "Be the change that you wish to see in the world.",
            author: "Mahatma Gandhi",
            link: "https://id.wikipedia.org/wiki/Mahatma_Gandhi",
            category: "motivation",
            bio: "Mohandas Karamchand Gandhi (1869-1948) adalah seorang pengacara, aktivis anti-kolonial, dan filsuf politik India yang menjadi pemimpin gerakan kemerdekaan melawan kekuasaan kolonial Inggris."
        },
        {
            quote: "In three words I can sum up everything I've learned about life: it goes on.",
            author: "Robert Frost",
            link: "https://id.wikipedia.org/wiki/Robert_Frost",
            category: "life",
            bio: "Robert Lee Frost (1874-1963) adalah seorang penyair Amerika. Karyanya awalnya diterbitkan di Inggris sebelum diterbitkan di Amerika. Dikenal karena penggambaran realistis kehidupan pedesaan New England."
        },
        {
            quote: "Don't walk in front of me; I may not follow. Don't walk behind me; I may not lead. Just walk beside me and be my friend.",
            author: "Albert Camus",
            link: "https://id.wikipedia.org/wiki/Albert_Camus",
            category: "friendship",
            bio: "Albert Camus (1913-1960) adalah seorang filsuf, penulis, dan jurnalis Prancis kelahiran Aljazair. Ia menerima Hadiah Nobel dalam Sastra pada tahun 1957 untuk karya sastranya yang penting."
        },
        {
            quote: "Darkness cannot drive out darkness: only light can do that. Hate cannot drive out hate: only love can do that.",
            author: "Martin Luther King Jr.",
            link: "https://id.wikipedia.org/wiki/Martin_Luther_King_Jr.",
            category: "wisdom",
            bio: "Martin Luther King Jr. (1929-1968) adalah seorang pemimpin hak-hak sipil Amerika dan aktivis yang memainkan peran kunci dalam gerakan hak-hak sipil Amerika dari tahun 1955 hingga pembunuhannya pada tahun 1968."
        },
        {
            quote: "Yesterday is history, tomorrow is a mystery, today is a gift, which is why we call it the present.",
            author: "Bill Keane",
            link: "https://id.wikipedia.org/wiki/Bil_Keane",
            category: "life",
            bio: "William Aloysius Keane (1922-2011) adalah seorang kartunis Amerika, paling dikenal untuk komik strip keluarga The Family Circus, yang telah berjalan sejak 1960."
        },
        {
            quote: "The only thing we have to fear is fear itself.",
            author: "Franklin D. Roosevelt",
            link: "https://id.wikipedia.org/wiki/Franklin_D._Roosevelt",
            category: "motivation",
            bio: "Franklin Delano Roosevelt (1882-1945) adalah seorang negarawan dan pemimpin politik Amerika yang menjabat sebagai presiden ke-32 Amerika Serikat dari tahun 1933 hingga kematiannya pada tahun 1945."
        },
        {
            quote: "It is during our darkest moments that we must focus to see the light.",
            author: "Aristotle",
            link: "https://id.wikipedia.org/wiki/Aristoteles",
            category: "motivation",
            bio: "Aristoteles (384-322 SM) adalah seorang filsuf dan polymath Yunani kuno selama Periode Klasik di Yunani Kuno. Diajar oleh Plato, ia adalah pendiri sekolah Lyceum dan tradisi peripatetik filsafat."
        },
        {
            quote: "Innovation distinguishes between a leader and a follower.",
            author: "Steve Jobs",
            link: "https://id.wikipedia.org/wiki/Steve_Jobs",
            category: "success",
            bio: "Steven Paul Jobs (1955-2011) adalah seorang visioner, penemu, dan pengusaha Amerika Serikat. Ia adalah pendiri, ketua, dan CEO Apple Inc. Jobs diakui secara luas sebagai pelopor revolusi komputer pribadi pada tahun 1970-an dan 1980-an, bersama dengan pendiri Apple lainnya, Steve Wozniak."
        },
        {
            quote: "The best time to plant a tree was 20 years ago. The second best time is now.",
            author: "Chinese Proverb",
            link: "https://id.wikipedia.org/wiki/Peribahasa_Tiongkok",
            category: "motivation",
            bio: "Peribahasa Tiongkok adalah bagian dari kebijaksanaan tradisional Tiongkok yang telah diwariskan turun-temurun selama ribuan tahun, mencerminkan pengalaman hidup dan filosofi masyarakat Tiongkok."
        },
        {
            quote: "I have not failed. I've just found 10,000 ways that won't work.",
            author: "Thomas Edison",
            link: "https://id.wikipedia.org/wiki/Thomas_Edison",
            category: "success",
            bio: "Thomas Alva Edison (1847-1931) adalah seorang penemu dan pengusaha Amerika yang mengembangkan banyak perangkat dalam bidang-bidang seperti pembangkit tenaga listrik, komunikasi massa, perekaman suara, dan gambar bergerak."
        },
        {
            quote: "A person who never made a mistake never tried anything new.",
            author: "Albert Einstein",
            link: "https://id.wikipedia.org/wiki/Albert_Einstein",
            category: "motivation",
            bio: "Albert Einstein (1879-1955) adalah seorang fisikawan teoretis kelahiran Jerman yang mengembangkan teori relativitas, salah satu dari dua pilar fisika modern. Karyanya juga dikenal karena pengaruhnya terhadap filsafat sains."
        }
    ];

    // Variables for quotes display
    let currentCategory = 'all';
    let displayedQuotes = 6;
    
    // Function to display quotes
    function displayQuotes(category = 'all', reset = false) {
        const quotesContainer = document.getElementById('quotes-container');
        
        if (reset) {
            quotesContainer.innerHTML = '';
            displayedQuotes = 6;
        }
        
        // Filter quotes by category
        const filteredQuotes = category === 'all' 
            ? famousQuotes 
            : famousQuotes.filter(quote => quote.category === category);
        
        // Determine how many quotes to show
        const quotesToShow = reset ? Math.min(6, filteredQuotes.length) : Math.min(displayedQuotes, filteredQuotes.length);
        
        // Clear container if resetting
        if (reset) {
            quotesContainer.innerHTML = '';
        }
        
        // Add quotes to container
        for (let i = 0; i < quotesToShow; i++) {
            if (i >= filteredQuotes.length) break;
            
            const quote = filteredQuotes[i];
            const quoteEl = document.createElement('div');
            quoteEl.className = 'dashboard-card p-6 quote-card text-white animate__animated animate__fadeInUp feature-card';
            quoteEl.style.animationDelay = `${(i % 3) * 0.2}s`;
            
            quoteEl.innerHTML = `
                <div class="quote-item" data-quote-id="${i}">
                    <p class="text-lg italic mb-4">"${quote.quote}"</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">- <a href="${quote.link}" target="_blank" class="author-link font-medium">${quote.author}</a></span>
                        <button class="share-quote bg-white text-[#2D2D4C] p-2 rounded-full btn-hover-effect" data-quote="${quote.quote}" data-author="${quote.author}">
                            <i class="fas fa-share-alt text-sm"></i>
                        </button>
                    </div>
                </div>
            `;
            
            quotesContainer.appendChild(quoteEl);
        }
        
        // Show/hide load more button
        const loadMoreBtn = document.getElementById('load-more');
        if (quotesToShow >= filteredQuotes.length) {
            loadMoreBtn.classList.add('hidden');
        } else {
            loadMoreBtn.classList.remove('hidden');
        }
        
        // Add event listeners to share buttons
        document.querySelectorAll('.share-quote').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const quote = this.getAttribute('data-quote');
                const author = this.getAttribute('data-author');
                shareQuote(quote, author);
            });
        });
        
        // Add event listeners to quote items for modal
        document.querySelectorAll('.quote-item').forEach(item => {
            item.addEventListener('click', function() {
                const quoteId = this.getAttribute('data-quote-id');
                showQuoteModal(quoteId);
            });
        });
    }
    
    // Function to show quote modal
    function showQuoteModal(quoteId) {
        const quote = famousQuotes[quoteId];
        const modal = document.getElementById('quote-modal');
        const modalBody = document.getElementById('modal-body');
        
        modalBody.innerHTML = `
            <div class="quote-text mb-4">"${quote.quote}"</div>
            <div class="author-name mb-2">- ${quote.author}</div>
            <div class="author-bio">
                <h3 class="font-semibold text-[#2D2D4C] mb-2">Tentang ${quote.author}</h3>
                <p class="bio-text">${quote.bio}</p>
            </div>
            <div class="action-buttons">
                <a href="${quote.link}" target="_blank" class="btn-primary text-white px-4 py-2 rounded-lg btn-hover-effect text-sm">
                    <i class="fas fa-external-link-alt mr-2"></i>Baca Selengkapnya
                </a>
                <button class="share-quote-modal bg-gray-200 text-[#2D2D4C] px-4 py-2 rounded-lg btn-hover-effect text-sm" data-quote="${quote.quote}" data-author="${quote.author}">
                    <i class="fas fa-share-alt mr-2"></i>Bagikan
                </button>
            </div>
        `;
        
        // Add event listener to share button in modal
        const shareButton = modalBody.querySelector('.share-quote-modal');
        shareButton.addEventListener('click', function() {
            const quoteText = this.getAttribute('data-quote');
            const author = this.getAttribute('data-author');
            shareQuote(quoteText, author);
        });
        
        // Show modal
        modal.classList.add('active');
        
        // Prevent body from scrolling when modal is open
        document.body.style.overflow = 'hidden';
    }
    
    // Function to close modal
    function closeModal() {
        const modal = document.getElementById('quote-modal');
        modal.classList.remove('active');
        
        // Re-enable body scrolling
        document.body.style.overflow = 'auto';
    }
    
    // Function to share quote
    function shareQuote(quote, author) {
        const textToShare = `"${quote}" - ${author}`;
        
        if (navigator.share) {
            navigator.share({
                title: 'Kutipan Inspiratif',
                text: textToShare,
                url: window.location.href
            })
            .then(() => console.log('Berbagi berhasil'))
            .catch((error) => console.log('Error sharing:', error));
        } else {
            // Fallback for browsers that don't support Web Share API
            navigator.clipboard.writeText(textToShare)
                .then(() => {
                    showSuccessMessage('Kutipan berhasil disalin ke clipboard!');
                })
                .catch(err => {
                    console.error('Gagal menyalin teks: ', err);
                    showSuccessMessage('Gagal menyalin kutipan. Silakan coba manual.');
                });
        }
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
    
    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter quotes
            currentCategory = this.getAttribute('data-category');
            displayQuotes(currentCategory, true);
        });
    });
    
    // Load more functionality
    document.getElementById('load-more').addEventListener('click', function() {
        displayedQuotes += 6;
        displayQuotes(currentCategory, false);
    });
    
    // Close modal functionality
    document.getElementById('close-modal').addEventListener('click', closeModal);
    
    // Close modal when clicking outside
    document.getElementById('quote-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
        displayQuotes('all', true);
        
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
</html><?php /**PATH C:\xampp\htdocs\mind-ease\resources\views/quotes/index.blade.php ENDPATH**/ ?>
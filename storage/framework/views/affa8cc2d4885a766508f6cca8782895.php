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
    <link rel="stylesheet" href="<?php echo e(asset('css/dashboard.css')); ?>">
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
                <a href="#" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown ">Home</a>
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
                        <div class="w-8 h-8 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white pulse">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                    </div>

                    <!-- Mobile Dropdown Menu -->
                    <div id="mobile-user-dropdown" class="absolute right-0 top-12 w-48 bg-white rounded-lg shadow-lg py-2 hidden" style="z-index: 10001; position: absolute;">
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user-edit mr-2"></i>Edit Profile
                        </a>
                        <button onclick="logout()" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </div>
                </div>
            </div>

            <!-- Desktop User Profile dengan Dropdown -->
            <div class="hidden md:flex items-center space-x-4" style="position: relative; z-index: 10000;">
                <div class="flex items-center space-x-2 cursor-pointer" id="user-menu-button">
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white pulse">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="text-shimmer"><?php echo e($user -> name); ?></span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </div>

                <!-- Dropdown Menu -->
                <div id="user-dropdown" class="absolute right-0 top-14 w-48 bg-white rounded-lg shadow-lg py-2 hidden" style="z-index: 10001; position: absolute;">
                    <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user-edit mr-2"></i>Edit Profile
                    </a>
                    <button onclick="logout()" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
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
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">Edukasi</a>
                <a href="#" class="nav-item font-medium text-[#2D2D4C]">About Us</a>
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
                    <button onclick="logout()" class="flex items-center text-gray-700 hover:text-[#2D2D4C] w-full text-left">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-6 md:py-8 relative" style="z-index: 1;">
        <!-- Welcome Section -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp" style="position: relative; z-index: 1;">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-4">Halo John, bagaimana perasaanmu hari ini?</h2>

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
                    <a href="<?php echo e(route('mood.index')); ?>" class="btn-primary text-white px-4 py-2 rounded-lg text-sm btn-hover-effect">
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

    <script src="<?php echo e(asset('js/dashboard.js')); ?>"></script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Innoventure\mind-ease\mind-ease\resources\views/dashboard.blade.php ENDPATH**/ ?>
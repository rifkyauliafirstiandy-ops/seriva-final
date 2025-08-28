<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Seriva - ChatBot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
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
        #user-dropdown,
        #mobile-user-dropdown {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 10001 !important;
            position: absolute !important;
        }

        #user-dropdown a,
        #user-dropdown button,
        #mobile-user-dropdown a,
        #mobile-user-dropdown button {
            transition: all 0.2s ease;
        }

        #user-dropdown a:hover,
        #user-dropdown button:hover,
        #mobile-user-dropdown a:hover,
        #mobile-user-dropdown button:hover {
            background-color: #f8fafc;
            padding-left: 1.25rem;
        }

        #user-menu-button,
        #mobile-user-menu-button {
            transition: all 0.3s ease;
        }

        #user-menu-button:hover,
        #mobile-user-menu-button:hover {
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

        /* Chat specific styles */
        .chat-container {
            height: 24rem;
            overflow-y: auto;
            scroll-behavior: smooth;
        }

        .user-message {
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
            color: white;
            border-radius: 18px 18px 4px 18px;
            max-width: 70%;
            margin-left: auto;
        }

        .bot-message {
            background: white;
            color: #2D2D4C;
            border-radius: 18px 18px 18px 4px;
            max-width: 70%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .typing-indicator {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            background: #f1f3f6;
            border-radius: 18px;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #9ca3af;
            margin: 0 2px;
            animation: typingAnimation 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) {
            animation-delay: 0s;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingAnimation {

            0%,
            60%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-5px);
            }
        }

        /* Floating animation for elements */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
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
            0% {
                background-position: 100% 0;
            }

            100% {
                background-position: -100% 0;
            }
        }

        /* Animation delays */
        .animate-delay-1 {
            animation-delay: 0.2s;
        }

        .animate-delay-2 {
            animation-delay: 0.4s;
        }

        .animate-delay-3 {
            animation-delay: 0.6s;
        }

        .animate-delay-4 {
            animation-delay: 0.8s;
        }

        .animate-delay-5 {
            animation-delay: 1.0s;
        }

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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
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
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Feature card animations */
        .feature-card {
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        /* Mobile specific styles */
        @media (max-width: 767px) {
            .chat-container {
                height: 20rem;
            }

            .user-message,
            .bot-message {
                max-width: 85%;
            }

            #chat-form {
                flex-direction: column;
                gap: 0.5rem;
            }

            #message {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            #chat-form button {
                width: 100%;
            }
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
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white mr-3">
                    <i class="fas fa-robot"></i>
                </div>
                <h1 class="text-2xl font-bold text-[#2D2D4C]">Seriva</h1>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex space-x-6">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown">Home</a>
                <a href="<?php echo e(route('mood.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-1">Mood Tracker</a>
                <a href="<?php echo e(route('chatbot.index')); ?>" class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-2">ChatBot</a>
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
                    <span class="text-shimmer"><?php echo e(Auth::user()->name ?? 'Pengguna'); ?></span>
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
                <a href="<?php echo e(route('chatbot.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">ChatBot</a>
                <a href="<?php echo e(route('quotes.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Quotes</a>
                <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Edukasi</a>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="text-[#2D2D4C]"><?php echo e(Auth::user()->name ?? 'Pengguna'); ?></span>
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
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp feature-card">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-2">💬 Curhat ke Seriva</h2>
            <p class="text-gray-600">Saya di sini untuk mendengarkan dan membantu Anda. Ceritakan apa yang Anda rasakan.</p>
        </div>

        <!-- Chat Container -->
        <div class="dashboard-card p-6 mb-6 animate__animated animate__fadeInUp animate-delay-1 feature-card">
            <div id="chat-display" class="chat-container p-4 space-y-4">
                <!-- Tampilkan riwayat chat dari database -->
                <?php $__empty_1 = true; $__currentLoopData = $chats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <!-- Pesan User (Kanan) -->
                <div class="flex justify-end">
                    <div class="user-message px-4 py-3 text-sm">
                        <?php echo e($chat->user_message); ?>

                    </div>
                </div>

                <!-- Balasan AI (Kiri) -->
                <div class="flex justify-start">
                    <div class="bot-message px-4 py-3 text-sm">
                        <?php echo e($chat->ai_reply); ?>

                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-gray-500 py-10">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-indigo-100 flex items-center justify-center">
                        <i class="fas fa-robot text-indigo-500 text-2xl"></i>
                    </div>
                    <p>Belum ada obrolan. Mulai percakapan dengan Seriva hari ini 💬</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Form Input -->
            <form id="chat-form" class="flex flex-col md:flex-row md:space-x-2 mt-4">
                <?php echo csrf_field(); ?>
                <input
                    type="text"
                    id="message"
                    placeholder="Tulis pesanmu..."
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-2 md:mb-0"
                    maxlength="500"
                    required />
                <button
                    type="submit"
                    class="btn-primary text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition flex items-center justify-center btn-hover-effect">
                    <span>Kirim</span>
                    <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </form>

            <!-- Clear Chat Button -->
            <div class="mt-4 text-center">
                <form action="<?php echo e(route('chatbot.clear')); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 flex items-center mx-auto">
                        <i class="fas fa-trash-alt mr-2"></i> Bersihkan Obrolan
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Teman bicara yang selalu ada untuk Anda.</p>
    </footer>

    <!-- JavaScript untuk Real-Time Chat -->
    <script>
        const form = document.getElementById('chat-form');
        const messageInput = document.getElementById('message');
        const chatDisplay = document.getElementById('chat-display');

        // Fungsi: Tambah pesan ke tampilan
        function addMessage(text, sender) {
            // Hapus placeholder jika ada
            if (chatDisplay.querySelector('.text-center')) {
                chatDisplay.innerHTML = '';
            }

            const div = document.createElement('div');
            const isUser = sender === 'user';

            div.className = `flex justify-${isUser ? 'end' : 'start'}`;
            div.innerHTML = `
                <div class="${isUser ? 'user-message' : 'bot-message'} px-4 py-3 text-sm">
                    ${text}
                </div>
            `;
            chatDisplay.appendChild(div);
            scrollToBottom();
        }

        // Fungsi: Tampilkan indikator mengetik
        function showTypingIndicator() {
            const typingDiv = document.createElement('div');
            typingDiv.className = 'flex justify-start';
            typingDiv.innerHTML = `
                <div class="typing-indicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            `;
            chatDisplay.appendChild(typingDiv);
            scrollToBottom();
            return typingDiv;
        }

        // Fungsi: Hapus indikator mengetik
        function removeTypingIndicator(typingIndicator) {
            if (typingIndicator && typingIndicator.parentNode) {
                typingIndicator.parentNode.removeChild(typingIndicator);
            }
        }

        // Fungsi: Scroll ke bawah
        function scrollToBottom() {
            chatDisplay.scrollTop = chatDisplay.scrollHeight;
        }

        // Auto scroll saat halaman dimuat
        scrollToBottom();

        // Submit form
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            // ✅ Tampilkan pesan user dulu
            addMessage(message, 'user');
            messageInput.value = '';

            // Tampilkan indikator mengetik
            const typingIndicator = showTypingIndicator();

            try {
                // Kirim ke server
                const response = await fetch("<?php echo e(route('chatbot.chat')); ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        message
                    })
                });

                const data = await response.json();

                // Hapus indikator mengetik dan tampilkan balasan
                removeTypingIndicator(typingIndicator);
                addMessage(data.reply, 'ai');
            } catch (error) {
                removeTypingIndicator(typingIndicator);
                addMessage('Ups! Terjadi kesalahan koneksi. Tapi aku tetap di sini.', 'ai');
            }
        });

        // Fokus ke input pesan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            messageInput.focus();

            // Animasi background elements pada pergerakan mouse
            document.addEventListener('mousemove', function(e) {
                const floatingElements = document.querySelectorAll('.bg-element');
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;

                floatingElements.forEach(element => {
                    element.style.transform = `translate(${x * 10 - 5}px, ${y * 10 - 5}px)`;
                });
            });
        });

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

        // Show reminder 2 seconds after page load
        setTimeout(showReminder, 2000);
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Innoventure\mind-ease\mind-ease\resources\views/chatbot/index.blade.php ENDPATH**/ ?>
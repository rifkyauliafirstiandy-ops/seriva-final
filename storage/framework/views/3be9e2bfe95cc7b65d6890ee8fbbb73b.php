<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindEase - Peduli Kesehatan Mentalmu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #BFA2DB, #A7C7E7, #F6D6D6, #BFA2DB);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .pulse-slow {
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .text-shimmer {
            background: linear-gradient(90deg, #ffffff, #f0f0f0, #ffffff, #f0f0f0);
            background-size: 300% 100%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }

        .nav-item {
            position: relative;
            display: inline-block;
            z-index: 20;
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

        .btn-hover-effect {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 20;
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

        .animate-delay-1 { animation-delay: 0.2s; }
        .animate-delay-2 { animation-delay: 0.4s; }
        .animate-delay-3 { animation-delay: 0.6s; }
        .animate-delay-4 { animation-delay: 0.8s; }

        .animate-duration-slow { animation-duration: 2s; }

        .inout:hover{
             transform: scale(1.05);
             box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        /* Fix untuk masalah tumpang-tindih tombol */
        .nav-buttons {
            display: flex;
            gap: 1.5rem;
            align-items: center;
            position: relative;
            z-index: 30;
        }

        .nav-button {
            position: relative;
            z-index: 25;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col overflow-x-hidden">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-20 h-20 rounded-full bg-white/10 animate__animated animate__pulse animate__infinite animate__slower floating"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 rounded-full bg-yellow-100/20 animate__animated animate__pulse animate__infinite animate__slower floating" style="animation-delay: 0.5s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-24 h-24 rounded-full bg-pink-100/15 animate__animated animate__pulse animate__infinite animate__slower floating" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-1/3 right-1/3 w-12 h-12 rounded-full bg-blue-100/20 animate__animated animate__pulse animate__infinite animate__slower floating" style="animation-delay: 1.5s;"></div>
    </div>

    <nav class="bg-white/90 backdrop-blur-sm shadow-md px-6 py-4 relative z-30">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center animate__animated animate__fadeInLeft">
                <img src="<?php echo e(asset('img/logo-seriva.png')); ?>" alt="Logo Seriva" class="h-[50px] w-[50px] mr-2">
            <h1 class="text-2xl font-bold text-[#2D2D4C] d-none d-sm-block">Seriva</h1>
            </div>
            <div class="nav-buttons">
                <?php if(Route::has('login')): ?>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C] hover:text-indigo-600 transition animate__animated animate__fadeInDown animate-delay-1 nav-button">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="nav-item font-medium text-[#2D2D4C] hover:text-indigo-600 transition animate__animated animate__fadeInDown animate-delay-2 nav-button">Masuk</a>
                        <?php if(Route::has('login')): ?>
                            <a href="<?php echo e(route('register')); ?>" class="bg-[#2D2D4C] text-white px-5 py-2 rounded-full hover:bg-indigo-800 transition btn-hover-effect animate__animated animate__fadeInDown animate-delay-3 animate__pulse nav-button">Daftar</a>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center px-6 py-12 relative z-10">
        <div class="text-center max-w-3xl">
            <div class="animate__animated animate__fadeInUp animate__slow mb-8">
                <div class="inline-block p-4 rounded-full bg-white/20 backdrop-blur-sm mb-6">
                    <svg class="w-12 h-12 text-white animate__animated animate__heartBeat animate__infinite animate__slower" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight animate__animated animate__fadeInUp animate-delay-1">
                Halo, <span class="text-shimmer">bagaimana perasaanmu</span> hari ini?
            </h2>
            
            <p class="text-lg text-white/90 mb-10 animate__animated animate__fadeInUp animate-delay-2">
                Seriva membantumu mencatat suasana hati, menulis jurnal, dan berbicara dengan AI pendamping yang siap mendengarkan.
            </p>
            
            <div class="space-x-4 animate__animated animate__fadeInUp animate-delay-3">
                <a href="<?php echo e(route('register')); ?>" class="inline-block bg-white text-[#2D2D4C] font-semibold px-8 py-3 rounded-full shadow-lg hover:shadow-xl transition-all transform hover:scale-105 btn-hover-effect pulse-slow animate__animated animate__pulse animate__infinite animate__slower">
                    Mulai Sekarang
                </a>
                <a href="<?php echo e(route('login')); ?>" class="inline-block border-2 border-white text-white font-semibold px-8 py-3 rounded-full hover:bg-white hover:text-[#2D2D4C] transition-all transform hover:scale-105 btn-hover-effect">
                    Sudah Punya Akun?
                </a>
            </div>

            <!-- Feature Highlights -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 animate__animated animate__fadeInUp animate-delay-4">
                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 transform hover:scale-105 transition-all duration-300 inout">
                    <div class="text-white text-3xl mb-4 animate__animated animate__bounceIn animate-delay-1">📝</div>
                    <h3 class="text-white font-semibold mb-2">Journaling</h3>
                    <p class="text-white/80 text-sm">Catat perasaan dan pikiranmu setiap hari</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 transform hover:scale-105 transition-all duration-300 animate__animated animate__bounceIn animate-delay-2 inout">
                    <div class="text-white text-3xl mb-4">😊</div>
                    <h3 class="text-white font-semibold mb-2">Mood Tracker</h3>
                    <p class="text-white/80 text-sm">Lacak perubahan suasana hatimu</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 transform hover:scale-105 transition-all duration-300 animate__animated animate__bounceIn animate-delay-3 inout">
                    <div class="text-white text-3xl mb-4">🤖</div>
                    <h3 class="text-white font-semibold mb-2">AI Companion</h3>
                    <p class="text-white/80 text-sm">Bicaralah dengan pendamping AI yang memahami</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white/10 text-white/70 text-center py-4 text-sm relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        &copy; 2025 Seriva. Semua hati berharga.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add staggered animations for better visual effect
            const elements = document.querySelectorAll('.animate__animated');
            
            elements.forEach((element, index) => {
                // Add slight delay for staggered effect
                element.style.animationDelay = `${index * 0.1}s`;
            });

            // Interactive background elements on mouse move
            document.addEventListener('mousemove', function(e) {
                const floatingElements = document.querySelectorAll('.floating');
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                floatingElements.forEach(element => {
                    element.style.transform = `translate(${x * 10 - 5}px, ${y * 10 - 5}px)`;
                });
            });

            // Add hover effects to feature cards
            const featureCards = document.querySelectorAll('.bg-white\\/10');
            featureCards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.classList.add('animate__pulse');
                });
                card.addEventListener('mouseleave', () => {
                    card.classList.remove('animate__pulse');
                });
            });
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\seriva\resources\views/welcome.blade.php ENDPATH**/ ?>
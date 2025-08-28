<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seriva - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #BFA2DB, #A7C7E7, #F6D6D6, #BFA2DB);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(45, 45, 76, 0.2);
        }
        
        .form-input {
            border: 1px solid #D1D5DB;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            border-color: #2D2D4C;
            box-shadow: 0 0 0 3px rgba(45, 45, 76, 0.1);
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

        .error-message {
            color: #e53e3e;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .inout:hover {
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

        /* Custom checkbox styling */
        .custom-checkbox {
            position: relative;
            padding-left: 28px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .custom-checkbox input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            height: 20px;
            width: 20px;
            background-color: #fff;
            border: 2px solid #D1D5DB;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .custom-checkbox:hover .checkmark {
            border-color: #2D2D4C;
        }

        .custom-checkbox input:checked ~ .checkmark {
            background-color: #2D2D4C;
            border-color: #2D2D4C;
        }

        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }

        .custom-checkbox input:checked ~ .checkmark:after {
            display: block;
        }

        .custom-checkbox .checkmark:after {
            left: 6px;
            top: 2px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .nav-buttons {
                gap: 1rem;
            }
            
            .flex-col-mobile {
                flex-direction: column;
            }
            
            .text-center-mobile {
                text-align: center;
            }
            
            .px-4-mobile {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .illustration-hidden {
                display: none;
            }
            
            .w-full-mobile {
                width: 100%;
            }
            
            .max-w-md-mobile {
                max-width: 28rem;
            }
            
            .card-glass {
                margin: 0 1rem;
            }
            
            .back-button-mobile {
                margin-right: 1rem !important;
            }
        }

        @media (max-width: 480px) {
            .nav-buttons {
                gap: 0.75rem;
            }
            
            .card-glass {
                padding: 1.5rem;
            }
            
            .text-xl-mobile {
                font-size: 1.25rem;
            }
            
            .text-2xl-mobile {
                font-size: 1.5rem;
            }
            
            .text-3xl-mobile {
                font-size: 1.75rem;
            }
            
            .py-2-mobile {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
            
            .px-3-mobile {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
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
                <!-- Tombol Back dengan hanya ikon panah -->
                <a href="<?php echo e(url('/')); ?>" class="mr-20 text-gray-600 hover:text-indigo-600 transition animate__animated animate__fadeInLeftBig animate-delay-1 nav-button back-button-mobile" title="Kembali ke Welcome">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                
                <img src="<?php echo e(asset('img/logo-seriva.png')); ?>" alt="Logo Seriva" class="h-[50px] w-[50px] mr-2">
                <h1 class="text-2xl font-bold text-[#2D2D4C] d-none d-sm-block">Seriva</h1>
            </div>
            <div class="nav-buttons">
                <a href="<?php echo e(route('login')); ?>" class="nav-item font-medium text-[#2D2D4C] hover:text-indigo-600 transition animate__animated animate__fadeInDown animate-delay-2 nav-button">Masuk</a>
                <a href="<?php echo e(route('register')); ?>" class="bg-[#2D2D4C] text-white px-5 py-2 rounded-full hover:bg-indigo-800 transition btn-hover-effect animate__animated animate__fadeInDown animate-delay-3 nav-button">Daftar</a>
            </div>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center px-6 py-12 relative z-10 px-4-mobile">
        <div class="w-full max-w-5xl flex flex-col md:flex-row items-center gap-10 flex-col-mobile">
            <!-- Illustration and Welcome Text -->
            <div class="w-full md:w-1/2 text-center md:text-left illustration-hidden md:block text-center-mobile">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight animate__animated animate__fadeInLeft text-3xl-mobile">
                    Halo, <span class="text-shimmer">selamat datang</span> kembali!
                </h2>
                <p class="text-lg text-white/90 mb-8 animate__animated animate__fadeInLeft animate-delay-1">
                    Masuk untuk melanjutkan perjalanan kesehatan mentalmu bersama Seriva.
                </p>
                
                <div class="relative animate__animated animate__fadeInLeft animate-delay-2">
                    <div class="floating">
                        <svg width="350" height="250" viewBox="0 0 500 400" class="mx-auto">
                            <!-- Background shapes -->
                            <circle cx="100" cy="100" r="80" fill="rgba(255,255,255,0.2)" />
                            <circle cx="400" cy="200" r="60" fill="rgba(255,255,255,0.15)" />
                            
                            <!-- Main illustration -->
                            <circle cx="250" cy="200" r="120" fill="#2D2D4C" opacity="0.9" />
                            <circle cx="220" cy="180" r="20" fill="white" />
                            <circle cx="280" cy="180" r="20" fill="white" />
                            <circle cx="225" cy="175" r="8" fill="#2D2D4C" />
                            <circle cx="285" cy="175" r="8" fill="#2D2D4C" />
                            <path d="M210 230 Q250 260 290 230" stroke="white" stroke-width="10" stroke-linecap="round" fill="none" />
                            
                            <!-- Decorative elements -->
                            <path d="M150 80 Q180 50 210 80" stroke="rgba(255,255,255,0.7)" stroke-width="8" stroke-linecap="round" fill="none" />
                            <path d="M350 100 Q380 70 410 100" stroke="rgba(255,255,255,0.7)" stroke-width="8" stroke-linecap="round" fill="none" />
                            <path d="M100 300 Q130 270 160 300" stroke="rgba(255,255,255,0.7)" stroke-width="8" stroke-linecap="round" fill="none" />
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Login Form -->
            <div class="w-full md:w-1/2 animate__animated animate__fadeInRight w-full-mobile max-w-md-mobile">
                <div class="card-glass p-8 md:p-10 inout">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-[#2D2D4C] text-xl-mobile">Masuk ke Akun Anda</h3>
                        <p class="text-gray-600 mt-2">Isi detail Anda untuk melanjutkan</p>
                    </div>
                    
                    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-6" id="loginForm">
                        <?php echo csrf_field(); ?>
                        
                        <div class="animate__animated animate__fadeInUp animate-delay-1">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="email" name="email" type="email" required
                                       class="form-input pl-10 w-full rounded-lg px-8 py-3 focus:outline-none"
                                       placeholder="nama@email.com">
                            </div>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-message"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="animate__animated animate__fadeInUp animate-delay-2">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input id="password" name="password" type="password" required
                                       class="form-input pl-10 w-full rounded-lg px-8 py-3 focus:outline-none"
                                       placeholder="Masukkan kata sandi">
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-message"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="flex items-center justify-between animate__animated animate__fadeInUp animate-delay-3">
                            <label class="custom-checkbox">
                                <input type="checkbox" name="remember" id="remember" class="remember-me">
                                <span class="checkmark"></span>
                                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <!-- Akan Di Kembangkan Kedepannya -->
                            <!-- <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-indigo-600 hover:text-indigo-800">
                                Lupa kata sandi?
                            </a> -->
                        </div>
                        
                        <div class="animate__animated animate__fadeInUp animate-delay-4">
                            <button type="submit"
                                    class="btn-primary w-full text-white py-3 rounded-lg font-semibold btn-hover-effect pulse-slow py-2-mobile">
                                <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-6 text-center animate__animated animate__fadeInUp">
                        <p class="text-sm text-gray-600">
                            Belum punya akun?
                            <a href="<?php echo e(route('register')); ?>" class="font-medium text-indigo-600 hover:text-indigo-800">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-gray-200 animate__animated animate__fadeInUp">
                        <p class="text-xs text-center text-gray-500">
                            Dengan masuk, Anda menyetujui Kebijakan Privasi dan Syarat Layanan kami
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white/10 text-white/70 text-center py-4 text-sm relative z-10 animate__animated animate__fadeInUp">
        &copy; 2025 Seriva. Semua hati berharga.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk menyimpan data login
            function saveLoginData(email, remember) {
                if (remember) {
                    localStorage.setItem('rememberedEmail', email);
                    localStorage.setItem('rememberMe', 'true');
                } else {
                    localStorage.removeItem('rememberedEmail');
                    localStorage.removeItem('rememberMe');
                }
            }

            // Fungsi untuk memuat data login yang tersimpan
            function loadLoginData() {
                const rememberMe = localStorage.getItem('rememberMe') === 'true';
                const rememberedEmail = localStorage.getItem('rememberedEmail');
                
                if (rememberMe && rememberedEmail) {
                    document.getElementById('email').value = rememberedEmail;
                    document.getElementById('remember').checked = true;
                }
            }

            // Panggil fungsi untuk memuat data login saat halaman dimuat
            loadLoginData();

            // Handle form submission
            document.getElementById('loginForm').addEventListener('submit', function(e) {
                const email = document.getElementById('email').value;
                const remember = document.getElementById('remember').checked;
                
                saveLoginData(email, remember);
            });

            // Add staggered animations for better visual effect
            const elements = document.querySelectorAll('.animate__animated');
            
            elements.forEach((element, index) => {
                // Add slight delay for staggered effect
                const delay = element.classList.contains('animate-delay-') ? 
                    parseInt(element.classList[1].split('-')[2]) * 0.2 : index * 0.1;
                element.style.animationDelay = `${delay}s`;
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

            // Add hover effects to form card
            const formCard = document.querySelector('.card-glass');
            formCard.addEventListener('mouseenter', () => {
                formCard.classList.add('animate__pulse');
            });
            formCard.addEventListener('mouseleave', () => {
                formCard.classList.remove('animate__pulse');
            });

            // Form input interactions
            const formInputs = document.querySelectorAll('.form-input');
            
            formInputs.forEach(input => {
                // Add focus styles on focus
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-indigo-300', 'rounded-lg');
                });
                
                // Remove focus styles on blur
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-indigo-300', 'rounded-lg');
                });
            });
            
            // Add animation to the submit button on hover
            const submitButton = document.querySelector('.btn-primary');
            submitButton.addEventListener('mouseenter', function() {
                this.classList.add('shadow-lg');
            });
            submitButton.addEventListener('mouseleave', function() {
                this.classList.remove('shadow-lg');
            });
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\seriva\resources\views/auth/login.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="font-sans antialiased" id="theme-body" data-theme="light">
    <!-- Dark Mode Toggle -->
    <button id="theme-toggle" class="ml-4 p-2 rounded-full bg-gray-200 hover:bg-gray-300 focus:outline-none transition"
        aria-label="Toggle Dark Mode">
        <svg id="theme-icon" class="w-5 h-5 text-gray-700" fill="currentColor" viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg">
            <!-- Icon awal: matahari -->
            <path
                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                id="sun-icon"></path>
            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" id="moon-icon" class="hidden">
            </path>
        </svg>
    </button>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Page Heading -->
        <?php if(isset($header)): ?>
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <?php echo e($header); ?>

                </div>
            </header>
        <?php endif; ?>

        <!-- Page Content -->
        <main>
            <?php echo e($slot); ?>

        </main>
    </div>
</body>
<script>
    const body = document.getElementById('theme-body');
    const toggle = document.getElementById('theme-toggle');
    const icon = document.getElementById('theme-icon');
    const sunIcon = document.getElementById('sun-icon');
    const moonIcon = document.getElementById('moon-icon');

    // Cek preferensi user atau mode sistem
    const savedTheme = localStorage.getItem('theme') || 'light';
    setTheme(savedTheme);

    // Toggle saat tombol diklik
    toggle.addEventListener('click', () => {
        const newTheme = body.dataset.theme === 'dark' ? 'light' : 'dark';
        setTheme(newTheme);
    });

    function setTheme(theme) {
        body.dataset.theme = theme;
        localStorage.setItem('theme', theme);

        if (theme === 'dark') {
            // Dark mode: nuansa lembut
            document.documentElement.classList.add('dark');
            body.classList.remove('bg-gray-50', 'text-gray-800');
            body.classList.add('bg-[#1A1A2E]', 'text-gray-100');

            // Ubah navbar
            const navbar = document.querySelector('nav');
            navbar.classList.remove('bg-white', 'shadow-md');
            navbar.classList.add('bg-[#16213E]/90', 'shadow-lg');

            // Ubah semua card
            document.querySelectorAll('.bg-white').forEach(card => {
                card.classList.remove('bg-white', 'shadow-sm');
                card.classList.add('bg-[#16213E]', 'shadow', 'border', 'border-[#0F3460]');
            });

            // Ubah text input
            document.querySelectorAll('input, textarea').forEach(el => {
                el.classList.remove('bg-white', 'border-gray-300');
                el.classList.add('bg-[#0F3460]', 'border-[#0F3460]', 'text-white');
            });

            // Ganti ke moon icon
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
            icon.classList.remove('text-gray-700');
            icon.classList.add('text-yellow-300');

        } else {
            // Light mode (default)
            document.documentElement.classList.remove('dark');
            body.classList.add('bg-gray-50', 'text-gray-800');
            body.classList.remove('bg-[#1A1A2E]', 'text-gray-100');

            const navbar = document.querySelector('nav');
            navbar.classList.add('bg-white', 'shadow-md');
            navbar.classList.remove('bg-[#16213E]/90', 'shadow-lg');

            document.querySelectorAll('.bg-[#16213E]').forEach(card => {
                card.classList.remove('bg-[#16213E]', 'border', 'border-[#0F3460]');
                card.classList.add('bg-white', 'shadow-sm');
            });

            document.querySelectorAll('input, textarea').forEach(el => {
                el.classList.add('bg-white', 'border-gray-300');
                el.classList.remove('bg-[#0F3460]', 'border-[#0F3460]', 'text-white');
            });

            // Ganti ke sun icon
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
            icon.classList.add('text-gray-700');
            icon.classList.remove('text-yellow-300');
        }
    }
</script>

</html><?php /**PATH C:\xampp\htdocs\Innoventure\mind-ease\mind-ease\resources\views/layouts/app.blade.php ENDPATH**/ ?>
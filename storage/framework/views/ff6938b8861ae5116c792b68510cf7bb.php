<!-- Desktop Navigation -->
<div class="hidden md:flex space-x-6">
    <a href="<?php echo e(route('dashboard')); ?>"
        class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown">Home</a>
    <a href="<?php echo e(route('mood.index')); ?>"
        class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-1">Mood
        Tracker</a>
    <a href="<?php echo e(route('chatbot.index')); ?>"
        class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-2">ChatBot</a>
    <a href="<?php echo e(route('quotes.index')); ?>"
        class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-3">Quotes</a>
    <a href="<?php echo e(route('edukasi.index')); ?>"
        class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-4">Edukasi</a>
    <a href="<?php echo e(route('about.index')); ?>"
        class="nav-item font-medium text-[#2D2D4C] animate__animated animate__fadeInDown animate-delay-5">About Us</a>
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
    <div id="user-dropdown" class="absolute right-0 top-14 w-48 bg-white rounded-lg shadow-lg py-2 hidden"
        style="z-index: 10001; position: absolute;">
        <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
            <i class="fas fa-user-edit mr-2"></i>Edit Profile
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </button>
        </form>
    </div>
</div><?php /**PATH C:\Users\Admin\Downloads\mind-ease\mind-ease\resources\views/layouts/dekstop.blade.php ENDPATH**/ ?>
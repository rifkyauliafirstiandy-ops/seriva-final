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
        <div id="mobile-user-dropdown" class="absolute right-0 top-12 w-48 bg-white rounded-lg shadow-lg py-2 hidden"
            style="z-index: 10001; position: absolute;">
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


<!-- Mobile Menu -->
<div id="mobile-menu" class="mobile-menu fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50 md:hidden">
    <div class="p-6">
        <h2 class="text-xl font-bold text-[#2D2D4C] mb-8">Menu</h2>
        <div class="flex flex-col space-y-6">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-item font-medium text-[#2D2D4C]">Home</a>
            <a href="<?php echo e(route('mood.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Mood Tracker</a>
            
            <a href="<?php echo e(route('quotes.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Quotes</a>
            <a href="<?php echo e(route('edukasi.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">Edukasi</a>
            <a href="<?php echo e(route('about.index')); ?>" class="nav-item font-medium text-[#2D2D4C]">About Us</a>
        </div>
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white">
                    <i class="fas fa-user"></i>
                </div>
                <span class="text-[#2D2D4C]"><?php echo e(Auth::user()->name ?? 'Pengguna'); ?></span>
            </div>
            <div class="flex flex-col space-y-2">
                <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center text-gray-700 hover:text-[#2D2D4C]">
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
</div><?php /**PATH C:\Users\Admin\Downloads\mind-ease\mind-ease\resources\views/layouts/mobile.blade.php ENDPATH**/ ?>
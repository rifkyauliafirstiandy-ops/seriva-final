<!-- Edit Profile Modal -->
<div class="modal-overlay" id="profile-modal" style="z-index: 10002;">
    <div class="modal-container animate__animated animate__zoomIn" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="text-xl font-bold text-[#2D2D4C]">Edit Profile</h3>
            <button class="close-profile-modal text-gray-500 hover:text-gray-700" id="close-profile-modal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <!-- Profile Info Section -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-full bg-[#2D2D4C] flex items-center justify-center text-white">
                        <i class="fas fa-user text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900" id="current-username">{{ $user->name ?? 'Username' }}</h4>
                        <p class="text-sm text-gray-500">Member since {{ date('M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Edit Username Section -->
            <div class="mb-6">
                <h4 class="text-lg font-medium text-[#2D2D4C] mb-3">
                    <i class="fas fa-user-edit mr-2"></i>Edit Username
                </h4>
                <form id="username-form">
                    <div class="mb-4">
                        <label for="new-username" class="block text-sm font-medium text-gray-700 mb-2">
                            Username Baru
                        </label>
                        <input
                            type="text"
                            id="new-username"
                            name="username"
                            value="{{ $user->name ?? '' }}"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2D2D4C] focus:border-transparent transition-all duration-300"
                            placeholder="Masukkan username baru"
                            required
                            minlength="3"
                            maxlength="50">
                        <p class="text-xs text-gray-500 mt-1">Username minimal 3 karakter, maksimal 50 karakter</p>
                    </div>
                    <div class="mb-4">
                        <label for="current-password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Saat Ini (untuk konfirmasi)
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="current-password"
                                name="current_password"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#2D2D4C] focus:border-transparent transition-all duration-300 pr-10"
                                placeholder="Masukkan password saat ini"
                                required>
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700"
                                id="toggle-current-password">
                                <i class="fas fa-eye" id="current-password-icon"></i>
                            </button>
                        </div>
                    </div>
                    <button
                        type="submit"
                        class="w-full bg-[#2D2D4C] text-white py-3 px-4 rounded-lg hover:bg-[#1a1a2e] transition-all duration-300 font-medium btn-hover-effect"
                        id="save-username-btn">
                        <i class="fas fa-save mr-2"></i>Simpan Username
                    </button>
                </form>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200 my-6"></div>

            <!-- Delete Account Section -->
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h4 class="text-lg font-medium text-red-700 mb-3">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Zona Bahaya
                </h4>
                <p class="text-sm text-red-600 mb-4">
                    Tindakan ini akan menghapus akun Anda secara permanen beserta semua data yang terkait (mood tracker, journal, dll).
                    <strong>Tindakan ini tidak dapat dibatalkan!</strong>
                </p>
                <button
                    type="button"
                    class="w-full bg-red-600 text-white py-3 px-4 rounded-lg hover:bg-red-700 transition-all duration-300 font-medium"
                    id="delete-account-btn">
                    <i class="fas fa-trash-alt mr-2"></i>Hapus Akun Permanen
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Confirmation Modal -->
<div class="modal-overlay" id="delete-confirmation-modal" style="z-index: 10003;">
    <div class="modal-container animate__animated animate__zoomIn" style="max-width: 450px;">
        <div class="modal-header bg-red-50">
            <h3 class="text-xl font-bold text-red-700">
                <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus Akun
            </h3>
            <button class="close-delete-modal text-red-500 hover:text-red-700" id="close-delete-modal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">Apakah Anda yakin?</h4>
                <p class="text-sm text-gray-500">
                    Tindakan ini akan menghapus akun <strong id="username-to-delete">{{ $user->name ?? 'Anda' }}</strong>
                    beserta semua data secara permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <form id="delete-account-form">
                <div class="mb-4">
                    <label for="delete-password" class="block text-sm font-medium text-gray-700 mb-2">
                        Ketik password Anda untuk konfirmasi:
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="delete-password"
                            name="password"
                            class="w-full p-3 border border-red-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300 pr-10"
                            placeholder="Password Anda"
                            required>
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700"
                            id="toggle-delete-password">
                            <i class="fas fa-eye" id="delete-password-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input
                            type="checkbox"
                            id="delete-confirmation-checkbox"
                            class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500 focus:ring-2"
                            required>
                        <span class="ml-2 text-sm text-gray-700">
                            Saya memahami bahwa tindakan ini tidak dapat dibatalkan
                        </span>
                    </label>
                </div>

                <div class="flex space-x-3">
                    <button
                        type="button"
                        class="flex-1 bg-gray-300 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-400 transition-all duration-300 font-medium"
                        id="cancel-delete-btn">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="flex-1 bg-red-600 text-white py-3 px-4 rounded-lg hover:bg-red-700 transition-all duration-300 font-medium"
                        id="confirm-delete-btn"
                        disabled>
                        <i class="fas fa-trash-alt mr-2"></i>Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden" style="z-index: 10004;">
    <div class="bg-white rounded-lg p-6 text-center">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-[#2D2D4C] mx-auto mb-4"></div>
        <p class="text-gray-700">Memproses permintaan...</p>
    </div>
</div>

<script>
    // Profile modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const profileModal = document.getElementById('profile-modal');
        const deleteConfirmationModal = document.getElementById('delete-confirmation-modal');
        const loadingOverlay = document.getElementById('loading-overlay');

        // Open profile modal (this should be called when user clicks "Edit Profile")
        window.openProfileModal = function() {
            profileModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        };

        // Close profile modal
        function closeProfileModal() {
            profileModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            // Reset form
            document.getElementById('username-form').reset();
            document.getElementById('new-username').value = '{{ $user->name ?? "" }}';
        }

        // Close delete confirmation modal
        function closeDeleteModal() {
            deleteConfirmationModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            // Reset form
            document.getElementById('delete-account-form').reset();
            document.getElementById('confirm-delete-btn').disabled = true;
        }

        // Event listeners for close buttons
        document.getElementById('close-profile-modal').addEventListener('click', closeProfileModal);
        document.getElementById('close-delete-modal').addEventListener('click', closeDeleteModal);
        document.getElementById('cancel-delete-btn').addEventListener('click', closeDeleteModal);

        // Close modals when clicking outside
        profileModal.addEventListener('click', function(e) {
            if (e.target === profileModal) {
                closeProfileModal();
            }
        });

        deleteConfirmationModal.addEventListener('click', function(e) {
            if (e.target === deleteConfirmationModal) {
                closeDeleteModal();
            }
        });

        // Password toggle functionality
        document.getElementById('toggle-current-password').addEventListener('click', function() {
            const passwordInput = document.getElementById('current-password');
            const icon = document.getElementById('current-password-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        document.getElementById('toggle-delete-password').addEventListener('click', function() {
            const passwordInput = document.getElementById('delete-password');
            const icon = document.getElementById('delete-password-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Enable/disable delete confirmation button
        document.getElementById('delete-confirmation-checkbox').addEventListener('change', function() {
            const confirmBtn = document.getElementById('confirm-delete-btn');
            const passwordInput = document.getElementById('delete-password');

            if (this.checked && passwordInput.value.trim() !== '') {
                confirmBtn.disabled = false;
            } else {
                confirmBtn.disabled = true;
            }
        });

        document.getElementById('delete-password').addEventListener('input', function() {
            const confirmBtn = document.getElementById('confirm-delete-btn');
            const checkbox = document.getElementById('delete-confirmation-checkbox');

            if (this.value.trim() !== '' && checkbox.checked) {
                confirmBtn.disabled = false;
            } else {
                confirmBtn.disabled = true;
            }
        });

        // Handle username update
        document.getElementById('username-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const newUsername = document.getElementById('new-username').value.trim();
            const currentPassword = document.getElementById('current-password').value;

            if (!newUsername || !currentPassword) {
                showSuccessMessage('Mohon lengkapi semua field!');
                return;
            }

            if (newUsername.length < 3) {
                showSuccessMessage('Username minimal 3 karakter!');
                return;
            }

            // Show loading
            loadingOverlay.classList.remove('hidden');

            // Create form data
            const formData = new FormData();
            formData.append('username', newUsername);
            formData.append('current_password', currentPassword);
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'PUT');

            // Send AJAX request
            fetch('{{ route("profile.update") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loadingOverlay.classList.add('hidden');

                    if (data.success) {
                        showSuccessMessage('Username berhasil diupdate!');

                        // Update username display
                        document.getElementById('current-username').textContent = newUsername;
                        document.querySelectorAll('[data-username]').forEach(el => {
                            el.textContent = newUsername;
                        });

                        // Close modal
                        closeProfileModal();

                        // Reload page after 2 seconds to update all username references
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        showSuccessMessage(data.message || 'Terjadi kesalahan. Silakan coba lagi.');
                    }
                })
                .catch(error => {
                    loadingOverlay.classList.add('hidden');
                    console.error('Error:', error);
                    showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
                });
        });

        // Handle delete account
        document.getElementById('delete-account-btn').addEventListener('click', function() {
            profileModal.style.display = 'none';
            deleteConfirmationModal.style.display = 'block';
            document.getElementById('username-to-delete').textContent = '{{ $user->name ?? "Anda" }}';
        });

        // Handle delete account confirmation
        document.getElementById('delete-account-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const password = document.getElementById('delete-password').value;
            const checkbox = document.getElementById('delete-confirmation-checkbox');

            if (!password || !checkbox.checked) {
                showSuccessMessage('Mohon lengkapi semua field dan centang konfirmasi!');
                return;
            }

            // Show loading
            loadingOverlay.classList.remove('hidden');

            // Create form data
            const formData = new FormData();
            formData.append('password', password);
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'DELETE');

            // Send AJAX request
            fetch('{{ route("profile.destroy") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loadingOverlay.classList.add('hidden');

                    if (data.success) {
                        showSuccessMessage('Akun berhasil dihapus. Anda akan diarahkan ke halaman utama...');

                        // Redirect after 3 seconds
                        setTimeout(() => {
                            window.location.href = '{{ route("welcome") }}';
                        }, 3000);
                    } else {
                        showSuccessMessage(data.message || 'Password salah atau terjadi kesalahan.');
                    }
                })
                .catch(error => {
                    loadingOverlay.classList.add('hidden');
                    console.error('Error:', error);
                    showSuccessMessage('Terjadi kesalahan. Silakan coba lagi.');
                });
        });
    });

    // Function to open profile modal (call this from your existing edit profile links)
    function openEditProfile() {
        openProfileModal();
    }
</script>

<style>
    /* Additional styles for the profile modal */
    #profile-modal .modal-container,
    #delete-confirmation-modal .modal-container {
        max-height: 95vh;
        overflow-y: auto;
    }

    #profile-modal input:focus,
    #delete-confirmation-modal input:focus {
        box-shadow: 0 0 0 3px rgba(45, 45, 76, 0.1);
    }

    .btn-hover-effect:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
    }

    .btn-hover-effect:disabled:hover {
        transform: none !important;
    }

    /* Animation for form validation */
    .input-error {
        border-color: #ef4444 !important;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    /* Loading animation */
    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    /* Custom checkbox styling */
    input[type="checkbox"]:checked {
        background-color: #dc2626;
        border-color: #dc2626;
    }
</style>
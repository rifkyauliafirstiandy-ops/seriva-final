// Global variables
let selectedMood = null;
let currentEditingJournalId = null;
let journals = [];
let moods = {};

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

// Mood selection functionality
const moodButtons = document.querySelectorAll('.mood-btn');
const moodNoteContainer = document.getElementById('mood-note-container');
const saveMoodButton = document.getElementById('save-mood');

moodButtons.forEach(button => {
    button.addEventListener('click', () => {
        moodButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        selectedMood = button.getAttribute('data-mood');
        moodNoteContainer.classList.remove('hidden');
    });
});

// Mood mapping to database values
const moodMapping = {
    'Senang': '1',
    'Sedih': '2',
    'Stres': '3',
    'Tenang': '4'
};

// Reverse mood mapping for display
const reverseMoodMapping = {
    '1': 'Senang',
    '2': 'Sedih',
    '3': 'Stres',
    '4': 'Tenang'
};

// Save mood functionality - Updated to work with database
saveMoodButton.addEventListener('click', () => {
    if (!selectedMood) {
        showSuccessMessage('Pilih mood terlebih dahulu!');
        return;
    }

    const note = document.getElementById('mood-note').value;
    const moodValue = moodMapping[selectedMood];

    // Save to database via AJAX
    saveMoodToDatabase(moodValue, note);
});

// FIXED: Function to save mood to database
function saveMoodToDatabase(moodValue, note) {
    console.log('Saving mood to database:', { mood: moodValue, note: note });

    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Show loading state
    saveMoodButton.disabled = true;
    saveMoodButton.textContent = 'Menyimpan...';

    fetch('/mood/store', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            mood: moodValue,
            note: note
        })
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showSuccessMessage('Mood berhasil dicatat!');

                // Reset form
                moodNoteContainer.classList.add('hidden');
                document.getElementById('mood-note').value = '';
                selectedMood = null;
                moodButtons.forEach(btn => btn.classList.remove('active'));

                // Reload calendar to show new mood
                loadMoodCalendar();

                // Update local storage for backup (optional)
                const today = new Date();
                const dateKey = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
                moods[dateKey] = {
                    mood: moodValue,
                    note: note,
                    date: today.toISOString()
                };
                localStorage.setItem('seriva_moods', JSON.stringify(moods));
            } else {
                showSuccessMessage('Gagal menyimpan mood. Silakan coba lagi.');
            }
        })
        .catch(error => {
            console.error('Error saving mood:', error);
            showSuccessMessage('Gagal menyimpan mood. Periksa koneksi internet Anda.');
        })
        .finally(() => {
            // Reset button state
            saveMoodButton.disabled = false;
            saveMoodButton.textContent = 'Simpan Mood';
        });
}

// Load mood calendar from database
function loadMoodCalendar() {
    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth() + 1;

    fetch(`/mood/calendar?year=${year}&month=${month}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => {
            // Update local moods object
            moods = {};
            Object.keys(data).forEach(day => {
                const dateKey = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                moods[dateKey] = {
                    mood: data[day],
                    date: new Date(year, month - 1, day).toISOString()
                };
            });

            // Apply mood colors to calendar
            applyMoodColorsToCalendar(data);
        })
        .catch(error => {
            console.error('Error loading mood calendar:', error);
        });
}

// Apply mood colors to calendar
function applyMoodColorsToCalendar(moodData) {
    const dayElements = document.querySelectorAll('.calendar-day');

    dayElements.forEach(dayEl => {
        // Remove existing mood classes
        dayEl.classList.remove('mood-senang', 'mood-sedih', 'mood-stres', 'mood-tenang');

        const dayNum = parseInt(dayEl.textContent);
        if (!dayNum || !moodData[dayNum]) return;

        const moodValue = moodData[dayNum];
        const moodName = reverseMoodMapping[moodValue];

        if (moodName) {
            const moodClass = `mood-${moodName.toLowerCase()}`;
            dayEl.classList.add(moodClass);
        }
    });
}

// Calendar generation
function generateCalendar() {
    const calendarEl = document.getElementById('mood-calendar');
    if (!calendarEl) return;

    calendarEl.innerHTML = '';

    // Add day headers
    const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    days.forEach(day => {
        const dayEl = document.createElement('div');
        dayEl.className = 'text-center text-xs font-medium text-gray-500 p-2';
        dayEl.textContent = day;
        calendarEl.appendChild(dayEl);
    });

    // Get current date
    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth();

    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    // Add empty cells for days before first day of month
    for (let i = 0; i < firstDay; i++) {
        const emptyEl = document.createElement('div');
        emptyEl.className = 'p-2 text-center';
        calendarEl.appendChild(emptyEl);
    }

    // Add cells for each day of the month
    for (let i = 1; i <= daysInMonth; i++) {
        const dayEl = document.createElement('div');
        dayEl.className = 'calendar-day p-2 text-center rounded-full cursor-pointer transition-all duration-200 hover:bg-gray-100';
        dayEl.textContent = i;

        // Add click event to view mood details
        dayEl.addEventListener('click', () => {
            viewMoodDetails(year, month, i);
        });

        // Add current day highlighting
        if (i === now.getDate() && month === now.getMonth() && year === now.getFullYear()) {
            dayEl.classList.add('bg-blue-500', 'text-white');
        }

        calendarEl.appendChild(dayEl);
    }

    // Load mood data and apply colors
    loadMoodCalendar();
}

// View mood details
function viewMoodDetails(year, month, day) {
    const date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

    fetch(`/mood/details?date=${date}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => {
            const formattedDate = new Date(year, month, day).toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            if (data && data.mood) {
                const moodName = reverseMoodMapping[data.mood] || data.mood;
                const noteText = data.note || 'Tidak ada catatan';
                showSuccessMessage(`Tanggal: ${formattedDate}\nMood: ${moodName}\nCatatan: ${noteText}`);
            } else {
                showSuccessMessage(`Tanggal: ${formattedDate}\nTidak ada data mood untuk tanggal ini`);
            }
        })
        .catch(error => {
            console.error('Error fetching mood details:', error);
            showSuccessMessage('Gagal memuat detail mood');
        });
}

// Journal Modal functionality
const openJournalModalBtn = document.getElementById('open-journal-modal');
const journalModal = document.getElementById('journal-modal');
const closeModalBtn = document.querySelector('.close-modal');
const cancelJournalBtn = document.getElementById('cancel-journal');
const saveJournalBtn = document.getElementById('save-journal');
const journalContent = document.getElementById('journal-content');

// Open modal
if (openJournalModalBtn) {
    openJournalModalBtn.addEventListener('click', () => {
        journalModal.style.display = 'block';
        loadJournalsForModal();
        resetJournalForm();
    });
}

// Close modal
function closeModal() {
    if (journalModal) {
        journalModal.style.display = 'none';
        resetJournalForm();
    }
}

if (closeModalBtn) {
    closeModalBtn.addEventListener('click', closeModal);
}

if (cancelJournalBtn) {
    cancelJournalBtn.addEventListener('click', () => {
        resetJournalForm();
    });
}

// Close modal when clicking outside
if (journalModal) {
    journalModal.addEventListener('click', (e) => {
        if (e.target === journalModal) {
            closeModal();
        }
    });
}

// Reset journal form
function resetJournalForm() {
    if (journalContent) {
        journalContent.value = '';
    }
    if (saveJournalBtn) {
        saveJournalBtn.textContent = 'Simpan';
        saveJournalBtn.removeAttribute('data-edit-id');
    }
    currentEditingJournalId = null;
}

// Save journal
if (saveJournalBtn) {
    saveJournalBtn.addEventListener('click', () => {
        const content = journalContent.value.trim();
        if (!content) {
            showSuccessMessage('Journal tidak boleh kosong!');
            return;
        }

        if (currentEditingJournalId) {
            // Update existing journal
            updateJournalToServer(currentEditingJournalId, content);
        } else {
            // Save new journal
            saveJournalToServer(content);
        }
    });
}

// Save journal to server (simulated)
function saveJournalToServer(content) {
    console.log('Saving journal:', content);

    // Simulate API call
    setTimeout(() => {
        const newJournal = {
            id: Date.now(),
            content: content,
            date: new Date().toISOString(),
            created_at: new Date().toISOString()
        };

        journals.unshift(newJournal);
        localStorage.setItem('seriva_journals', JSON.stringify(journals));

        showSuccessMessage('Journal berhasil disimpan!');
        resetJournalForm();

        // Reload journals in modal and dashboard
        loadJournalsForModal();
        loadJournalsForDashboard();
    }, 500);
}

// Update journal to server (simulated)
function updateJournalToServer(journalId, content) {
    console.log('Updating journal:', journalId, content);

    // Simulate API call
    setTimeout(() => {
        const journalIndex = journals.findIndex(j => j.id == journalId);
        if (journalIndex !== -1) {
            journals[journalIndex].content = content;
            journals[journalIndex].updated_at = new Date().toISOString();
            localStorage.setItem('seriva_journals', JSON.stringify(journals));

            showSuccessMessage('Journal berhasil diperbarui!');
            resetJournalForm();

            // Reload journals in modal and dashboard
            loadJournalsForModal();
            loadJournalsForDashboard();
        }
    }, 500);
}

// Load journals for dashboard
function loadJournalsForDashboard() {
    const journalContainer = document.getElementById('journal-container');
    if (!journalContainer) return;

    journalContainer.innerHTML = '';

    if (journals.length === 0) {
        journalContainer.innerHTML = '<p class="text-gray-600 text-center py-4">Belum ada journal. Mulai menulis untuk mencatat perasaanmu!</p>';
        return;
    }

    // Show only the latest 3 journals on dashboard
    const recentJournals = journals.slice(0, 3);

    recentJournals.forEach(journal => {
        const journalEl = document.createElement('div');
        journalEl.className = 'border-l-4 border-[#2D2D4C] pl-4 mb-6';

        const date = new Date(journal.date);
        const formattedDate = date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        journalEl.innerHTML = `
            <p class="text-gray-600">${journal.content}</p>
            <span class="text-sm text-gray-500">${formattedDate}</span>
        `;

        journalContainer.appendChild(journalEl);
    });

    if (journals.length > 3) {
        const moreLink = document.createElement('p');
        moreLink.className = 'text-sm text-indigo-600 text-center';
        moreLink.innerHTML = `<a href="#" class="hover:underline">Lihat ${journals.length - 3} journal lainnya</a>`;
        journalContainer.appendChild(moreLink);
    }
}

// Load journals for modal (full list)
function loadJournalsForModal() {
    const journalList = document.getElementById('journal-list');
    if (!journalList) return;

    journalList.innerHTML = '';

    if (journals.length === 0) {
        journalList.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-book-open text-4xl mb-4 text-gray-300"></i>
                <p>Belum ada journal. Mulai menulis untuk mencatat perasaanmu!</p>
            </div>
        `;
        return;
    }

    journals.forEach(journal => {
        const journalItem = document.createElement('div');
        journalItem.className = 'journal-item';
        journalItem.dataset.id = journal.id;

        const date = new Date(journal.date);
        const formattedDate = date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        journalItem.innerHTML = `
            <div class="journal-date">${formattedDate}</div>
            <div class="journal-content">${journal.content}</div>
            <div class="journal-actions">
                <button class="btn-edit" data-id="${journal.id}">
                    <i class="fas fa-edit mr-1"></i>Edit
                </button>
                <button class="btn-delete" data-id="${journal.id}">
                    <i class="fas fa-trash mr-1"></i>Hapus
                </button>
            </div>
        `;

        journalList.appendChild(journalItem);
    });

    // Add event listeners for edit and delete buttons
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const journalId = e.currentTarget.dataset.id;
            editJournal(journalId);
        });
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const journalId = e.currentTarget.dataset.id;
            deleteJournal(journalId);
        });
    });
}

// Edit journal
function editJournal(journalId) {
    const journal = journals.find(j => j.id == journalId);
    if (journal && journalContent && saveJournalBtn) {
        // Fill the form with journal data
        journalContent.value = journal.content;
        currentEditingJournalId = journalId;

        // Change save button to update
        saveJournalBtn.textContent = 'Update Journal';
        saveJournalBtn.dataset.editId = journalId;

        // Scroll to form
        document.getElementById('journal-form')?.scrollIntoView({
            behavior: 'smooth'
        });
    }
}

// Delete journal
function deleteJournal(journalId) {
    if (!confirm('Apakah Anda yakin ingin menghapus journal ini?')) {
        return;
    }

    // Simulate API call
    setTimeout(() => {
        journals = journals.filter(j => j.id != journalId);
        localStorage.setItem('seriva_journals', JSON.stringify(journals));

        showSuccessMessage('Journal berhasil dihapus!');
        // Reload journals in modal and dashboard
        loadJournalsForModal();
        loadJournalsForDashboard();
    }, 300);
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

// Success message functionality
function showSuccessMessage(message) {
    const popup = document.getElementById('success-popup');
    const successText = document.getElementById('success-text');

    if (!popup || !successText) return;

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

// Reminder popup functionality
function showReminder() {
    const popup = document.getElementById('reminder-popup');
    const motivationText = document.getElementById('motivation-text');

    if (!popup || !motivationText) return;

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

// Logout function
function logout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        // Clear local storage
        localStorage.removeItem('seriva_journals');
        localStorage.removeItem('seriva_moods');
        // Redirect or reload page
        alert('Logout berhasil!');
        location.reload();
    }
}

// Load data from localStorage on page load (backup)
function loadDataFromStorage() {
    // Load journals
    const savedJournals = localStorage.getItem('seriva_journals');
    if (savedJournals) {
        journals = JSON.parse(savedJournals);
    }

    // Load moods (backup)
    const savedMoods = localStorage.getItem('seriva_moods');
    if (savedMoods) {
        const localMoods = JSON.parse(savedMoods);
        // Merge with server data
        Object.assign(moods, localMoods);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Load backup data from storage
    loadDataFromStorage();

    // Generate calendar and load data from server
    generateCalendar();
    loadJournalsForDashboard();

    // Set daily quote
    const quotes = [
        "It's okay not to be okay, as long as you are not giving up.",
        "Your feelings are valid, even on the hardest days.",
        "Healing is not linear. It's okay to have good and bad days.",
        "You are stronger than you think.",
        "It's okay to rest, what matters is that you don't give up."
    ];

    const dailyQuoteEl = document.getElementById('daily-quote');
    if (dailyQuoteEl) {
        const randomQuote = quotes[Math.floor(Math.random() * quotes.length)];
        dailyQuoteEl.textContent = `"${randomQuote}"`;
    }

    // Add animation delays
    document.querySelectorAll('.animate__animated').forEach((el, index) => {
        el.style.animationDelay = `${index * 0.1}s`;
    });

    // Interactive background elements on mouse move
    document.addEventListener('mousemove', function (e) {
        const floatingElements = document.querySelectorAll('.bg-element');
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;

        floatingElements.forEach(element => {
            element.style.transform = `translate(${x * 10 - 5}px, ${y * 10 - 5}px)`;
        });
    });

    // Show reminder after 2 seconds
    setTimeout(showReminder, 2000);
});
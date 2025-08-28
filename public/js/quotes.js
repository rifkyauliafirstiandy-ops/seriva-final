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
const famousQuotes = [{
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

// Function to remove duplicate quotes
function removeDuplicateQuotes(quotesArray) {
    const uniqueQuotes = [];
    const seenQuotes = new Set();

    for (const quoteObj of quotesArray) {
        if (!seenQuotes.has(quoteObj.quote)) {
            seenQuotes.add(quoteObj.quote);
            uniqueQuotes.push(quoteObj);
        }
    }

    return uniqueQuotes;
}

// Remove duplicate quotes from the array
const uniqueFamousQuotes = removeDuplicateQuotes(famousQuotes);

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
    const filteredQuotes = category === 'all' ?
        uniqueFamousQuotes :
        uniqueFamousQuotes.filter(quote => quote.category === category);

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
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const quote = this.getAttribute('data-quote');
            const author = this.getAttribute('data-author');
            shareQuote(quote, author);
        });
    });

    // Add event listeners to quote items for modal
    document.querySelectorAll('.quote-item').forEach(item => {
        item.addEventListener('click', function () {
            const quoteId = this.getAttribute('data-quote-id');
            showQuoteModal(quoteId);
        });
    });
}

// Function to show quote modal
function showQuoteModal(quoteId) {
    const quote = uniqueFamousQuotes[quoteId];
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
    shareButton.addEventListener('click', function () {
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
    btn.addEventListener('click', function () {
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // Filter quotes
        currentCategory = this.getAttribute('data-category');
        displayQuotes(currentCategory, true);
    });
});

// Load more functionality
document.getElementById('load-more').addEventListener('click', function () {
    displayedQuotes += 6;
    displayQuotes(currentCategory, false);
});

// Close modal functionality
document.getElementById('close-modal').addEventListener('click', closeModal);

// Close modal when clicking outside
document.getElementById('quote-modal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function (e) {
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
    document.addEventListener('mousemove', function (e) {
        const floatingElements = document.querySelectorAll('.bg-element');
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;

        floatingElements.forEach(element => {
            element.style.transform = `translate(${x * 10 - 5}px, ${y * 10 - 5}px)`;
        });
    });
});
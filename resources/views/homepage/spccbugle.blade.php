<div class="snap-section full-height w-full min-h-screen bg-gray-400 flex flex-col gap-5">

<!-- SPCNIAN BUGLE Header Section -->
<div class="w-full bg-gradient-to-b from-gray-400 to-gray-200 border-b-4 border-[#071E4F] border-t-4">
    <div class="w-full px-4 sm:px-6 lg:px-18 py-4 sm:py-6">
        <div class="flex items-center justify-center gap-2 sm:gap-4 lg:gap-8">
            <!-- Left Logo -->
            <div class="SPCC-logo solid w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 flex-shrink-0">
                <img src="/images/spccbugle-section/SPCC-solid-blue.svg" alt="SPCC Solid Blue Logo" class="w-full h-full object-contain">
            </div>
            
            <!-- Title -->
            <h1 class="serif-header title text-center">
                SPCNIAN BUGLE
            </h1>
            
            <!-- Right Logo -->
            <div class="SPCC-logo solid w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 flex-shrink-0">
                <img src="/images/spccbugle-section/SPCC-solid-blue.svg" alt="SPCC Solid Blue Logo" class="w-full h-full object-contain">
            </div>
        </div>
    </div>
</div>

<!-- Info Bar - News Ticker Marquee -->
<div class="bg-gray-300 border-b-4 border-t-4 border-[#071E4F] overflow-hidden">
    <div class="w-full py-2 sm:py-3">
        <div class="flex items-center gap-2">
            <div class="overflow-hidden flex-1">
                <div class="animate-marquee whitespace-nowrap inline-block">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">Breaking: CIT Week 2026 Registration Now Open</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">Intramurals 2026 Schedule Released</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">New Gymnasium Facilities Now Available</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">Breaking: CIT Week 2026 Registration Now Open</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">Intramurals 2026 Schedule Released</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                    <span class="text-gray-700 text-xs sm:text-sm mx-2 sm:mx-4">New Gymnasium Facilities Now Available</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-6 h-6 sm:w-10 sm:h-10 mx-2 sm:mx-3 align-middle">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hero Image Section - Separated Container -->
<div class="hero-image-wrapper mt-5 px-4 sm:px-6 lg:px-30">
    <div class="relative h-[180px] sm:h-[250px] md:h-[350px] lg:h-[450px] overflow-hidden shadow-xl">
        <img src="/images/spccbugle-section/students-hero.png" alt="Students" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
    </div>
</div>


<!-- Content Wrapper with Padding - Separated from Hero -->
<div class="content-container px-4 sm:px-6 lg:px-30">
    <!-- Announcements Section -->
    <section class="w-full mt-10 sm:mt-16 lg:mt-20">
        <div class="flex items-start justify-between gap-4 mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900">ANNOUNCEMENTS</h2>
            <div class="flex gap-2 flex-shrink-0">
                <button id="prev-btn" class="w-8 h-8 sm:w-10 sm:h-10 border-2 border-gray-800 hover:bg-gray-800 hover:text-white transition-all duration-200 flex items-center justify-center transform hover:scale-110 bg-white rounded">
                    <span class="text-sm sm:text-base">←</span>
                </button>
                <button id="next-btn" class="w-8 h-8 sm:w-10 sm:h-10 border-2 border-gray-800 hover:bg-gray-800 hover:text-white transition-all duration-200 flex items-center justify-center transform hover:scale-110 bg-white rounded">
                    <span class="text-sm sm:text-base">→</span>
                </button>
            </div>
        </div>

        <!-- Announcements Grid - 2x2 Layout on Mobile, 3 columns on larger screens -->
        <div id="announcements-grid" class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
            
            <!-- Cards will be dynamically rendered by JavaScript -->
        </div>
    </section>

    <!-- SPCC Stories Section -->
    <section class="w-full mt-10 sm:mt-16 lg:mt-20 mb-10 sm:mb-16 lg:mb-20">
        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-6 sm:mb-8">SPCC Stories</h2>

        <!-- Stories Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
            @php
            $stories = [
                ['title' => 'Intramurals 2026', 'subtitle' => 'From registration to matches...get ready to experience the adrenaline!', 'type' => 'video', 'image' => '/images/stories/intramurals-1.jpg'],
                ['title' => 'CIT WEEK 2026', 'subtitle' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions.', 'type' => 'video', 'image' => '/images/stories/cit-week-1.jpg'],
                ['title' => 'CIT WEEK 2026', 'subtitle' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions.', 'type' => 'video', 'image' => '/images/stories/cit-week-2.jpg'],
                ['title' => 'Intramurals 2026', 'subtitle' => 'From registration to matches...get ready to experience the adrenaline!', 'type' => 'video', 'image' => '/images/stories/intramurals-2.jpg']
            ];
            @endphp
            
            @foreach($stories as $story)
            <div class="story-card bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-200 hover:scale-105 hover:shadow-2xl h-full flex flex-col">
                <div class="relative h-32 md:h-48 overflow-hidden group flex-shrink-0">
                    <img src="{{ $story['image'] }}" alt="{{ $story['title'] }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-all duration-200"></div>
                    
                    @if($story['type'] == 'video')
                    <div class="overlay-content absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-300">
                        <div class="bg-white px-2 py-1 md:px-4 md:py-2 rounded-lg text-[10px] md:text-sm font-bold text-[#071E4F] shadow-xl">
                            WATCH NOW
                        </div>
                    </div>
                    <div class="absolute bottom-1 right-1 md:bottom-2 md:right-2 bg-black/80 px-1 py-0.5 md:px-2 md:py-1 rounded text-[10px] font-semibold text-white">
                        {{ $story['duration'] ?? '10:15' }}
                    </div>
                    @endif
                </div>
                <div class="flex-1 flex flex-col">
                    <div class="gap-3 mb-2 bg-gray-300">
                        <div class="source-container flex flex-row items-center p-1.5 md:p-2">
                            <img src="/images/spccbugle-section/facebook.svg" alt="" class="icon w-3 h-3 md:w-5 md:h-5 mr-1 md:mr-2">
                            <span class="text-[10px] md:text-xs text-gray-500">SPCC Collection</span>
                        </div>
                    </div>
                    <div class="content-container h-full p-2 md:p-3 flex flex-col flex-1">
                        <div class="content-container text flex-grow">
                            <h3 class="text-sm md:text-lg lg:text-xl font-bold text-gray-900 mb-1 md:mb-2">{{ $story['title'] }}</h3>
                            <p class="text-gray-600 text-[10px] md:text-sm mb-2 md:mb-4">
                                {{ $story['subtitle'] }}
                            </p>
                        </div>
                        <a href="#" class="block w-full text-center px-3 py-1.5 md:px-6 md:py-2.5 border-2 border-[#071E4F] text-[#071E4F] rounded-lg font-semibold text-[10px] md:text-sm hover:bg-[#071E4F] hover:text-white transition-all duration-300 transform hover:scale-105 mt-auto">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    </div>
    <!-- End Content Wrapper -->

</div>

<style>
.serif-header.title {
    font-family: "judson", serif;
    font-weight: 600;
    font-size: 100px;
    color: #071E4F;
}

/* Responsive font sizes for the title */
@media (max-width: 640px) {
    .serif-header.title {
        font-size: 24px;
    }
}

@media (min-width: 641px) and (max-width: 768px) {
    .serif-header.title {
        font-size: 36px;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .serif-header.title {
        font-size: 60px;
    }
}

@media (min-width: 1025px) {
    .serif-header.title {
        font-size: 100px;
    }
}

@keyframes marquee {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.animate-marquee {
    animation: marquee 30s linear infinite;
}

.animate-marquee:hover {
    animation-play-state: paused;
}

/* Mobile-specific adjustments */
@media (max-width: 640px) {
    .animate-marquee {
        animation: marquee 20s linear infinite;
    }
    
    /* Enable tap-based toggle effects on mobile */
    .group.active .overlay-content {
        opacity: 1 !important;
    }
    
    .group.active img {
        filter: blur(4px);
    }
    
    .story-card.active .overlay-content {
        opacity: 1 !important;
    }
    
    .story-card.active img {
        filter: blur(4px);
    }
}

/* Desktop hover effects */
@media (min-width: 769px) {
    .group:hover .overlay-content {
        opacity: 1 !important;
    }
    
    .story-card:hover .overlay-content {
        opacity: 1 !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Announcement data
    const announcements = [
        { title: 'CIT WEEK 2026', date: 'Feb 05, 2026', author: 'R. Santiago', image: '/images/announcements/cit-week-1.jpg' },
        { title: 'CIT WEEK 2026', date: 'Feb 05, 2026', author: 'R. Santiago', image: '/images/announcements/cit-week-2.jpg' },
        { title: 'CIT WEEK 2026', date: 'Feb 05, 2026', author: 'R. Santiago', image: '/images/announcements/cit-week-3.jpg' },
        { title: 'CIT WEEK 2026', date: 'Feb 05, 2026', author: 'R. Santiago', image: '/images/announcements/cit-week-4.jpg' },
        { title: 'CIT WEEK 2026', date: 'Feb 05, 2026', author: 'R. Santiago', image: '/images/announcements/cit-week-5.jpg' },
        { title: 'CIT WEEK 2026', date: 'Feb 05, 2026', author: 'R. Santiago', image: '/images/announcements/cit-week-6.jpg' },
        { title: 'INTRAMURALS 2026', date: 'Feb 10, 2026', author: 'J. Reyes', image: '/images/announcements/intramurals-1.jpg' },
        { title: 'INTRAMURALS 2026', date: 'Feb 10, 2026', author: 'J. Reyes', image: '/images/announcements/intramurals-2.jpg' },
    ];

    let currentPage = 0;
    const grid = document.getElementById('announcements-grid');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');

    // Determine items per page based on screen size
    function getItemsPerPage() {
        if (window.innerWidth < 768) {
            return 4; // Mobile: 2x2 grid
        } else {
            return 6; // Desktop: 3x2 grid
        }
    }

    function getTotalPages() {
        return Math.ceil(announcements.length / getItemsPerPage());
    }

    function renderAnnouncements() {
        const itemsPerPage = getItemsPerPage();
        const start = currentPage * itemsPerPage;
        const end = start + itemsPerPage;
        const currentAnnouncements = announcements.slice(start, end);

        grid.innerHTML = currentAnnouncements.map(announcement => `
            <div class="group relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="relative h-40 md:h-56 lg:h-64 overflow-hidden">
                    <img src="${announcement.image}" alt="${announcement.title}" class="w-full h-full object-cover transition-all duration-300 group-hover:blur-sm">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#071E4F] via-[#071E4F]/80 to-transparent"></div>
                    <div class="absolute top-2 right-2 md:top-4 md:right-4 w-10 h-10 md:w-16 md:h-16 bg-white rounded-full p-1.5 md:p-2 shadow-lg">
                        <img src="/images/spccbugle-section/SPCC-solid-blue.svg" alt="SPCC Logo" class="w-full h-full object-contain">
                    </div>
                    <div class="absolute bottom-3 left-3 md:bottom-6 md:left-6 text-white max-w-[calc(100%-2rem)]">
                        <h3 class="text-sm md:text-xl lg:text-2xl font-bold mb-0.5">${announcement.title}</h3>
                        <p class="text-[10px] md:text-sm text-gray-200">${announcement.date} | ${announcement.author}</p>
                    </div>
                    <div class="overlay-content absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-300 bg-black/30">
                        <a href="#" class="px-4 py-1.5 md:px-8 md:py-3 bg-white text-[#071E4F] rounded-lg font-bold text-xs md:text-lg shadow-xl transform transition-all duration-200 hover:scale-110 hover:bg-blue-50">
                            See More
                        </a>
                    </div>
                </div>
            </div>
        `).join('');

        updateButtons();
    }

    function updateButtons() {
        const totalPages = getTotalPages();
        prevBtn.disabled = currentPage === 0;
        nextBtn.disabled = currentPage >= totalPages - 1;
        
        // Visual feedback for disabled state
        if (currentPage === 0) {
            prevBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            prevBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
        
        if (currentPage >= totalPages - 1) {
            nextBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            nextBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    prevBtn.addEventListener('click', function() {
        if (currentPage > 0) {
            currentPage--;
            renderAnnouncements();
        }
    });

    nextBtn.addEventListener('click', function() {
        if (currentPage < getTotalPages() - 1) {
            currentPage++;
            renderAnnouncements();
        }
    });

    // Re-render on window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            currentPage = 0; // Reset to first page on resize
            renderAnnouncements();
        }, 250);
    });

    // Initial render
    renderAnnouncements();
});

// Handle tap toggle for mobile cards
document.addEventListener('DOMContentLoaded', function() {
    let activeCard = null;
    let hideTimer = null;

    function hideActiveCard() {
        if (activeCard) {
            activeCard.classList.remove('active');
            activeCard = null;
        }
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
    }

    function showCard(card) {
        // Clear any existing timer
        if (hideTimer) {
            clearTimeout(hideTimer);
        }

        // Remove active class from previous card
        if (activeCard && activeCard !== card) {
            activeCard.classList.remove('active');
        }

        // Toggle the clicked card
        if (activeCard === card) {
            hideActiveCard();
        } else {
            card.classList.add('active');
            activeCard = card;

            // Set timer to auto-hide after 15 seconds
            hideTimer = setTimeout(function() {
                hideActiveCard();
            }, 15000); // 15 seconds
        }
    }

    // Delegate event listener for dynamically rendered announcement cards
    document.getElementById('announcements-grid').addEventListener('click', function(e) {
        const card = e.target.closest('.group');
        if (!card) return;

        // Prevent default if clicking a link
        const link = e.target.closest('a');
        if (!link) {
            showCard(card);
        }
    });

    // Handle story cards
    document.addEventListener('click', function(e) {
        const storyCard = e.target.closest('.story-card');
        if (storyCard) {
            const link = e.target.closest('a');
            if (!link) {
                showCard(storyCard);
            }
        } else if (!e.target.closest('.group')) {
            // Close active card when clicking outside
            hideActiveCard();
        }
    });
});
</script>

</div>
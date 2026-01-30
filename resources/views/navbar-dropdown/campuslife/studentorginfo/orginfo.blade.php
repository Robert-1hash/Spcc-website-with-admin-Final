@extends('layouts.breadcrumbs')

@section('title', 'Student Organization')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Campus Life</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Student Organization</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">ITSA</span>
@endsection

@section('content')
    <div class="bg-white min-h-screen pb-32">
        <x-sub-page-header title="Student Organization" />
        
        <div class="max-w-6xl mx-auto py-12 px-4">
            <!-- Organizations Header -->
            <div class="text-center mb-8">
                <h2 class="font-poppins text-5xl font-bold text-black">Organizations in SPCC Caloocan Campus</h2>
                <div class="border-t-2 border-[#000000] mt-8"></div>
            </div>
            
            <!-- ITSA Section -->
            <div class="mb-8 relative">
                
                <!-- ITSA Title Badge - Slightly overlapping the image box -->
                <div class="bg-yellow-400 font-judson text-black font-bold text-6xl px-20 py-2 inline-block relative z-10">
                    ITSA
                </div>
                
                <div class="rounded shadow overflow-hidden -mt-6">
                    <div class="h-96 bg-gray-300 relative">
                        <!-- Image Carousel -->
                        <div id="itsa-carousel" class="relative w-full h-full">
                            <!-- Images with data-year attribute -->
                            <div class="carousel-item active w-full h-full absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out" data-year="2025-2026">
                                <img src="/images/studentorg/itsa/itsa.png" alt="ITSA Image 1" class="w-full h-full object-cover">
                            </div>
                            <div class="carousel-item w-full h-full absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out" data-year="2024-2025">
                                <img src="/images/studentorg/itsa/ogitsa.png" alt="ITSA Image 2" class="w-full h-full object-cover">
                            </div>
                            <div class="carousel-item w-full h-full absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out" data-year="2023-2024">
                                <img src="/images/studentorg/itsa/error.jpg" alt="ITSA Image 3" class="w-full h-full object-cover">
                            </div>

                            <!-- Navigation Arrows - Top Right (side by side) -->
                            <div class="absolute top-4 right-4 flex gap-2 z-20">
                                <button id="prev-btn" class="bg-white hover:bg-gray-100 p-2 rounded shadow-lg transition-all">
                                    <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <button id="next-btn" class="bg-white hover:bg-gray-100 p-2 rounded shadow-lg transition-all">
                                    <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Year Badge - Bottom Right (replaces Read More in style) -->
                            <div id="year-badge" class="font-judson text-black font-bold text-4xl absolute bottom-2 right-6 bg-white px-15 py-2 rounded-xl shadow-xl transition-all duration-500">
                                2025-2026
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Section -->
            <div class="my-12 text-center max-w-4xl mx-auto">
                <p class="font poppins text-gray-700 leading-relaxed">
                    <strong>The Information Technology Student Association (ITSA)</strong> serves as the official representative body for IT students in our college. We focus on bridging the gap between academic theory and industry demands through technical bootcamps, certification roadmaps, and networking events with industry professionals. Join us to turn your degree into a career.
                </p>
            </div>


            <div class="border-t-1 border-[#000000] mt-10"></div>

            <!-- Events & Achievements Section -->
            <div class="my-16">
                <h3 class="font-judson text-5xl font-bold text-center mb-16">Events & Achievements</h3>
                
                <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 transition-all duration-500">
                    <!-- Events will be dynamically inserted here -->
                </div>
            </div>

            {{-- FAQ Section - Separate Container --}}
            <div class="faq-container">
                <div class="max-w-5xl mx-auto">
                    @php
                    $contactFaqs = [
                        [
                            'title' => 'Question 1',
                            'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.'
                        ],
                        [
                            'title' => 'Question 2',
                            'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                        ],
                        [
                            'title' => 'Question 3',
                            'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                        ],
                        [
                            'title' => 'Question 4',
                            'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                        ],
                        [
                            'title' => 'Question 5',
                            'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                        ]
                    ];
                    @endphp

                    <x-faq-section :questions="$contactFaqs" helpLink="/contact" helpButtonText="Contact us">
                        Do you have more questions? Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.
                    </x-faq-section>
                </div>
            </div>
        </div>
    </div>

    <script>
(function() {
    'use strict';

    // Events data organized by year
    const eventsData = {
        '2025-2026': [
            {title: 'Tech Summit 2025', subtitle: 'Annual technology conference featuring industry leaders and cutting-edge innovations in IT and software development.', image: '/images/events/techsummit2025.png'},
            {title: 'Hackathon 2025', subtitle: 'A 48-hour coding competition where students build innovative solutions to real-world problems.', image: '/images/events/hackathon2025.png'},
            {title: 'AI Workshop Series', subtitle: 'Comprehensive workshop series covering machine learning, neural networks, and AI implementation.', image: '/images/events/aiworkshop2025.png'},
            {title: 'Career Fair 2025', subtitle: 'Connect with top tech companies and explore internship and job opportunities in the IT industry.', image: '/images/events/careerfair2025.png'},
            {title: 'Web Dev Bootcamp', subtitle: 'Intensive training program covering modern web development frameworks and best practices.', image: '/images/events/webdev2025.png'},
            {title: 'Cybersecurity Seminar', subtitle: 'Learn about the latest security threats and defense strategies in the digital landscape.', image: '/images/events/cybersec2025.png'}
        ],
        '2024-2025': [
            {title: 'Intramurals 2024', subtitle: 'Annual sports competition bringing together IT students for friendly athletic competitions and team building.', image: '/images/events/intramurals1.png'},
            {title: 'Code Challenge 2024', subtitle: 'Programming competition testing students algorithmic thinking and problem-solving abilities.', image: '/images/events/intramurals2.png'},
            {title: 'Tech Talk Series', subtitle: 'Monthly seminars featuring guest speakers from leading technology companies and startups.', image: '/images/events/intramurals3.png'},
            {title: 'Innovation Showcase', subtitle: 'Exhibition of student projects showcasing creative solutions and technological innovations.', image: '/images/events/intramurals4.png'},
            {title: 'Database Workshop', subtitle: 'Hands-on training covering SQL, NoSQL databases, and data management best practices.', image: '/images/events/intramurals5.png'},
            {title: 'Mobile Dev Summit', subtitle: 'Conference focused on mobile application development for iOS and Android platforms.', image: '/images/events/intramurals6.png'}
        ],
        '2023-2024': [
            {title: 'ITSA Foundation Day', subtitle: 'Celebrating the anniversary of ITSA with various activities, competitions, and recognition ceremonies.', image: '/images/events/foundation2023.png'},
            {title: 'Cloud Computing Workshop', subtitle: 'Introduction to cloud platforms including AWS, Azure, and Google Cloud services.', image: '/images/events/cloud2023.png'},
            {title: 'Game Dev Jam', subtitle: 'Weekend-long game development competition where teams create original games from scratch.', image: '/images/events/gamedev2023.png'},
            {title: 'Networking Night', subtitle: 'Professional networking event connecting students with IT alumni and industry professionals.', image: '/images/events/networking2023.png'},
            {title: 'Python Programming Workshop', subtitle: 'Comprehensive Python training covering fundamentals to advanced programming concepts.', image: '/images/events/python2023.png'},
            {title: 'IT Leadership Summit', subtitle: 'Conference on leadership development and professional growth in the technology sector.', image: '/images/events/leadership2023.png'}
        ]
    };

    // Function to render events based on year
    function renderEvents(year) {
        const eventsGrid = document.getElementById('events-grid');
        const events = eventsData[year] || eventsData['2025-2026']; // Default to current year
        
        // Add fade out effect
        eventsGrid.style.opacity = '0';
        
        setTimeout(() => {
            eventsGrid.innerHTML = events.map(event => `
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-200 hover:scale-105 hover:shadow-2xl h-full flex flex-col">
                    <div class="relative h-48 overflow-hidden group flex-shrink-0">
                        <img src="${event.image}" alt="${event.title}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-all duration-200"></div>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <div class="gap-3 mb-2 bg-gray-300">
                            <div class="source-container flex flex-row items-center p-2">
                                <img src="/images/spccbugle-section/facebook.svg" alt="" class="icon w-5 h-5 mr-2">
                                <span class="text-xs text-gray-500">SPCC Collection</span>
                            </div>
                        </div>
                        <div class="content-container h-full p-3 flex flex-col flex-1">
                            <div class="content-container text flex-grow">
                                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">${event.title}</h3>
                                <p class="text-gray-600 text-sm mb-4">
                                    ${event.subtitle}
                                </p>
                            </div>
                            <a href="#" class="block w-full text-center px-6 py-2.5 border-2 border-[#071E4F] text-[#071E4F] rounded-lg font-semibold text-sm hover:bg-[#071E4F] hover:text-white transition-all duration-300 transform hover:scale-105 mt-auto">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Fade in effect
            setTimeout(() => {
                eventsGrid.style.opacity = '1';
            }, 50);
        }, 300);
    }

    // Image Carousel with Year Display and Event Updates
    function initCarousel() {
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const items = document.querySelectorAll('.carousel-item');
        const yearBadge = document.getElementById('year-badge');
        let currentIndex = 0;

        function showSlide(index) {
            items.forEach((item, i) => {
                if (i === index) {
                    item.classList.remove('opacity-0');
                    item.classList.add('opacity-100', 'active');
                    // Update year badge with the current image's year
                    const year = item.getAttribute('data-year');
                    yearBadge.textContent = year;
                    
                    // Update events based on year
                    renderEvents(year);
                } else {
                    item.classList.add('opacity-0');
                    item.classList.remove('opacity-100', 'active');
                }
            });
        }

        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex - 1 + items.length) % items.length;
            showSlide(currentIndex);
        });

        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex + 1) % items.length;
            showSlide(currentIndex);
        });

        // Initialize with current year events
        const initialYear = items[0].getAttribute('data-year');
        renderEvents(initialYear);
    }

    // FAQ
    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');

        console.log('FAQ Script loaded. Found ' + faqItems.length + ' items');

        faqItems.forEach((item, index) => {
            const toggle = item.querySelector('.faq-toggle');
            const content = item.querySelector('.faq-content');
            const icon = item.querySelector('.faq-icon');

            if (!toggle || !content || !icon) return;

            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = content.style.display === 'block';

                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        const otherContent = otherItem.querySelector('.faq-content');
                        const otherIcon = otherItem.querySelector('.faq-icon');
                        if (otherContent) otherContent.style.display = 'none';
                        if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
                    }
                });

                if (isOpen) {
                    content.style.display = 'none';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.display = 'block';
                    icon.style.transform = 'rotate(45deg)';
                }
            });

            item.addEventListener('mouseenter', function() {
                item.style.backgroundColor = '#f9fafb';
                item.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';

                faqItems.forEach((otherItem, otherIndex) => {
                    if (otherIndex !== index) {
                        otherItem.style.opacity = '0.5';
                    }
                });
            });

            item.addEventListener('mouseleave', function() {
                faqItems.forEach(otherItem => {
                    otherItem.style.backgroundColor = 'white';
                    otherItem.style.boxShadow = '';
                    otherItem.style.opacity = '1';
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initCarousel();
            initFAQ();
        });
    } else {
        initCarousel();
        initFAQ();
    }
})();
</script>
    
@endsection
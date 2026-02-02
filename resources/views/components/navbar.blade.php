{{-- components/navbar.blade.php --}}
<div id="navbar" class="transition-all duration-300 ease-in-out {{ Request::is('/') || Request::is('home') ? 'relative' : 'sticky top-0 z-50' }}">
    {{-- Mobile Header Container --}}
    <div class="lg:hidden flex items-center justify-between px-4 py-2">
        {{-- Logo and Text (Left) --}}
        <a href="{{ route('homepage') }}" class="flex items-center gap-2">
            <img src="/images/spcc-logo-1.png" alt="SPCC Logo" class="h-8 w-8 object-contain">
            <div class="flex flex-col">
                <span class="font-judson text-white text-[10px] leading-tight">SYSTEMS PLUS COMPUTER COLLEGE</span>
                <span class="text-white text-[7px] tracking-wider ml-8">CALOOCAN CAMPUS</span>
            </div>
        </a>

        {{-- Hamburger Button (Right) --}}
        <button id="mobile-menu-toggle" class="p-2 text-white hover:bg-white/20 rounded transition-colors">
            <svg id="hamburger-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    {{-- Mobile Sidebar Overlay --}}
    <div id="mobile-overlay" class="lg:hidden fixed inset-0 bg-black/50 z-[45] opacity-0 invisible transition-all duration-300"></div>

    {{-- Mobile Sidebar Menu --}}
    <nav id="mobile-sidebar" class="lg:hidden fixed top-0 left-0 h-full w-72 bg-[#071E4F] z-50 transform -translate-x-full transition-transform duration-300 overflow-y-auto shadow-2xl">
        <div class="pt-20 pb-6 px-4">
            {{-- Academics Accordion --}}
            <div class="mb-2">
                <button class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between">
                    <span>Academics</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{ route('preschool') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Basic Education</a>
                    <a href="{{route('BSIT')}}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">College</a>
                </div>
            </div>

            {{-- Admissions Accordion --}}
            <div class="mb-2">
                <button class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between">
                    <span>Admissions</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{ route('admissionenrollment') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Enrollment Procedure</a>
                    <a href="{{ route('admissionrequirements') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Requirements</a>
                </div>
            </div>

            {{-- About Accordion --}}
            <div class="mb-2">
                <button class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between">
                    <span>About</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{ route('abouthistory') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">History</a>
                    <a href="{{ route('aboutmvp') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Philosophy Mission Vision</a>
                    <a href="{{ route('aboutspcchymn') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">SPCC Hymn</a>
                    <a href="/" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">School Administrators</a>
                </div>
            </div>

            {{-- Contact Accordion --}}
            <div class="mb-2">
                <button class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between">
                    <span>Contact</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{route('contactINQUIRIES')}}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Inquiries</a>
                    <a href="{{ route('contactSPCC') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Contact SPCC</a>
                </div>
            </div>

            {{-- Campus Life Accordion --}}
            <div class="mb-2">
                <button class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between">
                    <span>Campus Life</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="/campus-life/facilities" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Facilities</a>
                    <a href="/campus-life/student-organizations" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">SPCC Stories</a>
                    <a href="/campus-life/events-news" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Events & News</a>
                    <a href="{{ route('campusOrg') }}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Student Organizations</a>
                    <a href="{{route ('campusCalendar')}}" class="block text-white px-4 py-2 hover:bg-white/10 rounded transition">Campus Calendar</a>
                </div>
            </div>

            {{-- Student Portal --}}
            <a href="https://student.spcc.edu.ph/sign-in" target="_blank" rel="noopener noreferrer" class="block text-white px-4 py-3 hover:bg-white/10 rounded transition">
                <span>Student Portal</span>
            </a>
        </div>
    </nav>

    {{-- Logo Container --}}
    <div id="logo-container" class="container mx-auto transition-all duration-300 ease-in-out" style="display: flex; justify-content: center;">
        <a href="{{ route('homepage') }}" class="flex items-center transition-all duration-300 ease-in-out cursor-pointer hover:opacity-80" id="logo-content" style="gap: 1rem; padding: 0.5rem;">
            <img src="/images/spcc-logo-1.png" alt="SPCC Logo" class="object-contain transition-all duration-300 ease-in-out" id="logo-img" style="height: 4rem; width: 4rem; flex-shrink: 0;">
            <div class="flex flex-col transition-all duration-300 ease-in-out items-center" id="logo-text" style="max-width: 500px; opacity: 1; overflow: hidden; white-space: nowrap; text-align: center;">
                <span class="font-judson text-white text-[30px] transition-all duration-300 ease-in-out whitespace-nowrap">
                    SYSTEMS PLUS COMPUTER COLLEGE
                </span>
                <span class="text-white tracking-[9px] leading-[12px] text-[16px] mb-2 transition-all duration-300 ease-in-out whitespace-nowrap">CALOOCAN CAMPUS</span>
            </div>
        </a>
    </div>

    {{-- Desktop Navigation --}}
    <nav class="border-t border-b border-white text-white w-full transition-all duration-300 ease-in-out hidden lg:block" id="nav-menu" style="margin-top: 0.5rem;">
        <div class="container mx-auto py-1 flex justify-center space-x-6 gap-[42px] transition-all duration-300 ease-in-out">

            {{-- Academics Dropdown --}}
            <div class="relative group">
                <button class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Academics</span>
                    <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </button>
                <div class="absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                    <a href="{{ route('preschool') }}" class="block px-4 py-3 hover:bg-[#d5d5d5] hover:text-black transition-colors active:bg-[#848484]">
                        Basic Education
                    </a>
                    <a href="{{route('BSIT')}}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black transition-colors active:bg-[#848484] border-t-1 border-b-1 border-black">
                        College
                    </a>
                </div>
            </div>

            {{-- Admissions Dropdown --}}
            <div class="relative group">
                <button class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Admissions</span>
                    <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </button>
                <div class="absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                    <a href="{{ route('admissionenrollment') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] transition-colors">
                        Enrollment Procedure
                    </a>
                    <a href="{{ route('admissionrequirements') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                        Requirements
                    </a>
                </div>
            </div>

            {{-- About Dropdown --}}
            <div class="relative group">
                <button class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>About</span>
                    <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </button>
                <div class="absolute left-0 top-full mt-1 w-64 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                    <a href="{{ route('abouthistory') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] transition-colors">
                        History
                    </a>
                    <a href="{{ route('aboutmvp') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Philosophy Mission Vision
                    </a>
                    <a href="{{ route('aboutspcchymn') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        SPCC Hymn
                    </a>
                    <a href="/" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        School Administrators
                    </a>
                </div>
            </div>

            {{-- Contact Dropdown --}}
            <div class="relative group">
                <button class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Contact</span>
                    <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </button>
                <div class="absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                    <a href="{{route('contactINQUIRIES')}}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                        Inquiries
                    </a>
                    <a href="{{ route('contactSPCC') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Contact SPCC
                    </a>

                </div>
            </div>

            {{-- Campus Life Dropdown --}}
            <div class="relative group">
                <button class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Campus Life</span>
                    <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </button>
                <div class="absolute left-0 top-full mt-1 w-60 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                    <a href="/campus-life/facilities" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Facilities
                    </a>
                    <a href="/campus-life/student-organizations" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        SPCC Stories
                    </a>
                    <a href="/campus-life/events-news" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Events & News
                    </a>
                    <a href="{{ route('campusOrg') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Student Organizations
                    </a>
                    <a href="{{route ('campusCalendar')}}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                        Campus Calendar
                    </a>
                </div>
            </div>

            {{-- Student Portal --}}
            <a href="https://student.spcc.edu.ph/sign-in" target="_blank" rel="noopener noreferrer" class="hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
                <span>Student Portal</span>
            </a>

        </div>
    </nav>
</div>

<style>
    /* Desktop styles */
    #logo-container {
        margin-top: 0;
    }

    #logo-content {
        padding: 0.5rem;
        gap: 1rem;
    }

    #logo-img {
        height: 4rem;
        width: 4rem;
        flex-shrink: 0;
    }

    #logo-text {
        max-width: 500px;
        opacity: 1;
        overflow: hidden;
    }

    #logo-text span:last-child {
        text-align: center !important;
    }

    #nav-menu {
        margin-top: 0.5rem;
    }

    /* Scrolled state (Desktop) */
    .navbar-scrolled #logo-container {
        margin-top: 0 !important;
    }

    .navbar-scrolled #logo-content {
        padding: 0.25rem !important;
        gap: 0.5rem !important;
    }

    .navbar-scrolled #logo-img {
        height: 32px !important;
        width: 32px !important;
    }

    .navbar-scrolled #logo-text {
        max-width: 0 !important;
        opacity: 0 !important;
    }

    .navbar-scrolled #nav-menu {
        margin-top: 0 !important;
    }

    /* Mobile styles */
    @media (max-width: 1024px) {
        /* Hide the desktop logo container on mobile */
        #logo-container {
            display: none !important;
        }

        #logo-content {
            flex-direction: row !important;
            align-items: center !important;
            padding: 1rem 0.5rem !important;
            gap: 0.75rem !important;
        }

        #logo-img {
            height: 2.5rem !important;
            width: 2.5rem !important;
        }

        #logo-text {
            max-width: calc(100vw - 5rem) !important;
            text-align: left !important;
        }

        #logo-text span:first-child {
            font-size: 14px !important;
            line-height: 1.2;
            white-space: normal !important;
        }

        #logo-text span:last-child {
            font-size: 10px !important;
            letter-spacing: 2px !important;
            margin-top: 0.25rem;
            text-align: left !important;
        }

        /* Mobile scrolled state */
        .navbar-scrolled #logo-container {
            margin-top: 0 !important;
            width: 10px;
            height:40px;

        }

        .navbar-scrolled #logo-content {
            padding: 0.5rem !important;
            gap: 0.5rem !important;
        }

        .navbar-scrolled #logo-img {
            height: 1.5rem !important;
            width: 1.5rem !important;
        }

        .navbar-scrolled #logo-text span:first-child {
            font-size: 12px !important;
        }

        .navbar-scrolled #logo-text span:last-child {
            font-size: 9px !important;
            letter-spacing: 1.5px !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('navbar');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');
        const isLandingPage = window.location.pathname === '/' || window.location.pathname === '/home' || window.location.pathname === '';

        // Mobile menu toggle
        mobileMenuToggle.addEventListener('click', function() {
            const isOpen = mobileSidebar.classList.contains('translate-x-0');

            if (isOpen) {
                // Close menu
                mobileSidebar.classList.remove('translate-x-0');
                mobileSidebar.classList.add('-translate-x-full');
                mobileOverlay.classList.remove('opacity-100', 'visible');
                mobileOverlay.classList.add('opacity-0', 'invisible');
                hamburgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                document.body.style.overflow = '';
            } else {
                // Open menu
                mobileSidebar.classList.remove('-translate-x-full');
                mobileSidebar.classList.add('translate-x-0');
                mobileOverlay.classList.remove('opacity-0', 'invisible');
                mobileOverlay.classList.add('opacity-100', 'visible');
                hamburgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });

        // Close menu when clicking overlay
        mobileOverlay.addEventListener('click', function() {
            mobileSidebar.classList.remove('translate-x-0');
            mobileSidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.remove('opacity-100', 'visible');
            mobileOverlay.classList.add('opacity-0', 'invisible');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            document.body.style.overflow = '';
        });

        // Mobile dropdown functionality
        const mobileDropdownBtns = document.querySelectorAll('.mobile-dropdown-btn');
        mobileDropdownBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const arrow = this.querySelector('.mobile-dropdown-arrow');
                const isOpen = !content.classList.contains('hidden');

                if (isOpen) {
                    content.classList.add('hidden');
                    arrow.classList.remove('rotate-180');
                } else {
                    content.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                }
            });
        });

        // Close sidebar when clicking on links
        const sidebarLinks = mobileSidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileSidebar.classList.remove('translate-x-0');
                mobileSidebar.classList.add('-translate-x-full');
                mobileOverlay.classList.remove('opacity-100', 'visible');
                mobileOverlay.classList.add('opacity-0', 'invisible');
                hamburgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                document.body.style.overflow = '';
            });
        });

        // If not on landing page, apply scrolled state immediately
        if (!isLandingPage) {
            navbar.classList.add('navbar-scrolled');
            navbar.style.backgroundColor = '#071E4F';
            navbar.classList.add('shadow-lg');
        } else {
            // On landing page, use scroll listener
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                if (scrollTop > 50) {
                    navbar.classList.add('navbar-scrolled');
                    navbar.style.backgroundColor = '#071E4F';
                    navbar.classList.add('shadow-lg');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                    navbar.style.backgroundColor = 'transparent';
                    navbar.classList.remove('shadow-lg');
                }
            });
        }

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                // Close mobile menu on desktop
                mobileSidebar.classList.remove('translate-x-0');
                mobileSidebar.classList.add('-translate-x-full');
                mobileOverlay.classList.remove('opacity-100', 'visible');
                mobileOverlay.classList.add('opacity-0', 'invisible');
                hamburgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    });
</script>

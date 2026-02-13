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
        <div id="mobile-menu-toggle" class="p-2 text-white hover:bg-white/20 rounded transition-colors cursor-pointer">
            <svg id="hamburger-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
    </div>

    {{-- Mobile Sidebar Overlay --}}
    <div id="mobile-overlay" class="lg:hidden fixed inset-0 bg-black/50 z-[45] opacity-0 invisible transition-all duration-300"></div>

    {{-- Mobile Sidebar Menu --}}
    <nav id="mobile-sidebar" class="lg:hidden fixed top-0 left-0 h-full w-72 bg-[#071E4F] z-50 transform -translate-x-full transition-transform duration-300 overflow-y-auto shadow-2xl">
        <div class="pt-20 pb-6 px-4">
            {{-- Academics Accordion --}}
            <div class="mb-2">
                <div class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between cursor-pointer">
                    <span>Academics</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{ route('preschool') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Basic Education</a>
                    <a href="{{route('BSIT')}}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">College</a>
                </div>
            </div>

            {{-- Admissions Accordion --}}
            <div class="mb-2">
                <div class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between cursor-pointer">
                    <span>Admissions</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{ route('admissionenrollment') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Enrollment Procedure</a>
                    <a href="{{ route('admissionrequirements') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Requirements</a>
                </div>
            </div>

            {{-- About Accordion --}}
            <div class="mb-2">
                <div class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between cursor-pointer">
                    <span>About</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{ route('abouthistory') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">History</a>
                    <a href="{{ route('aboutmvp') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Philosophy Mission Vision</a>
                    <a href="{{ route('aboutspcchymn') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">SPCC Hymn</a>
                    {{-- <a href="/" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">School Administrators</a> --}}
                </div>
            </div>

            {{-- Contact Accordion --}}
            <div class="mb-2">
                <div class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between cursor-pointer">
                    <span>Contact</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="{{route('contactINQUIRIES')}}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Inquiries</a>
                    <a href="{{ route('contactSPCC') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Contact SPCC</a>
                </div>
            </div>

            {{-- Campus Life Accordion --}}
            <div class="mb-2">
                <div class="mobile-dropdown-btn w-full text-left text-white px-4 py-3 hover:bg-white/10 rounded transition flex items-center justify-between cursor-pointer">
                    <span>Campus Life</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="mobile-dropdown-content hidden pl-4">
                    <a href="/campus-life/facilities" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Facilities</a>
                    <a href="/campus-life/student-organizations" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">SPCC Stories</a>
                    <a href="/campus-life/events-news" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Events & News</a>
                    <a href="{{ route('campusOrg') }}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Student Organizations</a>
                    <a href="{{route ('campusCalendar')}}" class="mobile-nav-link block text-white px-4 py-2 hover:bg-white/10 rounded transition">Campus Calendar</a>
                </div>
            </div>

            {{-- Student Portal --}}
            <a href="https://student.spcc.edu.ph/sign-in" target="_blank" rel="noopener noreferrer" class="mobile-nav-link block text-white px-4 py-3 hover:bg-white/10 rounded transition">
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
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn  hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Academics</span>
                    <svg class="w-3 h-3 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('preschool') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('preschool') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">Basic Education</a>
                    <a href="{{route('BSIT')}}" class="block px-4 py-3 transition-colors {{ request()->routeIs('BSIT') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">College</a>
                </div>
            </div>

            {{-- Admissions Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Admissions</span>
                    <svg class="w-3 h-3 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('admissionenrollment') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('admissionenrollment') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">Enrollment Procedure</a>
                    <a href="{{ route('admissionrequirements') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('admissionrequirements') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Requirements</a>
                </div>
            </div>

            {{-- About Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>About</span>
                    <svg class="w-3 h-3 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-64 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('abouthistory') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('abouthistory') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">History</a>
                    <a href="{{ route('aboutmvp') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('aboutmvp') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Philosophy Mission Vision</a>
                    <a href="{{ route('aboutspcchymn') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('aboutspcchymn') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">SPCC Hymn</a>
                    {{-- <a href="/" class="block px-4 py-3 transition-colors {{ request()->routeIs('') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">School Administrators</a> --}}
                </div>
            </div>

            {{-- Contact Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Contact</span>
                    <svg class="w-3 h-3 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{route('contactINQUIRIES')}}" class="block px-4 py-3 transition-colors {{ request()->routeIs('preschool') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">Inquiries</a>
                    <a href="{{ route('contactSPCC') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('preschool') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black ">Contact SPCC</a>
                </div>
            </div>

            {{-- Campus Life Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2 cursor-pointer">
                    <span>Campus Life</span>
                    <svg class="w-3 h-3 transition-transform" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-60 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="/campus-life/facilities" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] transition-colors">Facilities</a>
                    <a href="/campus-life/student-organizations" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t border-black transition-colors">SPCC Stories</a>
                    <a href="/campus-life/events-news" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t border-black transition-colors">Events & News</a>
                    <a href="{{ route('campusOrg') }}" class="block px-4 py-3 transition-colors {{ request()->routeIs('campusOrg') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Student Organizations</a>
                    <a href="{{route ('campusCalendar')}}" class="block px-4 py-3 transition-colors {{ request()->routeIs('campusCalendar') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Campus Calendar</a>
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

    /* Desktop dropdown — JS-driven, no group-hover race condition */
    .desktop-dropdown-menu {
        pointer-events: none;
    }
    .desktop-dropdown-menu.is-open {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto;
    }
    .desktop-dropdown-btn.is-active {
        color: #EFB402;
        background-color: rgba(255,255,255,0.2);
    }
    .desktop-dropdown-btn.is-active svg {
        transform: rotate(180deg);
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

        .navbar-scrolled #logo-container {
            margin-top: 0 !important;
            width: 10px;
            height: 40px;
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
    document.addEventListener('DOMContentLoaded', function () {
        const navbar = document.getElementById('navbar');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');
        const isLandingPage = window.location.pathname === '/' || window.location.pathname === '/home' || window.location.pathname === '';

        // ==================== MOBILE MENU OPEN/CLOSE ====================
        function closeMobileSidebar() {
            mobileSidebar.classList.remove('translate-x-0');
            mobileSidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.remove('opacity-100', 'visible');
            mobileOverlay.classList.add('opacity-0', 'invisible');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            document.body.style.overflow = '';
        }

        mobileMenuToggle.addEventListener('click', function () {
            const isOpen = mobileSidebar.classList.contains('translate-x-0');
            if (isOpen) {
                closeMobileSidebar();
            } else {
                mobileSidebar.classList.remove('-translate-x-full');
                mobileSidebar.classList.add('translate-x-0');
                mobileOverlay.classList.remove('opacity-0', 'invisible');
                mobileOverlay.classList.add('opacity-100', 'visible');
                hamburgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });

        mobileOverlay.addEventListener('click', closeMobileSidebar);

        // ==================== MOBILE ACCORDION ====================
        document.querySelectorAll('.mobile-dropdown-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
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

        // ==================== MOBILE NAV LINKS ====================
        // Use mousedown so navigation fires before any layout shift from closing the sidebar
        document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
            link.addEventListener('mousedown', function () {
                closeMobileSidebar();
            });
        });

        // ==================== DESKTOP DROPDOWNS ====================
        // Replaced CSS group-hover with JS so the dropdown stays open while
        // the mouse travels from the button into the menu (no disappearing race condition).
        let activeDropdown = null;
        let closeTimer = null;

        function openDropdown(wrapper) {
            if (activeDropdown && activeDropdown !== wrapper) {
                closeDropdownImmediate(activeDropdown);
            }
            clearTimeout(closeTimer);
            const menu = wrapper.querySelector('.desktop-dropdown-menu');
            const btn  = wrapper.querySelector('.desktop-dropdown-btn');
            menu.classList.add('is-open');
            btn.classList.add('is-active');
            activeDropdown = wrapper;
        }

        function scheduleClose(wrapper) {
            clearTimeout(closeTimer);
            closeTimer = setTimeout(function () {
                closeDropdownImmediate(wrapper);
            }, 120); // small delay so mouse can travel button → menu
        }

        function closeDropdownImmediate(wrapper) {
            const menu = wrapper.querySelector('.desktop-dropdown-menu');
            const btn  = wrapper.querySelector('.desktop-dropdown-btn');
            menu.classList.remove('is-open');
            btn.classList.remove('is-active');
            if (activeDropdown === wrapper) activeDropdown = null;
        }

        document.querySelectorAll('.desktop-dropdown').forEach(function (wrapper) {
            wrapper.addEventListener('mouseenter', function () { openDropdown(wrapper); });
            wrapper.addEventListener('mouseleave', function () { scheduleClose(wrapper); });

            // Button click also toggles (for keyboard / touch on desktop)
            wrapper.querySelector('.desktop-dropdown-btn').addEventListener('click', function () {
                const menu = wrapper.querySelector('.desktop-dropdown-menu');
                if (menu.classList.contains('is-open')) {
                    closeDropdownImmediate(wrapper);
                } else {
                    openDropdown(wrapper);
                }
            });
        });

        // Close desktop dropdowns when clicking anywhere outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.desktop-dropdown')) {
                document.querySelectorAll('.desktop-dropdown').forEach(function (wrapper) {
                    closeDropdownImmediate(wrapper);
                });
            }
        });

        // ==================== SCROLL / STICKY BEHAVIOUR ====================
        if (!isLandingPage) {
            navbar.classList.add('navbar-scrolled');
            navbar.style.backgroundColor = '#071E4F';
            navbar.classList.add('shadow-lg');
        } else {
            window.addEventListener('scroll', function () {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                if (scrollTop > 150) {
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

        // ==================== RESIZE ====================
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                closeMobileSidebar();
            }
        });
    });
</script>

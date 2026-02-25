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

    {{-- Mobile Sidebar Overlay
         FIX: Added pointer-events-none by default so it NEVER blocks clicks when hidden.
         JS will toggle pointer-events-auto only when truly open. --}}
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-[45] opacity-0 invisible pointer-events-none transition-all duration-300"></div>

    {{-- Mobile Sidebar Panel --}}
    <nav id="mobile-sidebar" class="fixed top-0 left-0 h-full bg-[#071E4F] z-[9999] transform -translate-x-full transition-transform duration-300 overflow-y-auto shadow-2xl" style="width: 200px; min-width: 200px; max-width: 200px;">

        {{-- Top Logo --}}
        <div class="flex justify-center items-center py-6 border-b border-white/20">
            <a href="{{ route('homepage') }}">
                <img src="/images/spcc-logo-1.png" alt="SPCC Logo" class="h-12 w-12 object-contain">
            </a>
        </div>

        {{-- Nav Items --}}
        <div class="pt-4 pb-6">

            {{-- Academics Accordion --}}
            <div class="mobile-accordion-item">
                <button type="button" class="mobile-dropdown-btn w-full text-white px-4 py-3 hover:text-[#EFB402] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>Academics</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform duration-300 flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden text-sm bg-[#0D182F] w-full">
                    <a href="{{ route('preschool') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Basic Education</a>
                    <a href="{{ route('BSIT') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">College</a>
                </div>
            </div>

            {{-- Admissions Accordion --}}
            <div class="mobile-accordion-item">
                <button type="button" class="mobile-dropdown-btn w-full text-white px-4 py-3 hover:text-[#EFB402] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>Admissions</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform duration-300 flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden text-sm bg-[#0D182F] w-full">
                    <a href="{{ route('admissionenrollment') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Enrollment Procedure</a>
                    <a href="{{ route('admissionrequirements') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Requirements</a>
                </div>
            </div>

            {{-- About Accordion --}}
            <div class="mobile-accordion-item">
                <button type="button" class="mobile-dropdown-btn w-full text-white px-4 py-3 hover:text-[#EFB402] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>About</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform duration-300 flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden text-sm bg-[#0D182F] w-full">
                    <a href="{{ route('abouthistory') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">History</a>
                    <a href="{{ route('aboutmvp') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Mission, Vision, Core Values</a>
                    <a href="{{ route('aboutspcchymn') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">SPCC Hymn</a>
                </div>
            </div>

            {{-- Contact Accordion --}}
            <div class="mobile-accordion-item">
                <button type="button" class="mobile-dropdown-btn w-full text-white px-4 py-3 hover:text-[#EFB402] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>Contact</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform duration-300 flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden text-sm bg-[#0D182F] w-full">
                    <a href="{{ route('contactINQUIRIES') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Inquiries</a>
                    <a href="{{ route('contactSPCC') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Contact SPCC</a>
                </div>
            </div>

            {{-- Campus Life Accordion --}}
            <div class="mobile-accordion-item">
                <button type="button" class="mobile-dropdown-btn w-full text-white px-4 py-3 hover:text-[#EFB402] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>Campus Life</span>
                    <svg class="mobile-dropdown-arrow w-4 h-4 transition-transform duration-300 flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-content hidden text-sm bg-[#0D182F] w-full">
                    <a href="#" onclick="handleFacilitiesClick(event)"
   class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">
   Facilities
</a>
                    {{-- <a href="/campus-life/student-organizations" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">SPCC Stories</a> --}}
                    {{-- <a href="/campus-life/events-news" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Events & News</a> --}}
                    <a href="{{ route('campusOrg') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Student Organizations</a>
                    <a href="{{ route('campusCalendar') }}" class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">Campus Calendar</a>
                </div>
            </div>

            {{-- Student Portal --}}
            <div class="mobile-accordion-item">
                <a href="https://student.spcc.edu.ph/sign-in" target="_blank" rel="noopener noreferrer"
                   class="mobile-nav-link block text-white text-center px-4 py-3 hover:text-[#EFB402] transition-colors">
                    Student Portal
                </a>
            </div>

        </div>
    </nav>

    {{-- Logo Container --}}
    <div id="logo-container" class="container mx-auto transition-all duration-300 ease-in-out" style="display: flex; justify-content: center;">
        <a href="{{ route('homepage') }}" class="flex items-center transition-all duration-300 ease-in-out cursor-pointer hover:opacity-80" id="logo-content" style="gap: 1.25rem; padding: 0.75rem;">
            <img src="/images/spcc-logo-1.png" alt="SPCC Logo" class="object-contain transition-all duration-300 ease-in-out" id="logo-img">
            <div class="flex flex-col transition-all duration-300 ease-in-out items-center" id="logo-text" style="max-width: 700px; opacity: 1; overflow: hidden; white-space: nowrap; text-align: center;">
                <span class="font-judson text-white transition-all duration-300 ease-in-out whitespace-nowrap" id="logo-title">
                    SYSTEMS PLUS COMPUTER COLLEGE
                </span>
                <span class="text-white leading-[14px] mb-2 transition-all duration-300 ease-in-out whitespace-nowrap" id="logo-subtitle">CALOOCAN CAMPUS</span>
            </div>
        </a>
    </div>

    {{-- Desktop Navigation --}}
    <nav class="border-t border-b border-white text-white w-full transition-all duration-300 ease-in-out hidden lg:block" id="nav-menu">
        <div class="container mx-auto flex justify-center space-x-6 gap-[42px] transition-all duration-300 ease-in-out" id="nav-inner">
            {{-- Academics Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[14px] cursor-pointer" id="nav-link-style">
                    <span>Academics</span>
                    <svg class="w-4 h-4 transition-transform flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-64 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('preschool') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('preschool') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">Basic Education</a>
                    <a href="{{ route('BSIT') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('BSIT') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">College</a>
                </div>
            </div>

            {{-- Admissions Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[14px] cursor-pointer">
                    <span>Admissions</span>
                    <svg class="w-4 h-4 transition-transform flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-64 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('admissionenrollment') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('admissionenrollment') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">Enrollment Procedure</a>
                    <a href="{{ route('admissionrequirements') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('admissionrequirements') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Requirements</a>
                </div>
            </div>

            {{-- About Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[14px] cursor-pointer">
                    <span>About</span>
                    <svg class="w-4 h-4 transition-transform flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-72 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('abouthistory') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('abouthistory') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">History</a>
                    <a href="{{ route('aboutmvp') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('aboutmvp') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Mission, Vision, Core Values</a>
                    <a href="{{ route('aboutspcchymn') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('aboutspcchymn') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">SPCC Hymn</a>
                </div>
            </div>

            {{-- Contact Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[14px] cursor-pointer">
                    <span>Contact</span>
                    <svg class="w-4 h-4 transition-transform flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-64 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="{{ route('contactINQUIRIES') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('contactINQUIRIES') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }}">Inquiries</a>
                    <a href="{{ route('contactSPCC') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('contactSPCC') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Contact SPCC</a>
                </div>
            </div>

            {{-- Campus Life Dropdown --}}
            <div class="desktop-dropdown relative">
                <div class="desktop-dropdown-btn hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[14px] cursor-pointer">
                    <span>Campus Life</span>
                    <svg class="w-4 h-4 transition-transform flex-shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="desktop-dropdown-menu absolute left-0 top-full mt-1 w-68 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible transition-all duration-200 z-50">
                    <a href="#" onclick="handleFacilitiesClick(event)"
   class="block px-5 py-4 text-base hover:bg-[#D5D5D5] hover:text-black transition-colors">
   Facilities
</a>
                    {{-- <a href="/campus-life/student-organizations" class="block px-5 py-4 text-base hover:bg-[#D5D5D5] hover:text-black border-t border-black transition-colors">SPCC Stories</a> --}}
                    {{-- <a href="/campus-life/events-news" class="block px-5 py-4 text-base hover:bg-[#D5D5D5] hover:text-black border-t border-black transition-colors">Events & News</a> --}}
                    <a href="{{ route('campusOrg') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('campusOrg') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Student Organizations</a>
                    <a href="{{ route('campusCalendar') }}" class="block px-5 py-4 text-base transition-colors {{ request()->routeIs('campusCalendar') ? 'bg-[#848484]' : 'hover:text-black hover:bg-[#d5d5d5]' }} border-t border-black">Campus Calendar</a>
                </div>
            </div>

            {{-- Student Portal --}}
            <a href="https://student.spcc.edu.ph/sign-in" target="_blank" rel="noopener noreferrer" class="hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[14px]">
                <span>Student Portal</span>
            </a>

        </div>
    </nav>
</div>

<style>
    /* ── Desktop base — reduced sizes (1024px+, covers 14" laptops) ── */
    #logo-container { margin-top: 0; }
    #logo-content   { padding: 0.3rem; }
    #logo-img       { height: 3.5rem; width: 3.5rem; flex-shrink: 0; }
    #logo-text      { max-width: 400px; opacity: 1; overflow: hidden; }
    #logo-text span:last-child { text-align: center !important; }
    #nav-menu       { margin-top: 0.3rem; }

    #logo-title    { font-size: 20px; }
    #logo-subtitle { font-size: 11px; letter-spacing: 6px; }

    #nav-inner .desktop-dropdown-btn,
    #nav-inner > a {
        font-size: 14px;
        padding-top: 8px;
        padding-bottom: 8px;
        padding-left: 10px;
        padding-right: 10px;
    }
    #nav-inner .desktop-dropdown-btn svg { width: 12px; height: 12px; }

    /* ── Medium-large desktop (1440px+) ── */
    @media (min-width: 1440px) {
        #logo-img       { height: 5rem !important; width: 5rem !important; }
        #logo-title     { font-size: 34px !important; }
        #logo-subtitle  { font-size: 18px !important; letter-spacing: 10px !important; }
        #logo-content   { gap: 1.1rem !important; padding: 0.6rem !important; }
        #logo-text      { max-width: 600px !important; }
        #nav-inner .desktop-dropdown-btn,
        #nav-inner > a {
            font-size: 16px !important;
            padding-top: 11px !important;
            padding-bottom: 11px !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
        #nav-inner .desktop-dropdown-btn svg { width: 15px !important; height: 15px !important; }
        #nav-menu { margin-top: 0.65rem !important; }
    }

    /* ── Large desktop (1920px+) ── */
    @media (min-width: 1920px) {
        #logo-img       { height: 6rem !important; width: 6rem !important; }
        #logo-title     { font-size: 36px !important; }
        #logo-subtitle  { font-size: 20px !important; letter-spacing: 12px !important; }
        #logo-content   { gap: 1.75rem !important; padding: 1rem !important; }
        #logo-text      { max-width: 700px !important; }
        #nav-inner .desktop-dropdown-btn,
        #nav-inner > a {
            font-size: 20px !important;
            padding-top: 18px !important;
            padding-bottom: 18px !important;
            padding-left: 36px !important;
            padding-right: 36px !important;
        }
        #nav-inner .desktop-dropdown-btn svg { width: 20px !important; height: 20px !important; }
        #nav-menu { margin-top: 1rem !important; }
    }

    /* Desktop dropdown — JS-driven */
    .desktop-dropdown-menu { pointer-events: none; }
    .desktop-dropdown-menu.is-open {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto;
    }
    .desktop-dropdown-btn.is-active {
        color: #EFB402;
        background-color: rgba(255,255,255,0.2);
    }
    .desktop-dropdown-btn.is-active svg { transform: rotate(180deg); }

    /* ── Desktop scrolled ── */
    .navbar-scrolled #logo-container { margin-top: 0 !important; }
    .navbar-scrolled #logo-content   { padding: 0.25rem !important; gap: 0.5rem !important; }
    .navbar-scrolled #logo-img       { height: 32px !important; width: 32px !important; }
    .navbar-scrolled #logo-text      { max-width: 0 !important; opacity: 0 !important; }
    .navbar-scrolled #nav-menu       { margin-top: 0 !important; }
    .navbar-scrolled #nav-inner .desktop-dropdown-btn,
    .navbar-scrolled #nav-inner > a {
        font-size: 16px !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    @media (min-width: 1920px) {
        .navbar-scrolled #logo-img      { height: 72px !important; width: 72px !important; }
        .navbar-scrolled #logo-content  { padding: 0.6rem !important; gap: 1.25rem !important; }
        .navbar-scrolled #logo-text     { max-width: 0 !important; opacity: 0 !important; }
        .navbar-scrolled #nav-inner .desktop-dropdown-btn,
        .navbar-scrolled #nav-inner > a {
            font-size: 20px !important;
            padding-top: 18px !important;
            padding-bottom: 18px !important;
            padding-left: 22px !important;
            padding-right: 22px !important;
        }
        .navbar-scrolled #nav-inner .desktop-dropdown-btn svg { width: 18px !important; height: 18px !important; }
        .navbar-scrolled #nav-menu { margin-top: 0 !important; }
    }

    /* Mobile accordion: yellow text when open */
    .mobile-dropdown-btn.is-open { color: #EFB402; }
    .mobile-dropdown-btn.is-open svg { transform: rotate(180deg); }

    .mobile-dropdown-content {
        width: 100%;
        box-sizing: border-box;
    }

    /* ── Mobile (<1024px) overrides ── */
    @media (max-width: 1024px) {
        #logo-container { display: none !important; }
        #logo-content {
            flex-direction: row !important;
            align-items: center !important;
            padding: 1rem 0.5rem !important;
            gap: 0.75rem !important;
        }
        #logo-img { height: 2.5rem !important; width: 2.5rem !important; }
        #logo-text {
            max-width: calc(100vw - 5rem) !important;
            text-align: left !important;
        }
        #logo-title    { font-size: 14px !important; line-height: 1.2; white-space: normal !important; }
        #logo-subtitle { font-size: 10px !important; letter-spacing: 2px !important; margin-top: 0.25rem; text-align: left !important; }

        .navbar-scrolled #logo-container { margin-top: 0 !important; }
        .navbar-scrolled #logo-content   { padding: 0.5rem !important; gap: 0.5rem !important; }
        .navbar-scrolled #logo-img       { height: 1.5rem !important; width: 1.5rem !important; }
        .navbar-scrolled #logo-title     { font-size: 12px !important; }
        .navbar-scrolled #logo-subtitle  { font-size: 9px !important; letter-spacing: 1.5px !important; }
    }

    /* ─────────────────────────────────────────────
       FIX: Overlay must NEVER intercept clicks
       when the sidebar is closed.
       pointer-events-none is the default state.
       JS adds/removes pointer-events-auto only
       when the sidebar is actually open.
    ───────────────────────────────────────────── */
    #mobile-overlay {
        pointer-events: none !important;
    }
    #mobile-overlay.is-open {
        pointer-events: auto !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navbar           = document.getElementById('navbar');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileSidebar    = document.getElementById('mobile-sidebar');
        const mobileOverlay    = document.getElementById('mobile-overlay');
        const hamburgerIcon    = document.getElementById('hamburger-icon');
        const closeIcon        = document.getElementById('close-icon');
        const isLandingPage    = ['/', '/home', ''].includes(window.location.pathname);

        // ── MOBILE MENU OPEN / CLOSE ──────────────────────────────────────

        function closeMobileSidebar() {
            mobileSidebar.classList.remove('translate-x-0');
            mobileSidebar.classList.add('-translate-x-full');

            // FIX 1: Remove is-open so pointer-events-none kicks in immediately
            mobileOverlay.classList.remove('opacity-100', 'visible', 'is-open');
            mobileOverlay.classList.add('opacity-0', 'invisible');

            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');

            // FIX 2: Always restore scroll — never leave body locked
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }

        mobileMenuToggle.addEventListener('click', function () {
            const isOpen = mobileSidebar.classList.contains('translate-x-0');
            if (isOpen) {
                closeMobileSidebar();
            } else {
                mobileSidebar.classList.remove('-translate-x-full');
                mobileSidebar.classList.add('translate-x-0');

                // FIX 3: Add is-open class to activate pointer-events on overlay
                mobileOverlay.classList.remove('opacity-0', 'invisible');
                mobileOverlay.classList.add('opacity-100', 'visible', 'is-open');

                hamburgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });

        mobileOverlay.addEventListener('click', closeMobileSidebar);

        // ── MOBILE ACCORDION ─────────────────────────────────────────────
        document.querySelectorAll('.mobile-dropdown-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const content = this.nextElementSibling;
                const isOpen  = !content.classList.contains('hidden');

                document.querySelectorAll('.mobile-dropdown-content').forEach(function (el) {
                    if (el !== content) {
                        el.classList.add('hidden');
                        const sibBtn = el.previousElementSibling;
                        if (sibBtn) sibBtn.classList.remove('is-open');
                    }
                });

                if (isOpen) {
                    content.classList.add('hidden');
                    this.classList.remove('is-open');
                } else {
                    content.classList.remove('hidden');
                    this.classList.add('is-open');
                }
            });
        });

        // ── MOBILE NAV LINKS — close sidebar on tap ───────────────────────
        document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
            link.addEventListener('mousedown', closeMobileSidebar);
        });

        // ── DESKTOP DROPDOWNS ─────────────────────────────────────────────
        let activeDropdown = null;
        let closeTimer     = null;

        function openDropdown(wrapper) {
            if (activeDropdown && activeDropdown !== wrapper) closeDropdownImmediate(activeDropdown);
            clearTimeout(closeTimer);
            wrapper.querySelector('.desktop-dropdown-menu').classList.add('is-open');
            wrapper.querySelector('.desktop-dropdown-btn').classList.add('is-active');
            activeDropdown = wrapper;
        }

        function scheduleClose(wrapper) {
            clearTimeout(closeTimer);
            closeTimer = setTimeout(function () { closeDropdownImmediate(wrapper); }, 120);
        }

        function closeDropdownImmediate(wrapper) {
            wrapper.querySelector('.desktop-dropdown-menu').classList.remove('is-open');
            wrapper.querySelector('.desktop-dropdown-btn').classList.remove('is-active');
            if (activeDropdown === wrapper) activeDropdown = null;
        }

        document.querySelectorAll('.desktop-dropdown').forEach(function (wrapper) {
            wrapper.addEventListener('mouseenter', function () { openDropdown(wrapper); });
            wrapper.addEventListener('mouseleave', function () { scheduleClose(wrapper); });
            wrapper.querySelector('.desktop-dropdown-btn').addEventListener('click', function () {
                wrapper.querySelector('.desktop-dropdown-menu').classList.contains('is-open')
                    ? closeDropdownImmediate(wrapper)
                    : openDropdown(wrapper);
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.desktop-dropdown')) {
                document.querySelectorAll('.desktop-dropdown').forEach(closeDropdownImmediate);
            }
        });

        // ── SCROLL / STICKY ───────────────────────────────────────────────
        if (!isLandingPage) {
            navbar.classList.add('navbar-scrolled');
            navbar.style.backgroundColor = '#071E4F';
            navbar.classList.add('shadow-lg');
        } else {
            window.addEventListener('scroll', function () {
                const scrolled = (window.pageYOffset || document.documentElement.scrollTop) > 150;
                navbar.classList.toggle('navbar-scrolled', scrolled);
                navbar.classList.toggle('shadow-lg', scrolled);
                navbar.style.backgroundColor = scrolled ? '#071E4F' : 'transparent';
            });
        }

        // ── RESIZE — FIX 4: always fully reset when crossing lg breakpoint ──
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                // Force close everything and unlock the page
                closeMobileSidebar();

                // Belt-and-suspenders: ensure overlay can never block desktop clicks
                mobileOverlay.style.pointerEvents = 'none';
                mobileOverlay.style.opacity       = '0';
                mobileOverlay.style.visibility    = 'hidden';
            }
        });
                    // ── Facilities click handler ──────────────────────────────────────
        window.handleFacilitiesClick = function(e) {
            e.preventDefault();
            closeMobileSidebar();
            document.querySelectorAll('.desktop-dropdown').forEach(closeDropdownImmediate);

            // ✅ Check pathname instead of element — reliable way to detect homepage
            const isHomepage = window.location.pathname === '/' || window.location.pathname === '/home';

            if (isHomepage) {
                // Homepage — scroll to section
                const facilitiesSection = document.getElementById('facilities');
                document.documentElement.style.scrollSnapType = 'none';
                const top = facilitiesSection.getBoundingClientRect().top + window.pageYOffset;
                window.scrollTo({ top: top, behavior: 'smooth' });
                setTimeout(function() {
                    document.documentElement.style.scrollSnapType = '';
                }, 800);
            } else {
                // Other pages — open modal directly
                openFacilitiesModal();
            }
        };
    });
    
</script>
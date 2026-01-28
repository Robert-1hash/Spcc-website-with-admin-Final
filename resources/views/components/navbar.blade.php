{{-- components/navbar.blade.php --}}
<div id="navbar" class="transition-all duration-300 ease-in-out {{ Request::is('/') || Request::is('home') ? 'relative' : 'sticky top-0 z-50' }}">
    <div id="logo-container" class="container mx-auto flex justify-center transition-all duration-300 ease-in-out w-[510px] mt-4">
        <a href="{{ route('homepage') }}" class="flex items-center space-x-4 p-2 transition-all duration-300 ease-in-out cursor-pointer hover:opacity-80" id="logo-content">
            <img src="/images/spcc-logo-1.png" alt="SPCC Logo" class="h-16 w-16 object-contain transition-all duration-300 ease-in-out" id="logo-img">
            <div class="flex flex-col transition-all duration-300 ease-in-out" id="logo-text" style="transition: max-width 0.3s ease, opacity 0.3s ease;">
                <span class="school-name text-[30px] text-gray-800 transition-all duration-300 ease-in-out whitespace-nowrap">
                    SYSTEMS PLUS COMPUTER COLLEGE
                </span>
                <span class="campus mb-2 transition-all duration-300 ease-in-out whitespace-nowrap">
                    CALOOCAN CAMPUS
                </span>
            </div>
        </a>
    </div>

    <nav class="border-t border-b border-white text-white w-full mt-2 transition-all duration-300 ease-in-out" id="nav-menu">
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
                    <a href="" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black transition-colors active:bg-[#848484] border-t-1 border-b-1 border-black">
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
                    <a href="/about/campus-tour" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                        Campus Tour (Virtual)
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
                    <a href="/contact/faqs" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        FAQs
                    </a>
                    <a href="{{ route('contactSPCC') }}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Contact SPCC
                    </a>
                    <a href="{{route('contactINQUIRIES')}}" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                        Feedback/Inquiries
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
                        Student Organizations
                    </a>
                    <a href="/campus-life/events-news" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Events & News
                    </a>
                    <a href="/campus-life/campus-calendar" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                        Campus Calendar
                    </a>
                    <a href="/campus-life/spcc-stories" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                        SPCC Stories
                    </a>
                </div>
            </div>

            {{-- Student Portal --}}
            <a href="https://student.spcc.edu.ph/sign-in"    target="_blank" rel="noopener noreferrer" class="hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
                <span>Student Portal</span>
            </a>

        </div>
    </nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('navbar');
        const logoContainer = document.getElementById('logo-container');
        const logoContent = document.getElementById('logo-content');
        const logoImg = document.getElementById('logo-img');
        const logoText = document.getElementById('logo-text');
        const navMenu = document.getElementById('nav-menu');
        const schoolName = document.querySelector('.school-name');
        const campus = document.querySelector('.campus');

        // Check if we're on the landing page or another page
        const isLandingPage = window.location.pathname === '/' || window.location.pathname === '/home' || window.location.pathname === '';

        // Function to apply scrolled state
        function applyScrolledState() {
            navbar.style.backgroundColor = '#071E4F';
            navbar.classList.add('shadow-lg');

            logoContainer.style.marginTop = '0';
            logoContainer.style.width = 'fit-content';
            logoContainer.style.padding = '0';
            logoContainer.style.border = 'none';
            logoContainer.style.background = 'transparent';
            logoContainer.style.boxShadow = 'none';
            logoContainer.style.borderRadius = '0';

            logoContent.style.padding = '0';
            logoContent.style.gap = '0';
            logoContent.style.justifyContent = 'center';

            logoImg.style.height = '32px';
            logoImg.style.width = '32px';

            logoText.style.maxWidth = '0';
            logoText.style.opacity = '0';
            logoText.style.overflow = 'hidden';

            navMenu.style.marginTop = '0';
        }

        // Function to apply default state
        function applyDefaultState() {
            navbar.style.backgroundColor = 'transparent';
            navbar.classList.remove('shadow-lg');

            logoContainer.style.marginTop = '1rem';
            logoContainer.style.width = '510px';

            logoContent.style.padding = '0.5rem';
            logoContent.style.justifyContent = 'flex-start';
            logoContent.style.gap = '1rem';

            logoImg.style.height = '4rem';
            logoImg.style.width = '4rem';

            logoText.style.maxWidth = '500px';
            logoText.style.opacity = '1';
            logoText.style.overflow = 'visible';

            navMenu.style.marginTop = '0.5rem';
        }

        // If not on landing page, apply scrolled state immediately
        if (!isLandingPage) {
            applyScrolledState();
        } else {
            // On landing page, use scroll listener
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                if (scrollTop > 50) {
                    applyScrolledState();
                } else {
                    applyDefaultState();
                }
            });
        }
    });
</script>

<div id="navbar" class="transition-all duration-300 ease-in-out">
    <div id="logo-container" class="container mx-auto flex justify-center transition-all duration-300 ease-in-out w-[510px] border-2 border-white/10 rounded-[28px] backdrop-blur-sm bg-white/2 shadow-xl mt-4">
        <div class="flex items-center space-x-4 p-2 transition-all duration-300 ease-in-out" id="logo-content">
            <img src="/images/spcc-logo-1.png" alt="SPCC Logo" class="h-13 w-13 object-contain transition-all duration-300 ease-in-out" id="logo-img">
            <div class="flex flex-col transition-all duration-300 ease-in-out" id="logo-text" style="transition: max-width 0.3s ease, opacity 0.3s ease;">
                <span class="school-name text-[27px] text-gray-800 transition-all duration-300 ease-in-out whitespace-nowrap">
                    SYSTEMS PLUS COMPUTER COLLEGE
                </span>
                <span class="campus mb-2 transition-all duration-300 ease-in-out whitespace-nowrap">
                    CALOOCAN CAMPUS
                </span>
            </div>
        </div>
    </div>

    <nav class="border-t border-b border-white text-white w-full mt-2 transition-all duration-300 ease-in-out" id="nav-menu">
    <div class="container mx-auto py-1 flex justify-center space-x-6 gap-[42px] transition-all duration-300 ease-in-out">

        {{-- Academics Dropdown --}}
        <div class="relative group">
            <a href="#" class="group-hover:text-[#EFB402] group-hover:bg-white/20
           transition flex items-center space-x-1 px-[10px] py-2">
                <span>Academics</span>
                <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                </svg>
            </a>
            <div class="absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <a href="/academics/basic-education" class="block px-4 py-3 hover:bg-[#d5d5d5] hover:text-black transition-colors active:bg-[#848484]">
                    Basic Education
                </a>
                <a href="/academics/college" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black transition-colors active:bg-[#848484] border-t-1 border-b-1  border-black">
                    College
                </a>
            </div>
        </div>

        {{-- Admissions Dropdown --}}
        <div class="relative group">
            <a href="#" class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
                <span>Admissions</span>
                <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                </svg>
            </a>
            <div class="absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <a href="/admissions/enrollment-procedure" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] transition-colors">
                    Enrollment Procedure
                </a>
                <a href="/admissions/requirements" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                    Requirements
                </a>
            </div>
        </div>

        {{-- About Dropdown --}}
        <div class="relative group">
            <a href="#" class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
                <span>About</span>
                <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                </svg>
            </a>
            <div class="absolute left-0 top-full mt-1 w-64 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <a href="/about/history" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] transition-colors">
                    History
                </a>
                <a href="/about/philosophy-mission-vision" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                    Philosophy Mission Vision
                </a>
                <a href="/about/spcc-hymn" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1  border-black transition-colors">
                    SPCC Hymn
                </a>
                <a href="/about/school-administrators" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                    School Administrators
                </a>
                <a href="/about/campus-tour" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                    Campus Tour (Virtual)
                </a>
            </div>
        </div>

        {{-- Contact Dropdown --}}
        <div class="relative group">
            <a href="#" class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
                <span>Contact</span>
                <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                </svg>
            </a>
            <div class="absolute left-0 top-full mt-1 w-56 bg-white text-black shadow-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <a href="/contact/faqs" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                    FAQs
                </a>
                <a href="/contact/spcc" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-black transition-colors">
                    Contact SPCC
                </a>
                <a href="/contact/feedback" class="block px-4 py-3 hover:bg-[#D5D5D5] hover:text-black active:bg-[#848484] border-t-1 border-b-1 border-black transition-colors">
                    Feedback/Inquiries
                </a>
            </div>
        </div>

        {{-- Campus Life Dropdown --}}
        <div class="relative group">
            <a href="#" class="group-hover:text-[#EFB402] group-hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
                <span>Campus Life</span>
                <svg class="w-3 h-3 transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                </svg>
            </a>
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
        <a href="/student-portal" class="hover:text-[#EFB402] hover:bg-white/20 transition flex items-center space-x-1 px-[10px] py-2">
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
        

        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > 50) {
    navbar.style.backgroundColor = '#071E4F';
    navbar.classList.add('shadow-lg');

    // SHRINK CONTAINER TO LOGO SIZE
    logoContainer.style.marginTop = '0';
    logoContainer.style.width = 'fit-content';
    logoContainer.style.padding = '0';
    logoContainer.style.border = 'none';
    logoContainer.style.background = 'transparent';
    logoContainer.style.boxShadow = 'none';
    logoContainer.style.borderRadius = '0';

    // CENTER LOGO
    logoContent.style.padding = '0';
    logoContent.style.gap = '0';
    logoContent.style.justifyContent = 'center';

    // SMALL LOGO
    logoImg.style.height = '32px';
    logoImg.style.width = '32px';

    // HIDE TEXT
    logoText.style.maxWidth = '0';
    logoText.style.opacity = '0';
    logoText.style.overflow = 'hidden';

    navMenu.style.marginTop = '0';


            } else {
                navbar.style.backgroundColor = 'transparent';
                navbar.classList.remove('shadow-lg');

                logoContainer.style.marginTop = '1rem';
                logoContainer.style.width = '510px';
                logoContainer.style.border = '2px solid rgba(255, 255, 255, 0.1)';
                logoContainer.style.background = 'rgba(255, 255, 255, 0.02)';
                logoContainer.style.backdropFilter = 'blur(4px)';
                logoContainer.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)';
                logoContainer.style.borderRadius = '28px';

                logoContent.style.padding = '0.5rem';
                logoContent.style.justifyContent = 'flex-start';
                logoContent.style.gap = '1rem';

                logoImg.style.height = '3rem';
                logoImg.style.width = '3rem';

                // Show text
                logoText.style.maxWidth = '500px';
                logoText.style.opacity = '1';
                logoText.style.overflow = 'visible';

                navMenu.style.marginTop = '0.5rem';
            }
        });
    });
</script>

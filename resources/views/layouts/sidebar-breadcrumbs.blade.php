<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'Page')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Force mobile layout on small screens */
        @media (max-width: 767px) {
            .desktop-sidebar {
                display: none !important;
            }
            .desktop-spacer {
                display: none !important;
            }
        }

        /* Prevent horizontal scroll */
        body, html {
            overflow-x: hidden;
            max-width: 100vw;
        }
    </style>
</head>

<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">

    {{-- Sticky Navbar --}}
    <div class="flex-shrink-0 z-50">
        @include('components.navbar')
    </div>

    {{-- Sticky Breadcrumbs --}}
    <div class="flex-shrink-0 z-40 bg-[#E2E2E2] border-b px-4 md:px-6 lg:px-8 py-2">
        <nav class="text-xs text-gray-600 flex items-center space-x-1 overflow-x-auto whitespace-nowrap">
            @yield('breadcrumbs')
        </nav>
    </div>

    {{-- Outer scroll container: everything below navbar+breadcrumbs scrolls together --}}
    <div class="flex-1 min-h-0 overflow-y-auto overflow-x-hidden flex flex-col">

        {{-- Middle row: spacers + sidebar + content --}}
        <div class="flex flex-1">

            {{-- Left Spacer - Desktop Only --}}
            <div class="desktop-spacer hidden lg:block w-12 xl:w-24 border-r border-black bg-white flex-shrink-0"></div>

            {{-- Desktop Sidebar - sticky within the scroll container --}}
            <aside class="desktop-sidebar hidden md:block w-[180px] lg:w-[200px] bg-[#E2E2E2] flex-shrink-0 self-start sticky top-0 z-30">
                @include('components.sidebaracademics.sidebar')
            </aside>

            {{-- Content Area --}}
            <div class="flex-1 min-w-0 w-full">
                <main class="w-full px-4 sm:px-6 md:px-8 py-4 md:py-6 border-l border-black">
                    <div class="w-full max-w-full">
                        @yield('content')
                    </div>
                </main>
            </div>

            {{-- Right Spacer - Desktop Only --}}
            <div class="desktop-spacer hidden lg:block w-12 xl:w-24 border-l border-black bg-white flex-shrink-0"></div>

        </div>

        {{-- Footer - full width, spans sidebar + content --}}
        <div class="w-full flex-shrink-0">
            @include('components.footer')
        </div>

    </div>

    {{-- Mobile Menu Button - ONLY VISIBLE ON MOBILE --}}
    <button
        onclick="openMobileSidebar()"
        id="mobile-menu-btn"
        type="button"
        class="md:hidden fixed bottom-4 right-4 bg-blue-600 text-white p-4 rounded-full shadow-2xl hover:bg-blue-700 active:bg-blue-800 transition-all active:scale-90 z-[9999]"
        aria-label="Open menu"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    {{-- Mobile Sidebar Overlay --}}
    <div
        id="mobile-sidebar-backdrop"
        class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-[9998] hidden"
        onclick="closeMobileSidebar()"
    ></div>

    {{-- Mobile Sidebar Panel --}}
    <div
        id="mobile-sidebar-panel"
        class="md:hidden fixed left-0 top-0 bottom-0 w-64 sm:w-72 max-w-[85vw] bg-[#E2E2E2] shadow-2xl z-[9999] transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto"
    >
        <div class="p-4">
            {{-- Close Button --}}
            <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-400">
                <h2 class="text-lg font-bold text-gray-800">Menu</h2>
                <button
                    onclick="closeMobileSidebar()"
                    type="button"
                    class="text-gray-600 hover:text-gray-900 p-2 hover:bg-gray-300 rounded-lg transition"
                    aria-label="Close menu"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- Sidebar Navigation Content --}}
            <nav class="space-y-0">
                @php
                    $shsActiveMobile = request()->routeIs(['ABM','STEM','HUMSS','ICT','HE','GAS']);
                    $collegePrograms = [
                        'BSIT' => 'BSIT',
                        'BSBA' => 'BSBA',
                        'BSHM' => 'BSHM',
                        'BSTM' => 'BSTM'
                    ];
                @endphp

                {{-- Basic Education --}}
                <div class="bg-[#2C2C2C] px-4 py-2 border-b border-black">
                    <span class="text-sm font-medium text-white">Basic Education</span>
                </div>

                <a href="{{ route('preschool') }}"
                   class="block px-4 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs('preschool') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200 active:bg-gray-300' }}">
                    Pre-school
                </a>

                <a href="{{ route('elementary') }}"
                   class="block px-4 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs('elementary') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200 active:bg-gray-300' }}">
                    Elementary
                </a>

                <a href="{{ route('highschool') }}"
                   class="block px-4 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs('highschool') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200 active:bg-gray-300' }}">
                    Junior High School
                </a>

                {{-- Senior High School Dropdown --}}
                <button
                    type="button"
                    onclick="toggleMobileSHS(event)"
                    class="w-full px-4 py-2 text-left text-sm border-b border-black flex items-center justify-between transition {{ $shsActiveMobile ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200 active:bg-gray-300' }}"
                >
                    <span class="text-gray-800">Senior High School</span>
                    <svg
                        id="mobile-shs-arrow"
                        class="w-4 h-4 transition-transform duration-300 flex-shrink-0 {{ $shsActiveMobile ? 'rotate-180' : '' }}"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>

                <div id="mobile-shs-menu" class="{{ $shsActiveMobile ? 'block' : 'hidden' }} bg-white">
                    @foreach (['ABM','STEM','HUMSS','ICT','HE','GAS'] as $strand)
                        <a href="{{ route($strand) }}"
                           class="block px-6 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs($strand) ? 'bg-[#B5B3B3] font-bold' : 'bg-[#E4E4E4] hover:bg-gray-200 active:bg-gray-300' }}">
                            {{ $strand }}
                        </a>
                    @endforeach
                </div>

                {{-- College --}}
                <div class="bg-[#2C2C2C] px-4 py-2 border-b border-black">
                    <span class="text-sm font-medium text-white">College</span>
                </div>

                @foreach ($collegePrograms as $route => $label)
                    <a href="{{ route($route) }}"
                       class="block px-4 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs($route) ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200 active:bg-gray-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        (function() {
            'use strict';

            let sidebarOpen = false;

            // Open mobile sidebar
            window.openMobileSidebar = function() {
                console.log('Opening mobile sidebar');
                const backdrop = document.getElementById('mobile-sidebar-backdrop');
                const panel = document.getElementById('mobile-sidebar-panel');

                if (backdrop && panel) {
                    backdrop.classList.remove('hidden');
                    setTimeout(() => {
                        panel.classList.remove('-translate-x-full');
                        sidebarOpen = true;
                    }, 10);
                    document.body.style.overflow = 'hidden';
                }
            };

            // Close mobile sidebar
            window.closeMobileSidebar = function() {
                console.log('Closing mobile sidebar');
                const backdrop = document.getElementById('mobile-sidebar-backdrop');
                const panel = document.getElementById('mobile-sidebar-panel');

                if (panel) {
                    panel.classList.add('-translate-x-full');
                    setTimeout(() => {
                        if (backdrop) backdrop.classList.add('hidden');
                        document.body.style.overflow = '';
                        sidebarOpen = false;
                    }, 300);
                }
            };

            // Toggle mobile SHS dropdown
            window.toggleMobileSHS = function(event) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                const menu = document.getElementById('mobile-shs-menu');
                const arrow = document.getElementById('mobile-shs-arrow');

                if (menu && arrow) {
                    const isHidden = menu.classList.contains('hidden');

                    if (isHidden) {
                        menu.classList.remove('hidden');
                        menu.classList.add('block');
                        arrow.classList.add('rotate-180');
                    } else {
                        menu.classList.add('hidden');
                        menu.classList.remove('block');
                        arrow.classList.remove('rotate-180');
                    }
                }
            };

            // Auto-close sidebar when clicking navigation links
            document.addEventListener('click', function(e) {
                const panel = document.getElementById('mobile-sidebar-panel');
                if (sidebarOpen && panel && e.target.tagName === 'A' && panel.contains(e.target)) {
                    setTimeout(() => {
                        window.closeMobileSidebar();
                    }, 200);
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebarOpen) {
                    window.closeMobileSidebar();
                }
            });

            // Ensure correct layout on window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    // Desktop - ensure sidebar is closed and body can scroll
                    window.closeMobileSidebar();
                    document.body.style.overflow = '';
                }
            });

            console.log('Mobile responsive layout initialized');
        })();
    </script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'Page')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media (max-width: 767px) {
            .desktop-sidebar { display: none !important; }
            .desktop-spacer  { display: none !important; }
        }

        body, html {
            overflow-x: hidden;
            max-width: 100vw;
        }

        @media (max-width: 767px) {
            .mobile-bottom-nav-spacer {
                height: 48px;
                flex-shrink: 0;
            }
        }

        /* Dropdown trays */
        .mob-tray {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            opacity: 0;
        }
        .mob-tray.open {
            max-height: 80vh;
            overflow-y: auto;
            opacity: 1;
        }
    </style>
</head>

<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">

    {{-- Sticky Navbar --}}
    <div class="flex-shrink-0 z-50">
        @include('components.navbar')
    </div>

    {{-- Sticky Breadcrumbs --}}
    <div class="flex-shrink-0 z-40 bg-[#E2E2E2] border-b px-4 md:px-6 lg:px-24 py-2">
        <nav class="text-xs text-gray-600 flex items-center space-x-1 overflow-x-auto whitespace-nowrap">
            @yield('breadcrumbs')
        </nav>
    </div>

    {{-- Outer scroll container --}}
    <div class="flex-1 min-h-0 overflow-y-auto overflow-x-hidden flex flex-col">

        {{-- Middle row --}}
        <div class="flex flex-1">

            {{-- Left Spacer --}}
            <div class="desktop-spacer hidden lg:block w-12 xl:w-24 border-r border-black bg-white flex-shrink-0"></div>

            {{-- Desktop Sidebar --}}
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
                <div class="mobile-bottom-nav-spacer md:hidden"></div>
            </div>

            {{-- Right Spacer --}}
            <div class="desktop-spacer hidden lg:block w-12 xl:w-24 border-l border-black bg-white flex-shrink-0"></div>

        </div>

        {{-- Footer --}}
        <div class="w-full flex-shrink-0 md:block">
            @include('components.footer')
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- MOBILE BOTTOM DROPDOWNS                                       --}}
    {{-- ============================================================ --}}
    @php
        $shsActive      = request()->routeIs(['ABM','STEM','HUMSS','ICT','HE','GAS']);
        $collegeRoutes  = ['BSIT'=>'BSIT','BSBA'=>'BSBA','BSHM'=>'BSHM','BSTM'=>'BSTM'];
        $collegeActive  = request()->routeIs(array_keys($collegeRoutes));
    @endphp

    {{-- ── Basic Education Tray ── --}}
    <div id="basic-ed-tray" class="mob-tray fixed left-0 bottom-[48px] z-[9996] bg-[#2C2C2C] border-t border-gray-600" style="width: 50%;">

        {{-- Pre-school --}}
        <a href="{{ route('preschool') }}"
           class="flex items-center justify-center px-4 py-3 text-sm border-b border-gray-600 transition
                  {{ request()->routeIs('preschool') ? 'bg-[#B5B3B3] text-gray-900 font-bold' : 'text-white hover:bg-white/10' }}">
            Pre-school
        </a>

        {{-- Elementary --}}
        <a href="{{ route('elementary') }}"
           class="flex items-center justify-center px-4 py-3 text-sm border-b border-gray-600 transition
                  {{ request()->routeIs('elementary') ? 'bg-[#B5B3B3] text-gray-900 font-bold' : 'text-white hover:bg-white/10' }}">
            Elementary
        </a>

        {{-- Junior High School --}}
        <a href="{{ route('highschool') }}"
           class="flex items-center justify-center px-4 py-3 text-sm border-b border-gray-600 transition
                  {{ request()->routeIs('highschool') ? 'bg-[#B5B3B3] text-gray-900 font-bold' : 'text-white hover:bg-white/10' }}">
            Junior High School
        </a>

        {{-- Senior High School sub-accordion --}}
        <button
            type="button"
            id="shs-sub-btn"
            onclick="toggleShsSub()"
            class="w-full flex items-center justify-center gap-2 px-4 py-3 text-sm border-b border-gray-600 transition
                   {{ $shsActive ? 'bg-[#B5B3B3] text-gray-900 font-bold' : 'text-white hover:bg-white/10' }}"
        >
            Senior High School
            <svg id="shs-sub-arrow" class="w-3 h-3 transition-transform duration-300 flex-shrink-0 {{ $shsActive ? 'rotate-180' : '' }}"
                 viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>

        {{-- SHS Strands --}}
        <div id="shs-sub-menu" class="{{ $shsActive ? 'block' : 'hidden' }} bg-[#1a1a1a]">
            @foreach (['ABM','STEM','HUMSS','ICT','HE','GAS'] as $strand)
                <a href="{{ route($strand) }}"
                   class="flex items-center justify-center px-4 py-2.5 text-sm border-b border-gray-700 transition
                          {{ request()->routeIs($strand) ? 'bg-[#B5B3B3] text-gray-900 font-bold' : 'text-gray-300 hover:bg-white/10' }}">
                    {{ $strand }}
                </a>
            @endforeach
        </div>

    </div>

    {{-- ── College Tray ── --}}
    <div id="college-tray" class="mob-tray fixed right-0 bottom-[48px] z-[9995] bg-[#1a1a2e] border-t border-gray-700" style="width: 50%;">
        @foreach ($collegeRoutes as $route => $label)
            <a href="{{ route($route) }}"
               class="flex items-center justify-center px-4 py-3 text-sm border-b border-gray-700 transition
                      {{ request()->routeIs($route) ? 'bg-[#B5B3B3] text-gray-900 font-bold' : 'text-white hover:bg-white/10' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- ── Bottom Tab Bar ── --}}
    <div class="md:hidden fixed bottom-0 left-0 right-0 z-[9999] flex h-12 border-t border-black">

        {{-- Basic Education Tab --}}
        <button
            type="button"
            id="basic-ed-tab"
            onclick="toggleTray('basic-ed')"
            class="flex-1 flex items-center justify-center gap-1.5 text-xs font-semibold transition border-r border-gray-600
                   {{ request()->routeIs(['preschool','elementary','highschool','ABM','STEM','HUMSS','ICT','HE','GAS'])
                       ? 'bg-[#B5B3B3] text-gray-900'
                       : 'bg-[#2C2C2C] text-white hover:bg-[#3a3a3a]' }}"
        >
            Basic Education
            <svg id="basic-ed-tab-arrow" class="w-3 h-3 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>

        {{-- College Tab --}}
        <button
            type="button"
            id="college-tab"
            onclick="toggleTray('college')"
            class="flex-1 flex items-center justify-center gap-1.5 text-xs font-semibold transition
                   {{ $collegeActive
                       ? 'bg-[#B5B3B3] text-gray-900'
                       : 'bg-[#1a1a2e] text-white hover:bg-[#252540]' }}"
        >College
            <svg id="college-tab-arrow" class="w-3 h-3 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>

    </div>
@include('components.facilities-modal')
    <script>
        (function () {
            'use strict';

            let openTray   = null; // 'basic-ed' | 'college' | null
            let shsSubOpen = {{ $shsActive ? 'true' : 'false' }};

            // ── Toggle main tray ─────────────────────────────────────────
            window.toggleTray = function (name) {
                const tray  = document.getElementById(name + '-tray');
                const arrow = document.getElementById(name + '-tab-arrow');

                if (!tray) return;

                if (openTray === name) {
                    // Close current
                    tray.classList.remove('open');
                    if (arrow) arrow.style.transform = 'rotate(0deg)';
                    openTray = null;
                } else {
                    // Close whichever is open first
                    if (openTray) {
                        const prev      = document.getElementById(openTray + '-tray');
                        const prevArrow = document.getElementById(openTray + '-tab-arrow');
                        if (prev)      prev.classList.remove('open');
                        if (prevArrow) prevArrow.style.transform = 'rotate(0deg)';
                    }
                    tray.classList.add('open');
                    if (arrow) arrow.style.transform = 'rotate(180deg)';
                    openTray = name;
                }
            };

            // ── Toggle SHS sub-accordion ─────────────────────────────────
            window.toggleShsSub = function () {
                const menu  = document.getElementById('shs-sub-menu');
                const arrow = document.getElementById('shs-sub-arrow');
                if (!menu) return;

                shsSubOpen = !shsSubOpen;

                if (shsSubOpen) {
                    menu.classList.remove('hidden');
                    if (arrow) arrow.classList.add('rotate-180');
                } else {
                    menu.classList.add('hidden');
                    if (arrow) arrow.classList.remove('rotate-180');
                }
            };

            // ── Close trays when a link inside is tapped ─────────────────
            document.addEventListener('DOMContentLoaded', function () {
                ['basic-ed-tray', 'college-tray'].forEach(function (id) {
                    const tray = document.getElementById(id);
                    if (!tray) return;
                    tray.querySelectorAll('a').forEach(function (link) {
                        link.addEventListener('click', function () {
                            tray.classList.remove('open');
                            const name  = id.replace('-tray', '');
                            const arrow = document.getElementById(name + '-tab-arrow');
                            if (arrow) arrow.style.transform = 'rotate(0deg)';
                            openTray = null;
                        });
                    });
                });
            });

            // ── Close on resize to desktop ────────────────────────────────
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 768) {
                    ['basic-ed-tray', 'college-tray'].forEach(function (id) {
                        const tray = document.getElementById(id);
                        if (tray) tray.classList.remove('open');
                    });
                    openTray = null;
                }
            });

        })();
    </script>

</body>
</html>

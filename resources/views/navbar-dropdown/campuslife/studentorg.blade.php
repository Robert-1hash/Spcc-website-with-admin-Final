@extends('layouts.breadcrumbs')

@section('title', 'Student Organization')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Campus Life</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Student Organization</span>
@endsection

@section('content')
    <div class="bg-white min-h-screen pb-32">
        <x-sub-page-header title="Student Organization" />
        
        <div class="org-page-container">
            <!-- Organizations Header -->
            <div class="text-center org-header-gap">
                <h2 class="font-poppins org-main-title font-bold text-black">Organizations in SPCC Caloocan Campus</h2>
                <div class="border-t-2 border-[#000000] org-divider-gap"></div>
            </div>

            <!-- ITSA Section -->
            <div class="org-section-gap">
                <div class="bg-yellow-400 font-judson text-black font-bold org-org-title px-20 py-3 inline-block">
                    ITSA
                </div>
                <div class="rounded-b rounded-tr shadow-lg overflow-hidden">
                    <div class="bg-gray-300 relative overflow-hidden org-carousel" id="carousel-itsa">
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:1;">
                            <img src="/images/studentorg/itsa/itsa1.jpg" alt="ITSA 1" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/itsa/mm1.jpg" alt="ITSA 2" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/itsa/itsa2.jpg" alt="ITSA 3" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/itsa/mm2.jpg" alt="ITSA 4" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent pointer-events-none" style="z-index:20;"></div>
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 carousel-dots" style="z-index:30;">
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:#FBBF24;"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Council Section -->
            <div class="org-section-gap">
                <div class="bg-yellow-400 font-judson text-black font-bold org-org-title px-20 py-3 inline-block">
                    Student Council
                </div>
                <div class="rounded-b rounded-tr shadow-lg overflow-hidden">
                    <div class="bg-gray-300 relative overflow-hidden org-carousel" id="carousel-council">
                        <div class="carousel-slide absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out" style="z-index:1;">
                            <img src="/images/studentorg/council1.png" alt="Student Council 1" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/council2.png" alt="Student Council 2" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/council3.png" alt="Student Council 3" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/council4.png" alt="Student Council 4" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent pointer-events-none" style="z-index:20;"></div>
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 carousel-dots" style="z-index:30;">
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:#FBBF24;"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panteras Section -->
            <div class="org-section-gap">
                <div class="bg-yellow-400 font-judson text-black font-bold org-org-title px-20 py-3 inline-block">
                    Panteras
                </div>
                <div class="rounded-b rounded-tr shadow-lg overflow-hidden">
                    <div class="bg-gray-300 relative overflow-hidden org-carousel" id="carousel-panteras">
                        <div class="carousel-slide absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out" style="z-index:1;">
                            <img src="/images/studentorg/panteras/panteras1.png" alt="Panteras 1" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="carousel-slide absolute inset-0 opacity-100 blur-none transition-all duration-700 ease-in-out" style="z-index:0;">
                            <img src="/images/studentorg/panteras/panteras2.png" alt="Panteras 2" class="w-full h-full object-cover object-center">
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent pointer-events-none" style="z-index:20;"></div>
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 carousel-dots" style="z-index:30;">
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:#FBBF24;"></span>
                            <span class="dot w-3 h-3 rounded-full shadow" style="background:rgba(255,255,255,0.6);"></span>
                        </div>
                    </div>
                </div>
            </div>

        {{-- FAQ Section --}}
        <div class="faq-container">
            <div class="org-faq-inner">
                @php
                $contactFaqs = [
                    ['title' => 'Question 1', 'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.'],
                    ['title' => 'Question 2', 'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
                    ['title' => 'Question 3', 'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
                    ['title' => 'Question 4', 'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
                    ['title' => 'Question 5', 'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
                ];
                @endphp
                <x-faq-section :questions="$contactFaqs" helpLink="/contact" helpButtonText="Contact us">
                    Do you have more questions? Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.
                </x-faq-section>
            </div>
        </div>
    </div>

    <script>
    (function () {
        'use strict';

        function initCarousel(containerId) {
            var container = document.getElementById(containerId);
            if (!container) return;

            var slides = container.querySelectorAll('.carousel-slide');
            var dots   = container.querySelectorAll('.dot');
            if (slides.length <= 1) return;

            var current = 0;

            function goTo(nextIndex) {
                var previous = current;
                current = nextIndex % slides.length;

                // 1. Prepare the next slide (Fade in + Unblur)
                slides[current].style.zIndex = '10';
                slides[current].classList.remove('opacity-0', 'blur-md');
                slides[current].classList.add('opacity-100', 'blur-none');

                // 2. Start hiding the previous slide (Fade out + Blur)
                slides[previous].classList.remove('blur-none');
                slides[previous].classList.add('blur-md');
                // Note: We keep opacity-100 on the previous slide for a moment 
                // so the blur is visible during the transition.

                // 3. Update Dots
                dots[previous].style.background = 'rgba(255,255,255,0.6)';
                dots[current].style.background = '#FBBF24';

                // 4. Cleanup after 700ms
                setTimeout(function () {
                    slides[previous].style.zIndex = '0';
                    slides[previous].classList.remove('opacity-100');
                    slides[previous].classList.add('opacity-0');
                    
                    slides[current].style.zIndex = '1';
                }, 700); 
            }

            setInterval(function () {
                goTo(current + 1);
            }, 3000); // Increased to 3s so users can actually see the image
        }

        function boot() {
            initCarousel('carousel-itsa');
            initCarousel('carousel-council');
            initCarousel('carousel-panteras');

            /* ── FAQ ── */
            var faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(function (item, index) {
                var toggle  = item.querySelector('.faq-toggle');
                var content = item.querySelector('.faq-content');
                var icon    = item.querySelector('.faq-icon');

                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var isOpen = content.style.display === 'block';
                    faqItems.forEach(function (other) {
                        other.querySelector('.faq-content').style.display = 'none';
                        other.querySelector('.faq-icon').style.transform   = 'rotate(0deg)';
                    });
                    if (!isOpen) {
                        content.style.display = 'block';
                        icon.style.transform  = 'rotate(45deg)';
                    }
                });

                item.addEventListener('mouseenter', function () {
                    item.style.backgroundColor = '#f9fafb';
                    item.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1),0 2px 4px -1px rgba(0,0,0,0.06)';
                    faqItems.forEach(function (o, i) { if (i !== index) o.style.opacity = '0.5'; });
                });
                item.addEventListener('mouseleave', function () {
                    faqItems.forEach(function (o) {
                        o.style.backgroundColor = 'white';
                        o.style.boxShadow = '';
                        o.style.opacity = '1';
                    });
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', boot);
        } else {
            boot();
        }
    })();
    </script>

<style>
    /* ═══════════════════════════════════════════════════
       FLUID STUDENT ORGANIZATION — 14" → 24" + mobile
       Only sizing tokens. All content/JS/colors untouched.
    ═══════════════════════════════════════════════════ */

    /* ── Outer container ── */
    .org-page-container {
        width: 90%;
        max-width: clamp(640px, 88vw, 1400px);
        margin-left: auto;
        margin-right: auto;
        padding-top:    clamp(1.5rem, 2.5vw, 3rem);
        padding-bottom: clamp(2rem, 4vw, 5rem);
    }

    /* ── Header spacing ── */
    .org-header-gap  { margin-bottom: clamp(1.5rem, 2.5vw, 2rem); }
    .org-divider-gap { margin-top:    clamp(1.5rem, 2.5vw, 2rem); }

    /* ── "Organizations in SPCC…" title
         fluid: 1.75rem (mobile) → 3rem (24") ── */
    .org-main-title {
        font-size: clamp(1.75rem, 3.5vw, 3rem);
        line-height: 1.2;
    }

    /* ── Section gap between each org block ── */
    .org-section-gap {
        margin-bottom: clamp(2rem, 3.5vw, 3rem);
    }

    /* ── "ITSA" / "Student Council" / "Panteras" label
         fluid: 1.5rem (mobile) → 3.75rem (24")
         Also shrink the fixed px-20 padding on small screens ── */
    .org-org-title {
        font-size: clamp(1.5rem, 4vw, 3.75rem);
        padding-left:  clamp(1rem, 5vw, 5rem);
        padding-right: clamp(1rem, 5vw, 5rem);
    }

    /* ── CAROUSEL HEIGHT
         This is the critical mobile fix.
         Replaces the hard-coded style="height:520px" on each carousel div.
         fluid: 200px (phone) → 520px (14") → 600px (24")
    ── */
    .org-carousel {
        height: clamp(200px, 40vw, 600px) !important;
    }

    /* ── FAQ wrapper ── */
    .org-faq-inner {
        max-width: clamp(500px, 90%, 960px);
        margin-left: auto;
        margin-right: auto;
    }

    /* ── FAQ item hover (matches other pages) ── */
    .faq-item {
        background-color: white;
        border-radius: 0.5rem;
        margin-bottom: clamp(0.5rem, 1vw, 1rem);
        transition: background-color .2s, box-shadow .2s, opacity .2s;
    }
</style>

@endsection
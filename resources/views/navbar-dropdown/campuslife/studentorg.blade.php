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
        
        <div class="max-w-6xl mx-auto py-12 px-4">
            <!-- Organizations Header -->
            <div class="text-center mb-8">
                <h2 class="font-poppins text-5xl font-bold text-black">Organizations in SPCC Caloocan Campus</h2>
                <div class="border-t-2 border-[#000000] mt-8"></div>
            </div>

            <!-- ITSA Section -->
            <div class="mb-8 relative">
                <div class="bg-yellow-400 font-judson text-black font-bold text-6xl px-20 py-3 inline-block relative z-10">
                    ITSA
                </div>
                <div class="rounded shadow -mt-4 overflow-hidden">
                    <div class="h-96 bg-gray-300 flex items-center justify-center relative">
                        <img src="/images/studentorg/itsa.png" alt="ITSA">
                <a href="{{route ('infoitsa')}}" class="absolute bottom-6 right-6 bg-white px-15 py-4 rounded-xl shadow-xl hover:bg-gray-50 font-extrabold text-black tracking-tight transition-all inline-block">
                    Read More
                    </a>
                    </div>
                </div>
            </div>

            <!-- Student Council Section -->
            <div class="mb-8 relative">
                <div class="bg-yellow-400 font-judson text-black font-bold text-6xl px-20 py-3 inline-block relative z-10">
                    Student Council
                </div>
                <div class="rounded shadow -mt-4 overflow-hidden">
                    <div class="h-96 bg-gray-300 flex items-center justify-center relative">
                        <span class="text-gray-600 text-xl">Student Council Image</span>
                <a href="/your-target-page" class="absolute bottom-6 right-6 bg-white px-15 py-4 rounded-xl shadow-xl hover:bg-gray-50 font-extrabold text-black tracking-tight transition-all inline-block">
                  Read More
                </a>
                    </div>
                </div>
            </div>

            <!-- Panteras Section -->
            <div class="mb-12 relative">
                <div class="bg-yellow-400 font-judson text-black font-bold text-6xl px-20 py-3 inline-block relative z-10">
                    Panteras
                </div>
                <div class="rounded shadow -mt-4 overflow-hidden">
                    <div class="h-96 bg-gray-300 flex items-center justify-center relative">
                        <img src="/images/studentorg/panteras.png" alt="PANTERAS">
                       <a href="/your-target-page" class="absolute bottom-6 right-6 bg-white px-15 py-4 rounded-xl shadow-xl hover:bg-gray-50 font-extrabold text-black tracking-tight transition-all inline-block">
                        Read More
                        </a>
                    </div>
                </div>
            </div>
        {{-- FAQ Section - Separate Container --}}
        <div class="faq-container"> {{-- Adjust background, margin, etc. here --}}
            <div class="max-w-5xl mx-auto"> {{-- Adjust padding here: py-16, px-6, etc. --}}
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

    <script>
(function() {
    'use strict';

    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');

        console.log('FAQ Script loaded. Found ' + faqItems.length + ' items');

        faqItems.forEach((item, index) => {
            const toggle = item.querySelector('.faq-toggle');
            const content = item.querySelector('.faq-content');
            const icon = item.querySelector('.faq-icon');

            // Click to toggle
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = content.style.display === 'block';

                // Close all other FAQs
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        const otherContent = otherItem.querySelector('.faq-content');
                        const otherIcon = otherItem.querySelector('.faq-icon');
                        otherContent.style.display = 'none';
                        otherIcon.style.transform = 'rotate(0deg)';
                    }
                });

                // Toggle current FAQ
                if (isOpen) {
                    content.style.display = 'none';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.display = 'block';
                    icon.style.transform = 'rotate(45deg)';
                }
            });

            // Hover effects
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
        document.addEventListener('DOMContentLoaded', initFAQ);
    } else {
        initFAQ();
    }
})();
</script>
    
@endsection
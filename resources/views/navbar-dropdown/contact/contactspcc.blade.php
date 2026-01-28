@extends('layouts.breadcrumbs')

@section('title', 'Contacts')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Contact</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Contact</span>
@endsection


@section('content')
    <div class="bg-white min-h-screen pb-32">
        <x-sub-page-header title="CONTACTS" />
        
        <div class="max-w-7xl mx-auto px-12 py-12">
            {{-- Contact Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                {{-- Registrar's Office --}}
                <div class="border border-gray-300">
                    <div class="bg-[#0a1628] text-white py-6 px-8 text-center">
                        <h3 class="font-poppins text-lg">Registrar's Office</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-10 space-y-3">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-lg text-gray-600">@spcc.edu.ph</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="font-poppins text-lg font-semibold text-gray-700">Cellphone Number:</span>
                            </div>
                            <p class="font-poppins text-lg text-gray-600">0999 228 1095</p>
                        </div>
                    </div>
                </div>

                {{-- Payment concerns --}}
                <div class="border border-gray-300">
                    <div class="bg-[#0a1628] text-white py-6 px-8 text-center">
                        <h3 class="font-poppins text-lg">Payment concerns</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-10 space-y-3">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-lg text-gray-600">accountingoffice@spcc.edu.ph</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="font-poppins text-lg font-semibold text-gray-700">Cellphone Number:</span>
                            </div>
                            <p class="font-poppins text-lg text-gray-600">0999 228 1094</p>
                        </div>
                    </div>
                </div>

                {{-- General Inquiries --}}
                <div class="border border-gray-300">
                    <div class="bg-[#0a1628] text-white py-6 px-8 text-center">
                        <h3 class="font-poppins text-lg">General Inquiries</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-10">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-lg text-gray-600">cares@spcc.edu.ph</p>
                        </div>
                    </div>
                </div>

                {{-- Student Portal and ID Concerns --}}
                <div class="border border-gray-300">
                    <div class="bg-[#0a1628] text-white py-6 px-8 text-center">
                        <h3 class="font-poppins text-lg">Student Portal and ID Concerns</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-10">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-lg text-gray-600">studentportal@spcc.edu.ph</p>
                        </div>
                    </div>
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
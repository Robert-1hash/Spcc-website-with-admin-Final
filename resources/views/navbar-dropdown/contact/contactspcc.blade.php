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
    <div class="bg-white min-h-screen pb-16 sm:pb-24 lg:pb-32">
        <x-sub-page-header title="CONTACTS" />
        
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 md:px-8 lg:px-12 py-6 sm:py-8 lg:py-12">
            {{-- Contact Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
                
                {{-- Registrar's Office --}}
                <div class="border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-[#0a1628] text-white py-4 sm:py-5 md:py-6 px-4 sm:px-6 md:px-8 text-center">
                        <h3 class="font-poppins text-base sm:text-lg">Registrar's Office</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-4 sm:p-6 md:p-8 lg:p-10 space-y-3 sm:space-y-4">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-sm sm:text-base md:text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-sm sm:text-base md:text-lg text-gray-600 break-words">@spcc.edu.ph</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="font-poppins text-sm sm:text-base md:text-lg font-semibold text-gray-700">Cellphone Number:</span>
                            </div>
                            <p class="font-poppins text-sm sm:text-base md:text-lg text-gray-600">0999 228 1095</p>
                        </div>
                    </div>
                </div>

                {{-- Payment concerns --}}
                <div class="border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-[#0a1628] text-white py-4 sm:py-5 md:py-6 px-4 sm:px-6 md:px-8 text-center">
                        <h3 class="font-poppins text-base sm:text-lg">Payment concerns</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-4 sm:p-6 md:p-8 lg:p-10 space-y-3 sm:space-y-4">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-sm sm:text-base md:text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-sm sm:text-base md:text-lg text-gray-600 break-words">accountingoffice@spcc.edu.ph</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="font-poppins text-sm sm:text-base md:text-lg font-semibold text-gray-700">Cellphone Number:</span>
                            </div>
                            <p class="font-poppins text-sm sm:text-base md:text-lg text-gray-600">0999 228 1094</p>
                        </div>
                    </div>
                </div>

                {{-- General Inquiries --}}
                <div class="border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-[#0a1628] text-white py-4 sm:py-5 md:py-6 px-4 sm:px-6 md:px-8 text-center">
                        <h3 class="font-poppins text-base sm:text-lg">General Inquiries</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-4 sm:p-6 md:p-8 lg:p-10">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-sm sm:text-base md:text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-sm sm:text-base md:text-lg text-gray-600 break-words">cares@spcc.edu.ph</p>
                        </div>
                    </div>
                </div>

                {{-- Student Portal and ID Concerns --}}
                <div class="border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-[#0a1628] text-white py-4 sm:py-5 md:py-6 px-4 sm:px-6 md:px-8 text-center">
                        <h3 class="font-poppins text-base sm:text-lg">Student Portal and ID Concerns</h3>
                    </div>
                    <div class="bg-[#D9D9D9] p-4 sm:p-6 md:p-8 lg:p-10">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins text-sm sm:text-base md:text-lg font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins text-sm sm:text-base md:text-lg text-gray-600 break-words">studentportal@spcc.edu.ph</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- FAQ Section - Separate Container --}}
        <div class="faq-container px-4 sm:px-6">
            <div class="max-w-5xl mx-auto">
                @php
                $enrollmentFaqs = [
                    [
                        'title' => 'What documents do I need for enrollment?',
                        'answer' => 'You need a filled-up application form, report card with LRN, good moral certificate, PSA birth certificate, 2x2 ID pictures, and a long brown envelope.'
                    ],
                    [
                        'title' => 'When is the enrollment period?',
                        'answer' => 'Enrollment period typically runs from March to June for the upcoming school year. Please check our announcements for specific dates.'
                    ],
                    [
                        'title' => 'Can I enroll online?',
                        'answer' => 'Yes! You can register online through our enrollment portal. After registration, you will need to submit the required documents.'
                    ],
                    [
                        'title' => 'What are the payment options?',
                        'answer' => 'We accept cash, check, and online payments. Installment plans are also available for qualified students.'
                    ],
                    [
                        'title' => 'How do I know if I am accepted?',
                        'answer' => 'You will receive an email confirmation and acceptance letter within 3-5 business days after submitting your complete requirements.'
                    ]
                ];
                @endphp

                <x-faq-section :questions="$enrollmentFaqs" helpLink="/contact" helpButtonText="Contact Us">
                    Need assistance with your enrollment? Our admissions team is here to help you through every step of the process.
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
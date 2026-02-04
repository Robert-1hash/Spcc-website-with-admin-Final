@extends('layouts.breadcrumbs')
@section('title', 'Mission & Vision')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">About</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Mission & Vision</span>
@endsection


@section('content')
<div class="bg-white min-h-screen pb-16 sm:pb-24 lg:pb-32">
    <x-sub-page-header title="MISSION & VISION"/>
    <div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-12">
        {{-- Mission & Vision Section --}}
        <div class="mb-12 sm:mb-16">
            {{-- Vision --}}
            <div class="bg-[#071E4F] text-white p-6 sm:p-10 lg:p-14 mb-4 sm:mb-6 text-center rounded">
                <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                    {{-- Eye Icon --}}
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                    <h2 class="font-judson text-2xl sm:text-3xl font-bold tracking-wide">VISION</h2>
                </div>
                <p class="font-poppins text-sm sm:text-base leading-relaxed max-w-2xl mx-auto">
                    A leading and globally competitive institution of learning through service and innovation.
                </p>
            </div>

            {{-- Mission --}}
            <div class="bg-[#071E4F] text-white p-6 sm:p-10 lg:p-14 text-center rounded">
                <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                    {{-- Target/Bullseye Icon --}}
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm0-6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                    </svg>
                    <h2 class="font-judson text-2xl sm:text-3xl font-bold tracking-wide">MISSION</h2>
                </div>
                <p class="font-poppins text-sm sm:text-base leading-relaxed max-w-2xl mx-auto">
                    Systems Plus Computer College is committed to provide liberal, quality, transformative, and relevant education towards the holistic development of all stakeholders through excellence in instruction, research and extension services.
                </p>
            </div>
        </div>

        {{-- Divider Line --}}
        <div class="border-t border-gray-400 mb-8 sm:mb-12"></div>

        {{-- Core Values Section --}}
        <div class="mb-12 sm:mb-16">
            <h2 class="font-poppins text-3xl sm:text-4xl lg:text-5xl text-gray-800 mb-6 sm:mb-8">CORE VALUES</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                {{-- Service --}}
                <div class="bg-[#071E4F] text-white p-6 sm:p-10 lg:p-12 text-center rounded">
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        {{-- Heart/Hand Icon --}}
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <h3 class="font-judson text-xl sm:text-2xl tracking-wide">SERVICE</h3>
                    </div>
                    <p class="font-poppins text-sm sm:text-base leading-relaxed">
                        Engage in school activities, community partnership, outreach endeavors, and social.
                    </p>
                </div>

                {{-- Professionalism --}}
                <div class="bg-[#071E4F] text-white p-6 sm:p-10 lg:p-12 text-center rounded">
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        {{-- Briefcase Icon --}}
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/>
                        </svg>
                        <h3 class="font-judson text-xl sm:text-2xl tracking-wide">PROFESSIONALISM</h3>
                    </div>
                    <p class="font-poppins text-sm sm:text-base leading-relaxed">
                        Demonstrate and assume responsibility of action.
                    </p>
                </div>

                {{-- Competence --}}
                <div class="bg-[#071E4F] text-white p-6 sm:p-10 lg:p-12 text-center rounded">
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        {{-- Checkmark Icon --}}
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                        </svg>
                        <h3 class="font-judson text-xl sm:text-2xl tracking-wide">COMPETENCE</h3>
                    </div>
                    <p class="font-poppins text-sm sm:text-base leading-relaxed">
                        Develop and pursue high standards of quality and superior performance.
                    </p>
                </div>

                {{-- Fellowship --}}
                <div class="bg-[#071E4F] text-white p-6 sm:p-10 lg:p-12 text-center rounded">
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        {{-- People/Group Icon --}}
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                        <h3 class="font-judson text-xl sm:text-2xl tracking-wide">FELLOWSHIP</h3>
                    </div>
                    <p class="font-poppins text-sm sm:text-base leading-relaxed">
                        Cooperate, collaborate and communicate effectively, treat each other with respect and fairness, and foster camaraderie.
                    </p>
                </div>
            </div>
        </div>

        {{-- FAQ Section --}}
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
                // Make hovered item more visible
                item.style.backgroundColor = '#f9fafb';
                item.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';

                // Fade other items
                faqItems.forEach((otherItem, otherIndex) => {
                    if (otherIndex !== index) {
                        otherItem.style.opacity = '0.5';
                    }
                });
            });

            item.addEventListener('mouseleave', function() {
                // Reset all items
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

@push('scripts')
@endpush
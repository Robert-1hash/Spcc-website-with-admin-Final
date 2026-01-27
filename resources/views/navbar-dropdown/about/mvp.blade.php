@extends('layouts.breadcrumbs')
@section('title', 'Profile')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">About</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">MVP</span>
@endsection


@section('content')
<div class="bg-white min-h-screen pb-32">
    <x-sub-page-header title="MISSION & VISION"/>
    <div class="max-w-5xl mx-auto px-6 py-12">
        {{-- Mission & Vision Section --}}
        <div class="mb-16">
            {{-- Vision --}}
            <div class="bg-[#071E4F] text-white p-14 mb-6 text-center">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <div class="w-6 h-6 rounded-full border-2 border-white flex items-center justify-center flex-shrink-0">
                        <span class="text-sm">✓</span>
                    </div>
                    <h2 class="font-judson text-3xl font-bold tracking-wide">VISION</h2>
                </div>
                <p class="font-poppins text-l leading-relaxed max-w-2xl mx-auto">
                    A leading and globally competitive institution of learning through service and innovation.
                </p>
            </div>

            {{-- Mission --}}
            <div class="bg-[#071E4F] text-white p-18 text-center">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <div class="w-6 h-6 rounded-full border-2 border-white flex items-center justify-center flex-shrink-0">
                        <span class="text-sm">✓</span>
                    </div>
                    <h2 class="font-judson text-3xl font-bold tracking-wide">MISSION</h2>
                </div>
                <p class="font-poppins text-l leading-relaxed max-w-2xl mx-auto">
                    Systems Plus Computer College is committed to provide liberal, quality, transformative, and relevant education towards the holistic development of all stakeholders through excellence in instruction, research and extension services.
                </p>
            </div>
        </div>

        {{-- Divider Line --}}
        <div class="border-t border-gray-400 mb-12"></div>

        {{-- Core Values Section --}}
        <div class="mb-16">
            <h2 class="font-poppins text-5xl  text-gray-800 mb-8">CORE VALUES</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Service --}}
                <div class="bg-[#071E4F] text-white p-12 text-center">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-6 h-6 rounded-full border-2 border-white flex items-center justify-center flex-shrink-0">
                            <span class="text-sm">✓</span>
                        </div>
                        <h3 class="font-judson text-2xl  tracking-wide">SERVICE</h3>
                    </div>
                    <p class="font-poppins text-l leading-relaxed">
                        A leading and globally competitive institution of learning through service and innovation.
                    </p>
                </div>

                {{-- Professionalism --}}
                <div class="bg-[#071E4F] text-white p-12 text-center">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-6 h-6 rounded-full border-2 border-white flex items-center justify-center flex-shrink-0">
                            <span class="text-sm">✓</span>
                        </div>
                        <h3 class="font-judson text-2xl  tracking-wide">PROFESSIONALISM</h3>
                    </div>
                    <p class="font-poppins text-l leading-relaxed">
                        A leading and globally competitive institution of learning through service and innovation.
                    </p>
                </div>

                {{-- Competence --}}
                <div class="bg-[#071E4F] text-white p-12 text-center">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-6 h-6 rounded-full border-2 border-white flex items-center justify-center flex-shrink-0">
                            <span class="text-sm">✓</span>
                        </div>
                        <h3 class="font-judson text-2xl  tracking-wide">COMPETENCE</h3>
                    </div>
                    <p class="font-poppins text-l leading-relaxed">
                        A leading and globally competitive institution of learning through service and innovation.
                    </p>
                </div>

                {{-- Fellowship --}}
                <div class="bg-[#071E4F] text-white p-12 text-center">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-6 h-6 rounded-full border-2 border-white flex items-center justify-center flex-shrink-0">
                            <span class="text-sm">✓</span>
                        </div>
                        <h3 class="font-judson text-2xl  tracking-wide">FELLOWSHIP</h3>
                    </div>
                    <p class="font-poppins text-l leading-relaxed">
                        A leading and globally competitive institution of learning through service and innovation.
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
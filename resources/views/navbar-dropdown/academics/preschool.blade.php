@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Preschool')

@section('breadcrumbs')
    <a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Pre-School</span>
@endsection

@section('content')
    <div>
        <!-- Title -->
        <h1 class="text-2xl md:text-3xl font-bold text-black mb-4 md:mb-6">
            Nursery & Kinder
        </h1>

        <!-- Banner Image -->
        <div class="mb-6 md:mb-8">
            <img src="/images/academic-dropdown/preschool.png" alt="Preschool Students" class="w-full h-auto object-cover rounded">
        </div>

        <!-- Content Section -->
        <div>
            <div class="font-poppins grid grid-cols-1 gap-4 md:gap-6 text-base md:text-lg ml-4 md:ml-10">
                <!-- Why Take Early Childhood Education -->
                <div>
                    <h2 class="text-lg md:text-xl font-bold text-black mb-4 md:mb-5">
                        Why take the Early Childhood Education?
                    </h2>
                    <ul class="space-y-2 md:space-y-3 text-black ml-4 md:ml-10 leading-relaxed">
                        <li>• Ensures gradual learning progression for young learners.</li>
                        <li>• Prepares students for the structured environment of Grade 1.</li>
                        <li>• It lays the foundation for a child's lifelong learning, social skills and overall development.</li>
                    </ul>
                </div>

                <!-- Age Requirements -->
                <div class="font-poppins mt-4 md:mt-5">
                    <p class="mb-6 md:mb-10 leading-relaxed">
                        Check out the age requirements for Nursery and Kinder enrollment at SPCC Caloocan.
                    </p>
                    <ul class="space-y-2 md:space-y-3 text-black ml-4 md:ml-0">
                        <li>• <span class="font-bold">Nursery</span> - Must be 4 years old by September 30 of the school year.</li>
                        <li>• <span class="font-bold">Kinder</span> - Must be 5 years old by September 30 of the school year.</li>
                    </ul>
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
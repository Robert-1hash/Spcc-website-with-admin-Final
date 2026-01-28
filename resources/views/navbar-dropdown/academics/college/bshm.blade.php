@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Dashboard')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">BSHM</span>
@endsection

@section('content')
            <div>
                <h1 class="text-2xl font-bold text-black mb-4">
                Bachelor of Science in Hospitality Management (BSHM)
            </h1>

            <div class="mb-6">
                <img src="/images/academic-dropdown/sample.png" alt="ABM Students" class="w-full h-50 object-cover rounded">
            </div>

            <p class="text-sm text-black leading-relaxed mb-6">
                The BSHM program (Bachelor of Science in Hospitality Management) makes globally recognized service and leadership degrees available to those seeking to master the art of guest relations. It aspires to create the future group of hotel executives, restaurateurs, and luxury service managers. The foundational concepts of front-office operations, food and beverage service, and global tourism trends are covered.
            </p>

                        <div class="mb-6">
                <h2 class="text-lg font-bold text-black mb-2">Specific Profession:</h2>
                <ul class="text-sm text-black space-y-1">
                    <li>• Hotel Manager</li>
                    <li>• Front Office Manager</li>
                    <li>• Housekeeping Manager</li>
                    <li>• Food and Beverage Manager</li>
                    <li>• Guest Relations Manager</li>
                    <li>• Rooms Division Manager</li>
                    <li>• Resort Manager</li>
                    <li>• Event Coordinator</li>
                    <li>• Hospitality Consultant</li>
                    <li>• Restaurant Manager</li>
                    <li>• Catering Manager</li>
                    <li>• Hotel Operations Supervisor</li>
                </ul>
            </div>

            <div>
                <div class="grid grid-cols-1 gap-6 text-sm">
                    <div>
                        <h2 class="text-base font-bold text-black mb-3">
                            Specialized Subjects:
                        </h2>

                        <h3 class="text-sm font-semibold text-black mb-1 tracking-wide">
                            1st Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Introduction to Hospitality Management</li>
                            <li>• Basic Food Production</li>
                            <li>• Basic Food and Beverage Service</li>
                            <li>• Fundamentals of Accounting</li>
                            <li>• Housekeeping Operations</li>
                            <li>• Front Office Operations</li>
                            <li>• Kitchen Essentials and Basic Food Preparation</li>
                        </ul>

                        <h3 class="text-sm font-semibold text-black mb-1 mt-8 tracking-wide">
                            2nd Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Accommodation Management</li>
                            <li>• Food and Beverage Management</li>
                            <li>• Culinary Arts and Menu Planning</li>
                            <li>• Restaurant Management</li>
                            <li>• Hospitality Marketing</li>
                            <li>• Cost Control in Hospitality</li>
                            <li>• Bar and Beverage Management</li>
                            <li>• Events Management</li>
                        </ul>

                        <h3 class="text-sm font-semibold text-black mb-1 mt-8 tracking-wide">
                            3rd Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Hotel and Restaurant Laws</li>
                            <li>• Facilities Planning and Management</li>
                            <li>• Hospitality Financial Management</li>
                            <li>• Quality Service Management in Tourism and Hospitality</li>
                            <li>• Entrepreneurship in Tourism and Hospitality</li>
                            <li>• Strategic Management in Tourism and Hospitality</li>
                            <li>• Risk Management and Travel Insurance</li>
                            <li>• Practicum (480 hours)</li>
                        </ul>

                        <h3 class="text-sm font-semibold text-black mb-1 mt-8 tracking-wide">
                            4th Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Rooms Division Management</li>
                            <li>• Global Perspective in Hospitality Management</li>
                            <li>• Research in Hospitality</li>
                            <li>• Foreign Language 1 & 2</li>
                            <li>• Internship/On-the-Job Training</li>
                        </ul>
                    </div>
                </div>
            </div>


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

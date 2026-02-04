@extends('layouts.sidebar-breadcrumbs')

@section('title', 'BSTM')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">BSTM</span>
@endsection

@section('content')
    <div>
        <!-- Title -->
        <h1 class="text-2xl md:text-3xl font-bold text-black mb-4 md:mb-6">
            Bachelor of Science in Tourism Management (BSTM)
        </h1>

        <!-- Header with Image and Quote - White Background -->
        <div class="bg-white mb-6 md:mb-8 relative">
         <img src="/images/academic-dropdown/sample.png" alt="BSTM Students" class="w-full h-auto max-h-64 md:max-h-96 object-contain">
            <div class="absolute inset-0 flex items-center justify-end pr-4 md:pr-8 lg:pr-24">
             <p class="font-poppins text-sm md:text-xl italic text-black text-left leading-tight">
             “Explore the world, shape your future”
             </p>
            </div>
        </div>

        <!-- Expertise Section -->
        <div class="mb-6 md:mb-8 ml-4 md:ml-12">
            <h2 class="text-xl md:text-xl font-bold text-black mb-3 md:mb-4">Expertise:</h2>
            <ul class="text-base md:text-base text-black space-y-2 md:space-y-3 leading-relaxed">
                <li>• Flexibility</li>
                <li>• Can-do Attitude</li>
                <li>• Public Speaking</li>
                <li>• Network Skills</li>
                <li>• Sales Skills</li>
                <li>• A Strong Work Ethics</li>
                <li>• With Attention to Detail</li>
                <li>• Excellent Communication Skills</li>
                <li>• Strategy and Innovation Skills</li>
                <li>• Sales and Customer Service Skills</li>
                <li>• Research and Resourcefulness</li>
                <li>• Empathy and Emotional Intelligence</li>
                <li>• Planning, Organizing and Time Management</li>
                <li>• Ability to Maintain Professionalism at All Time</li>
                <li>• Being able to relate to people from different cultures and Backgrounds</li>
            </ul>
        </div>

        <!-- Career Path Section -->
        <div class="mb-6 md:mb-8 ml-4 md:ml-12">
            <h2 class="text-xl md:text-xl font-bold text-black mb-3 md:mb-4">Career Path:</h2>
            <ul class="text-base md:text-base text-black space-y-1 md:space-y-2 leading-relaxed">
                <li>• Tourism Center Director</li>
                <li>• Tour Guide Local & International</li>
                <li>• Tourism & Hospitality Management</li>
                <li>• Travel and Promotion</li>
                <li>• Travel Agency Proprietor</li>
                <li>• Package Tour Coordinator</li>
                <li>• Product Development Management</li>
                <li>• Business Analyst</li>
                <li>• Customer Service Quality Director</li>
                <li>• Front Desk Concierge</li>
                <li>• Reservations Agent</li>
                <li>• Reservations Management</li>
                <li>• Memorial Service Attendant</li>
                <li>• Events Management Coordinator</li>
                <li>• Ground Transportation Specialist</li>
                <li>• Hotel Manager</li>
                <li>• Front Office Manager</li>
                <li>• Communication Specialist</li>
            </ul>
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

            // Hover effects (desktop only)
            if (window.innerWidth >= 768) {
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
            }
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
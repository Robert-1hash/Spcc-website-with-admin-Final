@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Junior High School')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Junior High School</span>
@endsection

@section('content')
    <div>
        <!-- Title -->
        <h1 class="text-2xl md:text-3xl font-bold text-black mb-4 md:mb-6">
            Junior High School
        </h1>

        <!-- Header with Image - White Background -->
        <div class="bg-white mb-6 md:mb-8">
            <img src="/images/academic-dropdown/juniorhigh.png" alt="Junior High School Students" class="w-full h-auto max-h-64 md:max-h-96 object-contain">
        </div>

        <!-- ESC Voucher Section -->
        <div class="mb-6 md:mb-8 ml-4 md:ml-12">
            <h2 class="text-xl md:text-xl font-bold text-black mb-3 md:mb-4">Be an ESC Voucher Holder</h2>
            <p class="text-base md:text-base text-black leading-relaxed">
                SPCC is a proud Education Service Contracting (ESC) participating school. Incoming Grade 7 students from public elementary schools can automatically qualify for the ESC voucher program, which helps cover tuition fees. Transferees from private ESC schools are also welcome with their ESC certificates!
            </p>
        </div>

        <!-- Education 6.0 Section -->
        <div class="mb-6 md:mb-8 ml-4 md:ml-12">
            <h2 class="text-xl md:text-xl font-bold text-black mb-3 md:mb-4">Education 6.0</h2>
            <p class="text-base md:text-base text-black font-semibold mb-2">Integrating Technology in the Learning Process</p>
            <ul class="text-sm md:text-base text-black space-y-1 md:space-y-2 leading-relaxed">
                <li>• Provides a Competent, Rigorous, & Relevant Curriculum</li>
                <li>• Enhances Critical Thinking & Problem Solving</li>
                <li>• Creates Inclusive & Safe Environment</li>
                <li>• Links Digital Knowledge to Social & Emotional Skills</li>
            </ul>
        </div>

        <!-- Requirements for Enrollment Section -->
        <div class="mb-6 md:mb-8 ml-4 md:ml-12">
            <h2 class="text-lg md:text-xl font-bold text-black mb-3 md:mb-4">Requirements for Enrollment:</h2>
            <p class="text-sm md:text-base text-black mb-2">To ensure a smooth admission process, kindly prepare the following:</p>
            <ul class="text-sm md:text-base text-black space-y-1 md:space-y-2 leading-relaxed">
                <li>• PSA Birth Certificate (Photocopy)</li>
                <li>• Original Report Card with LRN (4th Quarter)</li>
                <li>• Form 137</li>
                <li>• Good Moral Certificate</li>
                <li>• Diploma (For Incoming Grade 7)</li>
                <li>• ESC Certificate (For Transferees with ESC from Previous School)</li>
                <li>• Updated Medical Certificate</li>
                <li>• 2x2 Picture (Soft and Hard Copy)</li>
                <li>• 1x1 Picture (Hard Copy) for School Forms</li>
                <li>• Long Brown Envelope</li>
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
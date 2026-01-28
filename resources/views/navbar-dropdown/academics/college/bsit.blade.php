@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Dashboard')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">BSIT</span>
@endsection

@section('content')
            <div>
                <h1 class="text-2xl font-bold text-black mb-4">
                Bachelor of Science in Information Technology (BSIT)
            </h1>

            <div class="mb-6">
                <img src="/images/academic-dropdown/sample.png" alt="ABM Students" class="w-full h-50 object-cover rounded">
            </div>

            <p class="text-sm text-black leading-relaxed mb-6">
                The BSIT program (Bachelor of Science in Information Technology) makes advanced, industry-aligned technology degrees available to those seeking to master digital infrastructure. It aspires to create the future group of IT directors, network architects, and cybersecurity experts. The foundational concepts of systems integration, database administration, and web development are covered.
            </p>

            <div class="mb-6">
                <h2 class="text-lg font-bold text-black mb-2">Specific Profession:</h2>
                <ul class="text-sm text-black space-y-1">
                    <li>• Web and Mobile Application Developer</li>
                    <li>• Internet of Things Developer</li>
                    <li>• Database Administrator</li>
                    <li>• Systems Administrator</li>
                    <li>• Network Administrator</li>
                    <li>• Information Security Administrator</li>
                    <li>• System Analyst</li>
                    <li>• IT Project Manager</li>
                    <li>• IT Researcher</li>
                    <li>• IT Consultant</li>
                    <li>• Technical Support Specialist</li>
                    <li>• Quality Assurance Specialist</li>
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
                            <li>• Introduction to Computing</li>
                            <li>• Fundamentals of Programming</li>
                            <li>• Intermediate Programming</li>
                            <li>• Data Structure and Algorithm</li>
                        </ul>

                        <h3 class="text-sm font-semibold text-black mb-1 mt-8 tracking-wide">
                             2nd Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Event-Driven Programming</li>
                            <li>• Fundamentals of Networking</li>
                            <li>• Fundamentals of Database System</li>
                            <li>• Fundamentals of Electronics</li>
                            <li>• Application Development and Emerging Technologies</li>
                            <li>• Object-Oriented Programming</li>
                            <li>• Advance Networking</li>
                            <li>• Advance Database Systems</li>
                            <li>• Computer Aided Drafting</li>
                        </ul>

                        <h3 class="text-sm font-semibold text-black mb-1 mt-8 tracking-wide">
                             3rd Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Fundamentals of Information Assurance and Security</li>
                            <li>• Platforms Technology</li>
                            <li>• Multimedia Technology</li>
                            <li>• Microcontroller</li>
                            <li>• System Administration and Maintenance</li>
                            <li>• Advance Information Assurance and Security</li>
                            <li>• Fundamentals of System Integration and Architecture</li>
                            <li>• System Analysis Design</li>
                            <li>• Web System and Technologies</li>
                        </ul>

                        <h3 class="text-sm font-semibold text-black mb-1 mt-8 tracking-wide">
                             4th Year
                        </h3>
                        <ul class="space-y-1 text-black">
                            <li>• Capstone 1</li>
                            <li>• Internship</li>
                            <li>• Capstone 2</li>
                            <li>• Internet of Things</li>
                            <li>• Project Management</li>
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

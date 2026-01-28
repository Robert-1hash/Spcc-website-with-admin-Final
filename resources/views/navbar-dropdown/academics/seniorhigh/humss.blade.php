@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Senior High School - HUMSS')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">HUMSS</span>
@endsection

@section('content')
            <div>
                <h1 class="text-2xl font-bold text-black mb-4">
                Humanities and Social Sciences (HUMSS)
            </h1>

            <div class="mb-6">
                <img src="/images/academic-dropdown/sample.png" alt="ABM Students" class="w-full h-50 object-cover rounded">
            </div>

            <p class="text-sm text-black leading-relaxed mb-6">
                HUMSS strand serves as the foundation for liberal arts and social science college degrees. It aspires to shape the future generation of empathetic leaders, communicators, and social change-makers. The foundational concepts of psychology, creative writing, and political science are covered.
            </p>
            <div class="mb-6">
                <h2 class="text-lg font-bold text-black mb-2">Career Path:</h2>
                <ul class="text-sm text-gray-700 space-y-1">
                    <li>• Liberal Arts</li>
                    <li>• Communication Arts</li>
                    <li>• Journalism</li>
                    <li>• Education</li>
                    <li>• Psychology and other societal-related courses in tertiary</li>
                </ul>
            </div>

            <div>
                <h2 class="text-base font-bold text-black mb-3">
                    Faculties this strand required for asking forward learning:
                </h2>

                <div class="grid grid-cols-1 gap-6 text-sm">
                    <div>
                        <ul class="space-y-1 text-black">
                            <li>• Teacher</li>
                            <li>• Psychologist</li>
                            <li>• Lawyer</li>
                            <li>• Writer</li>
                            <li>• Social Worker</li>
                            <li>• Reporter</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-black mb-3">
                            Specialized Subjects:
                        </h2>
                        <ul class="space-y-1 text-black">
                            <li>• Philippine Politics and Governance</li>
                            <li>• Disciplines and Ideas in Social Sciences</li>
                            <li>• Creative Writing</li>
                            <li>• Discipline and Ideas in the Applied Social Sciences</li>
                            <li>• Introduction to World Religion and Belief Systems</li>
                            <li>• Trends Network and Critical Thinking in the 21st Century Culture</li>
                            <li>• Community Engagement, Solidarity, and Citizenship</li>
                            <li>• Creative Non-Fiction</li>
                            <li>• Work Immersion</li>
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

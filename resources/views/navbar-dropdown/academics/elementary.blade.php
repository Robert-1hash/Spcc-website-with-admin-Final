@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Elementary')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Elementary</span>
@endsection

@section('content')
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-black mb-4 md:mb-6">
                Grade School
            </h1>

            <div class="mb-4 md:mb-6">
                <img src="/images/academic-dropdown/gradeschool.png" alt="ABM Students" class="w-full h-auto md:h-50 object-cover rounded">
            </div>
            <div>
                <div class="font-poppins grid grid-cols-1 gap-4 md:gap-6 text-base md:text-lg ml-4 md:ml-10">
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-black mb-3 md:mb-5">Education 6.0</h2>
                        <p class="text-sm md:text-base text-black leading-relaxed mb-3 md:mb-5 ml-4 md:ml-12">
                            With our commitment to Education 6.0, we are proud to integrate technology into
                             every step of the learning process ensuring that your child receives a modern,
                             engaging, and future-ready education.
                        </p>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-black mb-3 md:mb-5">What is Education 6.0?</h2>
                        <ul class="text-sm md:text-base space-y-1 text-black ml-4 md:ml-12">
                            <p class="mb-2">It's our innovative approach that combines:</p>
                            <li>• Blended Learning</li>
                            <li>• Competent, values-driven instruction</li>
                            <li>• Enriching co-curricular activities</li>
                            <li>• Multimedia-aided lessons</li>
                            <li>• A computerized database and digital school records</li>
                            <li>• The SRA Reading Program for literacy excellence</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-black mb-3 md:mb-5">Enrollment Requirements:</h2>
                        <ul class="text-sm md:text-base space-y-1 text-black ml-4 md:ml-12">
                            <p class="mb-2">To ensure a smooth admission process, kindly prepare the following:</p>
                            <li>• PSA Birth Certificate</li>
                            <li>• Learner Reference Number (LRN) for incoming students</li>
                            <li>• Original Report Card (4th Quarter)</li>
                            <li>• Form 137</li>
                            <li>• Good Moral Certificate</li>
                            <li>• Certificate of Completion</li>
                            <li>• ESC Certificate (for transferees)</li>
                            <li>• Updated Medical Certificate</li>
                            <li>• 2x2 picture (soft and hard copy)</li>
                            <li>• 1x1 picture (hard copy for school forms)</li>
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
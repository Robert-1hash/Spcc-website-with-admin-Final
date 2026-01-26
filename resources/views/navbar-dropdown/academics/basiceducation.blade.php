{{-- academics/basic-education/abm.blade.php --}}
@extends('layouts.inner')

@section('title', 'ABM - SPCC Caloocan')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-6 py-12">
        {{-- Header Section --}}
        <div class="bg-white rounded-lg shadow-sm p-8 mb-8">
            {{-- Title --}}
            <h1 class="text-2xl font-bold text-gray-900 mb-4">
                Accountancy, Business and Management (ABM)
            </h1>

                    {{-- Students Image --}}
                    <div class="mb-6">
                        <img src="/images/academic-dropdown/sample.png" alt="ABM Students" class="w-full h-50 object-cover rounded">
                    </div>

                    {{-- Description --}}
                    <p class="text-sm text-gray-700 leading-relaxed mb-6">
                        ABM strand creates business-focused learning that prepares students for business-related courses in college and equips them with a group of competent leaders. The fundamental concept of accounting, business operations, and financial management are learned.
                    </p>

                    {{-- Career Path --}}
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">Career Path:</h2>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• Corporate Leadership</li>
                            <li>• Financial management</li>
                            <li>• Business administration</li>
                        </ul>
                    </div>

                    {{-- Subjects Section --}}
                    <div>
                        <h2 class="text-base font-bold text-gray-900 mb-3">
                            Faculties this strand required for asking forward learning:
                        </h2>

                        <div class="grid grid-cols-1 gap-6 text-sm">
                            {{-- Left Column --}}
                            <div>
                                <ul class="space-y-1 text-gray-700">
                                    <li>• Bona Manager</li>
                                    <li>• Applied Finance</li>
                                    <li>• Content Awareness</li>
                                    <li>• Business Executive</li>
                                    <li>• Accounting Principles</li>
                                    <li>• Accounting clerk</li>
                                    <li>• Finance Auditor</li>
                                </ul>
                            </div>



                            {{-- Right Column --}}
                            <div>
                                <h2 class="text-base font-bold text-gray-900 mb-3">
                            Specialized Subjects:
                        </h2>
                                <ul class="space-y-1 text-gray-700">
                                    <li>• Fundamentals of Accountancy, Business, and Management</li>
                                    <li>• Business Mathematics</li>
                                    <li>• Oral Communication</li>
                                    <li>• Reading and Writing</li>
                                    <li>• Business Finance</li>
                                    <li>• Applied Economics</li>
                                    <li>• Culminating Activity and Direct Responsibility</li>
                                    <li>• Work Immersion</li>
                                </ul>
                            </div>
                        </div>
            </div>
         </div>
         {{-- FAQ Section - Separate Container --}}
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
</div>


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

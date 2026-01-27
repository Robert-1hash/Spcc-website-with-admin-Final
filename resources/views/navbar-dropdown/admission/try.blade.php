@extends('layouts.breadcrumbs')

@section('title', 'Profile')

@section('breadcrumbs')
    <a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span>/</span>
    <span class="text-gray-800 font-semibold">Profile</span>
@endsection

@section('content')
{{-- Breadcrumbs --}}
<div class="bg-white border-b border-gray-200">
    <div class="container mx-auto px-4 py-3">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ url('/') }}" class="inline-flex items-center text-sm text-gray-700 hover:text-blue-600">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm text-gray-900 font-medium">
                            Enrollment Procedure
                        </span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

{{-- Background with Pattern --}}
<div class="min-h-screen bg-gray-100 py-12 relative">
    <img src="{{ asset('images/pattern-bg.png') }}"
         alt="Background Pattern"
         class="fixed inset-0 w-full h-full object-cover -z-10">
    {{-- White Container --}}
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12">
            {{-- Enrollment Requirements Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                {{-- Left Column - Requirements --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- Enrollment Requirements --}}
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Enrollment Requirements</h2>
                        <p class="text-gray-600 mb-6">
                            A Regular/Student application at the Registrar Education Department (RED) must accomplish the following requirements for admission:
                        </p>

                        <ol class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">1.</span>
                                <span>Filled-up Student's Application Form</span>
                            </li>
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">2.</span>
                                <span>Report Card with LRN (Learner's Reference Number)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">3.</span>
                                <span>Original Copy of Good Moral Certificate</span>
                            </li>
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">4.</span>
                                <span>Clear Photocopy PSA Birth Certificate</span>
                            </li>
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">5.</span>
                                <span>Four (4) copies of 2x2 recent ID picture (white background)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">6.</span>
                                <span>One (1) Long brown envelope</span>
                            </li>
                        </ol>
                    </div>

                    {{-- Additional Requirements (Grade 11) --}}
                    <div class="pt-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Additional Requirements (Grade 11)</h2>

                        <ol class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">1.</span>
                                <span>Certificate of Junior High School Completion</span>
                            </li>
                            <li class="flex items-start">
                                <span class="font-semibold mr-2">2.</span>
                                <span>ESC Certificate (either from previous school (ESC grantee))</span>
                            </li>
                        </ol>
                    </div>
                </div>

                {{-- Right Column - Sidebar --}}
                <div class="space-y-6">
                    {{-- Enrollment Form Card --}}
                    <div class="bg-gray-50 rounded-lg border-2 border-gray-300 p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Enrollment Form</h3>

                        {{-- Form Preview Image --}}
                        <div class="mb-4 border-2 border-gray-400 rounded-lg overflow-hidden bg-white shadow-md">
                            <img src="/images/academics/form.png" alt="Enrollment Form Preview"class="w-full h-auto">
                        </div>

                        {{-- Register Button --}}
                        <a
                            href="#"
                            class="block w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 px-4 rounded-lg text-center transition-colors mb-3 shadow-md"
                        >
                            Register
                        </a>

                        {{-- Download Button --}}
                        <a
                            href="{{ asset('documents/enrollment-form.pdf') }}"
                            download
                            class="block w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-4 rounded-lg text-center transition-colors shadow-md"
                        >
                            Download PDF
                        </a>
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

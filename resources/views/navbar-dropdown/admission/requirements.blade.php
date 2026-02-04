@extends('layouts.breadcrumbs')

@section('title', 'Enrollment Procedure')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Admission</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Enrollment Procedure </span>
@endsection

@section('content')

{{-- Enrollment Requirements Section --}}
<div class="bg-white px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 mb-8 sm:mb-12">
        {{-- Left Column - Requirements --}}
        <div class="lg:col-span-2 space-y-6 sm:space-y-8">
            {{-- Enrollment Requirements --}}
            <div class="fade-in-up">
                <div class="flex items-center gap-3 mb-3 sm:mb-4">
                    <div class="w-1 h-8 bg-yellow-400 rounded-full"></div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Enrollment Requirements</h2>
                </div>
                <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6 pl-7">
                    A Regular/Student application at the Registrar Education Department (RED) must accomplish the following requirements for admission:
                </p>

                <ol class="space-y-2 sm:space-y-3">
                    <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                        <span class="flex-shrink-0 w-7 h-7 bg-yellow-400 text-gray-900 font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">1</span>
                        <span class="text-sm sm:text-base text-gray-700 pt-0.5">Filled-up Student's Application Form</span>
                    </li>
                    <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                        <span class="flex-shrink-0 w-7 h-7 bg-yellow-400 text-gray-900 font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">2</span>
                        <span class="text-sm sm:text-base text-gray-700 pt-0.5">Report Card with LRN (Learner's Reference Number)</span>
                    </li>
                    <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                        <span class="flex-shrink-0 w-7 h-7 bg-yellow-400 text-gray-900 font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">3</span>
                        <span class="text-sm sm:text-base text-gray-700 pt-0.5">Original Copy of Good Moral Certificate</span>
                    </li>
                    <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                        <span class="flex-shrink-0 w-7 h-7 bg-yellow-400 text-gray-900 font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">4</span>
                        <span class="text-sm sm:text-base text-gray-700 pt-0.5">Clear Photocopy PSA Birth Certificate</span>
                    </li>
                    <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                        <span class="flex-shrink-0 w-7 h-7 bg-yellow-400 text-gray-900 font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">5</span>
                        <span class="text-sm sm:text-base text-gray-700 pt-0.5">Four (4) copies of 2x2 recent ID picture (white background)</span>
                    </li>
                    <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                        <span class="flex-shrink-0 w-7 h-7 bg-yellow-400 text-gray-900 font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">6</span>
                        <span class="text-sm sm:text-base text-gray-700 pt-0.5">One (1) Long brown envelope</span>
                    </li>
                </ol>
            </div>

            {{-- Additional Requirements (Grade 11) --}}
            <div class="pt-4 sm:pt-6 fade-in-up" style="animation-delay: 0.1s">
                <div class="bg-gradient-to-r from-blue-50 to-transparent border-l-4 border-blue-500 rounded-r-lg p-4 sm:p-6">
                    <div class="flex items-center gap-3 mb-3 sm:mb-4">
                        <svg class="w-6 h-6 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Additional Requirements (Grade 11)</h2>
                    </div>

                    <ol class="space-y-2 sm:space-y-3">
                        <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                            <span class="flex-shrink-0 w-7 h-7 bg-blue-500 text-white font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">1</span>
                            <span class="text-sm sm:text-base text-gray-700 pt-0.5">Certificate of Junior High School Completion</span>
                        </li>
                        <li class="flex items-start group hover:translate-x-2 transition-transform duration-200">
                            <span class="flex-shrink-0 w-7 h-7 bg-blue-500 text-white font-bold rounded-full flex items-center justify-center text-sm mr-3 group-hover:scale-110 transition-transform duration-200">2</span>
                            <span class="text-sm sm:text-base text-gray-700 pt-0.5">ESC Certificate (either from previous school (ESC grantee))</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- Right Column - Sidebar --}}
        <div class="space-y-6 order-last">
            {{-- Enrollment Form Card --}}
            <div id="enrollment-form-card" class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl border-2 border-gray-300 p-4 sm:p-6 shadow-lg hover:shadow-xl transition-all duration-300 lg:sticky lg:top-6 fade-in-up" style="animation-delay: 0.2s">
                <div class="flex items-center gap-2 mb-3 sm:mb-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-base sm:text-lg font-bold text-gray-800">Enrollment Form</h3>
                </div>

                {{-- Form Preview Image --}}
                <div class="mb-3 sm:mb-4 border-2 border-gray-400 rounded-lg overflow-hidden bg-white shadow-md hover:shadow-lg transition-all duration-300 hover:scale-[1.02]">
                    <img src="/images/academics/form.png" alt="Enrollment Form Preview" class="w-full h-auto">
                </div>

                {{-- Register Button --}}
                <a
                    href="#"
                    class="block w-full bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-gray-900 font-bold py-2.5 sm:py-3 px-4 rounded-lg text-center transition-all duration-300 mb-3 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-sm sm:text-base"
                >
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Register Now
                    </span>
                </a>

                {{-- Download Button --}}
                <a
                    href="{{ asset('documents/enrollment-form.pdf') }}"
                    download
                    class="block w-full bg-gradient-to-r from-gray-800 to-gray-900 hover:from-gray-900 hover:to-black text-white font-bold py-2.5 sm:py-3 px-4 rounded-lg text-center transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-sm sm:text-base"
                >
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download PDF
                    </span>
                </a>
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

<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

/* Smooth transitions for all interactive elements */
* {
    transition-property: transform, box-shadow;
    transition-duration: 0.2s;
    transition-timing-function: ease-in-out;
}
</style>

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

            if (!toggle || !content || !icon) return;

            // Add smooth height transition
            content.style.transition = 'all 0.3s ease-in-out';
            icon.style.transition = 'transform 0.3s ease-in-out';

            // Click to toggle
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = content.style.display === 'block';

                // Close all other FAQs with animation
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        const otherContent = otherItem.querySelector('.faq-content');
                        const otherIcon = otherItem.querySelector('.faq-icon');
                        if (otherContent && otherIcon) {
                            otherContent.style.display = 'none';
                            otherContent.style.opacity = '0';
                            otherIcon.style.transform = 'rotate(0deg)';
                        }
                    }
                });

                // Toggle current FAQ with animation
                if (isOpen) {
                    content.style.opacity = '0';
                    setTimeout(() => {
                        content.style.display = 'none';
                    }, 300);
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.display = 'block';
                    setTimeout(() => {
                        content.style.opacity = '1';
                    }, 10);
                    icon.style.transform = 'rotate(45deg)';
                }
            });

            // Only add hover effects on larger screens
            if (window.matchMedia('(min-width: 1024px)').matches) {
                item.addEventListener('mouseenter', function() {
                    item.style.backgroundColor = '#f9fafb';
                    item.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)';
                    item.style.transform = 'translateY(-2px)';

                    // Fade other items
                    faqItems.forEach((otherItem, otherIndex) => {
                        if (otherIndex !== index) {
                            otherItem.style.opacity = '0.6';
                        }
                    });
                });

                item.addEventListener('mouseleave', function() {
                    faqItems.forEach(otherItem => {
                        otherItem.style.backgroundColor = 'white';
                        otherItem.style.boxShadow = '';
                        otherItem.style.transform = 'translateY(0)';
                        otherItem.style.opacity = '1';
                    });
                });
            }
        });
    }

    // Scroll reveal animation
    function initScrollReveal() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements that should animate on scroll
        document.querySelectorAll('.fade-in-up').forEach(el => {
            observer.observe(el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initFAQ();
            initScrollReveal();
        });
    } else {
        initFAQ();
        initScrollReveal();
    }
})();
</script>

@endsection

@push('scripts')
@endpush
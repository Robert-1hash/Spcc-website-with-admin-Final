@extends('layouts.breadcrumbs')

@section('title', 'Enrollment Procedure')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Admission</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Requirements</span>
@endsection

@section('content')

{{-- Header Section with Tabs --}}
<div class="bg-gradient-to-b from-[#0a1628] to-[#1a2d4a] text-white">
<x-sub-page-header title="REQUIREMENTS" />
    
    {{-- Tab Navigation --}}
    <div class="bg-gray-400">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-5 gap-px">
                <a href="#" class="bg-gray-400 hover:bg-gray-300 text-gray-800 text-center py-3 px-2 text-xs sm:text-sm font-medium transition-colors duration-200">
                    Nursery & Kindergarten
                </a>
                <a href="#" class="bg-gray-400 hover:bg-gray-300 text-gray-800 text-center py-3 px-2 text-xs sm:text-sm font-medium transition-colors duration-200">
                    Grade School
                </a>
                <a href="#" class="bg-gray-400 hover:bg-gray-300 text-gray-800 text-center py-3 px-2 text-xs sm:text-sm font-medium transition-colors duration-200">
                    Junior High School
                </a>
                <a href="#" class="bg-gray-400 hover:bg-gray-300 text-gray-800 text-center py-3 px-2 text-xs sm:text-sm font-medium transition-colors duration-200">
                    Senior High School
                </a>
                <a href="#" class="bg-gray-400 hover:bg-gray-300 text-gray-800 text-center py-3 px-2 text-xs sm:text-sm font-medium transition-colors duration-200">
                    College
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Hero Section with Students Image and FAQ Combined --}}
<div class="bg-white">
    {{-- Hero Section --}}
    <div class="border-b-2 border-black-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center pt-10">
                {{-- Left Column - Title --}}
                <div class="fade-in-up">
                    <h2 class="font-poppins text-base sm:text-xl lg:text-2xl font-bold text-gray-900 ">
                        Enrollment Requirements
                    </h2>
                    <div class="space-y-2 text-gray-700">
                        <p class="font-poppins text-sm sm:text-base">1. PSA Birth Certificate</p>
                    </div>
                </div>
                
                {{-- Right Column - Students Image --}}
                <div class="fade-in-up" style="animation-delay: 0.1s">
                    <img src="/images/nursery.png" alt="Happy Students" class="w-full h-auto rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ Section - Same div, direct continuation --}}
    <div class="px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
        <div class="faq-container px-4 sm:px-6">
            <div class="max-w-7xl mx-auto">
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

                <x-faq-section :questions="$enrollmentFaqs" helpLink="/contact" helpButtonText="Apply now">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                </x-faq-section>
            </div>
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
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
    <div class="bg-white min-h-screen pb-32">
<x-sub-page-header title="Enrollment Procedure" />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-10 lg:px-15 py-8 sm:py-12">
        {{-- Enrollment Steps --}}
        <div class="fade-in-up mb-12 sm:mb-16">
            <h3 class="font-poppins text-2xl font-bold text-gray-900 mb-8 sm:mb-10">Basic Education Level</h3>

           <div class="space-y-6 sm:space-y-10">
            {{-- Step 1 --}}
            <div class="flex items-center gap-3 sm:gap-4 mb-15">
                <div class="font-judson flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-200 to-yellow-300 text-gray-900 font-bold rounded flex items-center justify-center text-3xl sm:text-5xl transform -rotate-6 shadow-md" style="box-shadow: 3px 3px 8px rgba(0,0,0,0.15);">
                    1
                </div>
                <div class="flex-1">
                    <p class="font-poppins text-base sm:text-xl text-gray-900 leading-relaxed text-center sm:text-left">
                        Register online by clicking <a href="http://registration.spcc.edu.ph" target="_blank" class="underline transition-colors duration-200 break-all">http://registration.spcc.edu.ph</a>
                    </p>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="flex items-center gap-3 sm:gap-4 mb-15">
                <div class="font-judson flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-200 to-yellow-300 text-gray-900 font-bold rounded flex items-center justify-center text-3xl sm:text-5xl transform -rotate-6 shadow-md" style="box-shadow: 3px 3px 8px rgba(0,0,0,0.15);">
                    2
                </div>
                <div class="flex-1">
                    <p class="font-poppins text-base sm:text-xl text-gray-900 leading-relaxed text-center sm:text-left">
                        After successful registration, you may now proceed to the Admissions Office for the approval of registration/application and verification of requirements.
                    </p>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="flex items-center gap-3 sm:gap-4 mb-15">
                <div class="font-judson flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-200 to-yellow-300 text-gray-900 font-bold rounded flex items-center justify-center text-3xl sm:text-5xl transform -rotate-6 shadow-md" style="box-shadow: 3px 3px 8px rgba(0,0,0,0.15);">
                    3
                </div>
                <div class="flex-1">
                    <p class="font-poppins text-base sm:text-xl text-gray-900 leading-relaxed text-center sm:text-left">
                        Pay the required fees for your grade level at the accounting office.
                    </p>
                </div>
            </div>

            {{-- Step 4 --}}
            <div class="flex items-center gap-3 sm:gap-4 mb-15">
                <div class="font-judson flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-200 to-yellow-300 text-gray-900 font-bold rounded flex items-center justify-center text-3xl sm:text-5xl transform -rotate-6 shadow-md" style="box-shadow: 3px 3px 8px rgba(0,0,0,0.15);">
                    4
                </div>
                <div class="flex-1">
                    <p class="font-poppins text-base sm:text-xl text-gray-900 leading-relaxed text-center sm:text-left">
                        Return to the admissions office and present your Official Receipt to claim your blue form.
                    </p>
                </div>
            </div>

            {{-- Step 5 --}}
            <div class="flex items-center gap-3 sm:gap-4 mb-15">
                <div class="font-judson flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-yellow-200 to-yellow-300 text-gray-900 font-bold rounded flex items-center justify-center text-3xl sm:text-5xl transform -rotate-6 shadow-md" style="box-shadow: 3px 3px 8px rgba(0,0,0,0.15);">
                    5
                </div>
                <div class="flex-1">
                    <p class="font-poppins text-base sm:text-xl text-gray-900 leading-relaxed text-center sm:text-left">
                        Proceed to the registrar's office to submit your requirements.
                    </p>
                    <p class="font-poppins text-base sm:text-xl text-gray-900 mt-3 sm:mt-5 leading-relaxed text-center sm:text-left">
                        Make sure that your blue form will be stamped as a confirmation of your enrollment.
                    </p>
                </div>
            </div>
        </div>
        </div>

        {{-- FAQ Section - Separate Container --}}
        <div class="faq-container px-0 sm:px-0">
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
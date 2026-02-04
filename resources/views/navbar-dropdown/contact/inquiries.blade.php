@extends('layouts.breadcrumbs')

@section('title', 'Contacts')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Contact</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Inquiries</span>
@endsection

@section('content')
    <div class="bg-white min-h-screen pb-16 sm:pb-24 lg:pb-32">
        <x-sub-page-header title="INQUIRIES" />

        <div class="w-full max-w-6xl mx-auto py-6 sm:py-8 lg:py-12 px-4 sm:px-6">
            {{-- Contact Form & Image Section --}}
            <div class="bg-gray-200 p-4 sm:p-8 md:p-12 lg:p-20 mb-12 sm:mb-16 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
                    {{-- Left Side - Form --}}
                    <div>
                        <form action="#" method="POST" class="space-y-4 sm:space-y-6">
                            @csrf

                            {{-- Name Field --}}
                            <div>
                                <label for="name" class="block font-poppins font-semibold text-base sm:text-lg text-gray-800 mb-2">NAME</label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       placeholder="Your name"
                                       class="w-full px-3 sm:px-4 py-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-poppins text-sm sm:text-base"
                                       required>
                            </div>

                            {{-- Email Field --}}
                            <div>
                                <label for="email" class="block font-poppins font-semibold text-base sm:text-lg text-gray-800 mb-2">EMAIL</label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       placeholder="Your email"
                                       class="w-full px-3 sm:px-4 py-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-poppins text-sm sm:text-base"
                                       required>
                            </div>

                            {{-- Message Field --}}
                            <div>
                                <label for="message" class="block font-poppins font-semibold text-base sm:text-lg text-gray-800 mb-2">MESSAGE</label>
                                <textarea id="message"
                                          name="message"
                                          rows="5"
                                          placeholder="Your Message"
                                          class="w-full px-3 sm:px-4 py-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-poppins text-sm sm:text-base resize-none"
                                          required></textarea>
                            </div>

                            {{-- Submit Button --}}
                            <div>
                                <button type="submit"
                                        class="w-full bg-white text-gray-800 font-poppins font-semibold py-2.5 sm:py-3 px-4 sm:px-6 rounded-md hover:bg-gray-800 hover:text-white transition-colors text-sm sm:text-base">
                                    Send
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Right Side - Image & Text --}}
                    <div class="flex flex-col justify-center space-y-4 sm:space-y-6">
                        {{-- Image Container --}}
                        <div class="w-full bg-white rounded-lg overflow-hidden shadow-md">
                           <img src="/images/contact/contact1.png"
                                alt="Customer Service Representative"
                                class="w-full h-56 sm:h-64 md:h-72 lg:h-80 object-cover"
                                onerror="this.style.display='none'; this.parentElement.style.display='none';">
                        </div>

                        {{-- Text Content --}}
                        <div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm">
                            <h2 class="font-poppins text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-3">Let's talk about everything!</h2>
                            <p class="font-poppins text-xs sm:text-sm text-gray-700 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce accumsan tellus ut venenatis. Morbi sit enim ac malesuada nec odio interdum sed facilisis libero varius. Integer sem erat, maximus eui tellus, gravida maximus erat suscipit ultricies. Curabitur erat nisi, suscipit sed egestas a, placerat sed augue. Nullam risus turpis lacus in faucibus.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FAQ Section --}}
            <div class="faq-container">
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
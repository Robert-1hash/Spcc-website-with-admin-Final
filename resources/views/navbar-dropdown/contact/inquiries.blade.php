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
    <div class="bg-white min-h-screen pb-32">
        <x-sub-page-header title="INQUIRIES" />
        
        <div class="max-w-6xl mx-auto py-12 px-0">
            {{-- Contact Form & Image Section --}}
            <div class="bg-gray-200 p-4 md:p-20 mb-16">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    {{-- Left Side - Form --}}
                    <div>
                        <form action="#" method="POST" class="space-y-6">
                            @csrf
                            
                            {{-- Name Field --}}
                            <div>
                                <label for="name" class="block font-poppins font-semibold text-lg text-gray-800 mb-2">NAME</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Your name"
                                       class="w-full px-4 py-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-poppins text-base"
                                       required>
                            </div>

                            {{-- Email Field --}}
                            <div>
                                <label for="email" class="block font-poppins font-semibold text-lg text-gray-800 mb-2">EMAIL</label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       placeholder="Your email"
                                       class="w-full px-4 py-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-poppins text-base"
                                       required>
                            </div>

                            {{-- Message Field --}}
                            <div>
                                <label for="message" class="block font-poppins font-semibold text-lg text-gray-800 mb-2">MESSAGE</label>
                                <textarea id="message" 
                                          name="message" 
                                          rows="6" 
                                          placeholder="Your Message"
                                          class="w-full px-4 py-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-poppins text-base resize-none"
                                          required></textarea>
                            </div>

                            {{-- Submit Button --}}
                            <div>
                                <button type="submit" 
                                        class="w-full bg-white text-gray-800 font-poppins font-semibold py-3 px-6 rounded-md hover:bg-gray-800 hover:text-white transition-colors">
                                    Send
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Right Side - Image & Text --}}
                    <div class="flex flex-col justify-center">
                        <div class="mb-6">
                           <img src="/images/contact/contact1.png" 
                                alt="Customer Service Representative" 
                                class="w-150 h-80 rounded-lg"
                                onerror="this.style.display='none'">
                        </div>
                        
                        <div>
                            <h2 class="font-poppins text-3xl font-bold text-gray-900 mb-4">Let's talk about everything!</h2>
                            <p class="font-poppins text-sm text-gray-700 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce accumsan tellus ut venenatis. Morbi sit enim ac malesuada nec odio interdum sed facilisis libero varius. Integer sem erat, maximus eui tellus, gravida maximus erat suscipit ultricies. Curabitur erat nisi, suscipit sed egestas a, placerat sed augue. Nullam risus turpis lacus in faucibus.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        <div class="faq-container"> {{-- Adjust background, margin, etc. here --}}
            <div class="max-w-5xl mx-auto"> {{-- Adjust padding here: py-16, px-6, etc. --}}
                @php
                $contactFaqs = [
                    [
                        'title' => 'Question 1',
                        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.'
                    ],
                    [
                        'title' => 'Question 2',
                        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                    ],
                    [
                        'title' => 'Question 3',
                        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                    ],
                    [
                        'title' => 'Question 4',
                        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                    ],
                    [
                        'title' => 'Question 5',
                        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                    ]
                ];
                @endphp

                <x-faq-section :questions="$contactFaqs" helpLink="/contact" helpButtonText="Contact us">
                    Do you have more questions? Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.
                </x-faq-section>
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
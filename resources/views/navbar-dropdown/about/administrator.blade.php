@extends('layouts.breadcrumbs')

@section('title', 'Profile')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">About</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">School Administrators</span>
@endsection


@section('content')
    <div class="bg-gray-200 min-h-screen pb-32">
        <x-sub-page-header title="SCHOOL ADMINISTRATOR" />
        
        <div class="max-w-5xl mx-auto px-6 py-12">
            {{-- Administrator Profiles --}}
            <div class="space-y-10">
                
                {{-- Administrator 1 - Image Left --}}
                <div class="flex flex-col md:flex-row gap-5 items-start">
                    {{-- Image --}}
                    <div class="w-full md:w-80 flex-shrink-0">
                        <div class="border-2 border-gray-400 aspect-square overflow-hidden bg-white">
                            <img src="/images/about/administrators/admin1.png" 
                                 alt="Lourdes R. Bustamante" 
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none'">
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1">
                        <div class="p-6">
                            <p class="font-poppins text-2xl text-gray-600 leading-relaxed mb-6 italic">
                                "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
                            </p>
                            <div class="text-right">
                                <h3 class="font-judson text-5xl font-bold text-[#071E4F] mb-1">Lourdes R. Bustamante</h3>
                                <p class="font-poppins text-2xl text-gray-500">President</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Administrator 2 - Image Right --}}
                <div class="flex flex-col md:flex-row-reverse gap-8 items-start">
                    {{-- Image --}}
                    <div class="w-full md:w-80 flex-shrink-0">
                        <div class="border-2 border-gray-400 aspect-square overflow-hidden bg-white">
                            <img src="/images/administrators/admin2.jpg" 
                                 alt="Lourdes R. Bustamante" 
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none'">
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1">
                        <div class="p-6">
                            <p class="font-poppins text-2xl text-gray-600 leading-relaxed mb-6 italic">
                                "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
                            </p>
                            <div class="text-left">
                                <h3 class="font-judson text-5xl font-bold text-[#071E4F] mb-1">Lourdes R. Bustamante</h3>
                                <p class="font-poppins text-2xl text-gray-500">President</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Administrator 3 - Image Left --}}
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    {{-- Image --}}
                    <div class="w-full md:w-80 flex-shrink-0">
                        <div class="border-2 border-gray-400 aspect-square overflow-hidden bg-white">
                            <img src="/images/administrators/admin3.jpg" 
                                 alt="Lourdes R. Bustamante" 
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none'">
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1">
                        <div class="p-6">
                            <p class="font-poppins text-2xl text-gray-600 leading-relaxed mb-6 italic">
                                "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
                            </p>
                            <div class="text-right">
                                <h3 class="font-judson text-5xl font-bold text-[#071E4F] mb-1">Lourdes R. Bustamante</h3>
                                <p class="font-poppins text-2xl text-gray-500">President</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- FAQ Section --}}
            <div class="mt-20">
                @php
                $enrollmentFaqs = [
                    [
                        'title' => 'Question 1',
                        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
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

                <x-faq-section :questions="$enrollmentFaqs" helpLink="/contact" helpButtonText="Contact Us">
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
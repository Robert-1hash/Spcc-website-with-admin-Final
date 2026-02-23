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

<div class="elem-container">

    {{-- Title --}}
    <h1 class="elem-title font-bold text-black section-gap mt-4">
        Grade School
    </h1>

    {{-- Banner Image --}}
    <div class="section-gap">
        <img src="/images/academic-dropdown/gradeschool.png" alt="ABM Students" class="banner-img">
    </div>

    {{-- Content Section --}}
    <div class="font-poppins elem-body">

        {{-- Education 6.0 Intro --}}
        <div class="section-gap">
            <h2 class="elem-section-title font-bold text-black mb-4">Education 6.0</h2>
            <p class="text-black leading-relaxed">
                With our commitment to Education 6.0, we are proud to integrate technology into
                every step of the learning process ensuring that your child receives a modern,
                engaging, and future-ready education.
            </p>
        </div>

        {{-- What is Education 6.0 --}}
        <div class="section-gap">
            <h2 class="elem-section-title font-bold text-black mb-4">What is Education 6.0?</h2>
            <ul class="space-y-1 text-black content-indent">
                <p class="mb-2">It's our innovative approach that combines:</p>
                <li>• Blended Learning</li>
                <li>• Competent, values-driven instruction</li>
                <li>• Enriching co-curricular activities</li>
                <li>• Multimedia-aided lessons</li>
                <li>• A computerized database and digital school records</li>
                <li>• The SRA Reading Program for literacy excellence</li>
            </ul>
        </div>

    </div>

    {{-- FAQ Section --}}
    <div class="faq-outer">
        <div class="faq-inner">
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
    .elem-title {
        font-size: clamp(1.5rem, 2.5vw, 2.25rem);
    }
    .elem-section-title {
        font-size: clamp(1.1rem, 1.6vw, 1.35rem);
    }
    .elem-body {
        font-size: clamp(0.9rem, 1.1vw, 1.1rem);
        line-height: 1.75;
    }
    .elem-container {
        max-width: clamp(640px, 90%, 1100px);
        margin-left: auto;
        margin-right: auto;
        padding-left: clamp(1rem, 3vw, 2.5rem);
        padding-right: clamp(1rem, 3vw, 2.5rem);
    }
    .banner-img {
        width: 100%;
        height: auto;
        max-height: clamp(220px, 30vw, 480px);
        object-fit: contain;
        border-radius: 0.5rem;
        display: block;
    }
    .content-indent {
        padding-left: clamp(1rem, 3vw, 2.5rem);
    }
    .faq-outer {
        padding-left: clamp(0.75rem, 3vw, 2rem);
        padding-right: clamp(0.75rem, 3vw, 2rem);
        margin-top: clamp(1.5rem, 3vw, 3rem);
    }
    .faq-inner {
        max-width: clamp(500px, 90%, 900px);
        margin-left: auto;
        margin-right: auto;
    }
    .faq-item {
        background-color: white;
        border-radius: 0.5rem;
        margin-bottom: clamp(0.5rem, 1vw, 1rem);
        transition: background-color 0.2s, box-shadow 0.2s, opacity 0.2s;
    }
    .section-gap {
        margin-bottom: clamp(1.25rem, 2.5vw, 2.5rem);
    }
</style>

<script>
(function() {
    'use strict';

    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');
        console.log('FAQ Script loaded. Found ' + faqItems.length + ' items');

        faqItems.forEach((item, index) => {
            const toggle  = item.querySelector('.faq-toggle');
            const content = item.querySelector('.faq-content');
            const icon    = item.querySelector('.faq-icon');

            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = content.style.display === 'block';

                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.querySelector('.faq-content').style.display = 'none';
                        otherItem.querySelector('.faq-icon').style.transform  = 'rotate(0deg)';
                    }
                });

                content.style.display = isOpen ? 'none'         : 'block';
                icon.style.transform  = isOpen ? 'rotate(0deg)' : 'rotate(45deg)';
            });

            item.addEventListener('mouseenter', function() {
                item.style.backgroundColor = '#f9fafb';
                item.style.boxShadow       = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
                faqItems.forEach((otherItem, otherIndex) => {
                    if (otherIndex !== index) otherItem.style.opacity = '0.5';
                });
            });

            item.addEventListener('mouseleave', function() {
                faqItems.forEach(otherItem => {
                    otherItem.style.backgroundColor = 'white';
                    otherItem.style.boxShadow       = '';
                    otherItem.style.opacity         = '1';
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
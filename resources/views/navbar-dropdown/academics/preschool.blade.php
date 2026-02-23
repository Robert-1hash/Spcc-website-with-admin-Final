@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Preschool')

@section('breadcrumbs')
    <a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Pre-School</span>
@endsection

@section('content')

<div class="preschool-container">

    {{-- Title --}}
    <h1 class="preschool-title font-bold text-black section-gap mt-4">
        Nursery &amp; Kinder
    </h1>

    {{-- Banner Image --}}
    <div class="section-gap">
        <img
            src="/images/academic-dropdown/preschool.png"
            alt="Preschool Students"
            class="banner-img"
        >
    </div>

    {{-- Content Section --}}
    <div class="font-poppins preschool-body">

        {{-- Why Early Childhood Education --}}
        <div class="section-gap">
            <h2 class="preschool-section-title font-bold text-black mb-4">
                Why take the Early Childhood Education?
            </h2>
            <ul class="space-y-2 text-black content-indent">
                <li>• Ensures gradual learning progression for young learners.</li>
                <li>• Prepares students for the structured environment of Grade 1.</li>
                <li>• It lays the foundation for a child's lifelong learning, social skills and overall development.</li>
            </ul>
        </div>

        {{-- Age Requirements --}}
        <div class="section-gap">
            <p class="mb-5 leading-relaxed">
                Check out the age requirements for Nursery and Kinder enrollment at SPCC Caloocan.
            </p>

            {{-- Responsive: list on small, table on medium+ --}}
            <div class="hidden md:block">
                <table class="age-table">
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th>Age Requirement</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-bold">Nursery</td>
                            <td>Must be 4 years old by September 30 of the school year.</td>
                        </tr>
                        <tr>
                            <td class="font-bold">Kinder</td>
                            <td>Must be 5 years old by September 30 of the school year.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Mobile fallback --}}
            <ul class="space-y-2 text-black md:hidden content-indent">
                <li>• <span class="font-bold">Nursery</span> — Must be 4 years old by September 30 of the school year.</li>
                <li>• <span class="font-bold">Kinder</span> — Must be 5 years old by September 30 of the school year.</li>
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
    /* Fluid typography using clamp for 14"–24" monitors */
    .preschool-title {
        font-size: clamp(1.5rem, 2.5vw, 2.25rem);
    }
    .preschool-section-title {
        font-size: clamp(1.1rem, 1.6vw, 1.35rem);
    }
    .preschool-body {
        font-size: clamp(0.9rem, 1.1vw, 1.1rem);
        line-height: 1.75;
    }
    .preschool-container {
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
    /* Tablet and up: let clamp handle it naturally */
    @media (min-width: 768px) {
        .banner-img {
        width: 100%;
        height: auto;
        max-height: clamp(220px, 30vw, 480px);
        object-fit: contain;
        border-radius: 0.5rem;
        display: block;
    }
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
    /* FAQ item hover + spacing */
    .faq-item {
        background-color: white;
        border-radius: 0.5rem;
        margin-bottom: clamp(0.5rem, 1vw, 1rem);
        transition: background-color 0.2s, box-shadow 0.2s, opacity 0.2s;
    }
    /* Gap between sections */
    .section-gap {
        margin-bottom: clamp(1.25rem, 2.5vw, 2.5rem);
    }
    .age-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: clamp(0.75rem, 1.5vw, 1.25rem);
    }
    .age-table th,
    .age-table td {
        text-align: left;
        padding: clamp(0.4rem, 0.8vw, 0.75rem) clamp(0.6rem, 1.2vw, 1.25rem);
        border: 1px solid #e5e7eb;
        font-size: clamp(0.85rem, 1vw, 1rem);
    }
    .age-table th {
        background-color: #f3f4f6;
        font-weight: 700;
    }
</style>

<script>
(function () {
    'use strict';

    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');
        console.log('FAQ Script loaded. Found ' + faqItems.length + ' items');

        faqItems.forEach((item, index) => {
            const toggle  = item.querySelector('.faq-toggle');
            const content = item.querySelector('.faq-content');
            const icon    = item.querySelector('.faq-icon');

            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = content.style.display === 'block';

                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.querySelector('.faq-content').style.display = 'none';
                        otherItem.querySelector('.faq-icon').style.transform  = 'rotate(0deg)';
                    }
                });

                content.style.display         = isOpen ? 'none'           : 'block';
                icon.style.transform          = isOpen ? 'rotate(0deg)'   : 'rotate(45deg)';
            });

            item.addEventListener('mouseenter', function () {
                item.style.backgroundColor = '#f9fafb';
                item.style.boxShadow       = '0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06)';
                faqItems.forEach((other, i) => {
                    if (i !== index) other.style.opacity = '0.5';
                });
            });

            item.addEventListener('mouseleave', function () {
                faqItems.forEach(other => {
                    other.style.backgroundColor = 'white';
                    other.style.boxShadow       = '';
                    other.style.opacity         = '1';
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
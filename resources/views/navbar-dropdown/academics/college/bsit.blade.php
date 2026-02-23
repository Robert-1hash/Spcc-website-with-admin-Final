@extends('layouts.sidebar-breadcrumbs')

@section('title', 'BSIT')

@section('breadcrumbs')
    <a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">BSIT</span>
@endsection

@section('content')

<div class="shs-container">

    {{-- {-- Title --} --}}
    <h1 class="shs-title font-bold text-black section-gap mt-4">
        Bachelor of Science in Information Technology (BSIT)
    </h1>

    {{-- {-- Banner with Quote --} --}}
    <div class="banner-wrap">
        <img src="/images/academic-dropdown/sample.png" alt="BSIT Students" class="banner-img">
        <div class="banner-quote">
            <p>&quot;Innovating the future with<br>technology&quot;</p>
        </div>
    </div>

    {{-- {-- Content --} --}}
    <div class="font-poppins shs-body">

        <div class="section-gap">
            <h2 class="shs-section-title font-bold text-black mb-4">Expertise:</h2>
            <ul class="text-black space-y-2 leading-relaxed content-indent">
                <li>• Possess students for careers in the technology industry by equipping them with a strong foundation in computer science, programming, and software development.</li>
                <li>• Gain practical experience through hands-on projects, internships, and industry collaborations, preparing them to tackle real-world IT challenges.</li>
                <li>• Cultivate innovative and creative thinkers, the program encourages students to develop cutting-edge solutions to complex IT problems, fostering a culture of lifelong learning and adaptability in an ever-evolving technological landscape.</li>
            </ul>
        </div>

        <div class="section-gap">
            <h2 class="shs-section-title font-bold text-black mb-4">Career Path:</h2>
            <ul class="text-black space-y-1 leading-relaxed content-indent">
                <li>• Software Developer</li>
                <li>• Web and Mobile Application Developer</li>
                <li>• Information Technology</li>
                <li>• Consultant</li>
                <li>• Cybersecurity Analyst</li>
                <li>• Cloud Solutions Architect</li>
                <li>• Data Analyst</li>
                <li>• Database Administrator</li>
                <li>• IT Security Specialist</li>
                <li>• Computer Programmer</li>
                <li>• Systems Analyst</li>
                <li>• UI/UX Designer</li>
                <li>• Network Engineer</li>
                <li>• DevOps Engineer</li>
                <li>• IT Support Specialist</li>
                <li>• Game Developer</li>
                <li>• Data Analyst</li>
                <li>• Artificial Intelligence Engineer</li>
                <li>• Blockchain Developer</li>
                <li>• Application Engineer</li>
                <li>• IT Project Manager</li>
                <li>• Systems Director</li>
                <li>• Web Administrator</li>
            </ul>
        </div>

    </div>

    {{-- {-- FAQ --} --}}
    <div class="faq-outer">
        <div class="faq-inner">
            @php
            $enrollmentFaqs = [
                ['title' => 'What documents do I need for enrollment?', 'answer' => 'You need a filled-up application form, report card with LRN, good moral certificate, PSA birth certificate, 2x2 ID pictures, and a long brown envelope.'],
                ['title' => 'When is the enrollment period?', 'answer' => 'Enrollment period typically runs from March to June for the upcoming school year. Please check our announcements for specific dates.'],
                ['title' => 'Can I enroll online?', 'answer' => 'Yes! You can register online through our enrollment portal. After registration, you will need to submit the required documents.'],
                ['title' => 'What are the payment options?', 'answer' => 'We accept cash, check, and online payments. Installment plans are also available for qualified students.'],
                ['title' => 'How do I know if I am accepted?', 'answer' => 'You will receive an email confirmation and acceptance letter within 3-5 business days after submitting your complete requirements.']
            ];
            @endphp
            <x-faq-section :questions="$enrollmentFaqs" helpLink="/contact" helpButtonText="Contact Us">
                Need assistance with your enrollment? Our admissions team is here to help you through every step of the process.
            </x-faq-section>
        </div>
    </div>

</div>

<style>
    .shs-title { font-size: clamp(1.5rem, 2.5vw, 2.25rem); }
    .shs-section-title { font-size: clamp(1.1rem, 1.6vw, 1.35rem); }
    .shs-body { font-size: clamp(0.9rem, 1.1vw, 1.1rem); line-height: 1.75; }
    .shs-container {
        max-width: clamp(640px, 90%, 1100px);
        margin-left: auto; margin-right: auto;
        padding-left: clamp(1rem, 3vw, 2.5rem);
        padding-right: clamp(1rem, 3vw, 2.5rem);
    }
    .banner-wrap { position: relative; background: white; margin-bottom: clamp(1.25rem, 2.5vw, 2.5rem); }
    .banner-img {
        width: 100%;
        height: auto;
        max-height: clamp(220px, 30vw, 480px);
        object-fit: contain;
        border-radius: 0.5rem;
        display: block;
    }
    .banner-quote {
        position: absolute; inset: 0;
        display: flex; align-items: center; justify-content: flex-end;
        padding-right: clamp(1rem, 5vw, 6rem);
    }
    .banner-quote p {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(0.75rem, 1.5vw, 1.25rem);
        font-style: italic; color: black; line-height: 1.4; text-align: left;
    }
    .content-indent { padding-left: clamp(1rem, 3vw, 2.5rem); }
    .faq-outer { padding-left: clamp(0.75rem, 3vw, 2rem); padding-right: clamp(0.75rem, 3vw, 2rem); margin-top: clamp(1.5rem, 3vw, 3rem); }
    .faq-inner { max-width: clamp(500px, 90%, 900px); margin-left: auto; margin-right: auto; }
    .faq-item { background-color: white; border-radius: 0.5rem; margin-bottom: clamp(0.5rem, 1vw, 1rem); transition: background-color 0.2s, box-shadow 0.2s, opacity 0.2s; }
    .section-gap { margin-bottom: clamp(1.25rem, 2.5vw, 2.5rem); }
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
                e.preventDefault(); e.stopPropagation();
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
                item.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06)';
                faqItems.forEach((other, i) => { if (i !== index) other.style.opacity = '0.5'; });
            });
            item.addEventListener('mouseleave', function() {
                faqItems.forEach(other => { other.style.backgroundColor = 'white'; other.style.boxShadow = ''; other.style.opacity = '1'; });
            });
        });
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', initFAQ); } else { initFAQ(); }
})();
</script>
@endsection
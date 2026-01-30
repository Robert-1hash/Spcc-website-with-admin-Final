@extends('layouts.sidebar-breadcrumbs')

@section('title', 'Junior High School')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Academics</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Junior High School</span>
@endsection

@section('content')
            <div>
                <h1 class="text-2xl font-bold text-black mb-4">
                Junior High School
            </h1>

            <div class="mb-6">
                <img src="/images/academic-dropdown/sample.png" alt="ABM Students" class="w-full h-50 object-cover rounded">
            </div>

            <p class="text-sm text-black leading-relaxed mb-6">
                Formal introduction to structured academic learning with focus on foundational literacy and numeracy. Students transition from play-based to curriculum-based education while developing study habits and classroom behavior.
            </p>

            <div>

                <div class="grid grid-cols-1 gap-8 text-sm">
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 7</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• English 7 – World literature, essay writing, grammar refinement, research fundamentals</li>
                            <li>• Mathematics 7 – Algebra I, integers, equations, inequalities, rational numbers</li>
                            <li>• Science 7 – Integrated science (Biology focus), scientific investigation, experimental design</li>
                            <li>• Filipino 7 – Panitikan ng Pilipinas, advanced grammar, sanaysay writing</li>
                            <li>• Araling Panlipunan 7 – Asian studies, Philippine geography and culture</li>
                            <li>• MAPEH 7 – Music theory, Philippine arts, team sports, health and nutrition</li>
                            <li>• TLE 7 – Exploratory courses (Home Economics, Agri-Fishery Arts, Industrial Arts, ICT)</li>
                            <li>• Edukasyon sa Pagpapakatao (EsP) – Values and character formation</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 8</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• English 8 – American and British literature, persuasive writing, speech delivery</li>
                            <li>• Mathematics 8 – Algebra and geometry, functions, logical reasoning, problem-solving</li>
                            <li>• Science 8 – Integrated science (Chemistry and Physics focus), matter, forces, energy</li>
                            <li>• Filipino 8 – Modern Filipino literature, media studies, critical analysis</li>
                            <li>• Araling Panlipunan 8 – Philippine history and government, citizenship education</li>
                            <li>• MAPEH 8 – World music, global arts, individual and dual sports, adolescent health</li>
                            <li>• TLE 8 – Continued exploratory with deeper focus, entrepreneurship basics</li>
                            <li>• Edukasyon sa Pagpapakatao (EsP) – Ethical decision-making, social awareness</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 9</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• English 9 – World literature, academic writing, literary criticism, debate</li>
                            <li>• Mathematics 9 – Advanced algebra, trigonometry, statistics, analytical geometry</li>
                            <li>• Science 9 – Integrated science (Earth science and Biology), research methodology</li>
                            <li>• Filipino 9 – Contemporary literature, investigative journalism, documentary analysis</li>
                            <li>• Araling Panlipunan 9 – Economics, global studies, international relations</li>
                            <li>• MAPEH 9 – Contemporary arts, lifestyle sports, community health, wellness</li>
                            <li>• TLE 9 – Specialization in chosen strand (Computer Programming, Cookery, Caregiving, etc.)</li>
                            <li>• Edukasyon sa Pagpapakatao (EsP) – Leadership, global citizenship, career readiness</li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 10</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• English 10 – Anglo-American literature, research paper writing, formal presentations, media literacy</li>
                            <li>• Mathematics 10 – Advanced algebra, trigonometry, consumer mathematics, data analysis</li>
                            <li>• Science 10 – Integrated science (comprehensive review), research defense, scientific communication</li>
                            <li>• Filipino 10 – 21st-century Filipino literature, thesis writing, cultural criticism</li>
                            <li>• Araling Panlipunan 10 – Philippine issues and challenges, civic engagement, contemporary history</li>
                            <li>• MAPEH 10 – Festival arts, recreational activities, community health programs, fitness planning</li>
                            <li>• TLE 10 – Advanced specialization with National Certification (NC) level preparation</li>
                            <li>• Edukasyon sa Pagpapakatao (EsP) – Life planning, professional ethics, Filipino identity</li>
                        </ul>
                    </div>
                </div>
            </div>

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

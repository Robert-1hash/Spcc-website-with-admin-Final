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
            <div>
                <h1 class="text-2xl font-bold text-black mb-4">
                Grade School
            </h1>

            <div class="mb-6">
                <img src="/images/academic-dropdown/sample.png" alt="ABM Students" class="w-full h-50 object-cover rounded">
            </div>

            <p class="text-sm text-black leading-relaxed mb-6">
                Formal introduction to structured academic learning with focus on foundational literacy and numeracy. Students transition from play-based to curriculum-based education while developing study habits and classroom behavior.
            </p>

            <div>

                <div class="grid grid-cols-1 gap-8 text-sm">

    {{-- GRADE 1 --}}
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 1</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• Emergent Literacy – Letter-sound correspondence, simple word recognition, writing name</li>
                            <li>• Early Numeracy – Number recognition 1-20, basic addition/subtraction concepts, measurement</li>
                            <li>• Science Exploration – Nature observation, basic experiments, five senses</li>
                            <li>• Creative Expression – Arts and crafts, dramatic play, music appreciation</li>
                            <li>• Physical Education – Organized games, basic sports skills, dance</li>
                            <li>• Social Studies Basics – Family, community helpers, cultural awareness</li>
                            <li>• Technology Introduction – Basic computer navigation, educational apps</li>
                        </ul>
                    </div>

                    {{-- GRADE 2 --}}
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 2</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• Reading Comprehension – Story elements, main idea, predictions, fluency building</li>
                            <li>• Composition – Paragraph writing, descriptive sentences, journaling</li>
                            <li>• Mathematics – Addition/subtraction to 100, introduction to multiplication, time and money</li>
                            <li>• Science – Plant and animal life cycles, matter, forces and motion</li>
                            <li>• Filipino/Mother Tongue – Reading and writing in native language</li>
                            <li>• MAPEH (Music, Arts, Physical Education, Health) – Integrated approach</li>
                            <li>• Araling Panlipunan – Philippine symbols, national heroes, community</li>
                        </ul>
                    </div>

                    {{-- GRADE 3 --}}
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 3</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• Literature – Chapter books, genres, character analysis, inference</li>
                            <li>• Grammar and Composition – Parts of speech, essay writing, creative writing</li>
                            <li>• Mathematics – Multiplication and division, fractions, measurement, data interpretation</li>
                            <li>• Science – Ecosystems, states of matter, simple circuits, human body systems</li>
                            <li>• Technology and Livelihood Education (TLE) – Basic computer skills, practical life skills</li>
                            <li>• Social Studies – Philippine geography, provinces, local history</li>
                            <li>• Christian Living/Values Education – Moral development, ethical decision-making</li>
                        </ul>
                    </div>

                    {{-- GRADE 4 --}}
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 4</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• Advanced Reading – Literary analysis, non-fiction texts, research skills</li>
                            <li>• Essay Writing – Multi-paragraph compositions, reports, summaries</li>
                            <li>• Mathematics – Multi-digit operations, decimals, geometry, word problems</li>
                            <li>• Science – Earth science, energy, simple chemistry, scientific method</li>
                            <li>• Filipino – Advanced grammar, Filipino literature, oral communication</li>
                            <li>• Social Studies – Philippine history, government structure, cultural diversity</li>
                            <li>• Computer Education – Word processing, presentations, internet safety</li>
                        </ul>
                    </div>

                    {{-- GRADE 5 --}}
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 5</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• Literature and Criticism – Novel studies, poetry analysis, literary devices</li>
                            <li>• Advanced Composition – Persuasive writing, research papers, editing skills</li>
                            <li>• Mathematics – Advanced fractions, percentages, ratios, algebraic thinking</li>
                            <li>• Science – Cell biology, chemical reactions, solar system, electricity</li>
                            <li>• Filipino/English – Comparative literature, advanced grammar, public speaking</li>
                            <li>• History – Philippine revolutionary period, Asian history</li>
                            <li>• EPP/TLE – Entrepreneurship basics, home economics, agricultural awareness</li>
                        </ul>
                    </div>

                    {{-- GRADE 6 --}}
                    <div>
                        <h2 class="text-base font-bold text-black mb-1">Grade 6</h2>
                        <h3 class="text-base font-semibold text-black mb-3">Specialized Subjects:</h3>
                        <ul class="space-y-1 text-black">
                            <li>• Critical Reading – Complex texts, media literacy, analytical essays</li>
                            <li>• Research Writing – Thesis development, citations, formal reports</li>
                            <li>• Pre-Algebra Mathematics – Integers, equations, coordinate plane, statistics</li>
                            <li>• Integrated Science – Life science, earth science, physical science review</li>
                            <li>• Advanced Filipino – Literary criticism, formal writing, debate</li>
                            <li>• Philippine Studies – Comprehensive history, government, current events</li>
                            <li>• Career Awareness – Introduction to various professions and fields of study</li>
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

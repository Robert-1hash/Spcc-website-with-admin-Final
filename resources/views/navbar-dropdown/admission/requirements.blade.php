@extends('layouts.breadcrumbs')

@section('title', 'Enrollment Requirements')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Admission</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Requirements</span>
@endsection

@section('content')

{{-- Header Section with Tabs --}}
<div class="bg-gradient-to-b from-[#0a1628] to-[#1a2d4a] text-white" style="isolation: isolate; position: relative; z-index: 1;">
    <x-sub-page-header title="REQUIREMENTS" />

{{-- Tab Navigation --}}
<div class="bg-white w-full">
    <div class="w-full">
        {{-- Desktop Tabs (hidden on mobile) --}}
        <div class="hidden sm:flex w-full">
            <button onclick="switchTab('nursery')" id="tab-nursery"
                class="tab-btn flex-1 text-center py-3 px-2 text-xs sm:text-sm lg:text-base font-semibold transition-colors duration-200 border-r border-gray-300"
                style="color:#1a2d4a; border-bottom: 3px solid #EFB402; background-color: #ffffff;">
                Nursery & Kindergarten
            </button>
            <button onclick="switchTab('gradeschool')" id="tab-gradeschool"
                class="tab-btn flex-1 text-center py-3 px-2 text-xs sm:text-sm lg:text-base font-medium transition-colors duration-200 border-r border-gray-300"
                style="color:#000000; background-color: #BABABA; border-bottom: 3px solid transparent;">
                Grade School
            </button>
            <button onclick="switchTab('jhs')" id="tab-jhs"
                class="tab-btn flex-1 text-center py-3 px-2 text-xs sm:text-sm lg:text-base font-medium transition-colors duration-200 border-r border-gray-300"
                style="color:#000000; background-color: #BABABA; border-bottom: 3px solid transparent;">
                Junior High School
            </button>
            <button onclick="switchTab('shs')" id="tab-shs"
                class="tab-btn flex-1 text-center py-3 px-2 text-xs sm:text-sm lg:text-base font-medium transition-colors duration-200 border-r border-gray-300"
                style="color:#000000; background-color: #BABABA; border-bottom: 3px solid transparent;">
                Senior High School
            </button>
            <button onclick="switchTab('college')" id="tab-college"
                class="tab-btn flex-1 text-center py-3 px-2 text-xs sm:text-sm lg:text-base font-medium transition-colors duration-200"
                style="color:#000000; background-color: #BABABA; border-bottom: 3px solid transparent;">
                College
            </button>
        </div>

        {{-- Mobile Dropdown (visible only on mobile) --}}
        <div class="sm:hidden relative w-full">
            <button onclick="toggleMobileDropdown()" id="mobile-tab-btn"
                class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold"
                style="color:#1a2d4a; background-color:#ffffff; border-bottom: 3px solid #EFB402;">
                <span id="mobile-tab-label">Nursery & Kindergarten</span>
                <svg id="mobile-tab-arrow" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="mobile-dropdown" class="hidden absolute left-0 right-0 z-50 shadow-lg" style="background:#ffffff; border: 1px solid #e5e7eb;">
                <button onclick="switchTab('nursery'); closeMobileDropdown('Nursery & Kindergarten')" class="mobile-tab-opt w-full text-left px-4 py-3 text-sm font-medium border-b border-gray-100 hover:bg-yellow-50" style="color:#1a2d4a;">Nursery & Kindergarten</button>
                <button onclick="switchTab('gradeschool'); closeMobileDropdown('Grade School')" class="mobile-tab-opt w-full text-left px-4 py-3 text-sm font-medium border-b border-gray-100 hover:bg-yellow-50" style="color:#1a2d4a;">Grade School</button>
                <button onclick="switchTab('jhs'); closeMobileDropdown('Junior High School')" class="mobile-tab-opt w-full text-left px-4 py-3 text-sm font-medium border-b border-gray-100 hover:bg-yellow-50" style="color:#1a2d4a;">Junior High School</button>
                <button onclick="switchTab('shs'); closeMobileDropdown('Senior High School')" class="mobile-tab-opt w-full text-left px-4 py-3 text-sm font-medium border-b border-gray-100 hover:bg-yellow-50" style="color:#1a2d4a;">Senior High School</button>
                <button onclick="switchTab('college'); closeMobileDropdown('College')" class="mobile-tab-opt w-full text-left px-4 py-3 text-sm font-medium hover:bg-yellow-50" style="color:#1a2d4a;">College</button>
            </div>
        </div>
    </div>
</div>

{{-- Dynamic Content Area --}}
<div class="bg-white">

    {{-- ===== NURSERY & KINDERGARTEN ===== --}}
    <div id="content-nursery" class="tab-content">
        <div class="relative border-b-2 border-black-200 overflow-hidden" style="min-height: 280px;">
            <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-16 py-8 sm:py-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-center">
                    <div class="fade-in-up">
                        <div class="rounded-2xl p-5 sm:p-6 shadow-lg" style="background: linear-gradient(to left, #FFE79E, #EFB402);">
                            <h2 class="font-poppins text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-3">
                                Enrollment Requirements
                            </h2>
                            <div class="space-y-1 text-gray-800 text-sm">
                                <p>1. PSA Birth Certificate</p>
                            </div>
                        </div>
                    </div>
                    {{-- Image: visible on lg+, hidden on mobile --}}
                    <div class="hidden lg:flex fade-in-up justify-center items-end relative" style="animation-delay: 0.1s">
                        <img src="/images/requirements/nursery.png" alt="Nursery Students"
                             class="w-full object-contain object-bottom"
                             style="height: 500px; margin-bottom: -60px; margin-top: -60px; max-width: 100%;">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
            <div class="faq-container px-2 sm:px-6">
                <div class="max-w-7xl mx-auto">
                    @php
                    $nurseryFaqs = [
                        ['title' => 'What is the age requirement for Nursery?', 'answer' => 'Children must be at least 3 years old by June of the school year they are enrolling in.'],
                        ['title' => 'What is the age requirement for Kindergarten?', 'answer' => 'Children must be at least 5 years old by June of the school year they are enrolling in.'],
                        ['title' => 'Do I need to submit original documents?', 'answer' => 'Yes, original documents are required for verification. Photocopies will be kept on file.'],
                        ['title' => 'When is the enrollment period?', 'answer' => 'Enrollment typically runs from March to June. Check our announcements for exact dates.'],
                        ['title' => 'Can I enroll online?', 'answer' => 'Yes! Register through our online portal then submit physical documents to the registrar.'],
                    ];
                    @endphp
                    <x-faq-section :questions="$nurseryFaqs" helpLink="/contact" helpButtonText="Contact Us">
                        Find answers to common questions about enrolling your child in our Nursery and Kindergarten program.
                    </x-faq-section>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== GRADE SCHOOL ===== --}}
    <div id="content-gradeschool" class="tab-content hidden">
        <div class="relative border-b-2 border-black-200 overflow-hidden" style="min-height: 280px;">
            <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-16 py-8 sm:py-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-center">
                    <div class="fade-in-up">
                        <div class="rounded-2xl p-5 sm:p-6 shadow-lg" style="background: linear-gradient(to left, #FFE79E, #EFB402);">
                            <h2 class="font-poppins text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-3">
                                Enrollment Requirements
                            </h2>
                            <div class="space-y-1 text-gray-800 text-sm">
                                <p>1. Accomplished Registration Form</p>
                                <p>2. PSA Birth Certificate</p>
                                <p>3. LRN (Incoming Grade School Student)</p>
                                <p>4. Original Report Card (4th Quarter Grades)</p>
                                <p>5. Form-137 (Grade School Transferees)</p>
                                <p>6. Good Moral Certificate</p>
                                <p>7. 2x2 Picture (Soft Copy and Hard Copy)</p>
                                <p>8. 1x1 Picture (Hard Copy) for school forms</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:flex fade-in-up justify-center items-end relative" style="animation-delay: 0.1s">
                        <img src="/images/requirements/gradeschool.png" alt="Grade School Students"
                             class="w-full object-contain object-bottom"
                             style="height: 500px; margin-bottom: -60px; margin-top: -60px; max-width: 100%;">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
            <div class="faq-container px-2 sm:px-6">
                <div class="max-w-7xl mx-auto">
                    @php
                    $gradeschoolFaqs = [
                        ['title' => 'What documents do I need for Grade School enrollment?', 'answer' => 'You need a report card with LRN, good moral certificate, PSA birth certificate, 2x2 ID pictures, and a long brown envelope.'],
                        ['title' => 'Is a placement test required?', 'answer' => 'Incoming Grade 1 students may be required to take a readiness exam. Transferees may need to take an assessment.'],
                        ['title' => 'How do I transfer from another school?', 'answer' => 'Transferees must submit a Form 137 (Permanent Record) and Form 138 (Report Card) from their previous school along with a transfer credential.'],
                        ['title' => 'What are the payment options?', 'answer' => 'We accept cash, check, and online payments. Installment plans are available for qualified students.'],
                        ['title' => 'How will I know if my child is accepted?', 'answer' => 'You will receive an email confirmation within 3-5 business days after submitting complete requirements.'],
                    ];
                    @endphp
                    <x-faq-section :questions="$gradeschoolFaqs" helpLink="/contact" helpButtonText="Apply now">
                        Find answers to common questions about enrolling in our Grade School program.
                    </x-faq-section>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== JUNIOR HIGH SCHOOL ===== --}}
    <div id="content-jhs" class="tab-content hidden">
        <div class="relative border-b-2 border-black-200 overflow-hidden" style="min-height: 280px;">
            <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-16 py-8 sm:py-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-center">
                    <div class="fade-in-up">
                        <div class="rounded-2xl p-5 sm:p-6 shadow-lg" style="background: linear-gradient(to left, #FFE79E, #EFB402);">
                            <h2 class="font-poppins text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-3">
                                Enrollment Requirements
                            </h2>
                            <div class="space-y-1 text-gray-800 text-sm">
                                <p>1. Accomplished Registration Form</p>
                                <p>2. PSA Birth Certificate</p>
                                <p>3. Certificate of Completion (Incoming Grade 7)</p>
                                <p>4. Original Report Card (4th Quarter Grades)</p>
                                <p>5. Form-137</p>
                                <p>6. Certificate of Good Moral Character (Transferees)</p>
                                <p>7. ESC Certificate (for transferees with ESC from their previous school)</p>
                                <p>8. Updated Medical Certificate</p>
                                <p>9. 2x2 Picture (Soft Copy and Hard Copy)</p>
                                <p>10. 1x1 Picture (Hard Copy) for school forms</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:flex fade-in-up justify-center items-end relative" style="animation-delay: 0.1s">
                        <img src="/images/requirements/jhs.png" alt="Junior High School Students"
                             class="w-full object-contain object-bottom"
                             style="height: 500px; margin-bottom: -60px; margin-top: -60px; max-width: 100%;">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
            <div class="faq-container px-2 sm:px-6">
                <div class="max-w-7xl mx-auto">
                    @php
                    $jhsFaqs = [
                        ['title' => 'What are the requirements for Grade 7 enrollment?', 'answer' => 'Incoming Grade 7 students need Form 138 with LRN, good moral certificate, PSA birth certificate, 2x2 ID pictures, medical certificate, and a long brown envelope.'],
                        ['title' => 'Is there an entrance exam for JHS?', 'answer' => 'Yes, incoming Grade 7 students and transferees are required to take an entrance examination. Please coordinate with the registrar for the schedule.'],
                        ['title' => 'What is the LRN and where do I get it?', 'answer' => 'LRN stands for Learner Reference Number. It is found on your child\'s report card or you may request it from your child\'s previous school.'],
                        ['title' => 'Are there scholarship opportunities?', 'answer' => 'Yes, the school offers academic and need-based scholarships. Please inquire at the scholarship office for more details.'],
                        ['title' => 'What happens if I submit incomplete requirements?', 'answer' => 'Enrollment will be considered conditional. You must complete all requirements within the given grace period or enrollment may be forfeited.'],
                    ];
                    @endphp
                    <x-faq-section :questions="$jhsFaqs" helpLink="/contact" helpButtonText="Apply now">
                        Find answers to common questions about enrolling in our Junior High School program.
                    </x-faq-section>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SENIOR HIGH SCHOOL ===== --}}
    <div id="content-shs" class="tab-content hidden">
        <div class="relative border-b-2 border-black-200 overflow-hidden" style="min-height: 280px;">
            <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-16 py-8 sm:py-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-center">
                    <div class="fade-in-up">
                        <div class="rounded-2xl p-5 sm:p-6 shadow-lg" style="background: linear-gradient(to left, #FFE79E, #EFB402);">
                            <h2 class="font-poppins text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-3">
                                Enrollment Requirements
                            </h2>
                            <div class="space-y-1 text-gray-800 text-sm">
                                <p>1. Accomplished Registration Form</p>
                                <p>2. PSA Birth Certificate</p>
                                <p>3. Certificate of Completion (Incoming Grade 11)</p>
                                <p>4. Original Report Card (4th Quarter Grades)</p>
                                <p>5. Form-137</p>
                                <p>6. Certificate of Good Moral Character</p>
                                <p>7. ESC Certificate (for transferees with ESC from their previous school)</p>
                                <p>8. Updated Medical Certificate</p>
                                <p>9. 2x2 Picture (Soft Copy and Hard Copy)</p>
                                <p>10. 1x1 Picture (Hard Copy) for school forms</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:flex fade-in-up justify-center items-end relative" style="animation-delay: 0.1s">
                        <img src="/images/requirements/shs.png" alt="Senior High School Students"
                             class="w-full object-contain object-bottom"
                             style="height: 500px; margin-bottom: -60px; margin-top: -60px; max-width: 100%;">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
            <div class="faq-container px-2 sm:px-6">
                <div class="max-w-7xl mx-auto">
                    @php
                    $shsFaqs = [
                        ['title' => 'What strands are available in Senior High School?', 'answer' => 'We offer STEM, ABM, HUMSS, and TVL strands. Please consult the guidance office for strand recommendations.'],
                        ['title' => 'Is there an entrance exam for SHS?', 'answer' => 'Yes, all incoming Grade 11 students must take an entrance examination. The strand placement may depend on the results.'],
                        ['title' => 'Can I change strands after enrollment?', 'answer' => 'Strand changes are allowed only before the first week of classes, subject to slot availability and guidance counselor approval.'],
                        ['title' => 'Are there voucher programs available?', 'answer' => 'Yes, the school accepts the DepEd SHS Voucher Program for qualified students. Please inquire at the finance office for details.'],
                        ['title' => 'What are the payment options?', 'answer' => 'We accept cash, check, and online payments. Installment plans and scholarship grants may also be available.'],
                    ];
                    @endphp
                    <x-faq-section :questions="$shsFaqs" helpLink="/contact" helpButtonText="Apply now">
                        Find answers to common questions about enrolling in our Senior High School program.
                    </x-faq-section>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== COLLEGE ===== --}}
    <div id="content-college" class="tab-content hidden">
        <div class="relative border-b-2 border-black-200 overflow-hidden" style="min-height: 280px;">
            <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-16 py-8 sm:py-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-center">
                    <div class="fade-in-up">
                        <div class="rounded-2xl p-5 sm:p-6 shadow-lg" style="background: linear-gradient(to left, #FFE79E, #EFB402);">
                            <h2 class="font-poppins text-base sm:text-lg lg:text-xl font-bold text-gray-900 mb-3">
                                Enrollment Requirements
                            </h2>
                            <div class="space-y-1 text-gray-800 text-sm">
                                <p class="font-semibold text-gray-900">New Student Requirements</p>
                                <p>1. Card</p>
                                <p>2. Form-137</p>
                                <p>3. PSA Birth Certificate</p>
                                <p>4. Certificate of Good Moral Character</p>
                                <p>5. Picture (2x2 and 1x1 Soft and Hard Copies)</p>
                            </div>
                            <div class="mt-4 space-y-1 text-gray-800 text-sm">
                                <p class="font-semibold text-gray-900">Requirements for Transferee:</p>
                                <p>1. Transfer Credential</p>
                                <p>2. Honorable Dismissal</p>
                                <p>3. PSA Birth Certificate</p>
                                <p>4. Certification of grades or Transcript of Records</p>
                                <p>5. Interview</p>
                                <p>6. Picture (2x2 and 1x1 Soft and Hard Copies)</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:flex fade-in-up justify-center items-end relative" style="animation-delay: 0.1s">
                        <img src="/images/requirements/college.png" alt="College Students"
                             class="w-full object-contain object-bottom"
                             style="height: 500px; margin-bottom: -60px; margin-top: -60px; max-width: 100%;">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-4 sm:px-6 md:px-10 lg:px-15 py-6 sm:py-8 md:py-10">
            <div class="faq-container px-2 sm:px-6">
                <div class="max-w-7xl mx-auto">
                    @php
                    $collegeFaqs = [
                        ['title' => 'What courses are available?', 'answer' => 'We offer programs in Business, Education, Engineering, Nursing, and Information Technology among others. Visit our programs page for the full list.'],
                        ['title' => 'Is there an entrance exam for College?', 'answer' => 'Yes, all freshmen applicants must take the College Entrance Examination (CEE). Schedule your exam at the admissions office.'],
                        ['title' => 'How do I apply as a transferee?', 'answer' => 'Transferees must submit a Transcript of Records, Honorable Dismissal, and other required documents. A qualifying examination may also be required.'],
                        ['title' => 'Are there scholarship programs available?', 'answer' => 'Yes, we offer academic, athletic, and need-based scholarships. CHED and UNIFAST programs are also accepted. Inquire at the scholarship office.'],
                        ['title' => 'When is the application deadline?', 'answer' => 'Application deadlines vary per semester. Please check our website or contact the admissions office for the most current schedule.'],
                    ];
                    @endphp
                    <x-faq-section :questions="$collegeFaqs" helpLink="/contact" helpButtonText="Apply now">
                        Find answers to common questions about enrolling in our College programs.
                    </x-faq-section>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.tab-content { display: block; }
.tab-content.hidden { display: none; }

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
.fade-in-up {
    animation: fadeInUp 0.5s ease-out forwards;
    opacity: 0;
}

/* Prevent transition flicker on page load */
.tab-btn,
.faq-item {
    transition-property: transform, box-shadow, background-color, opacity;
    transition-duration: 0.2s;
    transition-timing-function: ease-in-out;
}
/* Mobile dropdown overlay close area */
#mobile-dropdown-overlay {
    position: fixed;
    inset: 0;
    z-index: 40;
}
.tab-btn {
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (min-width: 1280px) {
    .tab-btn {
        white-space: normal;
        font-size: 0.9rem;
        padding-top: 14px;
        padding-bottom: 14px;
    }
}

@media (min-width: 1536px) {
    .tab-btn {
        font-size: 1rem;
        padding-top: 16px;
        padding-bottom: 16px;
    }
}
</style>

<script>
(function () {
    'use strict';

    /* ── Mobile dropdown ── */
    window.toggleMobileDropdown = function () {
        const dd = document.getElementById('mobile-dropdown');
        const arrow = document.getElementById('mobile-tab-arrow');
        const isOpen = !dd.classList.contains('hidden');
        if (isOpen) {
            dd.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';
        } else {
            dd.classList.remove('hidden');
            arrow.style.transform = 'rotate(180deg)';
        }
    };

    window.closeMobileDropdown = function (label) {
        const dd = document.getElementById('mobile-dropdown');
        const arrow = document.getElementById('mobile-tab-arrow');
        const labelEl = document.getElementById('mobile-tab-label');
        dd.classList.add('hidden');
        arrow.style.transform = 'rotate(0deg)';
        if (labelEl) labelEl.textContent = label;
    };

    /* Close dropdown when clicking outside */
    document.addEventListener('click', function (e) {
        const dd = document.getElementById('mobile-dropdown');
        const btn = document.getElementById('mobile-tab-btn');
        if (dd && btn && !dd.contains(e.target) && !btn.contains(e.target)) {
            dd.classList.add('hidden');
            const arrow = document.getElementById('mobile-tab-arrow');
            if (arrow) arrow.style.transform = 'rotate(0deg)';
        }
    });

    /* ── Tab switching ── */
    window.switchTab = function (tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        const panel = document.getElementById('content-' + tab);
        if (panel) {
            panel.classList.remove('hidden');
            /* Re-trigger fade-in animations */
            panel.querySelectorAll('.fade-in-up').forEach(el => {
                el.style.animation = 'none';
                void el.offsetWidth;
                el.style.animation = '';
            });
        }

        /* Reset all desktop tab styles */
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.style.backgroundColor = '#BABABA';
            btn.style.color = '#000000';
            btn.style.borderBottom = '3px solid transparent';
            btn.style.fontWeight = '400';
        });

        /* Activate desktop tab */
        const activeBtn = document.getElementById('tab-' + tab);
        if (activeBtn) {
            activeBtn.style.backgroundColor = '#ffffff';
            activeBtn.style.color = '#1a2d4a';
            activeBtn.style.borderBottom = '3px solid #EFB402';
            activeBtn.style.fontWeight = '700';
        }

        /* Update mobile button underline color */
        const mobileBtn = document.getElementById('mobile-tab-btn');
        if (mobileBtn) {
            mobileBtn.style.borderBottom = '3px solid #EFB402';
        }

        initFAQ(panel);
    };

    /* ── FAQ accordion ── */
    function initFAQ(container) {
        const scope = container || document;
        const faqItems = scope.querySelectorAll('.faq-item');
        faqItems.forEach((item, index) => {
            if (item.dataset.faqBound) return;
            item.dataset.faqBound = '1';
            const toggle  = item.querySelector('.faq-toggle');
            const content = item.querySelector('.faq-content');
            const icon    = item.querySelector('.faq-icon');
            if (!toggle || !content || !icon) return;
            content.style.transition = 'opacity 0.3s ease-in-out';
            icon.style.transition    = 'transform 0.3s ease-in-out';

            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const isOpen = content.style.display === 'block';
                faqItems.forEach(other => {
                    if (other !== item) {
                        const oc = other.querySelector('.faq-content');
                        const oi = other.querySelector('.faq-icon');
                        if (oc) { oc.style.display = 'none'; oc.style.opacity = '0'; }
                        if (oi) oi.style.transform = 'rotate(0deg)';
                    }
                });
                if (isOpen) {
                    content.style.opacity = '0';
                    setTimeout(() => { content.style.display = 'none'; }, 300);
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.display = 'block';
                    setTimeout(() => { content.style.opacity = '1'; }, 10);
                    icon.style.transform = 'rotate(45deg)';
                }
            });

            /* Hover effects — desktop only */
            if (window.matchMedia('(min-width: 1024px)').matches) {
                item.addEventListener('mouseenter', () => {
                    item.style.backgroundColor = '#f9fafb';
                    item.style.boxShadow = '0 10px 15px -3px rgba(0,0,0,.1),0 4px 6px -2px rgba(0,0,0,.05)';
                    item.style.transform = 'translateY(-2px)';
                    faqItems.forEach((o, i) => { if (i !== index) o.style.opacity = '0.6'; });
                });
                item.addEventListener('mouseleave', () => {
                    faqItems.forEach(o => {
                        o.style.backgroundColor = 'white';
                        o.style.boxShadow = '';
                        o.style.transform = 'translateY(0)';
                        o.style.opacity = '1';
                    });
                });
            }
        });
    }

    function boot() { initFAQ(); }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
</script>

@endsection

@push('scripts')
@endpush
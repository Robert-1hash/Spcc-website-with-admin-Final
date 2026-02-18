{{-- resources/views/components/faq-section.blade.php --}}
@props(['questions' => [], 'showHelpCard' => true, 'helpLink' => '#', 'helpButtonText' => 'Apply now'])

<div class="pt-8">
    <div class="w-full h-[2px] bg-gray-300 mb-8"></div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">FREQUENTLY ASKED QUESTIONS</h2>

    <div class="flex flex-col lg:flex-row justify-between items-start gap-8">
        {{-- FAQ Questions Column --}}
        <div class="flex-1 space-y-3" style="max-width: 500px;">
            @forelse($questions as $index => $question)
                <div class="faq-item border-2 border-gray-800 rounded-xl bg-white transition-all duration-300 ease-in-out">
                    <button class="faq-toggle w-full flex items-center justify-between p-4 text-left transition-colors">
                        <span class="font-bold text-gray-900 text-base">{{ $question['title'] ?? 'Question ' . ($index + 1) }}</span>
                        <svg class="faq-icon w-6 h-6 text-gray-900 transition-transform flex-shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                    <div class="faq-content px-4 pb-4 text-gray-700 text-sm" style="display: none;">
                        {{ $question['answer'] ?? 'Answer content goes here.' }}
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No questions available.</p>
            @endforelse
        </div>

        {{-- Help Card Column --}}
        @if($showHelpCard)
            <div class="flex-shrink-0 w-full lg:w-72">
                <div class="bg-white rounded-2xl border-2 border-gray-900 p-6 text-center" style="height: fit-content;">
                    <div class="flex justify-center mb-4">
                        <svg class="w-[85px] h-[85px] text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" fill="none"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                            <circle cx="12" cy="17" r="0.5" fill="currentColor" stroke-width="3"/>
                        </svg>
                    </div>

                    <h3 class="text-base font-bold text-gray-900 mb-4">Do you have more questions?</h3>

                    @if($slot->isNotEmpty())
                        <p class="text-gray-700 text-sm leading-relaxed mb-5">
                            {{ $slot }}
                        </p>
                    @endif
                        <a
                        href="{{ route('contactSPCC') }}"
                        class="inline-block bg-white border-2 border-gray-900 text-gray-900 font-semibold text-sm py-2.5 px-10 rounded-lg hover:bg-gray-900 hover:text-white transition-colors"
                    >
                        {{ $helpButtonText }}
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@once
@push('scripts')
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
                        if (otherContent) otherContent.style.display = 'none';
                        if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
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
                faqItems.forEach((otherItem, otherIndex) => {
                    if (otherIndex !== index) {
                        otherItem.style.opacity = '0.4';
                    }
                });
            });

            item.addEventListener('mouseleave', function() {
                faqItems.forEach(otherItem => {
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
@endpush
@endonce

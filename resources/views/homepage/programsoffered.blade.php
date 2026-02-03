<div class="w-full">
    <div class="bg-[#D1D1D1] py-2 shadow-md">
    <h1
        class="font-bebas text-center text-black
               text-2xl sm:text-2xl md:text-4xl
               font-400 tracking-[1.5px] md:tracking-[2px]
               py-1 sm:py-2
               border-t border-b border-black">
        ACADEMIC PROGRAMS
    </h1>
</div>

    <div class="flex h-[400px] md:h-[450px] lg:h-[500px]" id="accordion-container">
        <!-- PRE-SCHOOL TO JUNIOR HIGH -->
        <div class="program-card relative group overflow-hidden cursor-pointer transition-all duration-700 flex-1"
             data-program="kinder"
             data-title="Pre-School to Grade School"
             data-bg-color="#5A5A5A"
             data-text-color="white"
             data-description="From Kinder to Junior High, we provide a structured path for growth. We begin with foundational literacy and social skills, transition into mastery of core academic subjects, and culminate in developing the critical thinking and independence needed for the future."
             data-mobile-image=""
             onclick="handleCardClick(this)">

            <!-- Desktop Slideshow -->
            <div class="slideshow desktop-slideshow h-full w-full">
                <img src="/images/program-section/preschool-model1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/preschool-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/preschool-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <!-- Mobile Slideshow -->
            <div class="slideshow mobile-slideshow h-full w-full">
                <img src="/images/program-section/mobile/preschool-mobile1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="/images/program-section/mobile/preschool-mobile2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="/images/program-section/mobile/preschool-mobile3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>

            <div class="absolute inset-0 bg-black/20 group-hover:bg-gradient-to-t group-hover:from-black/80 group-hover:via-black/40 group-hover:to-transparent transition-all duration-500">
            </div>
            <div class="collapsed-view absolute inset-0 flex items-center justify-center transition-opacity duration-500">
                <div class="absolute bottom-4 left-0 right-0 text-center group-hover:top-1/2 group-hover:-translate-y-1/2 group-hover:bottom-auto transition-all duration-500">
                    <h2 class="text-programoffer text-white text-[50px] font-bold px-2">
                        PRE-SCHOOL TO <br> GRADE SCHOOL
                    </h2>
                    <p class="text-white text-xs md:text-sm mt-2 tracking-widest uppercase hidden md:group-hover:block animate-pulse-slow">
                        Click to expand
                    </p>
                </div>
            </div>
            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#D0D0D0] flex items-center justify-center">
                <h2 class="text-black text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap text-center">
                    PRE-SCHOOL TO <br>  GRADE SCHOOL
                </h2>
            </div>
            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#D0D0D0]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-black">PRE-SCHOOL TO GRADE SCHOOL</h2>
                    <button onclick="event.stopPropagation(); toggleCard(this.closest('.program-card'));" class="text-black hover:text-gray-600 text-2xl font-bold leading-none">
                        ×
                    </button>
                </div>
                <div class="bg-white border-4 border-black rounded-lg mb-1 flex-shrink-0 relative expanded-slideshow overflow-hidden h-44 md:h-60">
                    <img src="/images/program-section/expanded-card/kgs-unif1.png" class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-100 transition-opacity duration-1000" alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/kgs-unif2.png" class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                    alt="Formal Uniform">
                </div>

                <div class="flex gap-4 flex-1">
                    <div class="flex-1 bg-white border-4 border-black rounded-lg p-3 min-h-[140px] flex justify-between">
                        <div class="flex-1">
                            <h3 class="text-base md:text-lg font-bold mb-2">Description</h3>
                            <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                                From Kinder to Junior High, we provide a structured path for growth. We begin with foundational literacy and social skills, transition into mastery of core academic subjects, and culminate in developing the critical thinking and independence needed for the future.
                            </p>
                        </div>
                        <div class="flex flex-col gap-3 justify-center ml-4">
                            <button class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap">
                                Apply now
                            </button>
                            <button class="bg-white hover:bg-gray-100 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg border-2 border-black transition whitespace-nowrap">
                                See More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SENIOR HIGH SCHOOL -->
        <div class="program-card relative group overflow-hidden cursor-pointer transition-all duration-700 flex-1"
             data-program="senior"
             data-title="Senior High School"
             data-bg-color="#5A5A5A"
             data-text-color="white"
             data-description="Our Senior High School program prepares students for college and career success through specialized tracks and comprehensive academic preparation."
             data-mobile-image=""
             onclick="handleCardClick(this)">

            <!-- Desktop Slideshow -->
            <div class="slideshow desktop-slideshow h-full w-full">
                <img src="/images/program-section/seniorhigh-model1.png" class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/seniorhigh-model2.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/seniorhigh-model3.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <!-- Mobile Slideshow -->
            <div class="slideshow mobile-slideshow h-full w-full">
                <img src="/images/program-section/mobile/seniorhigh-mobile1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="/images/program-section/mobile/seniorhigh-mobile2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="/images/program-section/mobile/seniorhigh-mobile3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>

            <div class="absolute inset-0 bg-black/20 group-hover:bg-gradient-to-t group-hover:from-black/80 group-hover:via-black/40 group-hover:to-transparent transition-all duration-500"></div>

            <div class="collapsed-view absolute inset-0 flex items-center justify-center transition-opacity duration-500">
                <div class="absolute bottom-4 left-0 right-0 text-center group-hover:top-1/2 group-hover:-translate-y-1/2 group-hover:bottom-auto transition-all duration-500">
                    <h2 class="text-programoffer text-white text-[48px] font-bold tracking-wide leading-tight px-2">
                        JUNIOR TO <br> SENIOR HIGH SCHOOL
                    </h2>
                    <p class="text-white text-xs md:text-sm mt-2 tracking-widest uppercase hidden md:group-hover:block animate-pulse-slow">
                        Click to expand
                    </p>
                </div>
            </div>

            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#59A7FF] flex items-center justify-center">
                <h2 class="text-black text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap text-center">
                     JUNIOR TO <br> SENIOR HIGH SCHOOL
                </h2>
            </div>

            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#59A7FF]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-black">JUNIOR TO SENIOR HIGH SCHOOL</h2>
                    <button onclick="event.stopPropagation(); toggleCard(this.closest('.program-card'));" class="text-black hover:text-gray-600 text-2xl font-bold leading-none">
                        ×
                    </button>
                </div>

                <div class="bg-white border-4 border-black rounded-lg mb-1 flex-shrink-0 relative expanded-slideshow overflow-hidden h-44 md:h-60">
                    <img src="/images/program-section/expanded-card/shs-unif1.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-100 transition-opacity duration-1000"
                         alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/shs-unif2.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                         alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/shs-unif3.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                         alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/shs-unif4.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                         alt="Formal Uniform">

                </div>

                <div class="flex gap-4 flex-1">
                    <div class="flex-1 bg-white border-4 border-black rounded-lg p-3 min-h-[140px] flex justify-between">
                        <div class="flex-1">
                            <h3 class="text-base md:text-lg font-bold mb-2">Description</h3>
                            <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                                Our Senior High School program prepares students for college and career success through specialized tracks and comprehensive academic preparation.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 justify-center ml-4">
                            <button class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap">
                                Apply now
                            </button>
                            <button class="bg-white hover:bg-gray-100 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg border-2 border-black transition whitespace-nowrap">
                                See More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLLEGE LEVEL -->
        <div class="program-card relative group overflow-hidden cursor-pointer transition-all duration-700 flex-1"
             data-program="college"
             data-title="College Level"
             data-bg-color="#5A5A5A"
             data-text-color="white"
             data-description="Our college programs offer comprehensive degree courses designed to prepare students for professional success and leadership in their chosen fields."
             data-mobile-image=""
             onclick="handleCardClick(this)">

            <!-- Desktop Slideshow -->
            <div class="slideshow desktop-slideshow h-full w-full">
                <img src="/images/program-section/college-model1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/college-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/college-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <!-- Mobile Slideshow -->
            <div class="slideshow mobile-slideshow h-full w-full">
                <img src="/images/program-section/mobile/college-mobile1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="/images/program-section/mobile/college-mobile2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="/images/program-section/mobile/college-mobile3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>

            <div class="absolute inset-0 bg-black/20 group-hover:bg-gradient-to-t group-hover:from-black/80 group-hover:via-black/40 group-hover:to-transparent transition-all duration-500"></div>

            <!-- Collapsed View -->
            <div class="collapsed-view absolute inset-0 flex items-center justify-center transition-opacity duration-500">
                <div class="absolute bottom-4 left-0 right-0 text-center group-hover:top-1/2 group-hover:-translate-y-1/2 group-hover:bottom-auto transition-all duration-500">
                    <h2 class="text-programoffer text-white text-[50px] font-bold tracking-wide leading-tight px-2">
                        COLLEGE LEVEL
                    </h2>
                    <p class="text-white text-xs md:text-sm mt-2 tracking-widest uppercase hidden md:group-hover:block animate-pulse-slow">
                        Click to expand
                    </p>
                </div>
            </div>

            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#05173B] flex items-center justify-center">
                <h2 class="text-white text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap">
                    COLLEGE LEVEL
                </h2>
            </div>

            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#05173B]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-white">COLLEGE LEVEL</h2>
                    <button onclick="event.stopPropagation(); toggleCard(this.closest('.program-card'));" class="text-white hover:text-gray-600 text-2xl font-bold leading-none">
                        ×
                    </button>
                </div>

                <div class="bg-white border-4 border-black rounded-lg mb-1 flex-shrink-0 relative expanded-slideshow overflow-hidden h-44 md:h-60">
                    <img src="/images/program-section/expanded-card/college-unif1.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-100 transition-opacity duration-1000"
                         alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/college-unif2.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                         alt="Formal Uniform">
                </div>

                <div class="flex gap-4 flex-1">
                    <div class="flex-1 bg-white border-4 border-black rounded-lg p-3 min-h-[140px] flex justify-between">
                        <div class="flex-1">
                            <h3 class="text-base md:text-lg font-bold mb-2">Description</h3>
                            <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                                Our college programs offer comprehensive degree courses designed to prepare students for professional success and leadership in their chosen fields.
                            </p>
                        </div>
                        <div class="flex flex-col gap-3 justify-center ml-4">
                            <button class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap">
                                Apply now
                            </button>
                            <button class="bg-white hover:bg-gray-100 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg border-2 border-black transition whitespace-nowrap">
                                See More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Modal -->
<div id="mobileModal" class="modal-overlay" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <!-- Modal Header with dynamic background -->
        <div id="modalHeader" class="modal-header flex justify-between items-center px-6 py-2">
            <h2 id="modalTitle" class="text-xl font-bold text-white"></h2>
            <button onclick="closeModal()" class="text-white hover:text-gray-300 text-3xl font-bold leading-none">
                ×
            </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 pb-6 pt-6 bg-white">
            <!-- Modal Image - Placeholder only -->
            <div class="bg-gray-300 rounded-lg mb-4 overflow-hidden relative" style="height: 100px;" id="modalImageContainer">
                <!-- Placeholder will show by default -->
                <div id="modalPlaceholder" class="w-full h-full flex items-center justify-center text-gray-500 bg-gray-300">
                    <span class="text-sm">Image Preview</span>
                </div>
                <!-- This img tag will be used when you add data-mobile-image -->
                <img id="modalImage" src="" alt="Program Image" class="w-full h-full object-cover hidden">
            </div>

            <!-- Description Section -->
            <div class="bg-gray-100 rounded-lg p-4 mb-2">
                <h3 class="text-lg font-bold mb-3 text-black">Description</h3>
                <p id="modalDescription" class="text-gray-900 text-sm leading-relaxed"></p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3">
                <button class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold px-6 py-4 rounded-lg transition w-full text-base">
                    Apply now
                </button>
                <button class="bg-gray-600 hover:bg-gray-700 text-white font-bold px-6 py-4 rounded-lg transition w-full text-base">
                    See More
                </button>
            </div>
        </div>
    </div>
</div>

<!-- SLIDESHOW SCRIPT -->
<script>
// Slideshow for collapsed cards
document.querySelectorAll('.slideshow').forEach(slideshow => {
    const slides = slideshow.querySelectorAll('.slide');
    let index = 0;

    setInterval(() => {
        slides[index].classList.remove('opacity-100');
        slides[index].classList.add('opacity-0');

        index = (index + 1) % slides.length;

        slides[index].classList.remove('opacity-0');
        slides[index].classList.add('opacity-100');
    }, 3000);
});

// Slideshow for expanded cards (desktop)
document.querySelectorAll('.expanded-slideshow').forEach(slideshow => {
    const slides = slideshow.querySelectorAll('.expanded-slide');
    let index = 0;

    setInterval(() => {
        slides[index].classList.remove('opacity-100');
        slides[index].classList.add('opacity-0');

        index = (index + 1) % slides.length;

        slides[index].classList.remove('opacity-0');
        slides[index].classList.add('opacity-100');
    }, 3000);
});

// Handle card click - different behavior for mobile vs desktop
function handleCardClick(el) {
    const isMobile = window.innerWidth < 768;

    if (isMobile) {
        openModal(el);
    } else {
        toggleCard(el);
    }
}

// Desktop toggle function (original)
function toggleCard(el) {
    const cards = document.querySelectorAll('.program-card');
    const isExpanded = el.classList.contains('expanded');

    cards.forEach(card => {
        const collapsedView = card.querySelector('.collapsed-view');
        const expandedView = card.querySelector('.expanded-view');
        const squishedView = card.querySelector('.squished-view');

        if (card === el && !isExpanded) {
            card.classList.add('expanded');
            card.classList.remove('flex-1');
            card.style.flex = '3';
            collapsedView.style.opacity = '0';
            collapsedView.style.pointerEvents = 'none';
            squishedView.style.opacity = '0';
            squishedView.style.pointerEvents = 'none';
            expandedView.style.opacity = '1';
            expandedView.style.pointerEvents = 'auto';
        } else {
            card.classList.remove('expanded');
            card.classList.remove('flex-1');
            card.style.flex = isExpanded ? '1' : '0 0 100px';

            if (isExpanded || card !== el) {
                collapsedView.style.opacity = isExpanded ? '1' : '0';
                collapsedView.style.pointerEvents = isExpanded ? 'auto' : 'none';
                squishedView.style.opacity = isExpanded ? '0' : '1';
                squishedView.style.pointerEvents = isExpanded ? 'none' : 'auto';
            }
            expandedView.style.opacity = '0';
            expandedView.style.pointerEvents = 'none';
        }
    });

    if (isExpanded) {
        cards.forEach(card => {
            card.classList.remove('expanded');
            card.classList.add('flex-1');
            card.style.flex = '1';
            card.querySelector('.collapsed-view').style.opacity = '1';
            card.querySelector('.collapsed-view').style.pointerEvents = 'auto';
            card.querySelector('.squished-view').style.opacity = '0';
            card.querySelector('.squished-view').style.pointerEvents = 'none';
            card.querySelector('.expanded-view').style.opacity = '0';
            card.querySelector('.expanded-view').style.pointerEvents = 'none';
        });
    }
}

// Mobile modal functions
function openModal(cardElement) {
    const modal = document.getElementById('mobileModal');
    const modalHeader = document.getElementById('modalHeader');
    const modalTitle = document.getElementById('modalTitle');
    const modalDescription = document.getElementById('modalDescription');
    const modalImage = document.getElementById('modalImage');
    const modalPlaceholder = document.getElementById('modalPlaceholder');

    // Get data from card
    const title = cardElement.dataset.title;
    const description = cardElement.dataset.description;
    const bgColor = cardElement.dataset.bgColor;
    const mobileImage = cardElement.dataset.mobileImage;

    // Set modal content
    modalTitle.textContent = title;
    modalDescription.textContent = description;

    // Set header background color
    modalHeader.style.backgroundColor = bgColor;

    // Handle mobile image - show placeholder if no image exists
    if (mobileImage && mobileImage !== '') {
        // Try to load the image
        const img = new Image();
        img.onload = function() {
            modalImage.src = mobileImage;
            modalImage.classList.remove('hidden');
            modalPlaceholder.classList.add('hidden');
        };
        img.onerror = function() {
            // If image fails to load, show placeholder
            modalImage.classList.add('hidden');
            modalPlaceholder.classList.remove('hidden');
        };
        img.src = mobileImage;
    } else {
        // No image specified, show placeholder
        modalImage.classList.add('hidden');
        modalPlaceholder.classList.remove('hidden');
    }

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(event) {
    if (event && event.target !== event.currentTarget && !event.target.closest('button')) {
        return;
    }

    const modal = document.getElementById('mobileModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Handle window resize
window.addEventListener('resize', () => {
    const modal = document.getElementById('mobileModal');
    if (window.innerWidth >= 768 && modal.classList.contains('active')) {
        closeModal();
    }
});
</script>

<style>
.font-bebas {
    font-family: 'Bebas Neue', sans-serif;
}

.text-programoffer {
    font-family: 'Impact', sans-serif;
}

@keyframes pulse-slow {
    0% {
        opacity: 0.7;
        transform: scale(1);
    }
    50% {
        opacity: 1;
        transform: scale(1.08);
    }
    100% {
        opacity: 0.7;
        transform: scale(1);
    }
}

.animate-pulse-slow {
    animation: pulse-slow 1.8s ease-in-out infinite;
}

/* Mobile Modal Styles */
.modal-overlay {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.7);
    z-index: 1000;
    display: none;
    animation: fadeIn 0.3s ease-in-out;
}

.modal-overlay.active {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

.modal-content {
    background: white;
    width: 100%;
    max-width: 400px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 0.75rem;
    animation: slideUp 0.3s ease-out;
}

.modal-header {
    border-radius: 0.75rem 0.75rem 0 0;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Hide mobile slideshow on desktop, show desktop slideshow */
@media (min-width: 768px) {
    .modal-overlay {
        display: none !important;
    }

    .mobile-slideshow {
        display: none !important;
    }

    .desktop-slideshow {
        display: block !important;
    }
}

/* Mobile: Stack vertically and show mobile slideshow */
@media (max-width: 767px) {
    #accordion-container {
        flex-direction: column !important;
        height: auto !important;
    }

    .program-card {
        height: 180px !important;
        flex: none !important;
    }

    /* Hide desktop slideshow on mobile, show mobile slideshow */
    .desktop-slideshow {
        display: none !important;
    }

    .mobile-slideshow {
        display: block !important;
    }

    /* Adjust overlay for mobile */
    .program-card .absolute.inset-0.bg-black\/20 {
        background: rgba(0, 0, 0, 0.3) !important;
    }

    /* Reduce text size in mobile */
    .program-card .text-programoffer {
        font-size: 28px !important;
        line-height: 1.2 !important;
    }

    /* Hide desktop expansion elements on mobile */
    .program-card .expanded-view,
    .program-card .squished-view {
        display: none !important;
    }
}
</style>

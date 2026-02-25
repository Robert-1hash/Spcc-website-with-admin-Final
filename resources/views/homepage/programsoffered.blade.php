<div class="snap-section">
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

    <div class="flex h-[calc(100vh-160px)]" id="accordion-container">
        <!-- PRE-SCHOOL TO JUNIOR HIGH -->
        <div class="program-card relative group overflow-hidden transition-all duration-700 flex-1"
             data-program="kinder"
             data-title="Pre-School to Grade School"
             data-bg-color="#2563EB"
             style="background: radial-gradient(circle, #60A5FA 0%, #2563EB 100%);"
             data-text-color="white"
             data-description="From Kinder to Junior High, we provide a structured path for growth. We begin with foundational literacy and social skills, transition into mastery of core academic subjects, and culminate in developing the critical thinking and independence needed for the future."
             data-mobile-image="/images/program-section/preschool-model1.png"
             data-slideshow-images='["/images/program-section/expanded-card/kgs-unif1.png", "/images/program-section/expanded-card/kgs-unif2.png"]'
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

            <!-- Mobile Slideshow (uses same desktop images) -->
            <div class="slideshow mobile-slideshow h-full w-full">
                <img src="/images/program-section/preschool-model1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000"
                     alt="Pre-School to Grade School">
                <img src="/images/program-section/preschool-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                     alt="Pre-School to Grade School">
                <img src="/images/program-section/preschool-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                     alt="Pre-School to Grade School">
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
            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#2563EB] flex items-center justify-center">
                <h2 class="text-white text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap text-center">
                    PRE-SCHOOL TO <br>  GRADE SCHOOL
                </h2>
            </div>
            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#2563EB]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-white">PRE-SCHOOL TO GRADE SCHOOL</h2>
                    <button onclick="event.stopPropagation(); toggleCard(this.closest('.program-card'));" class="text-white hover:text-gray-300 text-2xl font-bold leading-none">
                        ×
                    </button>
                </div>
                <div class="bg-white border-4 border-black rounded-lg mb-3 flex-1 relative expanded-slideshow overflow-hidden" style="min-height: 180px;">
                    <img src="/images/program-section/expanded-card/kgs-unif1.png" class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-100 transition-opacity duration-1000" alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/kgs-unif2.png" class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                    alt="Formal Uniform">
                </div>

                <div class="flex gap-4 flex-shrink-0">
    <div class="flex-1 bg-white border-4 border-black rounded-lg p-3 flex justify-between">
                        <div class="flex-1">
                            <h3 class="text-base md:text-lg font-bold mb-2">Description</h3>
                            <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                                From Kinder to Junior High, we provide a structured path for growth. We begin with foundational literacy and social skills, transition into mastery of core academic subjects, and culminate in developing the critical thinking and independence needed for the future.
                            </p>
                        </div>
                        <div class="flex flex-col gap-3 justify-center ml-4">
                            <a href="https://registration.spcc.edu.ph" target="_blank" class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap inline-block text-center">
                                Apply now
                            </a>
                            <a href="http://127.0.0.1:8000/academic-pre-school" class="bg-white hover:bg-gray-100 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg border-2 border-black transition whitespace-nowrap inline-block text-center">
                                See More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SENIOR HIGH SCHOOL -->
        <div class="program-card relative group overflow-hidden transition-all duration-700 flex-1"
             data-program="senior"
             data-title="Junior to Senior High School"
             data-bg-color="#F59E0B"
             style="background: radial-gradient(circle, #FCD34D 0%, #D97706 100%);"
             data-text-color="white"
             data-description="Our Senior High School program prepares students for college and career success through specialized tracks and comprehensive academic preparation."
             data-mobile-image="/images/program-section/seniorhigh-model1.png"
             data-slideshow-images='["/images/program-section/expanded-card/shs-unif1.png", "/images/program-section/expanded-card/shs-unif2.png", "/images/program-section/expanded-card/shs-unif3.png", "/images/program-section/expanded-card/shs-unif4.png"]'
             onclick="handleCardClick(this)">

            <!-- Desktop Slideshow -->
            <div class="slideshow desktop-slideshow h-full w-full">
                <img src="/images/program-section/seniorhigh-model1.png" class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/seniorhigh-model2.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/seniorhigh-model3.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <!-- Mobile Slideshow (uses same desktop images) -->
            <div class="slideshow mobile-slideshow h-full w-full">
                <img src="/images/program-section/seniorhigh-model1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000"
                     alt="Junior to Senior High School">
                <img src="/images/program-section/seniorhigh-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                     alt="Junior to Senior High School">
                <img src="/images/program-section/seniorhigh-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                     alt="Junior to Senior High School">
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

            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#F59E0B] flex items-center justify-center">
                <h2 class="text-white text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap text-center">
                     JUNIOR TO <br> SENIOR HIGH SCHOOL
                </h2>
            </div>

            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#F59E0B]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-white">JUNIOR TO SENIOR HIGH SCHOOL</h2>
                    <button onclick="event.stopPropagation(); toggleCard(this.closest('.program-card'));" class="text-white hover:text-gray-300 text-2xl font-bold leading-none">
                        ×
                    </button>
                </div>

                <div class="bg-white border-4 border-black rounded-lg mb-3 flex-1 relative expanded-slideshow overflow-hidden" style="min-height: 180px;">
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

                <div class="flex gap-4 flex-shrink-0">
    <div class="flex-1 bg-white border-4 border-black rounded-lg p-3 flex justify-between">
                        <div class="flex-1">
                            <h3 class="text-base md:text-lg font-bold mb-2">Description</h3>
                            <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                                Our Senior High School program prepares students for college and career success through specialized tracks and comprehensive academic preparation.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 justify-center ml-4">
                            <a href="https://registration.spcc.edu.ph" target="_blank" class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap inline-block text-center">
                                Apply now
                            </a>
                            <a href="http://127.0.0.1:8000/academic-highschool" class="bg-white hover:bg-gray-100 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg border-2 border-black transition whitespace-nowrap inline-block text-center">
                                See More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLLEGE LEVEL -->
        <div class="program-card relative group overflow-hidden transition-all duration-700 flex-1"
             data-program="college"
             data-title="College Level"
             data-bg-color="#05173B"
             style="background: radial-gradient(circle, #1E3A8A 0%, #05173B 100%);"
             data-text-color="white"
             data-description="Our college programs offer comprehensive degree courses designed to prepare students for professional success and leadership in their chosen fields."
             data-mobile-image="/images/program-section/college-model1.png"
             data-slideshow-images='["/images/program-section/expanded-card/college-unif1.png", "/images/program-section/expanded-card/college-unif2.png"]'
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

            <!-- Mobile Slideshow (uses same desktop images) -->
            <div class="slideshow mobile-slideshow h-full w-full">
                <img src="/images/program-section/college-model1.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000"
                     alt="College Level">
                <img src="/images/program-section/college-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                     alt="College Level">
                <img src="/images/program-section/college-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                     alt="College Level">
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
                    <button onclick="event.stopPropagation(); toggleCard(this.closest('.program-card'));" class="text-white hover:text-gray-300 text-2xl font-bold leading-none">
                        ×
                    </button>
                </div>

                <div class="bg-white border-4 border-black rounded-lg mb-3 flex-1 relative expanded-slideshow overflow-hidden" style="min-height: 180px;">
                    <img src="/images/program-section/expanded-card/college-unif1.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-100 transition-opacity duration-1000"
                         alt="Formal Uniform">
                    <img src="/images/program-section/expanded-card/college-unif2.png"
                         class="expanded-slide w-full h-full object-cover absolute inset-0 opacity-0 transition-opacity duration-1000"
                         alt="Formal Uniform">
                </div>

                <div class="flex gap-4 flex-shrink-0">
    <div class="flex-1 bg-white border-4 border-black rounded-lg p-3 flex justify-between">
                        <div class="flex-1">
                            <h3 class="text-base md:text-lg font-bold mb-2">Description</h3>
                            <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                                Our college programs offer comprehensive degree courses designed to prepare students for professional success and leadership in their chosen fields.
                            </p>
                        </div>
                        <div class="flex flex-col gap-3 justify-center ml-4">
                            <a href="https://registration.spcc.edu.ph" target="_blank" class="bg-yellow-400 hover:bg-yellow-500 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap inline-block text-center">
                                Apply now
                            </a>
                            <a href="http://127.0.0.1:8000/academic-BSIT" class="bg-white hover:bg-gray-100 text-black text-sm md:text-base font-semibold px-6 py-2 rounded-lg border-2 border-black transition whitespace-nowrap inline-block text-center">
                                See More
                            </a>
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
        <div id="modalHeader" class="modal-header flex justify-between items-center px-6 py-4">
            <h2 id="modalTitle" class="text-xl font-bold text-white"></h2>
            <button onclick="closeModal()" class="text-white hover:text-gray-300 text-3xl font-bold leading-none">
                ×
            </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 pb-6 pt-4 bg-white">
            <!-- Modal Slideshow Container with Border (like desktop) -->
            <div class="bg-white border-4 border-black rounded-lg mb-4 overflow-hidden relative modal-slideshow" style="height: 280px;" id="modalImageContainer">
                <!-- Slideshow images will be inserted here dynamically -->
            </div>

            <!-- Description Section -->
            <div class="bg-gray-100 rounded-lg p-4 mb-4">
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


document.querySelectorAll('.expanded-view').forEach(view => {
    view.addEventListener('click', (e) => {
        // Prevent clicks inside expanded view from closing it
        // unless it's the close button or a link
        if (!e.target.closest('button') && !e.target.closest('a')) {
            e.stopPropagation();
        }
    });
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
        // Only toggle if card is not already expanded
        if (!el.classList.contains('expanded')) {
            toggleCard(el);
        }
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

// Variable to store modal slideshow interval
let modalSlideshowInterval = null;

function getScrollContainer() {
    // Adjust this selector to match your actual snap/scroll container
    return document.querySelector('.snap-container') || document.documentElement || document.body;
}

function openModal(cardElement) {
    const modal = document.getElementById('mobileModal');
    const modalHeader = document.getElementById('modalHeader');
    const modalTitle = document.getElementById('modalTitle');
    const modalDescription = document.getElementById('modalDescription');
    const modalImageContainer = document.getElementById('modalImageContainer');

    const title = cardElement.dataset.title;
    const description = cardElement.dataset.description;
    const bgColor = cardElement.dataset.bgColor;
    const textColor = cardElement.dataset.textColor;
    const slideshowImages = JSON.parse(cardElement.dataset.slideshowImages || '[]');

    modalTitle.textContent = title;
    modalDescription.textContent = description;
    modalHeader.style.backgroundColor = bgColor;
    modalTitle.style.color = textColor;

    modalImageContainer.innerHTML = '';
    if (modalSlideshowInterval) clearInterval(modalSlideshowInterval);

    if (slideshowImages.length > 0) {
        slideshowImages.forEach((imageSrc, index) => {
            const img = document.createElement('img');
            img.src = imageSrc;
            img.alt = title;
            img.className = 'modal-slide w-full h-full object-cover absolute inset-0 transition-opacity duration-1000';
            img.style.opacity = index === 0 ? '1' : '0';
            modalImageContainer.appendChild(img);
        });

        if (slideshowImages.length > 1) {
            let currentIndex = 0;
            const slides = modalImageContainer.querySelectorAll('.modal-slide');
            modalSlideshowInterval = setInterval(() => {
                slides[currentIndex].style.opacity = '0';
                currentIndex = (currentIndex + 1) % slides.length;
                slides[currentIndex].style.opacity = '1';
            }, 3000);
        }
    }

    // ✅ Lock the scroll container (NOT body) — avoids snap jump
    const scrollEl = getScrollContainer();
    document.body.dataset.scrollTop = scrollEl.scrollTop;
    scrollEl.style.overflow = 'hidden';

    modal.classList.add('active');
}

function closeModal(event) {
    if (event && event.target !== event.currentTarget && !event.target.closest('button')) {
        return;
    }

    const modal = document.getElementById('mobileModal');
    modal.classList.remove('active');

    // ✅ Restore scroll container — no body position tricks
    const scrollEl = getScrollContainer();
    const savedScrollTop = parseInt(document.body.dataset.scrollTop || '0', 10);
    scrollEl.style.overflow = '';
    scrollEl.scrollTop = savedScrollTop;

    if (modalSlideshowInterval) {
        clearInterval(modalSlideshowInterval);
        modalSlideshowInterval = null;
    }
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
/* Enable scroll snapping on parent container (if needed) */
html {
    scroll-behavior: smooth;
}

/* If your page has a scroll container, add this class to it */
.snap-container {
    scroll-snap-type: y mandatory;
    overflow-y: scroll;
    height: 100vh;
}

.snap-start {
    scroll-snap-align: start;
}

.snap-always {
    scroll-snap-stop: always;
}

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

/* Cursor Management for Program Cards */
/* Default cursor for cards */
.program-card {
    cursor: default;
}

/* Pointer cursor only when NOT expanded (collapsed state) */
.program-card:not(.expanded) {
    cursor: pointer;
}

/* Default cursor for expanded card */
.program-card.expanded {
    cursor: default !important;
}

/* Default cursor for all elements in expanded view */
.program-card.expanded .expanded-view,
.program-card.expanded .expanded-view * {
    cursor: default !important;
}

/* Pointer cursor ONLY for buttons and links in expanded view */
.program-card.expanded .expanded-view button,
.program-card.expanded .expanded-view a {
    cursor: pointer !important;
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

/* Modal slideshow container */
.modal-slideshow {
    position: relative;
    background-color: white; /* White background to match modal */
}

.modal-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover; /* Cover to fill the space */
    object-position: center 40%; /* Position to show more of the students */
    transition: opacity 1s ease-in-out;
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
        height: 300px !important;
        flex: none !important;
    }

    /* Hide desktop slideshow on mobile, show mobile slideshow */
    .desktop-slideshow {
        display: none !important;
    }

    .mobile-slideshow {
        display: block !important;
    }

    /* Center images properly for mobile - ADJUSTED: show more of students, lighter overlay */
    .mobile-slideshow .slide {
        object-fit: cover !important;
        object-position: center 20% !important;
    }

    /* Adjust overlay for mobile - LIGHTER to match reference image */
    .program-card .absolute.inset-0.bg-black\/20 {
        background: rgba(0, 0, 0, 0.10) !important;
    }

    /* IMPROVED RESPONSIVE TEXT - works across different phone screens */
    .program-card .text-programoffer {
        font-size: clamp(28px, 8.5vw, 40px) !important;
        line-height: 1.1 !important;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.9);
        letter-spacing: 0.5px;
        font-weight: 900 !important;
    }

    /* Ensure consistent text positioning across devices */
    .program-card .collapsed-view {
        display: flex !important;
        align-items: flex-end !important;
        justify-content: center !important;
        padding: 0 0.75rem !important;
    }

    .program-card .collapsed-view > div {
        position: relative !important;
        bottom: 0 !important;
        top: auto !important;
        transform: none !important;
        padding-bottom: clamp(1rem, 4vw, 1.5rem) !important;
        width: 100%;
    }

    /* Hide desktop expansion elements on mobile */
    .program-card .expanded-view,
    .program-card .squished-view {
        display: none !important;
    }
}

/* Specific adjustments for smaller screens (like Vivo Y12) */
@media (max-width: 767px) and (max-width: 400px) {
    .program-card .text-programoffer {
        font-size: clamp(26px, 9vw, 36px) !important;
    }
}
</style>
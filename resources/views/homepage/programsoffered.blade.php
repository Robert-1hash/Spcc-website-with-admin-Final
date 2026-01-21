<div class="w-full">
    <div class="bg-gradient-to-b from-[#2b2b2b] to-[#1f1f1f] py-4 shadow-md">
        <h1 class="text-center text-white text-xl md:text-2xl font-semibold tracking-wide">
            ACADEMIC PROGRAMS
        </h1>
    </div>
    <div class="flex h-[400px] md:h-[450px] lg:h-[500px]" id="accordion-container">
        
        <!-- KINDER TO GRADE SCHOOL -->
        <div class="program-card relative group overflow-hidden cursor-pointer transition-all duration-700 flex-1"
             data-program="kinder"
             onclick="toggleCard(this)">
            <div class="slideshow h-full w-full">
                <img src="/images/program-section/kinder-grade-model.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/kinder-grade-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/kinder-grade-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <div class="absolute inset-0 bg-black/20 group-hover:bg-gradient-to-t group-hover:from-black/80 group-hover:via-black/40 group-hover:to-transparent transition-all duration-500">
            </div>
            <div class="collapsed-view absolute inset-0 flex items-center justify-center transition-opacity duration-500">
                <div class="absolute bottom-4 left-0 right-0 text-center group-hover:top-1/2 group-hover:-translate-y-1/2 group-hover:bottom-auto transition-all duration-500">
                    <h2 class="text-white text-2xl md:text-3xl lg:text-4xl font-bold tracking-wide leading-tight px-2">
                        PRE-SCHOOL TO <br> GRADE SCHOOL
                    </h2>
                    <p class="text-white text-xs md:text-sm mt-2 tracking-widest uppercase hidden group-hover:block animate-pulse-slow">
                        Click to expand
                    </p>
                </div>
            </div>
            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#D0D0D0] flex items-center justify-center">
                <h2 class="text-black text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap">
                    PRE-SCHOOL TO GRADE SCHOOL
                </h2>
            </div>
            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#D0D0D0]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-black">KINDER TO GRADE SCHOOL</h2>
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
             onclick="toggleCard(this)">

            <div class="slideshow h-full w-full">
                <img src="/images/program-section/senior-high-model.png" class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/senior-high-model2.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/senior-high-model3.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <div class="absolute inset-0 bg-black/20 group-hover:bg-gradient-to-t group-hover:from-black/80 group-hover:via-black/40 group-hover:to-transparent transition-all duration-500"></div>

            <div class="collapsed-view absolute inset-0 flex items-center justify-center transition-opacity duration-500">
                <div class="absolute bottom-4 left-0 right-0 text-center group-hover:top-1/2 group-hover:-translate-y-1/2 group-hover:bottom-auto transition-all duration-500">
                    <h2 class="text-white text-2xl md:text-3xl lg:text-4xl font-bold tracking-wide leading-tight px-2">
                        SENIOR <br> HIGH SCHOOL
                    </h2>
                    <p class="text-white text-xs md:text-sm mt-2 tracking-widest uppercase hidden group-hover:block animate-pulse-slow">
                        Click to expand
                    </p>
                </div>
            </div>

            <div class="squished-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 bg-[#59A7FF] flex items-center justify-center">
                <h2 class="text-black text-xl md:text-2xl font-bold tracking-wider transform rotate-90 whitespace-nowrap">
                    SENIOR HIGH SCHOOL
                </h2>
            </div>

            <div class="expanded-view absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-500 flex flex-col px-20 py-8 bg-[#59A7FF]">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-black">SENIOR HIGH SCHOOL</h2>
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
             onclick="toggleCard(this)">

            <div class="slideshow h-full w-full">
                <img src="/images/program-section/college-model.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/college-model2.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
                <img src="/images/program-section/college-model3.png"
                     class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 group-hover:brightness-75">
            </div>

            <div class="absolute inset-0 bg-black/20 group-hover:bg-gradient-to-t group-hover:from-black/80 group-hover:via-black/40 group-hover:to-transparent transition-all duration-500"></div>

            <!-- Collapsed View -->
            <div class="collapsed-view absolute inset-0 flex items-center justify-center transition-opacity duration-500">
                <div class="absolute bottom-4 left-0 right-0 text-center group-hover:top-1/2 group-hover:-translate-y-1/2 group-hover:bottom-auto transition-all duration-500">
                    <h2 class="text-white text-2xl md:text-3xl lg:text-4xl font-bold tracking-wide leading-tight px-2">
                        COLLEGE LEVEL
                    </h2>
                    <p class="text-white text-xs md:text-sm mt-2 tracking-widest uppercase hidden group-hover:block animate-pulse-slow">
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

<!-- SLIDESHOW SCRIPT -->
<script>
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
</script>

<style>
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
</style>

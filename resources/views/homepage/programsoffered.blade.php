<div class="w-full">

    <!-- SECTION TITLE -->
    <div class="bg-gradient-to-b from-[#2b2b2b] to-[#1f1f1f] py-6 shadow-md">
        <h1 class="text-center text-white text-2xl md:text-3xl font-semibold tracking-wide">
            ACADEMIC PROGRAMS
        </h1>
    </div>

    <!-- PROGRAMS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-3">

        <!-- KINDER TO GRADE SCHOOL -->
        <div class="relative group h-[400px] sm:h-[420px] md:h-[520px] lg:h-[600px] overflow-hidden slideshow">
            <img src="/images/program-section/kinder-grade-model.png" class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
            <img src="/images/program-section/kinder-grade-model2.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            <img src="/images/program-section/kinder-grade-model3.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">

            <div class="absolute inset-0 bg-black/20"></div>

            <div class="absolute bottom-6 left-0 right-0 text-center">
                <h2 class="text-programoffer tracking-wide leading-[76px]">
                    KINDER TO <br> GRADE SCHOOL
                </h2>
            </div>
        </div>

        <!-- SENIOR HIGH SCHOOL -->
        <div class="relative group h-[360px] sm:h-[420px] md:h-[520px] lg:h-[600px] overflow-hidden slideshow">
            <img src="/images/program-section/senior-high-model.png" class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
            <img src="/images/program-section/senior-high-model2.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            <img src="/images/program-section/senior-high-model3.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">

            <div class="absolute inset-0 bg-black/20"></div>

            <div class="absolute bottom-6 left-0 right-0 text-center">
                <h2 class="text-programoffer tracking-wide leading-[76px]">
                    SENIOR <br> HIGH SCHOOL
                </h2>
            </div>
        </div>

        <!-- COLLEGE LEVEL -->
        <div class="relative group h-[360px] sm:h-[420px] md:h-[520px] lg:h-[600px] overflow-hidden slideshow">
            <img src="/images/program-section/college-model.png" class="slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
            <img src="/images/program-section/college-model2.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            <img src="/images/program-section/college-model3.png" class="slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">

            <div class="absolute inset-0 bg-black/20"></div>

            <div class="absolute bottom-6 left-0 right-0 text-center">
                <h2 class="text-programoffer tracking-wide leading-[76px]">
                    COLLEGE LEVEL
                </h2>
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
        }, 3000); // change slide every 3 seconds
    });
</script>

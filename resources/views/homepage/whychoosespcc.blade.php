{{-- Title Section --}}
<div class="snap-section">
<div class="bg-[#071E4F] py-2 shadow-md">
    <h1 class="font-bebas text-center text-white text-3xl md:text-4xl font-400 tracking-[2px] py-3 md:py-4 border-t border-b border-white">
        WHY CHOOSE SPCC?
    </h1>
</div>

{{-- Main Content Section --}}

<div class="bg-[#F8F9FA] md:h-[calc(100vh-160px)] overflow-hidden relative">

    {{-- MOBILE LAYOUT (< md) --}}
    <div class="md:hidden w-full relative overflow-hidden py-6">

        {{-- Student Image - left side, no blur --}}
        <div class="absolute left-0 top-0 bottom-0
                    w-[55%] sm:w-[50%]
                    z-0 pointer-events-none select-none
                    flex items-center">
            <img
                src="{{ asset('images/whychoosespcc-section/wcs.png') }}"
                alt="Student thinking"
                class="blur-[2px] w-full h-full object-contain object-center"
            >
        </div>

        {{-- Right Side: Subtitle + Cards + Button --}}
        <div class="relative ml-auto
                    w-[70%] sm:w-[65%]
                    flex flex-col items-center
                    pr-3 sm:pr-4 pl-2
                    z-10">

            {{-- Subtitle --}}
            <p class="text-center text-[9px] sm:text-[11px] text-gray-600
                      mb-2 sm:mb-3 tracking-wide w-full">
                Excellence From Basic Education to College
            </p>

            {{-- 2x2 Cards --}}
            <div class="grid grid-cols-2 gap-1.5 sm:gap-2 w-full mb-3">

                {{-- Card 1 --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200
                            p-2.5 sm:p-3
                            flex flex-col items-center justify-center
                            text-center gap-1 sm:gap-1.5
                            min-h-[75px] sm:min-h-[90px]">
                    <img src="{{ asset('images/whychoosespcc-section/icon1.png') }}"
                         alt="Academic Excellence"
                         class="w-6 h-6 sm:w-7 sm:h-7 object-contain">
                    <p class="font-poppins text-[#071E4F] text-[7px] sm:text-[9px] leading-snug">
                        Consistent academic excellence across all levels
                    </p>
                </div>

                {{-- Card 2 --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200
                            p-2.5 sm:p-3
                            flex flex-col items-center justify-center
                            text-center gap-1 sm:gap-1.5
                            min-h-[75px] sm:min-h-[90px]">
                    <img src="{{ asset('images/whychoosespcc-section/icon2.png') }}"
                         alt="Quality Educators"
                         class="w-6 h-6 sm:w-7 sm:h-7 object-contain">
                    <p class="font-poppins text-[#071E4F] text-[7px] sm:text-[9px] leading-snug">
                        Quality Educators committed to your success
                    </p>
                </div>

                {{-- Card 3 --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200
                            p-2.5 sm:p-3
                            flex flex-col items-center justify-center
                            text-center gap-1 sm:gap-1.5
                            min-h-[75px] sm:min-h-[90px]">
                    <img src="{{ asset('images/whychoosespcc-section/icon3.png') }}"
                         alt="Affordable Education"
                         class="w-6 h-6 sm:w-7 sm:h-7 object-contain">
                    <p class="font-poppins text-[#071E4F] text-[7px] sm:text-[9px] leading-snug">
                        Affordable Education with scholarships available
                    </p>
                </div>

                {{-- Card 4 --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200
                            p-2.5 sm:p-3
                            flex flex-col items-center justify-center
                            text-center gap-1 sm:gap-1.5
                            min-h-[75px] sm:min-h-[90px]">
                    <img src="{{ asset('images/whychoosespcc-section/icon4.png') }}"
                         alt="Complete Educational Journey"
                         class="w-6 h-6 sm:w-7 sm:h-7 object-contain">
                    <p class="font-poppins text-[#071E4F] text-[7px] sm:text-[9px] leading-snug">
                        Complete Educational Journey
                    </p>
                </div>
            </div>

            {{-- Apply Now --}}
            <a href="https://registration.spcc.edu.ph"
               class="inline-block px-6 sm:px-8 py-1.5 sm:py-2
                      bg-white text-[#0A1F54] border-2 border-[#0A1F54]
                      rounded-full font-bold text-[9px] sm:text-[11px]
                      hover:bg-[#0A1F54] hover:text-white
                      transition-colors duration-300 shadow-sm">
                Apply now
            </a>
        </div>
    </div>

    {{-- DESKTOP LAYOUT (>= md) --}}

    {{-- Student Image - absolute bottom-left --}}
    <div class="hidden md:flex absolute left-0 top-0 bottom-0
                w-[38%] lg:w-[40%] xl:w-[38%] 2xl:w-[36%]
                items-end z-0 pointer-events-none select-none">
        <img
            src="{{ asset('images/whychoosespcc-section/wcs.png') }}"
            alt="Student thinking"
            class="w-full h-full object-contain object-bottom"
        >
    </div>

    {{-- Right Side Content --}}
    <div class="hidden md:flex absolute right-0 top-0 bottom-0
                w-[64%] lg:w-[62%] xl:w-[60%] 2xl:w-[58%]
                flex-col justify-center
                pr-6 lg:pr-12 xl:pr-16 2xl:pr-24
                pl-2 lg:pl-4
                z-10">

        <p class="text-center text-xs lg:text-sm xl:text-base
                  text-gray-600 mb-3 lg:mb-4 xl:mb-5 tracking-wide">
            Excellence From Basic Education to College
        </p>

        <div class="grid grid-cols-2 gap-3 lg:gap-4 xl:gap-5 mb-3 lg:mb-4 xl:mb-5">

            <div class="bg-white rounded-xl shadow-sm border border-gray-200
                        hover:shadow-md transition-all duration-300
                        p-4 lg:p-5 xl:p-6 2xl:p-8
                        flex flex-col items-center justify-center text-center
                        gap-2 lg:gap-3
                        min-h-[100px] lg:min-h-[120px] xl:min-h-[145px] 2xl:min-h-[160px]">
                <img src="{{ asset('images/whychoosespcc-section/icon1.png') }}"
                     class="w-9 h-9 lg:w-11 lg:h-11 xl:w-12 xl:h-12 2xl:w-14 2xl:h-14 object-contain">
                <p class="font-poppins text-[#071E4F] text-[10px] lg:text-xs xl:text-sm 2xl:text-base leading-snug">
                    Consistent academic excellence across all levels
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200
                        hover:shadow-md transition-all duration-300
                        p-4 lg:p-5 xl:p-6 2xl:p-8
                        flex flex-col items-center justify-center text-center
                        gap-2 lg:gap-3
                        min-h-[100px] lg:min-h-[120px] xl:min-h-[145px] 2xl:min-h-[160px]">
                <img src="{{ asset('images/whychoosespcc-section/icon2.png') }}"
                     class="w-9 h-9 lg:w-11 lg:h-11 xl:w-12 xl:h-12 2xl:w-14 2xl:h-14 object-contain">
                <p class="font-poppins text-[#071E4F] text-[10px] lg:text-xs xl:text-sm 2xl:text-base leading-snug">
                    Quality Educators committed to your success
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200
                        hover:shadow-md transition-all duration-300
                        p-4 lg:p-5 xl:p-6 2xl:p-8
                        flex flex-col items-center justify-center text-center
                        gap-2 lg:gap-3
                        min-h-[100px] lg:min-h-[120px] xl:min-h-[145px] 2xl:min-h-[160px]">
                <img src="{{ asset('images/whychoosespcc-section/icon3.png') }}"
                     class="w-9 h-9 lg:w-11 lg:h-11 xl:w-12 xl:h-12 2xl:w-14 2xl:h-14 object-contain">
                <p class="font-poppins text-[#071E4F] text-[10px] lg:text-xs xl:text-sm 2xl:text-base leading-snug">
                    Affordable Education with scholarships available
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200
                        hover:shadow-md transition-all duration-300
                        p-4 lg:p-5 xl:p-6 2xl:p-8
                        flex flex-col items-center justify-center text-center
                        gap-2 lg:gap-3
                        min-h-[100px] lg:min-h-[120px] xl:min-h-[145px] 2xl:min-h-[160px]">
                <img src="{{ asset('images/whychoosespcc-section/icon4.png') }}"
                     class="w-9 h-9 lg:w-11 lg:h-11 xl:w-12 xl:h-12 2xl:w-14 2xl:h-14 object-contain">
                <p class="font-poppins text-[#071E4F] text-[10px] lg:text-xs xl:text-sm 2xl:text-base leading-snug">
                    Complete Educational Journey
                </p>
            </div>
        </div>

        <div class="flex justify-center">
            <a href="https://registration.spcc.edu.ph"
               class="inline-block px-10 lg:px-12 xl:px-16 2xl:px-20
                      py-2 lg:py-2.5 xl:py-3
                      bg-white text-[#0A1F54] border-2 border-[#0A1F54]
                      rounded-full font-bold
                      text-xs lg:text-sm xl:text-base 2xl:text-lg
                      hover:bg-[#0A1F54] hover:text-white
                      transition-colors duration-300 shadow-sm whitespace-nowrap">
                Apply now
            </a>
        </div>
    </div>

</div>
</div>
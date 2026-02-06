{{-- Title Section --}}
<div class="snap-section">
<div class="bg-[#071E4F] py-2 shadow-md">
    <h1 class="font-bebas text-center text-white text-3xl md:text-4xl font-400 tracking-[2px] py-3 md:py-4 border-t border-b border-white">
        WHY CHOOSE SPCC?
    </h1>
</div>

{{-- Main Content Section --}}
<div class="bg-[#F8F9FA]">
    <div class="py-6 md:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center lg:px-12 relative">

                {{-- Mobile: Image as background with offset --}}
                <div class="lg:hidden absolute inset-0 flex items-center justify-start -ml-8 pt-8 pb-8 pointer-events-none">
                    <div class="w-64 opacity-50">
                        <img
                            src="{{ asset('images/whychoosespcc-section/wcs.png') }}"
                            alt="Student thinking"
                            class="w-full object-contain"
                        >
                    </div>
                </div>

                {{-- Desktop: Image on left --}}
                <div class="hidden lg:flex justify-center">
                    <div class="relative w-full max-w-sm">
                        <img
                            src="{{ asset('images/whychoosespcc-section/wcs.png') }}"
                            alt="Student thinking"
                            class="w-full max-h-[420px] object-contain"
                        >
                    </div>
                </div>

                {{-- Content --}}
                <div class="flex flex-col items-center lg:items-start relative z-10">
                    <p class="text-center lg:text-left text-[10px] md:text-[5px] lg:text-[15px] text-gray-800 mb-4 md:mb-6 px-4 lg:px-0 ml-23 lg:ml-30">
                        Excellence From Basic Education to College
                    </p>

                    <div class="grid grid-cols-2 gap-2 md:gap-4 mb-6 w-full pl-25 pr-2 sm:px-4 max-w-lg lg:max-w-none">
                        {{-- Card 1 --}}
                        <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg p-6 md:p-6 lg:p-8 min-h-[120px] md:min-h-[180px]
                                    border border-gray-100 hover:shadow-xl transition-all duration-300">
                            <div class="flex flex-col items-center text-center space-y-1 md:space-y-3">
                                <div class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center">
                                    <img
                                        src="{{ asset('images/whychoosespcc-section/icon1.png') }}"
                                        alt="Academic Excellence"
                                        class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14"
                                    >
                                </div>
                                <p class="text-gray-800 text-[9px] md:text-xs lg:text-sm leading-tight md:leading-relaxed">
                                    Consistent academic excellence across all levels
                                </p>
                            </div>
                        </div>

                        {{-- Card 2 --}}
                        <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg p-6 md:p-6 lg:p-8 min-h-[120px] md:min-h-[180px]
                                    border border-gray-100 hover:shadow-xl transition-all duration-300">
                            <div class="flex flex-col items-center text-center space-y-1 md:space-y-3">
                                <div class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center">
                                    <img
                                        src="{{ asset('images/whychoosespcc-section/icon2.png') }}"
                                        alt="Quality Educators"
                                        class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14"
                                    >
                                </div>
                                <p class="text-gray-800 text-[9px] md:text-xs lg:text-sm leading-tight md:leading-relaxed">
                                    Quality Educators committed to your success
                                </p>
                            </div>
                        </div>

                        {{-- Card 3 --}}
                        <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg p-6 md:p-6 lg:p-8 min-h-[120px] md:min-h-[180px]
                                    border border-gray-100 hover:shadow-xl transition-all duration-300">
                            <div class="flex flex-col items-center text-center space-y-1 md:space-y-3">
                                <div class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center">
                                    <img
                                        src="{{ asset('images/whychoosespcc-section/icon3.png') }}"
                                        alt="Affordable Education"
                                        class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14"
                                    >
                                </div>
                                <p class="text-gray-800 text-[9px] md:text-xs lg:text-sm leading-tight md:leading-relaxed">
                                    Affordable education with scholarships available
                                </p>
                            </div>
                        </div>

                        {{-- Card 4 --}}
                        <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg p-6 md:p-6 lg:p-8 min-h-[120px] md:min-h-[180px]
                                    border border-gray-100 hover:shadow-xl transition-all duration-300">
                            <div class="flex flex-col items-center text-center space-y-1 md:space-y-3">
                                <div class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center">
                                    <img
                                        src="{{ asset('images/whychoosespcc-section/icon4.png') }}"
                                        alt="Complete Educational Journey"
                                        class="w-8 h-8 md:w-12 md:h-12 lg:w-14 lg:h-14"
                                    >
                                </div>
                                <p class="text-gray-800 text-[9px] md:text-xs lg:text-sm leading-tight md:leading-relaxed">
                                    Complete Educational Journey
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Apply Now Button - Hidden on mobile as per image --}}
                    <div class="hidden lg:flex justify-center w-full">
                        <a href="https://registration.spcc.edu.ph"
                           class="inline-block px-10 py-3 bg-white text-[#0A1F54] border-2 border-[#0A1F54]
                                  rounded-lg font-semibold text-lg hover:bg-[#0A1F54] hover:text-white
                                  transition-colors duration-300 shadow-md">
                            Apply now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
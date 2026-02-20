{{-- Facilities Title Section --}}
<div class="snap-section">
<div class="bg-[#1D1D1D] py-2 shadow-md">
    <h1 class="font-bebas text-center text-white text-3xl sm:text-4xl font-400 tracking-[2px] py-3 sm:py-4 border-t border-b border-white">
        FACILITIES
    </h1>
</div>

{{-- Desktop: Single Container with Background Image --}}
<div class="hidden md:block relative w-full h-[calc(100vh-180px)] overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="facility-bg active absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000"
            style="background-image: url('/images/facilities-section/new-gym.png')" data-bg-index="0"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities-section/new-gym2.png')" data-bg-index="1"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-3.jpg')" data-bg-index="2"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-4.jpg')" data-bg-index="3"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-5.jpg')" data-bg-index="4"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-6.jpg')" data-bg-index="5"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-7.jpg')" data-bg-index="6"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-8.jpg')" data-bg-index="7"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
            style="background-image: url('/images/facilities/gym-9.jpg')" data-bg-index="8"></div>
    </div>

    {{-- Top Navigation - Fixed Position Layout --}}
    <div class="relative z-10 px-8 py-6 w-full">
        <div class="max-w-[1920px] mx-auto flex items-start justify-between">
            {{-- Location Icon - Fixed to Left --}}
            <button id="locationBtn"
                class="border-white/10 border-2 bg-white/2 backdrop-blur-sm w-[50px] h-[50px] rounded-xl hover:bg-[#2a2a2a]/80 transition flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </button>

            {{-- Search Section - Fixed to Right --}}
            <div class="relative flex items-center flex-shrink-0">
                <div class="flex items-center h-[50px] p-2 border-2 border-white/10 backdrop-blur-sm bg-white/2 rounded-xl gap-2">
                    {{-- Search Box --}}
                    <div class="bg-transparent backdrop-blur-sm border-gray-400 border-2 rounded-[7px] h-[30px] flex items-center w-[280px] px-4">
                        <svg class="w-5 h-5 text-gray-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="facilitySearch" placeholder="Search a Facility"
                            class="bg-transparent text-white placeholder-gray-400 outline-none flex-1 text-sm"
                            autocomplete="off">
                    </div>

                    {{-- Dropdown Icon --}}
                    <button id="dropdownToggle"
                        class="bg-white/15 backdrop-blur-sm w-[30px] h-[30px] border-white hover:bg-[#2a2a2a]/80 transition flex items-center justify-center rounded-[7px] flex-shrink-0">
                        <svg id="dropdownIcon" class="w-3 h-3 transition-transform duration-300 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="transform: rotate(180deg);">
                            <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                        </svg>
                    </button>
                </div>

                {{-- Facilities Dropdown List --}}
                <div id="facilityDropdown"
                    class="absolute top-[70px] right-0 w-[362px] bg-[#1a1a1a]/95 backdrop-blur-sm rounded-xl border border-gray-700 max-h-[224px] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-transparent z-50 hidden">

                    <button
                        class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="0">
                        <span class="text-sm">Upcoming Building
                        </span>
                    </button>

                    <button
                        class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="1">

                        <span class="text-sm">Cultural and Sports Center</span>
                    </button>

                    <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="2">
                        <span class="text-sm">Canteen</span>
                    </button>

                    <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="3">

                        <span class="text-sm">Library</span>
                    </button>

                    <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="4">
                        <span class="text-sm">Classroom</span>
                    </button>

                    <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="5">
                        <span class="text-sm">Clinic</span>
                    </button>

                    <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="6">
                        <span class="text-sm">Computer Laboratory</span>
                    </button>

                    <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left"
                        data-index="7">
                        <span class="text-sm">Kitchen Laboratory (Hot & Cold)</span>
                    </button>

                     <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left"
                        data-index="8">
                        <span class="text-sm">Science Laboratory (Biology, Chemistry, Physics)</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Content Section - HIDDEN BY DEFAULT --}}
    {{-- Bottom Content Section --}}
<div class="absolute bottom-0 left-0 right-0 px-4 sm:px-6 md:px-8 py-4 sm:py-6 md:py-8 w-full" style="display: none;">
    <div class="w-full flex flex-col lg:flex-row items-end lg:items-end gap-4 lg:gap-8">

        {{-- Left: Panther Logo + Title + Description --}}
        <div class="flex items-end gap-3 md:gap-4 flex-1 min-w-0">
            {{-- Panther Logo --}}
            <div class="flex-shrink-0">
                <div class="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 lg:w-28 lg:h-28 flex items-center justify-center">
                    <img src="/images/panther.png" alt="Panther Logo" class="w-full h-full object-contain">
                </div>
            </div>

            {{-- Title and Description --}}
            <div class="text-white flex-1 min-w-0">
                <h2 id="facilityTitle"
                    class="font-bebas text-xl sm:text-2xl md:text-3xl lg:text-[36px] font-bold tracking-[2px] leading-tight mb-1 md:mb-2 uppercase whitespace-normal break-words"
                    style="display: none;">
                    SPORTS AND CULTURAL CENTER
                </h2>
                <p id="facilityDescription"
                   class="text-gray-300 text-[11px] sm:text-xs md:text-sm leading-relaxed max-w-prose"
                   style="display: none;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                    ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                </p>
            </div>
        </div>

        {{-- Right: Image Carousel --}}
        <div class="relative w-full sm:w-[320px] md:w-[380px] lg:w-[420px] flex-shrink-0">
            {{-- Left Arrow --}}
            <button id="prevSlide"
                class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-7 h-10 md:w-8 md:h-12 bg-white/10 bg-[#1a1a1a]/80 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white -ml-3 md:-ml-4">
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Carousel Container --}}
            <div class="border-2 border-white/10 bg-white/5 bg-[#1a1a1a]/80 pb-2 md:pb-3 pt-3 md:pt-4 px-2 md:px-3 rounded-xl">
                <div class="overflow-hidden rounded-lg mb-2 md:mb-3">
                    <div id="carouselTrack" class="flex transition-transform duration-500 ease-out">
                    </div>
                </div>
                {{-- Dots --}}
                <div id="dotsContainer" class="flex justify-center gap-1.5 md:gap-2"></div>
            </div>

            {{-- Right Arrow --}}
            <button id="nextSlide"
                class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-7 h-10 md:w-8 md:h-12 bg-white/10 bg-[#1a1a1a]/80 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white -mr-3 md:-mr-4">
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

    </div>
</div>
</div>

{{-- Mobile: Two Separate Divs --}}
<div class="md:hidden relative w-full">
    {{-- DIV 1: Background Image Section --}}
<div class="relative w-full overflow-hidden" style="height: 40vh; min-height: 200px;">
        {{-- Background Images --}}
        <div class="absolute inset-0 z-0">
            <div class="facility-bg-mobile active absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000"
                style="background-image: url('/images/facilities-section/new-gym.png')" data-bg-index="0"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities-section/new-gym2.png')" data-bg-index="1"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-3.jpg')" data-bg-index="2"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-4.jpg')" data-bg-index="3"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-5.jpg')" data-bg-index="4"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-6.jpg')" data-bg-index="5"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-7.jpg')" data-bg-index="6"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-8.jpg')" data-bg-index="7"></div>
            <div class="facility-bg-mobile absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000"
                style="background-image: url('/images/facilities/gym-9.jpg')" data-bg-index="8"></div>
        </div>

        {{-- Top Navigation --}}
        <div class="relative z-10 flex items-start justify-between gap-15 px-3 py-3">
            {{-- Location Icon --}}
            <button id="locationBtnMobile"
                class="border-white/10 border-2 bg-white/2 bg-[#1a1a1a]/80 w-[36px] h-[36px] rounded-xl hover:bg-[#2a2a2a]/80 transition flex items-center justify-center flex-shrink-0">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </button>

            {{-- Search Section --}}
            <div class="relative flex items-center flex-1 justify-center">
                <div class="flex items-center h-[36px] p-1.5 border-2 border-white/10 bg-[#1a1a1a]/80 bg-white/2 rounded-xl gap-1.5">
                    {{-- Search Box --}}
                    <div class="bg-transparent bg-[#1a1a1a]/80 border-gray-400 border-2 rounded-[7px] h-[24px] flex items-center w-[200px] px-2">
                        <svg class="w-3.5 h-3.5 text-gray-400 mr-1.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="facilitySearchMobile" placeholder="Search a Facility"
                            class="bg-transparent text-white placeholder-gray-400 outline-none flex-1 text-[10px]"
                            autocomplete="off">
                    </div>

                    {{-- Dropdown Icon --}}
                    <button id="dropdownToggleMobile"
                        class="bg-white/15 bg-[#1a1a1a]/80 w-[24px] h-[24px] border-white hover:bg-[#2a2a2a]/80 transition flex items-center justify-center rounded-[7px] flex-shrink-0">
                        <svg class="dropdownIconMobile w-2 h-2 transition-transform duration-300 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="transform: rotate(180deg);">
                            <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                        </svg>
                    </button>
                </div>

                {{-- Facilities Dropdown List --}}
                <div id="facilityDropdownMobile"
                    class="absolute top-[45px] left-0 right-0 bg-[#1a1a1a]/95 bg-[#1a1a1a]/80 rounded-xl border border-gray-700 max-h-[224px] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-transparent z-50 hidden">
                    <button
                        class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="0">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Upcoming Building</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="1">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Cultural and Sports Center</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="2">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Canteen</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="3">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Library</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="4">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Classroom</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="5">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Clinic</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                        data-index="6">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Computer Laboratory</span>
                    </button>

                    <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left"
                        data-index="7">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Kitchen Laboratory (Hot & Cold)</span>
                    </button>

                     <button class="facility-item-mobile w-full flex items-center px-3 py-2.5 text-white hover:bg-white/10 transition text-left"
                        data-index="7">
                        <svg class="w-3.5 h-3.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span class="text-[10px]">Science Laboratories (Biology, Chemistry, Physics)</span>
                    </button>
                </div>
            </div>

            {{-- Empty space for balance --}}
            <div class="w-[36px] flex-shrink-0"></div>
        </div>
    </div>

    {{-- DIV 2: Content Section with Gradient - HIDDEN BY DEFAULT --}}
    <div class="relative w-full bg-black" style="display: none;">
        {{-- Gradient Overlay at Top --}}
        <div class="absolute top-0 left-0 right-0 h-20 bg-gradient-to-b from-black/0 via-black/100 to-black pointer-events-none -mt-20 z-10"></div>

        {{-- Content --}}
        <div class="relative pb-8 px-4">
            {{-- Panther Logo, Title & Description --}}
            <div class="flex items-start gap-4 mb-6">
                {{-- Panther Logo --}}
                <div class="flex-shrink-0">
                    <div class="w-20 h-20 flex items-center justify-center">
                        <img src="/images/panther.png" alt="Panther Logo" class="w-full h-full object-contain">
                    </div>
                </div>

                {{-- Title and Description --}}
                <div class="text-white flex-1">
                    <h2 id="facilityTitleMobile" class="text-lg font-bold tracking-wide leading-tight mb-2 uppercase" style="display: none;">
                        CULTURAL AND SPORTS CENTER
                    </h2>
                    <p id="facilityDescriptionMobile" class="text-gray-200 text-[11px] leading-relaxed" style="display: none;">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                        ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                    </p>
                </div>
            </div>

            {{-- Image Carousel --}}
            <div class="relative">
                {{-- Left Arrow --}}
                <button id="prevSlideMobile" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-8 h-14 bg-white/10 bg-[#1a1a1a]/80 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white -ml-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                {{-- Carousel Container --}}
                <div class="bg-[#3D3D3D]/30 backdrop-blur-md border border-white/10 shadow-xl rounded-2xl p-3 pt-6 pb-4">
                    <div class="overflow-hidden rounded-lg mb-3">
                        <div id="carouselTrackMobile" class="flex transition-transform duration-500 ease-out gap-2">
                            <img src="/images/facilities-section/new-gym.png" alt="Sample 1" class="w-24 h-16 object-cover rounded-lg flex-shrink-0">
                            <img src="/images/facilities-section/new-gym2.png" alt="Sample 2" class="w-24 h-16 object-cover rounded-lg flex-shrink-0">
                            <img src="/images/facilities/gym-3.jpg" alt="Sample 3" class="w-24 h-16 object-cover rounded-lg flex-shrink-0">
                        </div>
                    </div>

                    {{-- Dots Indicator --}}
                    <div id="dotsContainerMobile" class="flex justify-center gap-1.5">
                        <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                        <div class="w-1.5 h-1.5 rounded-full bg-white/30"></div>
                        <div class="w-1.5 h-1.5 rounded-full bg-white/30"></div>
                    </div>
                </div>

                {{-- Right Arrow --}}
                <button id="nextSlideMobile" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-8 h-14 bg-white/10 bg-[#1a1a1a]/80 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white -mr-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Map Modal (Shared for both Desktop and Mobile) --}}
<div id="mapModal" class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 hidden flex items-center justify-center opacity-0 transition-opacity duration-300">
    <div id="mapModalContent" class="relative w-full h-full max-w-7xl mx-auto px-3 sm:px-4 md:px-8 py-3 sm:py-4 md:py-6 flex flex-col transform scale-95 opacity-0 transition-all duration-500">
        {{-- Modal Header --}}
        <div class="flex flex-col md:grid md:grid-cols-3 items-center gap-2 sm:gap-3 md:gap-6 mb-3 sm:mb-4 md:mb-6">
            {{-- Facilities Title --}}
            <div class="w-full md:w-auto md:justify-self-start border-2 border-white/10 bg-[#1a1a1a]/80 bg-white/2 px-3 sm:px-4 md:px-6 h-[36px] sm:h-[40px] md:h-[50px] rounded-xl flex items-center justify-center">
                <h1 class="text-white text-xs sm:text-sm md:text-xl font-medium tracking-widest">FACILITIES MAP</h1>
            </div>

            {{-- Location & Close Buttons --}}
            <div class="md:justify-self-center flex gap-2 border-white/10 border-2 bg-white/2 rounded-xl bg-[#1a1a1a]/80">
                <button class="w-[36px] h-[36px] sm:w-[40px] sm:h-[40px] md:w-[50px] md:h-[50px] rounded-xl transition flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>
                <button id="closeMapBtn" class="w-[36px] h-[36px] sm:w-[40px] sm:h-[40px] md:w-[50px] md:h-[50px] rounded-xl flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-white rounded-[10px] bg-white/15 backdrop-blur-sm hover:bg-red-500/20 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Search Section --}}
            <div class="w-full md:w-auto md:justify-self-end relative flex items-center">
                <div class="flex items-center h-[36px] sm:h-[40px] md:h-[50px] p-1.5 sm:p-2 border-2 border-white/10 backdrop-blur-sm bg-white/2 rounded-xl gap-1.5 sm:gap-2 w-full md:w-auto">
                    <div class="bg-transparent backdrop-blur-sm border-gray-400 border-2 rounded-[7px] h-[24px] sm:h-[26px] md:h-[30px] flex items-center flex-1 md:w-[280px] px-2 sm:px-3 md:px-4">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-gray-400 mr-1.5 sm:mr-2 md:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="mapSearch" placeholder="Search on Map"
                            class="bg-transparent text-white placeholder-gray-400 outline-none flex-1 text-[10px] sm:text-xs md:text-sm"
                            autocomplete="off">
                    </div>
                    <button id="mapSearchToggle" class="bg-white/15 backdrop-blur-sm w-[24px] h-[24px] sm:w-[26px] sm:h-[26px] md:w-[30px] md:h-[30px] border-white hover:bg-[#2a2a2a]/80 transition flex items-center justify-center rounded-[7px]">
                        <svg class="w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Interactive SVG Map Container --}}
        <div class="flex-1 border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl overflow-hidden">
            @include('homepage.map.main-map')
        </div>
    </div>
</div>

</div>

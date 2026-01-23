<div class="relative w-full h-[500px] overflow-hidden flex flex-col">
    {{-- Background Image Slider --}}
    <div class="absolute inset-0 z-0">
        {{-- Background for each carousel image --}}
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

    {{-- Top Navigation (GRID instead of justify-between) --}}
    <div class="relative z-10 grid grid-cols-3 items-center gap-6 px-8 py-6 max-w-7xl mx-auto w-full">
        {{-- Facilities Title (LEFT) --}}
        <div
            class="justify-self-start border-2 border-white/10 backdrop-blur-sm bg-white/2 px-15 h-[50px] rounded-xl flex items-center justify-center">
            <h1 class="text-white text-xl font-medium tracking-widest">FACILITIES</h1>
        </div>

        {{-- Location Icon (CENTER) --}}
        <button id="locationBtn"
            class="justify-self-center border-white/10 border-2 bg-white/2 backdrop-blur-sm w-[50px] h-[50px] rounded-xl border border-gray-700 hover:bg-[#2a2a2a]/80 transition flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </button>
        {{-- Search Section (RIGHT) --}}
        <div class="justify-self-end relative flex items-center">
            {{-- NEW: Wrapper inside that has border red + padding --}}
            <div class="flex items-center h-[50px] p-2 border-2 border-white/10 backdrop-blur-sm bg-white/2 rounded-xl gap-2">
                {{-- Search Box --}}
                <div
                    class="bg-transparent backdrop-blur-sm border-gray-400 border-2 rounded-[7px] h-[30px] flex items-center w-[280px] px-4">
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
                    class="bg-white/15 backdrop-blur-sm w-[30px] h-[30px] border-white hover:bg-[#2a2a2a]/80 transition flex items-center justify-center rounded-[7px]">
                    <svg id="dropdownIcon" class="w-3 h-3 transition-transform duration-300 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="transform: rotate(180deg);">
                    <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                </svg>
                </button>
            </div>

            {{-- Facilities Dropdown List - Max 4 items visible with scrollbar --}}
            <div id="facilityDropdown"
                class="absolute top-[70px] left-0 right-0 bg-[#1a1a1a]/95 backdrop-blur-sm rounded-xl border border-gray-700 max-h-[224px] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-transparent z-50 hidden">
                <button
                    class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50 bg-white/5"
                    data-index="0">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">New Gymnasium</span>
                </button>

                <button
                    class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                    data-index="1">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">Canteen</span>
                </button>

                <button
                    class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                    data-index="2">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">Principal's Office</span>
                </button>

                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                    data-index="3">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">Audio Visual Room</span>
                </button>
                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                    data-index="4">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">Bahay ni She</span>
                </button>
                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50"
                    data-index="5">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">Bahay ni Brix</span>
                </button>
                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left"
                    data-index="6">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    <span class="text-sm">Bahay ni Bert</span>
                </button>
            </div>

            </button>
        </div>
    </div>

    {{-- Map Modal Overlay --}}
    <div id="mapModal" class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 hidden flex items-center justify-center opacity-0 transition-opacity duration-300">
        <div id="mapModalContent" class="relative w-full h-full max-w-7xl mx-auto px-8 py-6 flex flex-col transform scale-95 opacity-0 transition-all duration-500">
            {{-- Modal Header --}}
            <div class="grid grid-cols-3 items-center gap-6 mb-6">
                {{-- Facilities Title (LEFT) --}}
                <div class="justify-self-start border-2 border-white/10 backdrop-blur-sm bg-white/2 px-15 h-[50px] rounded-xl flex items-center justify-center">
                    <h1 class="text-white text-xl font-medium tracking-widest">FACILITIES</h1>
                </div>

                {{-- Location & Close Buttons (CENTER) --}}
                <div class="justify-self-center flex gap-2 border-white/10 border-2 bg-white/2 rounded-xl backdrop-blur-sm">
                    <button class="w-[50px] h-[50px] rounded-xl transition flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                    <button id="closeMapBtn" class="w-[50px] h-[50px] rounded-xl  flex items-center justify-center">
                        <svg class="w-5 h-5 text-white rounded-[10px] bg-white/15 backdrop-blur-sm hover:bg-red-500/20 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Search Section (RIGHT) --}}
                <div class="justify-self-end relative flex items-center">
                    <div class="flex items-center h-[50px] p-2 border-2 border-white/10 backdrop-blur-sm bg-white/2 rounded-xl gap-2">
                        <div class="bg-transparent backdrop-blur-sm border-gray-400 border-2 rounded-[7px] h-[30px] flex items-center w-[280px] px-4">
                            <svg class="w-5 h-5 text-gray-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" placeholder="Search a Facility"
                                class="bg-transparent text-white placeholder-gray-400 outline-none flex-1 text-sm"
                                autocomplete="off">
                        </div>
                        <button class="bg-white/15 backdrop-blur-sm w-[30px] h-[30px] border-white hover:bg-[#2a2a2a]/80 transition flex items-center justify-center rounded-[7px]">
                            <svg class="w-3 h-3 transition-transform duration-300 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="transform: rotate(180deg);">
                                <path d="M17.9188 8.17969H11.6888H6.07877C5.11877 8.17969 4.63877 9.33969 5.31877 10.0197L10.4988 15.1997C11.3288 16.0297 12.6788 16.0297 13.5088 15.1997L15.4788 13.2297L18.6888 10.0197C19.3588 9.33969 18.8788 8.17969 17.9188 8.17969Z" fill="currentColor"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Map Container --}}
            <div class="flex-1 border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl overflow-hidden">
                <div class="w-full h-full flex items-center justify-center text-white text-lg">
                    {{-- Replace this with your actual map implementation --}}
                    <div class="text-center">
                        <svg class="w-24 h-24 mx-auto mb-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <p class="text-white/70">Map View - Place your map component here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Content Section - Using Flexbox --}}
    <div class="relative flex-1 flex items-end px-8 py-8 max-w-7xl mx-auto w-full">
        <div class="grid grid-cols-2 gap-8 items-end w-full">
            {{-- Left: Title and Description --}}
            <div class="text-white">
                <h2 id="facilityTitle" class="text-facility text-[70px] font-bold tracking-[3px] leading-none mb-3">NEW GYMNASIUM</h2>
                <p id="facilityDescription" class="text-gray-300 text-base leading-relaxed">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                    ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                </p>
            </div>

            {{-- Right: Image Carousel --}}
            <div class="space-y-4 border-white border-2 pb-2 pt-6 px-2 rounded-[12px] border-white/10 border-2 bg-white/2 backdrop-blur-sm">
                {{-- Carousel Container with Arrows Inside --}}
                <div class="flex items-center gap-4">
                    {{-- Left Arrow --}}
                    <button id="prevSlide" class="flex-shrink-0 w-6 h-16 bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl hover:bg-white/20 transition flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    {{-- Carousel Track --}}
                    <div class="flex-1 overflow-hidden rounded-xl">
                        <div id="carouselTrack" class="flex transition-transform duration-500 ease-out">
                            {{-- Slides will be dynamically generated --}}
                        </div>
                    </div>

                    {{-- Right Arrow --}}
                    <button id="nextSlide" class="flex-shrink-0 w-6 h-16 bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl hover:bg-white/20 transition flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>

                {{-- Dots Indicator --}}
                <div id="dotsContainer" class="flex justify-center gap-2">
                    {{-- Dots will be dynamically generated --}}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backgrounds = document.querySelectorAll('.facility-bg');
    const facilityItems = document.querySelectorAll('.facility-item');
    const facilityDropdown = document.getElementById('facilityDropdown');
    const searchInput = document.getElementById('facilitySearch');
    const dropdownToggle = document.getElementById('dropdownToggle');
    const dropdownIcon = document.getElementById('dropdownIcon');
    const facilityTitle = document.getElementById('facilityTitle');
    const facilityDescription = document.getElementById('facilityDescription');
    const carouselTrack = document.getElementById('carouselTrack');
    const prevSlide = document.getElementById('prevSlide');
    const nextSlide = document.getElementById('nextSlide');
    const dotsContainer = document.getElementById('dotsContainer');
    const locationBtn = document.getElementById('locationBtn');
    const mapModal = document.getElementById('mapModal');
    const closeMapBtn = document.getElementById('closeMapBtn');
    const mapModalContent = document.getElementById('mapModalContent');

    let currentSlide = 0;
    let currentCarouselSlide = 0;
    let currentSelectedImage = 0;
    let currentFacilityIndex = 0;

    // Map Modal Controls
    function openMapModal() {
        mapModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Trigger animations after a brief delay
        requestAnimationFrame(() => {
            mapModal.classList.remove('opacity-0');

            setTimeout(() => {
                mapModalContent.classList.remove('scale-95', 'opacity-0');
                mapModalContent.classList.add('scale-100', 'opacity-100');
            }, 50);
        });
    }

    function closeMapModal() {
        mapModalContent.classList.remove('scale-100', 'opacity-100');
        mapModalContent.classList.add('scale-95', 'opacity-0');
        mapModal.classList.add('opacity-0');

        setTimeout(() => {
            mapModal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }

    locationBtn.addEventListener('click', openMapModal);
    closeMapBtn.addEventListener('click', closeMapModal);

    mapModal.addEventListener('click', (e) => {
        if (e.target === mapModal) {
            closeMapModal();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !mapModal.classList.contains('hidden')) {
            closeMapModal();
        }
    });

    // Facility data with images for each facility
    const facilityData = [
        {
            title: 'NEW GYMNASIUM',
            description: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat',
            images: [
                '/images/facilities-section/new-gym.png',
                '/images/facilities-section/new-gym2.png',
                '/images/facilities/gym-3.jpg',
                '/images/facilities/gym-4.jpg',
                '/images/facilities/gym-5.jpg',
                '/images/facilities/gym-6.jpg',
                '/images/facilities/gym-7.jpg',
                '/images/facilities/gym-8.jpg',
                '/images/facilities/gym-9.jpg'
            ]
        },
        {
            title: 'CANTEEN',
            description: 'A modern dining facility offering nutritious meals and refreshments for students and staff. Features comfortable seating and a clean, welcoming environment.',
            images: [
                '/images/facilities-section/canteen.png',
                '/images/facilities/canteen-2.jpg',
                '/images/facilities/canteen-3.jpg',
                '/images/facilities/canteen-4.jpg',
                '/images/facilities/canteen-5.jpg',
                '/images/facilities/canteen-6.jpg',
                '/images/facilities/canteen-7.jpg',
                '/images/facilities/canteen-8.jpg',
                '/images/facilities/canteen-9.jpg'
            ]
        },
        {
            title: "PRINCIPAL'S OFFICE",
            description: 'The administrative hub of the school where leadership decisions are made. A professional space designed for meetings, consultations, and school management.',
            images: [
                '/images/facilities/principal-1.jpg',
                '/images/facilities/principal-2.jpg',
                '/images/facilities/principal-3.jpg',
                '/images/facilities/principal-4.jpg',
                '/images/facilities/principal-5.jpg',
                '/images/facilities/principal-6.jpg',
                '/images/facilities/principal-7.jpg',
                '/images/facilities/principal-8.jpg',
                '/images/facilities/principal-9.jpg'
            ]
        },
        {
            title: 'AUDIO VISUAL ROOM',
            description: 'State-of-the-art multimedia facility equipped with modern audio and visual technology for presentations, lectures, and interactive learning experiences.',
            images: [
                '/images/facilities/avr-1.jpg',
                '/images/facilities/avr-2.jpg',
                '/images/facilities/avr-3.jpg',
                '/images/facilities/avr-4.jpg',
                '/images/facilities/avr-5.jpg',
                '/images/facilities/avr-6.jpg',
                '/images/facilities/avr-7.jpg',
                '/images/facilities/avr-8.jpg',
                '/images/facilities/avr-9.jpg'
            ]
        },
        {
            title: 'BAHAY NI SHE',
            description: 'A dedicated facility space designed for special programs and activities. Provides a comfortable and functional environment for various school initiatives.',
            images: [
                '/images/facilities/she-1.jpg',
                '/images/facilities/she-2.jpg',
                '/images/facilities/she-3.jpg',
                '/images/facilities/she-4.jpg',
                '/images/facilities/she-5.jpg',
                '/images/facilities/she-6.jpg',
                '/images/facilities/she-7.jpg',
                '/images/facilities/she-8.jpg',
                '/images/facilities/she-9.jpg'
            ]
        },
        {
            title: 'BAHAY NI BRIX',
            description: 'A multipurpose facility supporting various educational and extracurricular activities. Designed to accommodate different learning and engagement opportunities.',
            images: [
                '/images/facilities/brix-1.jpg',
                '/images/facilities/brix-2.jpg',
                '/images/facilities/brix-3.jpg',
                '/images/facilities/brix-4.jpg',
                '/images/facilities/brix-5.jpg',
                '/images/facilities/brix-6.jpg',
                '/images/facilities/brix-7.jpg',
                '/images/facilities/brix-8.jpg',
                '/images/facilities/brix-9.jpg'
            ]
        },
        {
            title: 'BAHAY NI BERT',
            description: 'A versatile space equipped for diverse educational purposes. Features flexible arrangements to support different teaching and learning activities.',
            images: [
                '/images/facilities/bert-1.jpg',
                '/images/facilities/bert-2.jpg',
                '/images/facilities/bert-3.jpg',
                '/images/facilities/bert-4.jpg',
                '/images/facilities/bert-5.jpg',
                '/images/facilities/bert-6.jpg',
                '/images/facilities/bert-7.jpg',
                '/images/facilities/bert-8.jpg',
                '/images/facilities/bert-9.jpg'
            ]
        }
    ];

    function loadFacilityCarousel(facilityIndex) {
        const facility = facilityData[facilityIndex];
        const images = facility.images;
        const totalSlides = Math.ceil(images.length / 3);

        carouselTrack.innerHTML = '';
        dotsContainer.innerHTML = '';

        for (let i = 0; i < totalSlides; i++) {
            const slide = document.createElement('div');
            slide.className = 'carousel-slide min-w-full flex gap-4';

            for (let j = 0; j < 3; j++) {
                const imgIndex = i * 3 + j;
                if (imgIndex < images.length) {
                    const isFirst = imgIndex === 0;
                    const wrapper = document.createElement('div');
                    wrapper.className = `carousel-image-wrapper flex-1 aspect-video rounded-lg overflow-hidden border-4 ${isFirst ? 'border-white' : 'border-transparent opacity-50 grayscale'} cursor-pointer transition-all duration-300`;
                    wrapper.setAttribute('data-img-index', imgIndex);

                    const img = document.createElement('img');
                    img.src = images[imgIndex];
                    img.alt = `${facility.title} ${imgIndex + 1}`;
                    img.className = 'w-full h-full object-cover';

                    wrapper.appendChild(img);
                    slide.appendChild(wrapper);
                }
            }

            carouselTrack.appendChild(slide);
        }

        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('button');
            dot.className = `carousel-dot w-2 h-2 rounded-full ${i === 0 ? 'bg-white' : 'bg-white/30'} transition-all`;
            dot.setAttribute('data-slide', i);
            dotsContainer.appendChild(dot);
        }

        backgrounds.forEach((bg, i) => {
            if (images[i]) {
                bg.style.backgroundImage = `url('${images[i]}')`;
            }
        });

        currentCarouselSlide = 0;
        currentSelectedImage = 0;
        carouselTrack.style.transform = 'translateX(0)';

        selectCarouselImage(0);

        attachCarouselImageListeners();
        attachDotListeners();
    }

    function attachCarouselImageListeners() {
        const carouselImages = document.querySelectorAll('.carousel-image-wrapper');
        carouselImages.forEach(img => {
            img.addEventListener('click', function() {
                const imgIndex = parseInt(this.getAttribute('data-img-index'));
                selectCarouselImage(imgIndex);
            });
        });
    }

    function attachDotListeners() {
        const carouselDots = document.querySelectorAll('.carousel-dot');
        carouselDots.forEach(dot => {
            dot.addEventListener('click', () => {
                const slideIndex = parseInt(dot.dataset.slide);
                updateCarousel(slideIndex);
            });
        });
    }

    function changeFacility(index) {
        currentFacilityIndex = index;

        facilityTitle.textContent = facilityData[index].title;
        facilityDescription.textContent = facilityData[index].description;

        facilityItems.forEach((item, i) => {
            item.classList.remove('bg-white/5');
            if (i === index) item.classList.add('bg-white/5');
        });

        loadFacilityCarousel(index);

        currentSlide = index;
    }

    function updateCarousel(slideIndex) {
        const totalSlides = dotsContainer.children.length;
        carouselTrack.style.transform = `translateX(-${slideIndex * 100}%)`;

        const carouselDots = document.querySelectorAll('.carousel-dot');
        carouselDots.forEach((dot, i) => {
            if (i === slideIndex) {
                dot.classList.remove('bg-white/30');
                dot.classList.add('bg-white');
            } else {
                dot.classList.remove('bg-white');
                dot.classList.add('bg-white/30');
            }
        });
        currentCarouselSlide = slideIndex;
    }

    function selectCarouselImage(imgIndex) {
        const carouselImages = document.querySelectorAll('.carousel-image-wrapper');

        carouselImages.forEach(img => {
            img.classList.remove('border-white', 'opacity-100');
            img.classList.add('border-transparent', 'opacity-50', 'grayscale');
        });

        const selectedImg = document.querySelector(`[data-img-index="${imgIndex}"]`);
        if (selectedImg) {
            selectedImg.classList.remove('border-transparent', 'opacity-50', 'grayscale');
            selectedImg.classList.add('border-white', 'opacity-100');
        }

        backgrounds.forEach((bg, i) => {
            if (i === imgIndex) {
                bg.classList.remove('opacity-0');
                bg.classList.add('active');
            } else {
                bg.classList.add('opacity-0');
                bg.classList.remove('active');
            }
        });

        currentSelectedImage = imgIndex;
    }

    loadFacilityCarousel(0);

    prevSlide.addEventListener('click', () => {
        const totalSlides = dotsContainer.children.length;
        const newSlide = currentCarouselSlide === 0 ? totalSlides - 1 : currentCarouselSlide - 1;
        updateCarousel(newSlide);
    });

    nextSlide.addEventListener('click', () => {
        const totalSlides = dotsContainer.children.length;
        const newSlide = (currentCarouselSlide + 1) % totalSlides;
        updateCarousel(newSlide);
    });

    dropdownToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = facilityDropdown.classList.contains('hidden');

        if (isHidden) {
            facilityDropdown.classList.remove('hidden');
            dropdownIcon.style.transform = 'rotate(180deg)';
        } else {
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
        }
    });

    document.addEventListener('click', (e) => {
        const container = searchInput.closest('.relative');
        if (!container.contains(e.target)) {
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
        }
    });

    facilityItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            changeFacility(index);
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
            searchInput.value = item.querySelector('span').textContent;
        });
    });

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();

        if (!facilityDropdown.classList.contains('hidden')) {
            facilityItems.forEach(item => {
                const text = item.querySelector('span').textContent.toLowerCase();
                item.style.display = text.includes(term) ? 'flex' : 'none';
            });
        }
    });
});
</script>

<style>
.scrollbar-thin::-webkit-scrollbar { width: 6px; }
.scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
.scrollbar-thin::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 3px; }
.scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #6b7280; }

.facility-bg { transition: opacity 1000ms ease-in-out; }
.facility-item { transition: all 200ms ease-in-out; }
.carousel-dot { transition: all 300ms ease-in-out; }
.carousel-image-wrapper { transition: all 300ms ease-in-out; }

/* Modal animations */
#mapModal {
    transition: opacity 300ms ease-out;
}

#mapModalContent {
    transition: transform 500ms cubic-bezier(0.68, -0.55, 0.265, 1.55),
                opacity 500ms ease-out;
}

#mapModalContent.scale-100 {
    transform: scale(1);
}

#mapModalContent.scale-95 {
    transform: scale(0.95);
}

#mapModalContent.opacity-0 {
    opacity: 0;
}

#mapModalContent.opacity-100 {
    opacity: 1;
}
</style>

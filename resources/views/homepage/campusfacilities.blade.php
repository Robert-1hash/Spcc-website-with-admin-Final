<div class="relative w-full h-[500px] overflow-hidden">
    {{-- Background Image Slider --}}
    <div class="absolute inset-0 z-0">
        <div class="facility-bg active absolute inset-0 bg-cover bg-center bg-no-repeat transition-opacity duration-1000" style="background-image: url('/images/facilities-section/new-gym.png')"></div>
        {{-- <div class="facility-bg absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000" style="background-image: url('/images/facilities/canteen-bg.jpg')"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000" style="background-image: url('/images/facilities/principals-office-bg.jpg')"></div>
        <div class="facility-bg absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000" style="background-image: url('/images/facilities/audio-visual-bg.jpg')"></div>
        <div class="absolute inset-0 bg-black/50"></div> --}}
    </div>

    {{-- Top Navigation --}}
    <div class="relative z-10 flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
        {{-- Facilities Title --}}
        <div class="bg-[#1a1a1a]/80 backdrop-blur-sm px-8 h-[50px] rounded-xl border border-gray-700 flex items-center justify-center">
            <h1 class="text-white text-xl font-bold tracking-widest">FACILITIES</h1>
        </div>

        {{-- Location Icon --}}
        <button class="bg-[#1a1a1a]/80 backdrop-blur-sm w-[50px] h-[50px] rounded-xl border border-gray-700 hover:bg-[#2a2a2a]/80 transition flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </button>

        {{-- Search Section --}}
        <div class="relative flex items-center">
            <div class="bg-[#1a1a1a]/80 backdrop-blur-sm rounded-l-xl border border-r-0 border-gray-700 h-[50px] flex items-center px-4 w-[280px]">
                <svg class="w-5 h-5 text-gray-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    id="facilitySearch"
                    placeholder="Search a Facility"
                    class="bg-transparent text-white placeholder-gray-400 outline-none flex-1 text-sm"
                    autocomplete="off">
            </div>

            {{-- Dropdown Icon --}}
            <button id="dropdownToggle" class="bg-[#1a1a1a]/80 backdrop-blur-sm w-[50px] h-[50px] rounded-r-xl border border-l-0 border-gray-700 hover:bg-[#2a2a2a]/80 transition flex items-center justify-center">
                <svg class="w-5 h-5 text-white transition-transform duration-200" id="dropdownIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Facilities Dropdown List --}}
            <div id="facilityDropdown" class="hidden absolute top-[60px] left-0 right-0 bg-[#1a1a1a]/95 backdrop-blur-sm rounded-xl border border-gray-700 max-h-80 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-transparent z-50">
                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50 bg-white/5" data-index="0">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span class="text-sm">New Gymnasium</span>
                </button>

                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50" data-index="1">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span class="text-sm">Canteen</span>
                </button>

                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left border-b border-gray-700/50" data-index="2">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span class="text-sm">Principal's Office</span>
                </button>

                <button class="facility-item w-full flex items-center px-5 py-3.5 text-white hover:bg-white/10 transition text-left" data-index="3">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span class="text-sm">Audio Visual Room</span>
                </button>
            </div>

            {{-- Scroll to Top --}}
            <button id="scrollTopBtn" class="hidden absolute -bottom-16 right-0 bg-[#1a1a1a]/80 backdrop-blur-sm p-3 rounded-xl border border-gray-700 hover:bg-[#2a2a2a]/80 transition">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backgrounds = document.querySelectorAll('.facility-bg');
    const facilityItems = document.querySelectorAll('.facility-item');
    const facilityDropdown = document.getElementById('facilityDropdown');
    const scrollTopBtn = document.getElementById('scrollTopBtn');
    const searchInput = document.getElementById('facilitySearch');
    const dropdownToggle = document.getElementById('dropdownToggle');
    const dropdownIcon = document.getElementById('dropdownIcon');

    let currentSlide = 0;

    function changeBackground(index) {
        backgrounds.forEach((bg, i) => {
            bg.classList.toggle('opacity-0', i !== index);
            bg.classList.toggle('active', i === index);
        });

        facilityItems.forEach((item, i) => {
            item.classList.remove('bg-white/5');
            if (i === index) item.classList.add('bg-white/5');
        });

        currentSlide = index;
    }

    setInterval(() => {
        currentSlide = (currentSlide + 1) % backgrounds.length;
        changeBackground(currentSlide);
    }, 5000);

    // Toggle dropdown on button click
    dropdownToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        facilityDropdown.classList.toggle('hidden');

        // Rotate the dropdown icon
        if (!facilityDropdown.classList.contains('hidden')) {
            dropdownIcon.style.transform = 'rotate(180deg)';
            scrollTopBtn.classList.remove('hidden');
        } else {
            dropdownIcon.style.transform = 'rotate(0deg)';
            scrollTopBtn.classList.add('hidden');
        }
    });

    searchInput.addEventListener('focus', () => {
        facilityDropdown.classList.remove('hidden');
        dropdownIcon.style.transform = 'rotate(180deg)';
        scrollTopBtn.classList.remove('hidden');
    });

    document.addEventListener('click', (e) => {
        const container = searchInput.closest('.relative');
        if (!container.contains(e.target)) {
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
            scrollTopBtn.classList.add('hidden');
        }
    });

    facilityItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            changeBackground(index);
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
            scrollTopBtn.classList.add('hidden');
            searchInput.value = item.querySelector('span').textContent;
        });
    });

    scrollTopBtn.addEventListener('click', () => {
        facilityDropdown.scrollTo({ top: 0, behavior: 'smooth' });
    });

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        facilityDropdown.classList.remove('hidden');
        dropdownIcon.style.transform = 'rotate(180deg)';
        scrollTopBtn.classList.remove('hidden');

        facilityItems.forEach(item => {
            const text = item.querySelector('span').textContent.toLowerCase();
            item.style.display = text.includes(term) ? 'flex' : 'none';
        });
    });

    facilityDropdown.addEventListener('scroll', () => {
        scrollTopBtn.style.opacity = facilityDropdown.scrollTop > 50 ? '1' : '0.5';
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
</style>

@php
    $shsActive = request()->routeIs([
        'ABM',
        'STEM',
        'HUMSS',
        'ICT',
        'HE',
        'GAS'
    ]);

    $collegePrograms = [
        'BSIT' => 'BSIT',
        'BSBA' => 'BSBA',
        'BSHM' => 'BSHM',
        'BSTM' => 'BSTM'
    ];
    
    // Use a random ID to support multiple instances
    $randomId = rand(1000, 9999);
@endphp

<div class="w-full h-full">

    {{-- Basic Education Header --}}
    <div>
        <span class="block px-4 py-2 bg-[#2C2C2C] border-b border-black text-center text-sm font-medium text-white">
            Basic Education
        </span>
    </div>

    {{-- Pre-school --}}
    <div>
        <a href="{{ route('preschool') }}" 
           class="block px-4 py-2 text-sm text-gray-800 transition border-b border-black {{ request()->routeIs('preschool') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200' }}">
            Pre-school
        </a>
    </div>

    {{-- Elementary --}}
    <div>
        <a href="{{ route('elementary') }}" 
           class="block px-4 py-2 text-sm text-gray-800 transition border-b border-black {{ request()->routeIs('elementary') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200' }}">
            Elementary
        </a>
    </div>

    {{-- Junior High School --}}
    <div>
        <a href="{{ route('highschool') }}" 
           class="block px-4 py-2 text-sm text-gray-800 transition border-b border-black {{ request()->routeIs('highschool') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200' }}">
            Junior High School
        </a>
    </div>

    {{-- Senior High School Dropdown --}}
    <div>
        <button
            type="button"
            onclick="toggleSHS{{ $randomId }}(event)"
            id="shs-btn-{{ $randomId }}"
            class="w-full px-4 py-2 text-sm transition border-b border-black flex items-center justify-between {{ $shsActive ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] text-gray-800 hover:bg-gray-200' }}"
        >
            <span class="text-gray-800">Senior High School</span>
            <svg
                id="shs-arrow-{{ $randomId }}"
                class="w-4 h-4 transition-transform duration-300 {{ $shsActive ? 'rotate-180' : '' }}"
                fill="currentColor"
                viewBox="0 0 20 20"
            >
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>

        <div id="shs-menu-{{ $randomId }}" class="{{ $shsActive ? 'block' : 'hidden' }} bg-white transition-all duration-200">
            @foreach (['ABM','STEM','HUMSS','ICT','HE','GAS'] as $strand)
                <a href="{{ route($strand) }}"
                   class="block px-6 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs($strand) ? 'bg-[#B5B3B3] font-bold' : 'bg-[#E4E4E4] hover:bg-gray-200' }}">
                    {{ $strand }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- College Header --}}
    <div>
        <span class="block px-4 py-2 bg-[#2C2C2C] border-b border-black text-center text-sm font-medium text-white">
            College
        </span>
    </div>

    {{-- College Programs --}}
    <div>
        @foreach ($collegePrograms as $route => $label)
            <a href="{{ route($route) }}"
               class="block px-4 py-2 text-sm text-gray-800 border-b border-black transition {{ request()->routeIs($route) ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

</div>

{{-- Inline Script for This Instance --}}
<script>
    (function() {
        // Create unique toggle function for this instance
        window.toggleSHS{{ $randomId }} = function(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            const menu = document.getElementById('shs-menu-{{ $randomId }}');
            const arrow = document.getElementById('shs-arrow-{{ $randomId }}');
            const btn = document.getElementById('shs-btn-{{ $randomId }}');
            
            console.log('Toggle SHS {{ $randomId }} clicked', { menu, arrow, btn });
            
            if (!menu || !arrow) {
                console.error('SHS menu elements not found');
                return;
            }
            
            const isHidden = menu.classList.contains('hidden');
            
            if (isHidden) {
                // Open
                menu.classList.remove('hidden');
                menu.classList.add('block');
                arrow.classList.add('rotate-180');
                console.log('SHS menu {{ $randomId }} opened');
            } else {
                // Close
                menu.classList.add('hidden');
                menu.classList.remove('block');
                arrow.classList.remove('rotate-180');
                console.log('SHS menu {{ $randomId }} closed');
            }
        };
        
        console.log('SHS toggle {{ $randomId }} initialized');
    })();
</script>
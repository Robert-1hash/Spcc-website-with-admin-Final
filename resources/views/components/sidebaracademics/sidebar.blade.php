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
    @endphp


    <div class="">

        <div class="">
            <span class="block px-4 py-2 bg-[#2C2C2C] border-b border-black text-center text-sm font-medium text-white">Basic Education</span>
        </div>

        <div class="">
            <a href="{{ route('preschool') }}" class="block px-4 py-2 transition {{ request()->routeIs('preschool') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] text-gray-800 hover:bg-gray-200' }} border-b border-black">
                <span class="text-sm text-gray-800">Pre-school</span>
            </a>
        </div>

        <div class="">
            <a href="{{ route('elementary') }}" class="block px-4 py-2 transition {{ request()->routeIs('elementary') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] text-gray-800 hover:bg-gray-200' }} border-b border-black">
                <span class="text-sm text-gray-800">Elementary</span>
            </a>
        </div>

        <div class="">
            <a href="{{ route('highschool') }}" class="block px-4 py-2 transition {{ request()->routeIs('highschool') ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] text-gray-800 hover:bg-gray-200' }} border-b border-black">
                <span class="text-sm text-gray-800">Junior High School</span>
            </a>
        </div>

        <div>
            <button
                class="w-full px-4 py-2 bg-[#F4F4F4] hover:bg-gray-200 transition border-b border-black flex items-center justify-between"
                onclick="toggleSHS()"
            >
                <span class="text-sm font-medium text-gray-800">
                    Senior High School
                </span>

                <svg
                    id="shs-arrow"
                    class="w-4 h-4 transition-transform {{ $shsActive ? 'rotate-180' : '' }}"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"/>
                </svg>
            </button>

            <div id="shs-menu" class="{{ $shsActive ? 'block' : 'hidden' }} bg-white">
                @foreach (['ABM','STEM','HUMSS','ICT','HE','GAS'] as $strand)
                    <a href="{{ route($strand) }}"
                    class="block px-6 py-2 text-sm border-b border-black transition
                    {{ request()->routeIs($strand)
                            ? 'bg-[#B5B3B3] font-bold'
                            : 'bg-[#E4E4E4] hover:bg-gray-200'
                    }}">
                        {{ $strand }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="">
            <div class="block px-4 py-2 bg-[#2C2C2C] border-b border-black text-center">
                <span class="text-sm font-medium text-white">College</span>
            </div>
        </div>

        <div class="">
            @foreach ($collegePrograms as $route => $label)
                <a href="{{ route($route) }}"
                class="block px-6 py-2 text-sm border-b border-black transition {{ request()->routeIs($route) ? 'bg-[#B5B3B3] font-bold' : 'bg-[#F4F4F4] hover:bg-gray-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <style>
    .no-scrollbar {
        -ms-overflow-style: none;  /* IE & Edge */
        scrollbar-width: none;     /* Firefox */
    }

    .no-scrollbar::-webkit-scrollbar {
        display: none;             /* Chrome, Safari */
    }
    </style>

    <script>
        function toggleSHS() {
            const menu = document.getElementById('shs-menu');
            const arrow = document.getElementById('shs-arrow');

            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }
    </script>

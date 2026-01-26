{{-- components/sidebaracademics/sidebar.blade.php --}}
<div class="w-[180px] border-r border-gray-300 sticky top-[120px] h-[calc(100vh-120px)] overflow-y-auto">

    {{-- Breadcrumbs (Optional - currently commented out) --}}
    {{-- <div class="bg-white px-4 py-3 border-b border-gray-300">
        <nav class="text-xs text-gray-600">
            <div class="flex items-center space-x-1">
                <a href="/" class="hover:text-blue-600">🏠 Home</a>
                <span>›</span>
                <a href="#" class="hover:text-blue-600">Academics</a>
                <span>›</span>
                <span class="font-medium text-gray-900">Basic Education</span>
                <span>›</span>
                <span class="text-red-600 font-medium">ABM</span>
            </div>
        </nav>
    </div> --}}

    {{-- Sidebar Navigation --}}
    <div class="">
        {{-- Basic Education Header --}}
        <div class="">
            <a href="" class="block px-4 bg-[#2C2C2C] border-b border-black text-center">
                <span class="text-sm font-medium text-white">Basic Education</span>
            </a>
        </div>

        {{-- Pre-school --}}
        <div class="">
            <a href="" class="block px-4 py-2 bg-[#F4F4F4] hover:bg-[#F4F4F4] transition border-b border-black">
                <span class="text-sm font-medium text-gray-800">Pre-school</span>
            </a>
        </div>

        {{-- Elementary --}}
        <div class="">
            <a href="" class="block px-4 py-2 bg-[#F4F4F4] hover:bg-[#F4F4F4] transition border-b border-black">
                <span class="text-sm font-medium text-gray-800">Elementary</span>
            </a>
        </div>

        {{-- Junior High School --}}
        <div class="">
            <a href="" class="block px-4 py-2 bg-[#F4F4F4] hover:bg-[#F4F4F4] transition border-b border-black">
                <span class="text-sm font-medium text-gray-800">Junior High School</span>
            </a>
        </div>

        {{-- Senior High School with Dropdown (Closed by default) --}}
        <div class="">
            <button class="w-full px-4 py-2 bg-[#F4F4F4] hover:bg-[#F4F4F4] transition border-b border-black flex items-center justify-between"
                    onclick="this.querySelector('svg').classList.toggle('rotate-180'); this.nextElementSibling.classList.toggle('hidden')">
                <span class="text-sm font-medium text-gray-800">Senior High School</span>
                <svg class="w-4 h-4 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
            <div class="bg-white hidden">
                <a href="/academics/basic-education/abm"
                   class="block px-6 py-2 text-sm border-b border-black bg-[#E4E4E4] transition">
                    ABM
                </a>
                <a href="/academics/basic-education/stem"
                   class="block px-6 py-2 text-sm border-b border-black bg-[#E4E4E4] transition">
                    STEM
                </a>
                <a href="/academics/basic-education/humss"
                   class="block px-6 py-2 text-sm border-b border-black bg-[#E4E4E4] transition">
                    HUMSS
                </a>
                <a href="/academics/basic-education/ict"
                   class="block px-6 py-2 text-sm border-b border-black bg-[#E4E4E4] transition">
                    ICT
                </a>
                <a href="/academics/basic-education/he"
                   class="block px-6 py-2 text-sm border-b border-black bg-[#E4E4E4] transition">
                    HE
                </a>
                <a href="/academics/basic-education/gas"
                   class="block px-6 py-2 text-sm border-b border-black bg-[#E4E4E4] transition">
                    GAS
                </a>
            </div>
        </div>

        {{-- College Header (No dropdown) --}}
        <div class="">
            <div class="block px-4 py-1 bg-[#2C2C2C] border-b border-black text-center">
                <span class="text-sm font-medium text-white">College</span>
            </div>
        </div>

        {{-- College Programs --}}
        <div class="">
            <a href="/academics/college/bsit"
               class="block px-6 py-2 text-sm border-b border-black bg-[#F4F4F4] hover:bg-[#F4F4F4] transition">
                BSIT
            </a>
            <a href="/academics/college/bscs"
               class="block px-6 py-2 text-sm border-b border-black bg-[#F4F4F4] hover:bg-[#F4F4F4] transition">
                BSCS
            </a>
            <a href="/academics/college/bsba"
               class="block px-6 py-2 text-sm border-b border-black bg-[#F4F4F4] hover:bg-[#F4F4F4] transition">
                BSBA
            </a>
            <a href="/academics/college/bshm"
               class="block px-6 py-2 text-sm border-b border-black bg-[#F4F4F4] hover:bg-[#F4F4F4] transition">
                BSHM
            </a>
            <a href="/academics/college/bstm"
               class="block px-6 py-2 text-sm border-b border-black bg-[#F4F4F4] hover:bg-[#F4F4F4] transition">
                BSTM
            </a>
        </div>
    </div>
</div>

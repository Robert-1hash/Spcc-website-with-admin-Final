{{-- resources/views/components/sidebar.blade.php --}}
<aside class="lg:w-64 flex-shrink-0">
    <div class="bg-white shadow-sm rounded overflow-hidden">
        {{-- Pre-school Section --}}
        <div class="border-b">
            <button class="w-full px-4 py-3 text-left text-sm font-medium text-gray-700 hover:bg-gray-50 flex justify-between items-center">
                Pre-school
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>

        {{-- Elementary Section --}}
        <div class="border-b">
            <button class="w-full px-4 py-3 text-left text-sm font-medium text-gray-700 hover:bg-gray-50">
                Elementary
            </button>
        </div>

        {{-- Junior High School Section --}}
        <div class="border-b">
            <button class="w-full px-4 py-3 text-left text-sm font-medium text-gray-700 hover:bg-gray-50">
                Junior High School
            </button>
        </div>

        {{-- Senior High School Section (Expanded) --}}
        <div class="border-b">
            <button class="w-full px-4 py-3 text-left text-sm font-medium text-gray-900 bg-gray-50 flex justify-between items-center">
                Senior High School
                <svg class="w-4 h-4 transform rotate-180" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
            <div class="bg-white">
                <a href=""
                   class="block px-6 py-2.5 text-sm">
                    ABM
                </a>
                <a href=""
                   class="block px-6 py-2.5 text-sm">
                    STEM
                </a>
                <a href=""
                   class="block px-6 py-2.5 text-sm}">
                    HUMSS
                </a>
                <a href=""
                   class="block px-6 py-2.5 text-sm">
                    ICT
                </a>
                <a href=""
                   class="block px-6 py-2.5 text-sm">
                    HE
                </a>
                <a href=""
                   class="block px-6 py-2.5 text-sm">
                    GAS
                </a>
            </div>
        </div>

        {{-- College Section --}}
        <div class="border-b">
            <button class="w-full px-4 py-3 text-left text-sm font-medium text-gray-700 hover:bg-gray-50 flex justify-between items-center">
                College
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>

        {{-- BSIT --}}
        <div class="border-b">
            <a href=""
               class="block px-4 py-3 text-sm">
                BSIT
            </a>
        </div>

        {{-- BSBA --}}
        <div class="border-b">
            <a href=""
               class="block px-4 py-3 text-sm">
                BSBA
            </a>
        </div>

        {{-- BSAIS --}}
        <div class="border-b">
            <a href=""
               class="block px-4 py-3 text-sm">
                BSAIS
            </a>
        </div>

        {{-- BSTM --}}
        <div>
            <a href=""
               class="block px-4 py-3 text-sm">
                BSTM
            </a>
        </div>
    </div>
</aside>

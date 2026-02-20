<div class="flex gap-4 h-full">

    {{-- LEFT: Large Map Card --}}
    <div class="flex-1 flex flex-col border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl overflow-hidden">

        {{-- Floor Header --}}
        <div class="flex items-center justify-between px-4 py-3 border-b border-white/10 flex-shrink-0">
            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg px-3 py-1.5">
                <span class="text-white font-semibold text-sm" id="floorIndicator">1st Floor</span>
            </div>
            <button
                id="toggleFloor"
                class="w-9 h-9 bg-blue-600/90 backdrop-blur-sm border-2 border-blue-400/50 rounded-lg hover:bg-blue-500/90 transition flex items-center justify-center text-white shadow-lg"
                title="Switch Floor"
                style="touch-action: manipulation;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                </svg>
            </button>
        </div>

        {{-- Map SVG Container --}}
        <div class="flex-1 relative bg-[#1a1a1a]" style="min-height: 0;">
            <div id="svgMapContainer" class="w-full h-full relative" style="touch-action: none;">
                @include('homepage.map.first-floor')
                @include('homepage.map.second-floor')
            </div>
        </div>

    </div>

    {{-- RIGHT COLUMN --}}
    <div class="w-80 flex flex-col gap-4 flex-shrink-0">

        {{-- TOP RIGHT: Facility Detail Card --}}
        <div class="flex-1 border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl overflow-hidden flex flex-col" style="min-height: 0;">

            {{-- Card Header --}}
            <div class="px-4 py-3 border-b border-white/10 flex-shrink-0">
                <h3 class="text-white/60 text-xs font-semibold uppercase tracking-widest">Facility Details</h3>
            </div>

            {{-- Facility Tooltip Panel --}}
            <div id="facilityTooltip" class="flex-1 overflow-y-auto p-4">

                {{-- Empty State --}}
                <div id="tooltipEmptyState" class="h-full flex flex-col items-center justify-center text-center gap-3">
                    <svg class="w-10 h-10 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-white/30 text-sm leading-relaxed">Click or hover a facility<br>on the map to see details</p>
                </div>

                {{-- Facility Content (hidden until selected) --}}
                <div id="tooltipContent" class="hidden flex-col gap-3">
                    <div class="w-full h-36 rounded-lg overflow-hidden bg-gray-800 flex-shrink-0">
                        <img id="tooltipImage" src="" alt="" class="w-full h-full object-cover">
                    </div>
                    <h3 id="tooltipTitle" class="text-white font-bold text-base leading-snug mt-1"></h3>
                    {{-- Route UI is injected here by JS --}}
                </div>

            </div>
        </div>

        {{-- BOTTOM RIGHT: Map Controls Card --}}
        <div class="border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl p-4 flex-shrink-0">

            <h3 class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-3">Map Controls</h3>

            <div class="flex items-center gap-2">

                {{-- Zoom In --}}
                <button
                    id="zoomIn"
                    class="flex-1 h-10 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white gap-1.5 text-xs font-medium"
                    title="Zoom In"
                    style="touch-action: manipulation;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Zoom In
                </button>

                {{-- Zoom Out --}}
                <button
                    id="zoomOut"
                    class="flex-1 h-10 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white gap-1.5 text-xs font-medium"
                    title="Zoom Out"
                    style="touch-action: manipulation;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                    </svg>
                    Zoom Out
                </button>

                {{-- Reset View --}}
                <button
                    id="resetView"
                    class="flex-1 h-10 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white gap-1.5 text-xs font-medium"
                    title="Reset View"
                    style="touch-action: manipulation;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </button>

            </div>
        </div>

    </div>

</div>

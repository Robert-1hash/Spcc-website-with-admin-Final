{{-- Main Interactive Map Container --}}
<div class="w-full h-full relative bg-[#1a1a1a] rounded-xl overflow-hidden">

    {{-- Floor Indicator --}}
    <div class="map-floor-indicator absolute top-6 left-6 z-50">
        <div class="bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg px-4 py-2">
            <span class="text-white font-semibold text-lg" id="floorIndicator">1st Floor</span>
        </div>
    </div>

    {{-- SVG Container --}}
    <div id="svgMapContainer" class="w-full h-full relative" style="touch-action: none;">
        {{-- Include 1st Floor Map --}}
        @include('homepage.map.first-floor')

        {{-- Include 2nd Floor Map --}}
        @include('homepage.map.second-floor')
    </div>

    {{-- Hover Tooltip --}}
    <div id="facilityTooltip" class="absolute hidden pointer-events-none z-50 transition-opacity duration-200">
        <div class="bg-[#1a1a1a]/95 backdrop-blur-md border-2 border-white/20 rounded-xl p-4 shadow-2xl min-w-[320px] max-w-[400px]">
            <h3 id="tooltipTitle" class="text-white font-bold text-lg mb-2 tracking-wide"></h3>
            <div id="tooltipImageContainer" class="w-full h-32 mb-3 rounded-lg overflow-hidden bg-gray-800">
                <img id="tooltipImage" src="" alt="" class="w-full h-full object-cover">
            </div>
            <p id="tooltipDescription" class="text-gray-300 text-sm mb-3 line-clamp-2"></p>
            <div class="flex items-start gap-2 text-sm text-gray-400">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span id="tooltipLocation" class="flex-1"></span>
            </div>
            <div class="mt-3 pt-3 border-t border-white/10 text-center">
                <span class="text-xs text-gray-500">Click to view details</span>
            </div>
        </div>
    </div>

    {{--
        Map Controls — placed OUTSIDE #svgMapContainer so overflow:hidden
        on the map container never clips the buttons, and touch-action:none
        on the SVG container never swallows tap events on these buttons.
    --}}
    <div class="map-controls-wrapper absolute bottom-6 right-6 flex flex-col gap-2 z-50">

        {{-- Floor Toggle Button --}}
        <button
            id="toggleFloor"
            class="w-10 h-10 bg-blue-600/90 backdrop-blur-sm border-2 border-blue-400/50 rounded-lg hover:bg-blue-500/90 transition flex items-center justify-center text-white shadow-lg"
            title="Switch Floor"
            style="touch-action: manipulation;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
        </button>

        {{-- Zoom In --}}
        <button
            id="zoomIn"
            class="w-10 h-10 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white"
            style="touch-action: manipulation;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
        </button>

        {{-- Zoom Out --}}
        <button
            id="zoomOut"
            class="w-10 h-10 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white"
            style="touch-action: manipulation;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
            </svg>
        </button>

        {{-- Reset View --}}
        <button
            id="resetView"
            class="w-10 h-10 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white"
            style="touch-action: manipulation;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </button>

    </div>

</div>

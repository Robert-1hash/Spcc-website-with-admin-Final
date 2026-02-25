

<div class="flex flex-col lg:flex-row gap-2 lg:gap-4 h-full min-h-0">

    <div class="flex flex-col border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl overflow-hidden min-h-0 map-card-wrapper">

        <div class="flex items-center justify-between px-3 py-2 border-b border-white/10 flex-shrink-0 gap-2">

            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg px-3 py-1 flex-shrink-0">
                <span class="text-white font-semibold text-xs" id="floorIndicator">1st Floor</span>
            </div>

            <div class="flex items-center gap-1.5">
                <button id="zoomIn"
                    class="w-7 h-7 lg:w-8 lg:h-8 bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 active:bg-white/30 transition flex items-center justify-center text-white"
                    title="Zoom In" style="touch-action:manipulation;">
                    <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </button>
                <button id="zoomOut"
                    class="w-7 h-7 lg:w-8 lg:h-8 bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 active:bg-white/30 transition flex items-center justify-center text-white"
                    title="Zoom Out" style="touch-action:manipulation;">
                    <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                    </svg>
                </button>
                <button id="resetView"
                    class="w-7 h-7 lg:w-8 lg:h-8 bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 active:bg-white/30 transition flex items-center justify-center text-white"
                    title="Reset View" style="touch-action:manipulation;">
                    <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>
                <button id="toggleFloor"
                    class="w-7 h-7 lg:w-9 lg:h-9 bg-blue-600/90 border-2 border-blue-400/50 rounded-lg hover:bg-blue-500/90 active:bg-blue-400/90 transition flex items-center justify-center text-white shadow-lg"
                    title="Switch Floor" style="touch-action:manipulation;">
                    <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ── SVG MAP — flex-1 fills ALL remaining height, zero dead space ── --}}
        <div class="flex-1 relative bg-[#1a1a1a]" style="min-height:0;">
            <div id="svgMapContainer" class="w-full h-full relative" style="touch-action:none;">
                @include('homepage.map.first-floor')
                @include('homepage.map.second-floor')
            </div>
        </div>

    </div>

    <div class="w-full lg:w-80 flex flex-col gap-2 lg:gap-4 flex-shrink-0 lg:h-full">
        <div class="border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl overflow-hidden flex flex-col lg:flex-1 lg:min-h-0">
            <div class="px-3 py-2 border-b border-white/10 flex-shrink-0">
                <h3 class="text-white/60 text-xs font-semibold uppercase tracking-widest">Facility Details</h3>
            </div>
            <div id="facilityTooltip" class="p-3 facility-tooltip-panel overflow-y-auto">
                <div id="tooltipEmptyState" class="flex items-center gap-2 py-1 lg:flex-col lg:items-center lg:justify-center lg:text-center lg:py-6">
                    <svg class="w-4 h-4 lg:w-10 lg:h-10 text-white/20 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-white/30 text-xs lg:text-sm leading-relaxed">Tap a facility on the map to see details</p>
                </div>
                <div id="tooltipContent" class="hidden flex-col gap-2">
                    <div class="flex items-start gap-3 lg:flex-col lg:gap-3">

                        <button id="tooltipImageBtn"
                            class="w-14 h-14 lg:w-full lg:h-44 rounded-xl overflow-hidden bg-gray-800 flex-shrink-0 relative group border border-white/10 hover:border-white/40 active:scale-95 transition-all"
                            title="Tap to preview" style="touch-action:manipulation;">
                            <img id="tooltipImage" src="" alt="" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/55 opacity-0 group-hover:opacity-100 group-active:opacity-100 transition-opacity flex items-center justify-center">
                                <svg class="w-4 h-4 text-white drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h6m0 0v6m0-6L10 14M9 3H3v6m0 9v6h6m6 0h6v-6"/>
                                </svg>
                            </div>
                        </button>

                        <div class="flex-1 min-w-0 pt-0.5 lg:pt-0">
                            <h3 id="tooltipTitle" class="text-white font-bold text-sm lg:text-lg leading-snug"></h3>
                            <p id="tooltipLocation" class="text-white/40 text-xs lg:text-sm mt-0.5"></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="hidden lg:block border-2 border-white/10 backdrop-blur-sm bg-white/5 rounded-xl p-4 flex-shrink-0">
            <h3 class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-3">Map Controls</h3>
            <div class="flex items-center gap-2">
                <button id="zoomIn"
                    class="flex-1 h-10 bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white gap-1.5 text-xs font-medium"
                    title="Zoom In" style="touch-action:manipulation;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Zoom In
                </button>
                <button id="zoomOut"
                    class="flex-1 h-10 bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white gap-1.5 text-xs font-medium"
                    title="Zoom Out" style="touch-action:manipulation;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                    </svg>
                    Zoom Out
                </button>
                <button id="resetView"
                    class="flex-1 h-10 bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white gap-1.5 text-xs font-medium"
                    title="Reset View" style="touch-action:manipulation;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </button>
            </div>
        </div>

    </div>
</div>

<div id="imagePreviewOverlay"
    class="fixed inset-0 z-[9999] bg-black/85 backdrop-blur-sm items-center justify-center p-4"
    style="display:none;">
    <div class="relative max-w-lg w-full mx-auto">
        <button id="imagePreviewClose"
            class="absolute -top-3 -right-3 w-8 h-8 bg-white/20 hover:bg-white/40 active:bg-white/50 rounded-full flex items-center justify-center text-white z-10 transition"
            style="touch-action:manipulation;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img id="imagePreviewFull" src="" alt=""
            class="w-full rounded-xl object-contain shadow-2xl"
            style="max-height:80vh;">
        <p id="imagePreviewLabel" class="text-white/80 text-sm font-medium text-center mt-3"></p>
    </div>
</div>

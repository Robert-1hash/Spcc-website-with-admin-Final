{{-- Interactive SVG Map Component --}}
<div class="w-full h-full relative bg-[#1a1a1a] rounded-xl overflow-hidden">
    {{-- SVG Container --}}
    <div id="svgMapContainer" class="w-full h-full relative">
        <svg id="interactiveMap" class="w-full h-full" viewBox="0 0 12669 8282" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
            {{-- Base Map Structure --}}
            <mask id="path-1-inside-1_1269_8984" fill="white">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M1095.96 752.844H11630.8V0H12209.1V752.844H12668.3V1331.1H12209.1V6949.22H12668.3V7527.48H12209.1V8281.34H11630.8V7527.48H1095.96V8281.34H517.702V7527.48H0V6949.22H517.702V1331.1H0.00195312V752.844H517.702V0H1095.96V752.844ZM1095.96 1331.1V6949.22H11630.8V1331.1H1095.96Z"/>
            </mask>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M1095.96 752.844H11630.8V0H12209.1V752.844H12668.3V1331.1H12209.1V6949.22H12668.3V7527.48H12209.1V8281.34H11630.8V7527.48H1095.96V8281.34H517.702V7527.48H0V6949.22H517.702V1331.1H0.00195312V752.844H517.702V0H1095.96V752.844ZM1095.96 1331.1V6949.22H11630.8V1331.1H1095.96Z" fill="#D9D9D9"/>
            <path d="M1095.96 752.844H1072.75V776.055H1095.96V752.844ZM11630.8 752.844V776.055H11654V752.844H11630.8ZM11630.8 0V-23.2112H11607.6V0H11630.8ZM12209.1 0H12232.3V-23.2112H12209.1V0ZM12209.1 752.844H12185.9V776.055H12209.1V752.844ZM12668.3 752.844H12691.5V729.633H12668.3V752.844ZM12668.3 1331.1V1354.32H12691.5V1331.1H12668.3ZM12209.1 1331.1V1307.89H12185.9V1331.1H12209.1ZM12209.1 6949.22H12185.9V6972.43H12209.1V6949.22ZM12668.3 6949.22H12691.5V6926.01H12668.3V6949.22ZM12668.3 7527.48V7550.69H12691.5V7527.48H12668.3ZM12209.1 7527.48V7504.27H12185.9V7527.48H12209.1ZM12209.1 8281.34V8304.55H12232.3V8281.34H12209.1ZM11630.8 8281.34H11607.6V8304.55H11630.8V8281.34ZM11630.8 7527.48H11654V7504.27H11630.8V7527.48ZM1095.96 7527.48V7504.27H1072.75V7527.48H1095.96ZM1095.96 8281.34V8304.55H1119.18V8281.34H1095.96ZM517.702 8281.34H494.491V8304.55H517.702V8281.34ZM517.702 7527.48H540.913V7504.27H517.702V7527.48ZM0 7527.48H-23.2112V7550.69H0V7527.48ZM0 6949.22V6926.01H-23.2112V6949.22H0ZM517.702 6949.22V6972.43H540.913V6949.22H517.702ZM517.702 1331.1H540.913V1307.89H517.702V1331.1ZM0.00195312 1331.1H-23.2092V1354.32H0.00195312V1331.1ZM0.00195312 752.844V729.633H-23.2092V752.844H0.00195312ZM517.702 752.844V776.055H540.913V752.844H517.702ZM517.702 0V-23.2112H494.491V0H517.702ZM1095.96 0H1119.18V-23.2112H1095.96V0ZM1095.96 1331.1V1307.89H1072.75V1331.1H1095.96ZM1095.96 6949.22H1072.75V6972.43H1095.96V6949.22ZM11630.8 6949.22V6972.43H11654V6949.22H11630.8ZM11630.8 1331.1H11654V1307.89H11630.8V1331.1ZM1095.96 752.844V776.055H11630.8V752.844V729.633H1095.96V752.844ZM11630.8 752.844H11654V0H11630.8H11607.6V752.844H11630.8ZM11630.8 0V23.2112H12209.1V0V-23.2112H11630.8V0ZM12209.1 0H12185.9V752.844H12209.1H12232.3V0H12209.1ZM12209.1 752.844V776.055H12668.3V752.844V729.633H12209.1V752.844ZM12668.3 752.844H12645V1331.1H12668.3H12691.5V752.844H12668.3ZM12668.3 1331.1V1307.89H12209.1V1331.1V1354.32H12668.3V1331.1ZM12209.1 1331.1H12185.9V6949.22H12209.1H12232.3V1331.1H12209.1ZM12209.1 6949.22V6972.43H12668.3V6949.22V6926.01H12209.1V6949.22ZM12668.3 6949.22H12645V7527.48H12668.3H12691.5V6949.22H12668.3ZM12668.3 7527.48V7504.27H12209.1V7527.48V7550.69H12668.3V7527.48ZM12209.1 7527.48H12185.9V8281.34H12209.1H12232.3V7527.48H12209.1ZM12209.1 8281.34V8258.13H11630.8V8281.34V8304.55H12209.1V8281.34ZM11630.8 8281.34H11654V7527.48H11630.8H11607.6V8281.34H11630.8ZM11630.8 7527.48V7504.27H1095.96V7527.48V7550.69H11630.8V7527.48ZM1095.96 7527.48H1072.75V8281.34H1095.96H1119.18V7527.48H1095.96ZM1095.96 8281.34V8258.13H517.702V8281.34V8304.55H1095.96V8281.34ZM517.702 8281.34H540.913V7527.48H517.702H494.491V8281.34H517.702ZM517.702 7527.48V7504.27H0V7527.48V7550.69H517.702V7527.48ZM0 7527.48H23.2112V6949.22H0H-23.2112V7527.48H0ZM0 6949.22V6972.43H517.702V6949.22V6926.01H0V6949.22ZM517.702 6949.22H540.913V1331.1H517.702H494.491V6949.22H517.702ZM517.702 1331.1V1307.89H0.00195312V1331.1V1354.32H517.702V1331.1ZM0.00195312 1331.1H23.2131V752.844H0.00195312H-23.2092V1331.1H0.00195312ZM0.00195312 752.844V776.055H517.702V752.844V729.633H0.00195312V752.844ZM517.702 752.844H540.913V0H517.702H494.491V752.844H517.702ZM517.702 0V23.2112H1095.96V0V-23.2112H517.702V0ZM1095.96 0H1072.75V752.844H1095.96H1119.18V0H1095.96ZM1095.96 1331.1H1072.75V6949.22H1095.96H1119.18V1331.1H1095.96ZM1095.96 6949.22V6972.43H11630.8V6949.22V6926.01H1095.96V6949.22ZM11630.8 6949.22H11654V1331.1H11630.8H11607.6V6949.22H11630.8ZM11630.8 1331.1V1307.89H1095.96V1331.1V1354.32H11630.8V1331.1Z" fill="black" mask="url(#path-1-inside-1_1269_8984)"/>

            {{-- Main Campus Area Background --}}
            <g clip-path="url(#clip0_1269_8984)">
                <rect width="10534.8" height="5618.11" transform="translate(1095.96 1331.11)" fill="#FEFEFE" fill-opacity="0.5"/>
                <path d="M10779 6950.22H10631.7V3416.07H5915.77V5825.62H5695.77V3416.07H3998.33V5711.04H3988.23V5825.99H5893.54V6057.1H1359.29V5825.99H1360.32V5710.95H2785.26V3625.24H2696.49V3408.81H3270.72V3136.53H3271.73V2389.24H1155.47V2112.73H7015.78V2266.17H7015.78V3136.53H10631.7V1302.84H10779V6950.22ZM3600.72 3625.24H2973.98V5710.95H3600.72V3416.07H3600.72V3625.24ZM3492.74 2389.24V3136.53H6847.25V2389.24H3492.74Z" fill="#A8A8A8"/>

                {{-- INTERACTIVE AREAS - Cultural and Sports Center (Gym) --}}
                <g id="facility-gym" class="facility-area cursor-pointer" data-facility="0">
                    <mask id="path-5-inside-2_1269_8984" fill="white">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6456.71 6908.86C6456.71 6931.15 6438.63 6949.22 6416.34 6949.22H5893.61C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22H1386.6C1364.31 6949.22 1346.24 6931.15 1346.24 6908.86V5865.36C1346.24 5843.07 1364.31 5825 1386.6 5825H5853.22C5875.51 5825 5893.58 5806.92 5893.58 5784.63V5185.17C5893.58 5162.88 5911.66 5144.81 5933.95 5144.81H6416.34C6438.63 5144.81 6456.71 5162.88 6456.71 5185.17V6908.86Z"/>
                    </mask>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6456.71 6908.86C6456.71 6931.15 6438.63 6949.22 6416.34 6949.22H5893.61C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22H1386.6C1364.31 6949.22 1346.24 6931.15 1346.24 6908.86V5865.36C1346.24 5843.07 1364.31 5825 1386.6 5825H5853.22C5875.51 5825 5893.58 5806.92 5893.58 5784.63V5185.17C5893.58 5162.88 5911.66 5144.81 5933.95 5144.81H6416.34C6438.63 5144.81 6456.71 5162.88 6456.71 5185.17V6908.86Z" fill="#D9D9D9" class="facility-fill transition-all duration-300"/>
                    <path d="M6416.34 6949.22V6939.13H5893.61V6949.22V6959.31H6416.34V6949.22ZM5893.61 6949.22V6939.13H1386.6V6949.22V6959.32H5893.61V6949.22ZM1346.24 6908.86H1356.33V5865.36H1346.24H1336.14V6908.86H1346.24ZM1386.6 5825V5835.09H5853.22V5825V5814.9H1386.6V5825ZM5893.58 5784.63H5903.67V5185.17H5893.58H5883.49V5784.63H5893.58ZM5933.95 5144.81V5154.9H6416.34V5144.81V5134.71H5933.95V5144.81ZM6456.71 5185.17H6446.61V6908.86H6456.71H6466.8V5185.17H6456.71ZM6416.34 5144.81V5154.9C6433.06 5154.9 6446.61 5168.45 6446.61 5185.17H6456.71H6466.8C6466.8 5157.31 6444.21 5134.71 6416.34 5134.71V5144.81ZM5893.58 5185.17H5903.67C5903.67 5168.45 5917.23 5154.9 5933.95 5154.9V5144.81V5134.71C5906.08 5134.71 5883.49 5157.31 5883.49 5185.17H5893.58ZM5853.22 5825V5835.09C5881.08 5835.09 5903.67 5812.5 5903.67 5784.63H5893.58H5883.49C5883.49 5801.35 5869.94 5814.9 5853.22 5814.9V5825ZM1346.24 5865.36H1356.33C1356.33 5848.64 1369.88 5835.09 1386.6 5835.09V5825V5814.9C1358.74 5814.9 1336.14 5837.5 1336.14 5865.36H1346.24ZM1386.6 6949.22V6939.13C1369.88 6939.13 1356.33 6925.58 1356.33 6908.86H1346.24H1336.14C1336.14 6936.72 1358.74 6959.32 1386.6 6959.32V6949.22ZM5893.61 6949.22H5883.51C5883.51 6943.65 5888.03 6939.13 5893.61 6939.13V6949.22V6959.32C5899.18 6959.32 5903.7 6954.8 5903.7 6949.22H5893.61ZM5893.61 6949.22V6939.13C5888.44 6939.13 5883.51 6943.25 5883.51 6949.22H5893.61H5903.7C5903.7 6955.19 5898.78 6959.31 5893.61 6959.31V6949.22ZM6416.34 6949.22V6959.31C6444.21 6959.31 6466.8 6936.72 6466.8 6908.86H6456.71H6446.61C6446.61 6925.58 6433.06 6939.13 6416.34 6939.13V6949.22Z" fill="black" class="facility-stroke" mask="url(#path-5-inside-2_1269_8984)"/>
                </g>

                {{-- Classrooms/Buildings Areas --}}
                <g id="facility-canteen" class="facility-area cursor-pointer" data-facility="1">
                    <rect opacity="0.45" x="2100.08" y="3511.95" width="666.06" height="460.187" fill="#D9D9D9" class="facility-fill transition-all duration-300"/>
                    <rect opacity="0.45" x="2100.08" y="3972.13" width="666.06" height="461.196" fill="#D9D9D9" class="facility-fill transition-all duration-300"/>
                    <rect opacity="0.45" x="2100.08" y="4433.33" width="666.06" height="460.187" fill="#D9D9D9" class="facility-fill transition-all duration-300"/>
                    <rect opacity="0.45" x="2100.08" y="4893.51" width="666.06" height="460.187" fill="#D9D9D9" class="facility-fill transition-all duration-300"/>
                </g>

                {{-- Principal's Office --}}
                <g id="facility-principal" class="facility-area cursor-pointer" data-facility="2">
                    <rect x="1160.05" y="2311.54" width="937.571" height="992.187" fill="white" class="facility-fill transition-all duration-300"/>
                    <rect x="1160.05" y="2311.54" width="937.571" height="992.187" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                </g>

                {{-- Yellow Buildings (Classrooms) --}}
                <g id="facility-classrooms-1" class="facility-area cursor-pointer" data-facility="3">
                    <rect x="4088.67" y="1335.66" width="531.998" height="774.735" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="4088.67" y="1335.66" width="531.998" height="774.735" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                    <rect x="4628.59" y="1335.66" width="547.169" height="774.735" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="4628.59" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                    <rect x="5183.65" y="1335.66" width="547.169" height="774.735" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="5183.65" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                    <rect x="5738.71" y="1335.66" width="547.169" height="774.735" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="5738.71" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                    <rect x="6293.74" y="1335.66" width="547.169" height="774.735" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="6293.74" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                </g>

                {{-- AVR Area --}}
                <g id="facility-avr" class="facility-area cursor-pointer" data-facility="4">
                    <rect x="6848.79" y="1335.66" width="584.591" height="611.899" fill="white" class="facility-fill transition-all duration-300"/>
                    <rect x="6848.79" y="1335.66" width="584.591" height="611.899" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                </g>

                {{-- Additional Buildings --}}
                <g id="facility-bahay-she" class="facility-area cursor-pointer" data-facility="5">
                    <rect x="6258.44" y="2346.86" width="586.614" height="786.872" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="6258.44" y="2346.86" width="586.614" height="786.872" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                </g>

                <g id="facility-bahay-brix" class="facility-area cursor-pointer" data-facility="6">
                    <rect x="5664.02" y="2346.86" width="586.614" height="786.872" fill="#F7F184" class="facility-fill transition-all duration-300"/>
                    <rect x="5664.02" y="2346.86" width="586.614" height="786.872" stroke="black" stroke-width="9.10263" class="facility-stroke"/>
                </g>

                {{-- Trees/Decorations (Non-interactive) --}}
                <rect x="11532.9" y="1433.04" width="79.7253" height="175.598" fill="#D9D9D9"/>
                <rect x="11544" y="6610.13" width="79.7253" height="175.598" fill="#D9D9D9"/>
                <rect x="11438" y="1433.04" width="79.7253" height="175.598" fill="#D9D9D9"/>
                <rect x="11449.2" y="6610.13" width="79.7253" height="175.598" fill="#D9D9D9"/>
            </g>

            <defs>
                <clipPath id="clip0_1269_8984">
                    <rect width="10534.8" height="5618.11" fill="white" transform="translate(1095.96 1331.11)"/>
                </clipPath>
            </defs>
        </svg>
    </div>

    {{-- Hover Tooltip --}}
    <div id="facilityTooltip" class="absolute hidden pointer-events-none z-50 transition-opacity duration-200">
        <div class="bg-[#1a1a1a]/95 backdrop-blur-md border-2 border-white/20 rounded-xl p-4 shadow-2xl min-w-[320px] max-w-[400px]">
            {{-- Facility Name --}}
            <h3 id="tooltipTitle" class="text-white font-bold text-lg mb-2 tracking-wide"></h3>

            {{-- Image Preview --}}
            <div id="tooltipImageContainer" class="w-full h-32 mb-3 rounded-lg overflow-hidden bg-gray-800">
                <img id="tooltipImage" src="" alt="" class="w-full h-full object-cover">
            </div>

            {{-- Description --}}
            <p id="tooltipDescription" class="text-gray-300 text-sm mb-3 line-clamp-2"></p>

            {{-- Directions/Location --}}
            <div class="flex items-start gap-2 text-sm text-gray-400">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span id="tooltipLocation" class="flex-1"></span>
            </div>

            {{-- Click to view more --}}
            <div class="mt-3 pt-3 border-t border-white/10 text-center">
                <span class="text-xs text-gray-500">Click to view details</span>
            </div>
        </div>
    </div>

    {{-- Map Controls --}}
    <div class="absolute bottom-6 right-6 flex flex-col gap-2">
        {{-- Zoom In --}}
        <button id="zoomIn" class="w-10 h-10 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
        </button>

        {{-- Zoom Out --}}
        <button id="zoomOut" class="w-10 h-10 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
            </svg>
        </button>

        {{-- Reset View --}}
        <button id="resetView" class="w-10 h-10 bg-white/10 backdrop-blur-sm border-2 border-white/20 rounded-lg hover:bg-white/20 transition flex items-center justify-center text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </button>
    </div>
</div>

<style>
/* SVG Hover Effects */
.facility-area:hover .facility-fill {
    fill: #4ade80 !important;
    opacity: 0.8 !important;
}

.facility-area:hover .facility-stroke {
    stroke: #22c55e !important;
    stroke-width: 15px !important;
}

.facility-area {
    transition: all 0.3s ease;
}

.facility-area:hover {
    filter: drop-shadow(0 0 20px rgba(74, 222, 128, 0.6));
}

/* Smooth tooltip animation */
#facilityTooltip {
    animation: tooltipFadeIn 0.2s ease-out;
}

@keyframes tooltipFadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* SVG Pan/Zoom cursor */
#svgMapContainer.panning {
    cursor: grabbing;
}

#svgMapContainer.pannable {
    cursor: grab;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const svg = document.getElementById('interactiveMap');
    const tooltip = document.getElementById('facilityTooltip');
    const facilityAreas = document.querySelectorAll('.facility-area');
    const svgContainer = document.getElementById('svgMapContainer');
    const zoomInBtn = document.getElementById('zoomIn');
    const zoomOutBtn = document.getElementById('zoomOut');
    const resetViewBtn = document.getElementById('resetView');

    // Facility data matching your existing facility system
    const facilityMapData = [
        {
            name: 'CULTURAL AND SPORTS CENTER',
            description: 'State-of-the-art sports facility with gymnasium, basketball courts, and fitness equipment for students and staff.',
            location: 'East Wing, Ground Floor',
            image: '/images/facilities-section/new-gym.png'
        },
        {
            name: 'CANTEEN',
            description: 'Modern dining facility offering nutritious meals and refreshments in a comfortable environment.',
            location: 'West Wing, Ground Floor',
            image: '/images/facilities-section/canteen.png'
        },
        {
            name: "PRINCIPAL'S OFFICE",
            description: 'Administrative hub where school leadership manages operations and meets with staff, students, and parents.',
            location: 'Main Building, 2nd Floor',
            image: '/images/facilities/principal-1.jpg'
        },
        {
            name: 'AUDIO VISUAL ROOM',
            description: 'Multimedia facility equipped with modern technology for presentations and interactive learning.',
            location: 'Academic Building, 3rd Floor',
            image: '/images/facilities/avr-1.jpg'
        },
        {
            name: 'CLASSROOMS',
            description: 'Well-equipped classrooms designed for effective teaching and collaborative learning.',
            location: 'Main Academic Building',
            image: '/images/facilities/classroom-1.jpg'
        },
        {
            name: 'BAHAY NI SHE',
            description: 'Dedicated facility space for special programs and various school initiatives.',
            location: 'North Wing',
            image: '/images/facilities/she-1.jpg'
        },
        {
            name: 'BAHAY NI BRIX',
            description: 'Multipurpose facility supporting educational and extracurricular activities.',
            location: 'South Wing',
            image: '/images/facilities/brix-1.jpg'
        }
    ];

    // Pan and Zoom functionality
    let isPanning = false;
    let startPoint = { x: 0, y: 0 };
    let currentTransform = { x: 0, y: 0, scale: 1 };
    const minScale = 0.5;
    const maxScale = 3;

    function updateTransform() {
        svg.style.transform = `translate(${currentTransform.x}px, ${currentTransform.y}px) scale(${currentTransform.scale})`;
    }

    // Mouse pan
    svgContainer.addEventListener('mousedown', (e) => {
        if (e.target.closest('.facility-area')) return;
        isPanning = true;
        startPoint = { x: e.clientX - currentTransform.x, y: e.clientY - currentTransform.y };
        svgContainer.classList.add('panning');
    });

    document.addEventListener('mousemove', (e) => {
        if (!isPanning) return;
        e.preventDefault();
        currentTransform.x = e.clientX - startPoint.x;
        currentTransform.y = e.clientY - startPoint.y;
        updateTransform();
    });

    document.addEventListener('mouseup', () => {
        isPanning = false;
        svgContainer.classList.remove('panning');
    });

    svgContainer.addEventListener('mouseleave', () => {
        if (!isPanning) {
            svgContainer.classList.add('pannable');
        }
    });

    // Zoom controls
    zoomInBtn.addEventListener('click', () => {
        if (currentTransform.scale < maxScale) {
            currentTransform.scale = Math.min(currentTransform.scale * 1.2, maxScale);
            updateTransform();
        }
    });

    zoomOutBtn.addEventListener('click', () => {
        if (currentTransform.scale > minScale) {
            currentTransform.scale = Math.max(currentTransform.scale / 1.2, minScale);
            updateTransform();
        }
    });

    resetViewBtn.addEventListener('click', () => {
        currentTransform = { x: 0, y: 0, scale: 1 };
        updateTransform();
    });

    // Mouse wheel zoom
    svgContainer.addEventListener('wheel', (e) => {
        e.preventDefault();
        const delta = e.deltaY > 0 ? 0.9 : 1.1;
        const newScale = currentTransform.scale * delta;

        if (newScale >= minScale && newScale <= maxScale) {
            const rect = svgContainer.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            currentTransform.x = x - (x - currentTransform.x) * delta;
            currentTransform.y = y - (y - currentTransform.y) * delta;
            currentTransform.scale = newScale;
            updateTransform();
        }
    });

    // Tooltip functionality
    facilityAreas.forEach((area, index) => {
        const facilityIndex = parseInt(area.getAttribute('data-facility'));
        const facilityData = facilityMapData[facilityIndex];

        area.addEventListener('mouseenter', (e) => {
            const tooltipTitle = document.getElementById('tooltipTitle');
            const tooltipImage = document.getElementById('tooltipImage');
            const tooltipDescription = document.getElementById('tooltipDescription');
            const tooltipLocation = document.getElementById('tooltipLocation');

            tooltipTitle.textContent = facilityData.name;
            tooltipImage.src = facilityData.image;
            tooltipImage.alt = facilityData.name;
            tooltipDescription.textContent = facilityData.description;
            tooltipLocation.textContent = facilityData.location;

            tooltip.classList.remove('hidden');
        });

        area.addEventListener('mousemove', (e) => {
            const tooltipRect = tooltip.getBoundingClientRect();
            let left = e.clientX + 20;
            let top = e.clientY - tooltipRect.height / 2;

            // Keep tooltip within viewport
            if (left + tooltipRect.width > window.innerWidth) {
                left = e.clientX - tooltipRect.width - 20;
            }
            if (top < 0) {
                top = 10;
            }
            if (top + tooltipRect.height > window.innerHeight) {
                top = window.innerHeight - tooltipRect.height - 10;
            }

            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
        });

        area.addEventListener('mouseleave', () => {
            tooltip.classList.add('hidden');
        });

        // Click to view facility details (integrates with your existing facility system)
        area.addEventListener('click', () => {
            if (window.changeFacility) {
                window.changeFacility(facilityIndex);
                // Close modal if in modal
                const mapModal = document.getElementById('mapModal');
                if (mapModal && !mapModal.classList.contains('hidden')) {
                    closeMapModal();
                }
            }
        });
    });
});
</script>

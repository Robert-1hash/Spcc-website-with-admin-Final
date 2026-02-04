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
    <path d="M3155.66 2044.96V2052.49H3167.81V2059.49H3155.66V2067.66H3169.4V2074.93H3146.59V2037.69H3169.4V2044.96H3155.66ZM3208.59 2074.93H3199.52L3184.35 2051.96V2074.93H3175.28V2037.69H3184.35L3199.52 2060.76V2037.69H3208.59V2074.93ZM3241.95 2037.69V2044.96H3232.09V2074.93H3223.02V2044.96H3213.15V2037.69H3241.95ZM3265.49 2074.93L3257.75 2060.87H3255.57V2074.93H3246.5V2037.69H3261.72C3264.66 2037.69 3267.15 2038.21 3269.2 2039.23C3271.29 2040.26 3272.84 2041.67 3273.87 2043.47C3274.9 2045.24 3275.41 2047.22 3275.41 2049.41C3275.41 2051.89 3274.7 2054.1 3273.29 2056.04C3271.91 2057.99 3269.86 2059.37 3267.13 2060.18L3275.73 2074.93H3265.49ZM3255.57 2054.45H3261.19C3262.86 2054.45 3264.09 2054.05 3264.91 2053.23C3265.76 2052.42 3266.18 2051.27 3266.18 2049.79C3266.18 2048.37 3265.76 2047.26 3264.91 2046.44C3264.09 2045.63 3262.86 2045.22 3261.19 2045.22H3255.57V2054.45ZM3304.28 2068.35H3290.38L3288.16 2074.93H3278.66L3292.13 2037.69H3302.63L3316.11 2074.93H3306.51L3304.28 2068.35ZM3301.95 2061.35L3297.33 2047.72L3292.77 2061.35H3301.95ZM3353.51 2074.93H3344.44L3329.28 2051.96V2074.93H3320.21V2037.69H3329.28L3344.44 2060.76V2037.69H3353.51V2074.93ZM3358.55 2056.26C3358.55 2052.58 3359.35 2049.31 3360.94 2046.44C3362.53 2043.55 3364.74 2041.3 3367.57 2039.71C3370.43 2038.08 3373.67 2037.27 3377.27 2037.27C3381.69 2037.27 3385.48 2038.44 3388.62 2040.77C3391.77 2043.1 3393.87 2046.29 3394.93 2050.32H3384.96C3384.22 2048.76 3383.16 2047.58 3381.78 2046.76C3380.44 2045.95 3378.9 2045.54 3377.17 2045.54C3374.37 2045.54 3372.11 2046.52 3370.38 2048.46C3368.65 2050.4 3367.78 2053 3367.78 2056.26C3367.78 2059.51 3368.65 2062.11 3370.38 2064.05C3372.11 2066 3374.37 2066.97 3377.17 2066.97C3378.9 2066.97 3380.44 2066.56 3381.78 2065.75C3383.16 2064.94 3384.22 2063.75 3384.96 2062.2H3394.93C3393.87 2066.23 3391.77 2069.41 3388.62 2071.74C3385.48 2074.04 3381.69 2075.19 3377.27 2075.19C3373.67 2075.19 3370.43 2074.4 3367.57 2072.8C3364.74 2071.18 3362.53 2068.93 3360.94 2066.07C3359.35 2063.2 3358.55 2059.93 3358.55 2056.26ZM3409.56 2044.96V2052.49H3421.7V2059.49H3409.56V2067.66H3423.29V2074.93H3400.49V2037.69H3423.29V2044.96H3409.56ZM3240.16 2124.96V2132.49H3252.31V2139.49H3240.16V2147.66H3253.9V2154.93H3231.09V2117.69H3253.9V2124.96H3240.16ZM3282.59 2154.93L3275.01 2143.52L3268.33 2154.93H3258.04L3269.97 2135.99L3257.77 2117.69H3268.33L3275.81 2128.94L3282.38 2117.69H3292.67L3280.84 2136.47L3293.15 2154.93H3282.59ZM3306.77 2117.69V2154.93H3297.7V2117.69H3306.77ZM3340.13 2117.69V2124.96H3330.26V2154.93H3321.19V2124.96H3311.33V2117.69H3340.13Z" fill="black"/>
    <g clip-path="url(#clip0_1269_8984)">
        <rect width="10534.8" height="5618.11" transform="translate(1095.96 1331.11)" fill="#FEFEFE" fill-opacity="0.5"/>
        <path d="M10779 6950.22H10631.7V3416.07H5915.77V5825.62H5695.77V3416.07H3998.33V5711.04H3988.23V5825.99H5893.54V6057.1H1359.29V5825.99H1360.32V5710.95H2785.26V3625.24H2696.49V3408.81H3270.72V3136.53H3271.73V2389.24H1155.47V2112.73H7015.78V2266.17H7015.78V3136.53H10631.7V1302.84H10779V6950.22ZM3600.72 3625.24H2973.98V5710.95H3600.72V3416.07H3600.72V3625.24ZM3492.74 2389.24V3136.53H6847.25V2389.24H3492.74Z" fill="#A8A8A8"/>
        <mask id="path-5-inside-2_1269_8984" fill="white">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M6456.71 6908.86C6456.71 6931.15 6438.63 6949.22 6416.34 6949.22H5893.61C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22H1386.6C1364.31 6949.22 1346.24 6931.15 1346.24 6908.86V5865.36C1346.24 5843.07 1364.31 5825 1386.6 5825H5853.22C5875.51 5825 5893.58 5806.92 5893.58 5784.63V5185.17C5893.58 5162.88 5911.66 5144.81 5933.95 5144.81H6416.34C6438.63 5144.81 6456.71 5162.88 6456.71 5185.17V6908.86Z"/>
        </mask>
        <path fill-rule="evenodd" clip-rule="evenodd" d="M6456.71 6908.86C6456.71 6931.15 6438.63 6949.22 6416.34 6949.22H5893.61C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22C5893.61 6949.22 5893.61 6949.22 5893.61 6949.22H1386.6C1364.31 6949.22 1346.24 6931.15 1346.24 6908.86V5865.36C1346.24 5843.07 1364.31 5825 1386.6 5825H5853.22C5875.51 5825 5893.58 5806.92 5893.58 5784.63V5185.17C5893.58 5162.88 5911.66 5144.81 5933.95 5144.81H6416.34C6438.63 5144.81 6456.71 5162.88 6456.71 5185.17V6908.86Z" fill="#D9D9D9"/>
        <path d="M6416.34 6949.22V6939.13H5893.61V6949.22V6959.31H6416.34V6949.22ZM5893.61 6949.22V6939.13H1386.6V6949.22V6959.32H5893.61V6949.22ZM1346.24 6908.86H1356.33V5865.36H1346.24H1336.14V6908.86H1346.24ZM1386.6 5825V5835.09H5853.22V5825V5814.9H1386.6V5825ZM5893.58 5784.63H5903.67V5185.17H5893.58H5883.49V5784.63H5893.58ZM5933.95 5144.81V5154.9H6416.34V5144.81V5134.71H5933.95V5144.81ZM6456.71 5185.17H6446.61V6908.86H6456.71H6466.8V5185.17H6456.71ZM6416.34 5144.81V5154.9C6433.06 5154.9 6446.61 5168.45 6446.61 5185.17H6456.71H6466.8C6466.8 5157.31 6444.21 5134.71 6416.34 5134.71V5144.81ZM5893.58 5185.17H5903.67C5903.67 5168.45 5917.23 5154.9 5933.95 5154.9V5144.81V5134.71C5906.08 5134.71 5883.49 5157.31 5883.49 5185.17H5893.58ZM5853.22 5825V5835.09C5881.08 5835.09 5903.67 5812.5 5903.67 5784.63H5893.58H5883.49C5883.49 5801.35 5869.94 5814.9 5853.22 5814.9V5825ZM1346.24 5865.36H1356.33C1356.33 5848.64 1369.88 5835.09 1386.6 5835.09V5825V5814.9C1358.74 5814.9 1336.14 5837.5 1336.14 5865.36H1346.24ZM1386.6 6949.22V6939.13C1369.88 6939.13 1356.33 6925.58 1356.33 6908.86H1346.24H1336.14C1336.14 6936.72 1358.74 6959.32 1386.6 6959.32V6949.22ZM5893.61 6949.22H5883.51C5883.51 6943.65 5888.03 6939.13 5893.61 6939.13V6949.22V6959.32C5899.18 6959.32 5903.7 6954.8 5903.7 6949.22H5893.61ZM5893.61 6949.22V6939.13C5888.44 6939.13 5883.51 6943.25 5883.51 6949.22H5893.61H5903.7C5903.7 6955.19 5898.78 6959.31 5893.61 6959.31V6949.22ZM6416.34 6949.22V6959.31C6444.21 6959.31 6466.8 6936.72 6466.8 6908.86H6456.71H6446.61C6446.61 6925.58 6433.06 6939.13 6416.34 6939.13V6949.22Z" fill="black" mask="url(#path-5-inside-2_1269_8984)"/>
        <rect opacity="0.45" x="2100.08" y="3511.95" width="666.06" height="460.187" fill="#D9D9D9"/>
        <rect opacity="0.45" x="2100.08" y="3972.13" width="666.06" height="461.196" fill="#D9D9D9"/>
        <rect opacity="0.45" x="2100.08" y="4433.33" width="666.06" height="460.187" fill="#D9D9D9"/>
        <rect opacity="0.45" x="2100.08" y="4893.51" width="666.06" height="460.187" fill="#D9D9D9"/>
        <rect opacity="0.45" x="1571.3" y="3511.95" width="528.811" height="2004.23" fill="#D9D9D9"/>
        <rect x="2951.81" y="3931.76" width="648.904" height="1421.94" fill="#D9D9D9"/>

        <!-- Facility 102 -->
        <g class="facility-area facility-fill" data-facility="16" style="cursor: pointer;">
            <rect x="1160.05" y="2311.54" width="937.571" height="992.187" fill="#001E5B"/>
            <rect x="1160.05" y="2311.54" width="937.571" height="992.187" stroke="black" stroke-width="9.10263"/>
            <text x="1648.8355" y="2807.6335" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" fill="white">102</text>
            <text x="1648.8355" y="2948.5375" text-anchor="middle" font-size="48px" font-weight="600" fill="white">Accounting's Office</text>
        </g>

        <!-- Facility 0 -->
        <g class="facility-area facility-fill" data-facility="0" style="cursor: pointer;">
            <rect x="4088.67" y="1335.66" width="531.998" height="774.735" fill="#F7F184"/>
            <rect x="4088.67" y="1335.66" width="531.998" height="774.735" stroke="black" stroke-width="9.10263"/>
            <text x="4354.669" y="1723.0275" text-anchor="middle" dominant-baseline="middle" font-size="100px" font-weight="800" opacity="0.5" fill="black">Room 0</text>
            <text x="4354.669" y="1835" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 1 -->
        <g class="facility-area facility-fill" data-facility="1" style="cursor: pointer;">
            <rect x="4628.59" y="1335.66" width="547.169" height="774.735" fill="#F7F184"/>
            <rect x="4628.59" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263"/>
            <text x="4902.1745" y="1723.0275" text-anchor="middle" dominant-baseline="middle" font-size="100px" font-weight="800" opacity="0.5" fill="black">Room 1</text>
            <text x="4902.1745" y="1835" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 2 -->
        <g class="facility-area facility-fill" data-facility="2" style="cursor: pointer;">
            <rect x="5183.65" y="1335.66" width="547.169" height="774.735" fill="#F7F184"/>
            <rect x="5183.65" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263"/>
            <text x="5457.2345" y="1723.0275" text-anchor="middle" dominant-baseline="middle" font-size="100px" font-weight="800" opacity="0.5" fill="black">Room 2</text>
            <text x="5457.2345" y="1835" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 3 -->
        <g class="facility-area facility-fill" data-facility="3" style="cursor: pointer;">
            <rect x="5738.71" y="1335.66" width="547.169" height="774.735" fill="#F7F184"/>
            <rect x="5738.71" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263"/>
            <text x="6012.2945" y="1723.0275" text-anchor="middle" dominant-baseline="middle" font-size="100px" font-weight="800" opacity="0.5" fill="black">Room 3</text>
            <text x="6012.2945" y="1835" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 4 -->
        <g class="facility-area facility-fill" data-facility="4" style="cursor: pointer;">
            <rect x="6293.74" y="1335.66" width="547.169" height="774.735" fill="#F7F184"/>
            <rect x="6293.74" y="1335.66" width="547.169" height="774.735" stroke="black" stroke-width="9.10263"/>
            <text x="6567.3245" y="1723.0275" text-anchor="middle" dominant-baseline="middle" font-size="100px" font-weight="800" opacity="0.5" fill="black">Room 4</text>
            <text x="6567.3245" y="1835" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 15 -->
        <g class="facility-area facility-fill" data-facility="15" style="cursor: pointer;">
            <rect x="6848.79" y="1335.66" width="584.591" height="611.899" fill="white"/>
            <rect x="6848.79" y="1335.66" width="584.591" height="611.899" stroke="black" stroke-width="9.10263"/>
            <text x="7141.0855" y="1641.6095" text-anchor="middle" dominant-baseline="middle" font-size="110px" font-weight="800" opacity="0.5" fill="black">Room 15</text>
            <text x="7141.0855" y="1750" text-anchor="middle" font-size="38px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 7 -->
        <g class="facility-area facility-fill" data-facility="7" style="cursor: pointer;">
            <rect x="6258.44" y="2346.86" width="586.614" height="786.872" fill="#F7F184"/>
            <rect x="6258.44" y="2346.86" width="586.614" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="6551.747" y="2740.296" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" opacity="0.5" fill="black">Room 7</text>
            <text x="6551.747" y="2868.2" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 6 -->
        <g class="facility-area facility-fill" data-facility="6" style="cursor: pointer;">
            <rect x="5664.02" y="2346.86" width="586.614" height="786.872" fill="#F7F184"/>
            <rect x="5664.02" y="2346.86" width="586.614" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="5957.327" y="2740.296" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" opacity="0.5" fill="black">Room 6</text>
            <text x="5957.327" y="2868.2" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 5 -->
        <g class="facility-area facility-fill" data-facility="5" style="cursor: pointer;">
            <rect x="5069.62" y="2346.86" width="586.614" height="786.872" fill="#F7F184"/>
            <rect x="5069.62" y="2346.86" width="586.614" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="5362.927" y="2740.296" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" opacity="0.5" fill="black">Room 5</text>
            <text x="5362.927" y="2868.2" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 8 -->
        <g class="facility-area facility-fill" data-facility="8" style="cursor: pointer;">
            <rect x="2104.63" y="3516.5" width="658.424" height="452.098" fill="#FFCEEF"/>
            <rect x="2104.63" y="3516.5" width="658.424" height="452.098" stroke="black" stroke-width="9.10263"/>
            <text x="2433.842" y="3742.549" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" opacity="0.5" fill="black">Room 8</text>
            <text x="2433.842" y="3853.453" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 22 -->
        <g class="facility-area facility-fill" data-facility="22" style="cursor: pointer;">
            <rect x="4015.04" y="3341.91" width="836.431" height="551.215" fill="white"/>
            <rect x="4015.04" y="3341.91" width="836.431" height="551.215" stroke="black" stroke-width="9.10263"/>
            <text x="4433.2555" y="3617.5175" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 22</text>
            <text x="4433.2555" y="3738.4215" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 27 -->
        <g class="facility-area facility-fill" data-facility="27" style="cursor: pointer;">
            <rect x="4015.04" y="3900.99" width="836.431" height="584.591" fill="white"/>
            <rect x="4015.04" y="3900.99" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="4433.2555" y="4193.2855" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 27</text>
            <text x="4433.2555" y="4325" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 30 -->
        <g class="facility-area facility-fill" data-facility="30" style="cursor: pointer;">
            <rect x="4015.04" y="4460.08" width="836.431" height="584.591" fill="white"/>
            <rect x="4015.04" y="4460.08" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="4433.2555" y="4752.3755" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 30</text>
            <text x="4433.2555" y="4863.2795" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 131 MCD -->
        <g class="facility-area facility-fill" data-facility="33" style="cursor: pointer;">
            <rect x="4015.04" y="5019.17" width="836.431" height="584.591" fill="#001E5B"/>
            <rect x="4015.04" y="5019.17" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="4433.2555" y="5311.4655" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" fill="white">Room 131</text>
            <text x="4433.2555" y="5422.3695" text-anchor="middle" font-size="40px" font-weight="600" fill="white">MCD</text>
        </g>

        <!-- Facility 34 -->
        <g class="facility-area facility-fill" data-facility="34" style="cursor: pointer;">
            <rect x="4858.69" y="5019.17" width="836.431" height="584.591" fill="white"/>
            <rect x="4858.69" y="5019.17" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="5276.9055" y="5311.4655" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 34</text>
            <text x="5276.9055" y="5422" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 31 -->
        <g class="facility-area facility-fill" data-facility="31" style="cursor: pointer;">
            <rect x="4858.69" y="4460.08" width="836.431" height="561.329" fill="white"/>
            <rect x="4858.69" y="4460.08" width="836.431" height="561.329" stroke="black" stroke-width="9.10263"/>
            <text x="5276.9055" y="4740.7445" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 31</text>
            <text x="5276.9055" y="4851" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 28 -->
        <g class="facility-area facility-fill" data-facility="28" style="cursor: pointer;">
            <rect x="4858.69" y="3900.99" width="836.431" height="551.215" fill="white"/>
            <rect x="4858.69" y="3900.99" width="836.431" height="551.215" stroke="black" stroke-width="9.10263"/>
            <text x="5276.9055" y="4176.5975" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 28</text>
            <text x="5276.9055" y="4287" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 29 -->
        <g class="facility-area facility-fill" data-facility="29" style="cursor: pointer;">
            <rect x="4858.69" y="3341.91" width="836.431" height="551.215" fill="white"/>
            <rect x="4858.69" y="3341.91" width="836.431" height="551.215" stroke="black" stroke-width="9.10263"/>
            <text x="5276.9055" y="3617.5175" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 29</text>
            <text x="5276.9055" y="3728" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="5897.61" y="4039.76" width="556.272" height="308.478" fill="#001E5B"/>
            <rect x="5897.61" y="4039.76" width="556.272" height="308.478" stroke="black" stroke-width="8.09123" fill="none"/>
            <text x="6175.746" y="4194.0" text-anchor="middle" dominant-baseline="middle" font-size="100px" font-weight="800" fill="white">136</text>
            <text x="6175.746" y="4265" text-anchor="middle" font-size="30px" font-weight="600"fill="black">BED Faculty</text>
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="5897.61"y="4355.63"width="556.272"height="786.872"fill="white"/>
            <rect x="5897.61"y="4355.63"width="556.272"height="786.872"stroke="black"stroke-width="8.09123"fill="none"/>
            <text x="6175.746"y="4749.066"text-anchor="middle"dominant-baseline="middle"font-size="100px"font-weight="800"opacity="0.5"fill="black">Room X</text>
            <text x="6175.746"y="4845"text-anchor="middle"font-size="35px"font-weight="600"fill="black">FACILITY VENUE</text>
        </g>


        <!-- Facility 42 -->
        <g class="facility-area facility-fill" data-facility="42" style="cursor: pointer;">
            <rect x="10791.7" y="1984.56" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="1984.56" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="2276.8555" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 42</text>
            <text x="11209.9155" y="2397.7595" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 43 -->
        <g class="facility-area facility-fill" data-facility="43" style="cursor: pointer;">
            <rect x="10791.7" y="2576.95" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="2576.95" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="2869.2455" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 43</text>
            <text x="11209.9155" y="2990" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 44 -->
        <g class="facility-area facility-fill" data-facility="44" style="cursor: pointer;">
            <rect x="10791.7" y="3169.34" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="3169.34" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="3461.6355" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 44</text>
            <text x="11209.9155" y="3582" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 45 -->
        <g class="facility-area facility-fill" data-facility="45" style="cursor: pointer;">
            <rect x="10791.7" y="3761.73" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="3761.73" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="4054.0255" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 45</text>
            <text x="11209.9155" y="4174" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 46 -->
        <g class="facility-area facility-fill" data-facility="46" style="cursor: pointer;">
            <rect x="10791.7" y="4354.12" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="4354.12" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="4646.4155" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 46</text>
            <text x="11209.9155" y="4767" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 47 -->
        <g class="facility-area facility-fill" data-facility="47" style="cursor: pointer;">
            <rect x="10791.7" y="4946.5" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="4946.5" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="5238.7955" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 47</text>
            <text x="11209.9155" y="5359" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <rect x="1365" y="2300" width="200" height="70" transform="rotate(90 1365 2108)" fill="#FFF01B" stroke="black" stroke-width="12"/>

        <!-- Facility 48 -->
        <g class="facility-area facility-fill" data-facility="48" style="cursor: pointer;">
            <rect x="10791.7" y="5538.9" width="836.431" height="584.591" fill="white"/>
            <rect x="10791.7" y="5538.9" width="836.431" height="584.591" stroke="black" stroke-width="9.10263"/>
            <text x="11209.9155" y="5831.1955" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 48</text>
            <text x="11209.9155" y="5952" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 38 -->
        <g class="facility-area facility-fill" data-facility="38" style="cursor: pointer;">
            <rect x="9809.73" y="5003.02" width="815.191" height="594.705" fill="white"/>
            <rect x="9809.73" y="5003.02" width="815.191" height="594.705" stroke="black" stroke-width="9.10263"/>
            <text x="10217.3255" y="5300.3725" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 38</text>
            <text x="10217.3255" y="5421" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 146 Principal -->
        <g class="facility-area facility-fill" data-facility="38" style="cursor: pointer;">
            <rect x="9804.55" y="5744.55" width="815.191" height="1178.29" fill="#001E5B"/>
            <rect x="9804.55" y="5744.55" width="815.191" height="1178.29" stroke="black" stroke-width="9.10263"/>
            <text x="10212.1455" y="6333.695" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" fill="white">146</text>
            <text x="10212.1455" y="6454" text-anchor="middle" font-size="40px" font-weight="600" fill="white">Principal's Office</text>
        </g>

        <!-- Facility 37 -->
        <g class="facility-area facility-fill" data-facility="37" style="cursor: pointer;">
            <rect x="9809.73" y="4401.55" width="815.191" height="593.694" fill="white"/>
            <rect x="9809.73" y="4401.55" width="815.191" height="593.694" stroke="black" stroke-width="9.10263"/>
            <text x="10217.3255" y="4698.397" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 37</text>
            <text x="10217.3255" y="4819" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 36 -->
        <g class="facility-area facility-fill" data-facility="36" style="cursor: pointer;">
            <rect x="9809.73" y="3799.07" width="815.191" height="594.705" fill="white"/>
            <rect x="9809.73" y="3799.07" width="815.191" height="594.705" stroke="black" stroke-width="9.10263"/>
            <text x="10217.3255" y="4096.4225" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 36</text>
            <text x="10217.3255" y="4217" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 9 -->
        <g class="facility-area facility-fill" data-facility="9" style="cursor: pointer;">
            <rect x="2104.63" y="3976.68" width="658.424" height="452.098" fill="#FFCEEF"/>
            <rect x="2104.63" y="3976.68" width="658.424" height="452.098" stroke="black" stroke-width="9.10263"/>
            <text x="2433.842" y="4202.729" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" opacity="0.5" fill="black">Room 9</text>
            <text x="2433.842" y="4313.633" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 10 -->
        <g class="facility-area facility-fill" data-facility="10" style="cursor: pointer;">
            <rect x="2104.63" y="4436.87" width="658.424" height="452.098" fill="#FFCEEF"/>
            <rect x="2104.63" y="4436.87" width="658.424" height="452.098" stroke="black" stroke-width="9.10263"/>
            <text x="2433.842" y="4662.919" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" opacity="0.5" fill="black">Room 10</text>
            <text x="2433.842" y="4773.823" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 106 ITSA-->
        <g class="facility-area facility-fill" data-facility="11" style="cursor: pointer;">
            <rect x="2104.63" y="4897.06" width="658.424" height="452.098" fill="#001E5B"/>
            <rect x="2104.63" y="4897.06" width="658.424" height="452.098" stroke="black" stroke-width="9.10263"/>
            <text x="2433.842" y="5123.109" text-anchor="middle" dominant-baseline="middle" font-size="120px" font-weight="800" fill="white">106</text>
            <text x="2433.842" y="5234.013" text-anchor="middle" font-size="36px" font-weight="600" fill="white">ITSA OFFICE</text>
        </g>

        <!-- Facility 21 -->
        <g class="facility-area facility-fill" data-facility="21" style="cursor: pointer;">
            <rect x="4295.58" y="2346.86" width="766.644" height="786.872" fill="white"/>
            <rect x="4295.58" y="2346.86" width="766.644" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="4678.902" y="2740.296" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 21</text>
            <text x="4678.902" y="2886.2" text-anchor="middle" font-size="48px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 20 -->
        <g class="facility-area facility-fill" data-facility="20" style="cursor: pointer;">
            <rect x="3496.31" y="2346.86" width="791.929" height="786.872" fill="white"/>
            <rect x="3496.31" y="2346.86" width="791.929" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="3892.2745" y="2740.296" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room 20</text>
            <text x="3892.2745" y="2886.2" text-anchor="middle" font-size="48px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 14 -->
        <g class="facility-area facility-fill" data-facility="14" style="cursor: pointer;">
            <rect x="3092.6" y="1335.66" width="989.153" height="786.872" fill="white"/>
            <rect x="3092.6" y="1335.66" width="989.153" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="3587.1765" y="1729.096" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" opacity="0.5" fill="black">Room 14</text>
            <text x="3587.1765" y="1870" text-anchor="middle" font-size="48px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 113 -->
        <g class="facility-area facility-fill" data-facility="13" style="cursor: pointer;">
            <rect x="2096.56" y="1335.66" width="989.153" height="786.872" fill="#001E5B"/>
            <rect x="2096.56" y="1335.66" width="989.153" height="786.872" stroke="black" stroke-width="9.10263"/>
            <text x="2591.1365" y="1729.096" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" fill="white">113</text>
            <text x="2591.1365" y="1870" text-anchor="middle" font-size="48px" font-weight="600" fill="white">ITS & NCLA OFFICE</text>
        </g>

        <!-- Facility 12 (already updated in your original) -->
        <g class="facility-area facility-fill" data-facility="12" style="cursor: pointer;">
            <rect x="1100.52" y="1335.66" width="989.153" height="786.872" fill="white"/>
            <rect x="1100.52" y="1335.66" width="989.153" height="786.872" stroke="black" stroke-width="9.10263" fill="none"/>
            <text x="1595.0965" y="1729.096" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" opacity="0.5" fill="black">Room 12</text>
            <text x="1595.0965" y="1870" text-anchor="middle" font-size="48px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!--Facility 136 BED -->
        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="5897.61" y="3360.58" width="1116.59" height="672.583" fill="#001E5B"/>
            <rect x="5897.61" y="3360.58" width="1116.59" height="672.583" stroke="black" stroke-width="8.09123" fill="none"/>
            <text x="6456.905" y="3696.8715" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" fill="white">
                136
            </text>
            <text x="6456.905" y="3845" text-anchor="middle" font-size="48px" font-weight="600" fill="white">
                BED Faculty
            </text>
        </g>

         <!--Facility 137 Clinic -->
        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="7019.86" y="3360.58" width="1116.59" height="672.583" fill="#001E5B"/>
            <rect x="7019.86" y="3360.58" width="1116.59" height="672.583" stroke="black" stroke-width="8.09123" fill="none"/>
            <text x="7598.145" y="3696.8715" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" fill="white">
               137
            </text>
            <text x="7598.145" y="3845" text-anchor="middle" font-size="48px" font-weight="600" fill="white">
                Clinic Room
            </text>
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="3350.47" y="3515.99" width="246.783" height="412.653" fill="#001E5B"/>
            <rect x="3350.47" y="3515.99" width="246.783" height="412.653" stroke="black" stroke-width="8.09123" fill="none"/>
            <text x="3473.8615" y="3722.3165" text-anchor="middle" dominant-baseline="middle" font-size="30px" font-weight="800" fill="white">OSSAS</text>
        </g>

        <!-- Facility 0 (another one) -->
        <g class="facility-area facility-fill" data-facility="0" style="cursor: pointer;">
            <rect x="2956.36" y="3936.32" width="641.23" height="1578.8" fill="white"/>
            <rect x="2956.36" y="3936.32" width="641.23" height="1578.8" stroke="black" stroke-width="9.10263"/>
            <text x="3276.975" y="4725.72" text-anchor="middle" dominant-baseline="middle" font-size="130px" font-weight="800" opacity="0.5" fill="black">Room 0</text>
            <text x="3276.975" y="4846.624" text-anchor="middle" font-size="40px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="3106.24" y="3515.99" width="236.668" height="412.653" fill="#001E5B"/>
            <rect x="3106.24" y="3515.99" width="236.668" height="412.653" stroke="black" stroke-width="8.09123" fill="none"/>
            <text x="3224.574" y="3722.3165" text-anchor="middle" dominant-baseline="middle" font-size="30px" font-weight="800" fill="white">
                 <tspan x="3224.574" dy="0">Marketing</tspan>
                <tspan x="3224.574" dy="42">Office</tspan>
            </text>
         </g>


        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="7021.38" y="1956.31" width="410.63" height="594.705" fill="white"/>
            <rect x="7021.38" y="1956.31" width="410.63" height="594.705" stroke="black" stroke-width="11.1254" fill="none"/>
            <text x="7236.695" y="2249.6625" text-anchor="middle" dominant-baseline="middle" font-size="80px" font-weight="800" opacity="0.5" fill="black">
                Room X
            </text>
            <text x="7236.695" y="2338" text-anchor="middle" font-size="28px" font-weight="600" fill="black">
                FACILITY VENUE
            </text>
        </g>

       <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="7020.37" y="2559.8" width="412.653" height="596.728" fill="#001E5B"/>
            <rect x="7020.37" y="2559.8" width="412.653" height="596.728" stroke="black" stroke-width="9.10263" fill="none"/>
            <text x="7236.6965" y="2858.164" text-anchor="middle" dominant-baseline="middle" font-size="80px" font-weight="800" fill="white">
                122
            </text>
            <text x="7236.6965" y="2946" text-anchor="middle" font-size="28px" font-weight="600" fill="white">
                Guidance Office
            </text>
        </g>


        <!-- Facility HR -->
        <g class="facility-area facility-fill" data-facility="0" style="cursor: pointer;">
            <rect x="2744.45" y="2307.49" width="527.953" height="645.276" fill="#001E5B"/>
            <rect x="2744.45" y="2307.49" width="527.953" height="645.276" stroke="black" stroke-width="1.0114"/>
            <text x="3008.4265" y="2630.128" text-anchor="middle" dominant-baseline="middle" font-size="80px" font-weight="800" fill="white">
                 <tspan x="3008.4265" dy="0">Human</tspan>
                <tspan x="3008.4265" dy="90">Resources</tspan>
            </text>
            {{-- <text x="3008.4265" y="2744" text-anchor="middle" font-size="36px" font-weight="600" fill="black">FACILITY VENUE</text> --}}
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="2104.63" y="2311.54" width="636.173" height="992.187" fill="white"/>
            <rect x="2104.63" y="2311.54" width="636.173" height="992.187" stroke="black" stroke-width="9.10263" fill="none"/>
            <text x="2422.7165" y="2807.6335" text-anchor="middle" dominant-baseline="middle" font-size="140px" font-weight="800" opacity="0.5" fill="black">Room X</text>
            <text x="2422.7165" y="2933" text-anchor="middle" font-size="48px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <!-- Facility 0 (another one) -->
        <g class="facility-area facility-fill" data-facility="0" style="cursor: pointer;">
            <rect x="2744.45" y="2952.35" width="527.953" height="353.991" fill="white"/>
            <rect x="2744.45" y="2952.35" width="527.953" height="353.991" stroke="black" stroke-width="1.0114"/>
            <text x="3008.4265" y="3129.3455" text-anchor="middle" dominant-baseline="middle" font-size="90px" font-weight="800" opacity="0.5" fill="black">Room 0</text>
            <text x="3008.4265" y="3224" text-anchor="middle" font-size="30px" font-weight="600" fill="black">FACILITY VENUE</text>
        </g>

        <mask id="path-66-inside-3_1269_8984" fill="white">
            <path d="M10627.6 3356.53V3794.52H9805.18V4035.71H8138.01V3356.53H10627.6Z"/>
        </mask>
        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <path d="M10627.6 3356.53V3794.52H9805.18V4035.71H8138.01V3356.53H10627.6Z" fill="#D9D9D9"/>
            <text x="9200" y="3680" text-anchor="middle" dominant-baseline="middle" font-size="220px" font-weight="800" opacity="0.5" fill="black">Canteen</text>
        </g>
        <path d="M10627.6 3356.53H10636.7V3347.45H10627.6V3356.53ZM10627.6 3794.52V3803.6H10636.7V3794.52H10627.6ZM9805.18 3794.52V3785.43H9796.1V3794.52H9805.18ZM9805.18 4035.71V4044.79H9814.26V4035.71H9805.18ZM8138.01 4035.71H8128.93V4044.79H8138.01V4035.71ZM8138.01 3356.53V3347.45H8128.93V3356.53H8138.01ZM10627.6 3356.53H10618.6V3794.52H10627.6H10636.7V3356.53H10627.6ZM10627.6 3794.52V3785.43H9805.18V3794.52V3803.6H10627.6V3794.52ZM9805.18 3794.52H9796.1V4035.71H9805.18H9814.26V3794.52H9805.18ZM9805.18 4035.71V4026.63H8138.01V4035.71V4044.79H9805.18V4035.71ZM8138.01 4035.71H8147.1V3356.53H8138.01H8128.93V4035.71H8138.01ZM8138.01 3356.53V3365.61H10627.6V3356.53V3347.45H8138.01V3356.53Z" fill="black" mask="url(#path-66-inside-3_1269_8984)"/>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="10889.5" y="1623.27" width="742.37" height="357.026" fill="white"/>
            <rect x="10889.5" y="1623.27" width="742.37" height="357.026" stroke="black" stroke-width="1.0114" fill="none"/>
            <text x="11260.185" y="1802.783" text-anchor="middle" dominant-baseline="middle" font-size="80px" font-weight="800" opacity="0.5" fill="black">
                Room X
            </text>
            <text x="11260.185" y="1875" text-anchor="middle" font-size="28px" font-weight="600" fill="black">
                FACILITY VENUE
            </text>
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="10889.5" y="6127.24" width="742.37" height="429.847" fill="white"/>
            <rect x="10889.5" y="6127.24" width="742.37" height="429.847" stroke="black" stroke-width="1.0114" fill="none"/>
            <text x="11260.185" y="6332.1635" text-anchor="middle" dominant-baseline="middle" font-size="90px" font-weight="800" opacity="0.5" fill="black">
                Room X
            </text>
            <text x="11260.185" y="6430" text-anchor="middle" font-size="30px" font-weight="600" fill="black">
                FACILITY VENUE
            </text>
        </g>

        <g class="facility-area facility-fill" data-facility="X" style="cursor: pointer;">
            <rect x="9805.68" y="5601.46" width="783.838" height="137.551" fill="white"/>
            <rect x="9805.68" y="5601.46" width="783.838" height="137.551" stroke="black" stroke-width="1.0114" fill="none"/>

            <text x="10197.599" y="5670.2355" text-anchor="middle" dominant-baseline="middle" font-size="55px" font-weight="800" opacity="0.5" fill="black">
                Storage
            </text>
        </g>

        <!-- Facility 0 (another one) -->
        <g class="facility-area facility fill" data-facility="0" style="cursor: pointer;">
            <rect x="7498.58" y="1397.13" width="3147.05" height="1735.48" fill="white" fill-opacity="0.8" stroke="black" stroke-width="14.2395"/>
            <text x="9072.105" y="2264.87" text-anchor="middle" dominant-baseline="middle" font-size="180px" font-weight="800" opacity="0.5" fill="black">Sports and Cultural Center</text>
            {{-- <text x="9072.105" y="2405.774" text-anchor="middle" font-size="48px" font-weight="600" fill="black">FACILITY VENUE</text> --}}
        </g>

        <rect x="3700" y="3139" width="38" height="2378" fill="#D9D9D9" stroke="black" stroke-width="8"/>
        <rect x="3730" y="3087" width="288" height="77.2629" transform="rotate(90 3695 3150)" fill="#FFF01B" stroke="black" stroke-width="12"/>

        <rect x="3700" y="3987" width="179" height="408" fill="#1B7EFF"/>
        <rect x="3700" y="3987" width="179" height="408" stroke="black" stroke-width="8"/>

        <rect x="3700" y="4400" width="179" height="994" fill="#1B7EFF"/>
        <rect x="3700" y="4400" width="179" height="994" stroke="black" stroke-width="8"/>

        <rect x="10628" y="6900" width="150" height="50" fill="#FFF01B" stroke="black" stroke-width="12"/>

        <rect x="10640" y="1334" width="130" height="50" fill="#FFF01B" stroke="black" stroke-width="12"/>
        <rect x="10200" y="1334" width="346" height="50" fill="#FFF01B" stroke="black" stroke-width="12"/>
        <rect x="7580" y="1334" width="324" height="50" fill="#FFF01B" stroke="black" stroke-width="12"/>
        <rect x="7250" y="1334" width="180" height="46" fill="#FF1B1B" stroke="black" stroke-width="12"/>

        <line x1="9089.12" y1="1402.49" x2="9089.12" y2="3139.72" stroke="black" stroke-width="15.8859"/>
        <path d="M7509.03 1521.63H8067.87C8263.61 1609.01 8500.76 1860.34 8509.84 2248.41C8518.92 2636.48 8231.08 2908.62 8086.03 2996.18H7511.87" stroke="black" stroke-width="20.4247"/>
        <mask id="path-74-inside-4_1269_8984" fill="white">
            <path d="M8125.75 2489.54C8186.85 2489.54 8245.44 2465.27 8288.63 2422.07C8331.83 2378.88 8356.1 2320.29 8356.1 2259.2C8356.1 2198.1 8331.83 2139.51 8288.63 2096.32C8245.44 2053.12 8186.85 2028.85 8125.75 2028.85L8125.75 2259.2L8125.75 2489.54Z"/>
        </mask>
        <path d="M8125.75 2489.54C8186.85 2489.54 8245.44 2465.27 8288.63 2422.07C8331.83 2378.88 8356.1 2320.29 8356.1 2259.2C8356.1 2198.1 8331.83 2139.51 8288.63 2096.32C8245.44 2053.12 8186.85 2028.85 8125.75 2028.85L8125.75 2259.2L8125.75 2489.54Z" fill="#D9D9D9" stroke="black" stroke-width="47.6577" mask="url(#path-74-inside-4_1269_8984)"/>
        <rect x="7519.81" y="2037.93" width="619.55" height="442.535" stroke="black" stroke-width="18.1553"/>
        <line x1="7564.07" y1="2368.13" x2="7564.07" y2="2158.21" stroke="black" stroke-width="15.8859"/>
        <circle cx="7616.84" cy="2263.18" r="38.0182" stroke="black" stroke-width="13.6165"/>
        <path d="M10653 1521.63H10094.1C9898.38 1609.01 9661.22 1860.34 9652.14 2248.41C9643.07 2636.48 9930.9 2908.62 10076 2996.18H10650.1" stroke="black" stroke-width="20.4247"/>
        <mask id="path-79-inside-5_1269_8984" fill="white">
            <path d="M10036.2 2489.54C9975.14 2489.54 9916.55 2465.27 9873.35 2422.07C9830.15 2378.88 9805.88 2320.29 9805.88 2259.2C9805.88 2198.1 9830.15 2139.51 9873.35 2096.32C9916.55 2053.12 9975.14 2028.85 10036.2 2028.85L10036.2 2259.2L10036.2 2489.54Z"/>
        </mask>
        <path d="M10036.2 2489.54C9975.14 2489.54 9916.55 2465.27 9873.35 2422.07C9830.15 2378.88 9805.88 2320.29 9805.88 2259.2C9805.88 2198.1 9830.15 2139.51 9873.35 2096.32C9916.55 2053.12 9975.14 2028.85 10036.2 2028.85L10036.2 2259.2L10036.2 2489.54Z" fill="#D9D9D9" stroke="black" stroke-width="47.6577" mask="url(#path-79-inside-5_1269_8984)"/>
        <rect x="-9.07765" y="9.07765" width="621.819" height="442.535" transform="matrix(-1 0 0 1 10633.1 2028.85)" stroke="black" stroke-width="18.1553"/>
        <line y1="-7.94295" x2="209.921" y2="-7.94295" transform="matrix(-4.37114e-08 -1 -1 4.37114e-08 10590 2368.13)" stroke="black" stroke-width="15.8859"/>
        <circle cx="44.8264" cy="44.8264" r="38.0182" transform="matrix(-1 0 0 1 10590 2218.35)" stroke="black" stroke-width="13.6165"/>
        <circle cx="9081.14" cy="2259.2" r="205.382" stroke="black" stroke-width="15.8859"/>
        <rect x="11532.9" y="1433.04" width="79.7253" height="175.598" fill="#D9D9D9"/>
        <rect x="11544" y="6610.13" width="79.7253" height="175.598" fill="#D9D9D9"/>
        <rect x="11438" y="1433.04" width="79.7253" height="175.598" fill="#D9D9D9"/>
        <rect x="11449.2" y="6610.13" width="79.7253" height="175.598" fill="#D9D9D9"/>
        <rect x="11342.1" y="1433.04" width="79.7253" height="166.515" fill="#D9D9D9"/>
        <rect x="11353.3" y="6610.13" width="79.7253" height="166.515" fill="#D9D9D9"/>
        <rect x="11247.3" y="1433.04" width="79.7253" height="153.396" fill="#D9D9D9"/>
        <rect x="11258.4" y="6610.13" width="79.7253" height="153.396" fill="#D9D9D9"/>
        <rect x="11152.4" y="1433.04" width="79.7253" height="139.267" fill="#D9D9D9"/>
        <rect x="11163.6" y="6610.13" width="79.7253" height="139.267" fill="#D9D9D9"/>
        <rect x="11059.6" y="1433.04" width="79.7253" height="127.157" fill="#D9D9D9"/>
        <rect x="11070.7" y="6610.13" width="79.7253" height="127.157" fill="#D9D9D9"/>
        <rect x="10968.8" y="1433.04" width="79.7253" height="110.001" fill="#D9D9D9"/>
        <rect x="10979.9" y="6610.13" width="79.7253" height="110.001" fill="#D9D9D9"/>
        <rect x="3102.21" y="3894.42" width="37.3397" height="120.093" transform="rotate(90 3102.21 3894.42)" fill="#9C9A9A"/>
        <rect x="3102.21" y="3850.02" width="37.3397" height="120.093" transform="rotate(90 3102.21 3850.02)" fill="#9C9A9A"/>
        <rect x="3102.21" y="3805.62" width="37.3397" height="114.037" transform="rotate(90 3102.21 3805.62)" fill="#9C9A9A"/>
        <rect x="3102.21" y="3762.22" width="37.3397" height="104.955" transform="rotate(90 3102.21 3762.22)" fill="#9C9A9A"/>
        <rect x="3102.21" y="3717.82" width="37.3397" height="94.863" transform="rotate(90 3102.21 3717.82)" fill="#9C9A9A"/>
        <rect x="3102.21" y="3674.43" width="37.3443" height="86.8002" transform="rotate(90 3102.21 3674.43)" fill="#9C9A9A"/>
        <rect x="3102.21" y="3632.04" width="36.335" height="75.6979" transform="rotate(90 3102.21 3632.04)" fill="#9C9A9A"/>
        <rect x="10878" y="1433.04" width="79.7351" height="90.8374" fill="#D9D9D9"/>
        <rect x="10889" y="6610.13" width="79.7351" height="90.8374" fill="#D9D9D9"/>
    </g>
    <defs>
        <clipPath id="clip0_1269_8984">
            <rect width="10534.8" height="5618.11" fill="#A8A8A8" transform="translate(1095.96 1331.11)"/>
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





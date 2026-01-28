<div class="w-full min-h-screen bg-gray-400 flex flex-col gap-5">

<!-- SPCNIAN BUGLE Header Section -->
<div class="w-full bg-gradient-to-b from-gray-400 to-gray-200 border-b-4 border-[#071E4F] border-t-4">
    <div class="w-full px-4 lg:px-18 py-6">
        <div class="flex items-center justify-center gap-4 lg:gap-8">
            <!-- Left Logo -->
            <div class="SPCC-logo solid">
                <img src="/images/spccbugle-section/SPCC-solid-blue.svg" alt="SPCC Solid Blue Logo">
            </div>
            
            <!-- Title -->
            <h1 class="serif-header title">
                SPCNIAN BUGLE
            </h1>
            
            <!-- Right Logo -->
            <div class="SPCC-logo solid">
                <img src="/images/spccbugle-section/SPCC-solid-blue.svg" alt="SPCC Solid Blue Logo">
            </div>
        </div>
    </div>
</div>

<!-- Info Bar - News Ticker Marquee -->
<div class="bg-gray-300 border-b-4 border-t-4 border-[#071E4F] overflow-hidden">
    <div class="w-full py-3">
        <div class="flex items-center gap-2">
            <div class="overflow-hidden flex-1">
                <div class="animate-marquee whitespace-nowrap inline-block">
                    <span class="text-gray-700 text-sm mx-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">Breaking: CIT Week 2026 Registration Now Open</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">Intramurals 2026 Schedule Released</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">New Gymnasium Facilities Now Available</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">Breaking: CIT Week 2026 Registration Now Open</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">Intramurals 2026 Schedule Released</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                    <span class="text-gray-700 text-sm mx-4">New Gymnasium Facilities Now Available</span>
                    <img src="/images/spccbugle-section/separator-icon.svg" alt="separator" class="inline-block w-10 h-10 mx-3 align-middle">
                </div>
            </div>
        </div>
    </div>
</div>

 <!-- Hero Image Section -->
<div class="content-container mx-30 mt-5">
<div class="h-[300px] sm:h-[400px] lg:h-[500px] overflow-hidden shadow-xl">
            <img src="/images/spccbugle-section/students-hero.png" alt="Students" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
</div>

 <!-- Announcements Section -->
    <section class="w-full mt-20">
        <div class="flex flex-col lg:flex-row items-center lg:items-center justify-between gap-4 mb-8">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900">ANNOUNCEMENTS</h2>
            <div class="flex gap-2">
                <button class="w-10 h-10 border-2 border-gray-800 hover:bg-gray-800 hover:text-white transition-all duration-200 flex items-center justify-center transform hover:scale-110 bg-white rounded">
                    ←
                </button>
                <button class="w-10 h-10 border-2 border-gray-800 hover:bg-gray-800 hover:text-white transition-all duration-200 flex items-center justify-center transform hover:scale-110 bg-white rounded">
                    →
                </button>
            </div>
        </div>

        <!-- Announcements Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $announcements = [
                ['title' => 'CIT WEEK 2026', 'description' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions. Join us in celebrating excellence!', 'image' => '/images/announcements/cit-week-1.jpg'],
                ['title' => 'CIT WEEK 2026', 'description' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions. Join us in celebrating excellence!', 'image' => '/images/announcements/cit-week-2.jpg'],
                ['title' => 'CIT WEEK 2026', 'description' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions. Join us in celebrating excellence!', 'image' => '/images/announcements/cit-week-3.jpg'],
                ['title' => 'CIT WEEK 2026', 'description' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions. Join us in celebrating excellence!', 'image' => '/images/announcements/cit-week-4.jpg'],
                ['title' => 'CIT WEEK 2026', 'description' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions. Join us in celebrating excellence!', 'image' => '/images/announcements/cit-week-5.jpg'],
                ['title' => 'CIT WEEK 2026', 'description' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions. Join us in celebrating excellence!', 'image' => '/images/announcements/cit-week-6.jpg']
            ];
            @endphp
            
           @foreach($announcements as $announcement)
<div class="group relative bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-2xl border-2-300">
    <!-- Card Image with Gradient Overlay -->
    <div class="relative h-64 overflow-hidden">
        <img src="{{ $announcement['image'] }}" alt="{{ $announcement['title'] }}" class="w-full h-full object-cover transition-all duration-300 group-hover:blur-sm">
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-[#071E4F] via-[#071E4F]/80 to-transparent"></div>
        
        <!-- Logo at top right -->
        <div class="absolute top-4 right-4 w-16 h-16 bg-white rounded-full p-2 shadow-lg">
            <img src="/images/spccbugle-section/SPCC-solid-blue.svg" alt="SPCC Logo" class="w-full h-full object-contain">
        </div>
        
        <!-- Title and Subtitle at bottom left -->
        <div class="absolute bottom-6 left-6 text-white">
            <h3 class="text-2xl font-bold mb-1">{{ $announcement['title'] }}</h3>
            <p class="text-sm text-gray-200">{{ \Carbon\Carbon::parse($announcement['date'] ?? now())->format('M d, Y') }} | R. Santiago</p>
        </div>
        
        <!-- Hover "See More" Button -->
        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-black/30">
            <a href="#" class="px-8 py-3 bg-white text-[#071E4F] rounded-lg font-bold text-lg shadow-xl transform transition-all duration-200 hover:scale-110 hover:bg-blue-50">
                See More
            </a>
        </div>
    </div>
</div>
@endforeach
        </div>
    </section>

 <!-- SPCC Stories Section -->
    <section class="w-full mt-20 mb-20">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-8">SPCC Stories</h2>

        <!-- Stories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            $stories = [
                ['title' => 'Intramurals 2026', 'subtitle' => 'From registration to matches...get ready to experience the adrenaline!', 'type' => 'video', 'image' => '/images/stories/intramurals-1.jpg'],
                ['title' => 'CIT WEEK 2026', 'subtitle' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions.', 'type' => 'video', 'image' => '/images/stories/cit-week-1.jpg'],
                ['title' => 'CIT WEEK 2026', 'subtitle' => 'Experience the highlights of CIT Week 2026 – from presentations and tech showcases to networking and exhibitions.', 'type' => 'video', 'image' => '/images/stories/cit-week-2.jpg'],
                ['title' => 'Intramurals 2026', 'subtitle' => 'From registration to matches...get ready to experience the adrenaline!', 'type' => 'video', 'image' => '/images/stories/intramurals-2.jpg']
            ];
            @endphp
            
@foreach($stories as $story)
<div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-200 hover:scale-105 hover:shadow-2xl h-full flex flex-col">
    <div class="relative h-48 overflow-hidden group flex-shrink-0">
        <img src="{{ $story['image'] }}" alt="{{ $story['title'] }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-all duration-200"></div>
        
       @if($story['type'] == 'video')
<div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
    <div class="bg-white px-4 py-2 rounded-lg text-sm font-bold text-[#071E4F] shadow-xl">
        WATCH NOW
    </div>
</div>
<div class="absolute bottom-2 right-2 bg-black/80 px-2 py-1 rounded text-xs font-semibold text-white">
    {{ $story['duration'] ?? '10:15' }}
</div>
@endif
    </div>
    <div class="flex-1 flex flex-col">
        <div class="gap-3 mb-2 bg-gray-300">
            <div class="source-container flex flex-row items-center p-2">
                <img src="/images/spccbugle-section/facebook.svg" alt="" class="icon w-5 h-5 mr-2">
                <span class="text-xs text-gray-500">SPCC Collection</span>
            </div>
        </div>
        <div class="content-container h-full p-3 flex flex-col flex-1">
            <div class="content-container text flex-grow">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">{{ $story['title'] }}</h3>
                <p class="text-gray-600 text-sm mb-4">
                    {{ $story['subtitle'] }}
                </p>
            </div>
            <a href="#" class="block w-full text-center px-6 py-2.5 border-2 border-[#071E4F] text-[#071E4F] rounded-lg font-semibold text-sm hover:bg-[#071E4F] hover:text-white transition-all duration-300 transform hover:scale-105 mt-auto">
                Read More
            </a>
        </div>
    </div>
</div>
@endforeach
        </div>
    </section>

</div>



















































<style>
@keyframes marquee {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.animate-marquee {
    animation: marquee 30s linear infinite;
}

.animate-marquee:hover {
    animation-play-state: paused;
}
</style>





    </div>
    </div>

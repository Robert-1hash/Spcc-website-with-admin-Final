@extends('layouts.breadcrumbs')
@section('title', 'SPCC HYMN')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">About</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">SPCC HYMN</span>
@endsection



@section('content')
    <div class="bg-white min-h-screen pb-16 sm:pb-24 lg:pb-32">
        {{-- Header --}}
        <x-sub-page-header title="SPCC HYMN" />

        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            {{-- Video/Image Placeholder - Clickable --}}
            <div id="videoContainer" class="relative bg-gray-300 w-full aspect-video flex items-center justify-center mb-6 sm:mb-8 overflow-hidden cursor-pointer group hover:bg-gray-400 transition rounded">
                <video id="hymnVideo" 
                       class="absolute inset-0 w-full h-full object-cover"
                       muted>
                    <source src="/videos/spcc-hymn.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                <img id="hymnThumbnail"
                     src="/images/about/hymn/music-video.png" 
                     alt="SPCC Hymn Music Video" 
                     class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300"
                     onerror="this.style.display='none'">
                
                <div id="playOverlay" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30 group-hover:bg-opacity-40 transition-opacity duration-300">
                    <div class="bg-white bg-opacity-90 rounded-full p-4 sm:p-5 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 sm:w-14 sm:h-14 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Hymn Title with Lyrics Label and Version --}}
            <div class="text-center mb-6 sm:mb-8">
                <h2 id="hymnTitle" class="font-judson text-2xl sm:text-3xl font-bold text-gray-800 mb-2 sm:mb-3">SPCC Hymn</h2>
                <p class="font-poppins text-lg sm:text-xl text-gray-700 mb-2 sm:mb-3">Lyrics</p>
                
                <div class="inline-block">
                    <select id="versionSelect" onchange="changeVersion()" class="bg-gray-100 border border-gray-300 text-gray-700 text-xs sm:text-sm py-2 px-3 sm:px-4 pr-6 sm:pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500 cursor-pointer">
                        <option value="caloocan">Version: SPCC</option>
                        <option value="spcf">Version: SPCF</option>
                    </select>
                </div>
            </div>

            {{-- Hymn Lyrics (Dynamic) --}}
            <div id="lyricsContainer" class="space-y-3 sm:space-y-4 text-center mb-8 sm:mb-12 text-base sm:text-lg font-poppins px-2"></div>

            {{-- Download Button --}}
            <div class="mb-12 sm:mb-16">
                <div class="border-t border-gray-300 mb-6 sm:mb-8"></div>
                <div class="flex justify-center">
                    <a href="#" id="downloadLink" download class="inline-flex items-center gap-2 bg-gray-100 border border-gray-300 px-4 sm:px-6 py-2 sm:py-3 rounded hover:bg-gray-200 transition">
                        <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span class="font-poppins font-medium text-xs sm:text-sm text-gray-800">Download as</span>
                        <span class="font-poppins text-xs text-gray-500">MP3</span>
                    </a>
                </div>
                <div class="border-t border-gray-300 mt-6 sm:mt-8"></div>
            </div>

        {{-- FAQ Section --}}
        @php
        $enrollmentFaqs = [
            [
                'title' => 'What documents do I need for enrollment?',
                'answer' => 'You need a filled-up application form, report card with LRN, good moral certificate, PSA birth certificate, 2x2 ID pictures, and a long brown envelope.'
            ],
            [
                'title' => 'When is the enrollment period?',
                'answer' => 'Enrollment period typically runs from March to June for the upcoming school year. Please check our announcements for specific dates.'
            ],
            [
                'title' => 'Can I enroll online?',
                'answer' => 'Yes! You can register online through our enrollment portal. After registration, you will need to submit the required documents.'
            ],
            [
                'title' => 'What are the payment options?',
                'answer' => 'We accept cash, check, and online payments. Installment plans are also available for qualified students.'
            ],
            [
                'title' => 'How do I know if I am accepted?',
                'answer' => 'You will receive an email confirmation and acceptance letter within 3-5 business days after submitting your complete requirements.'
            ]
        ];
        @endphp

        <x-faq-section :questions="$enrollmentFaqs" helpLink="/contact" helpButtonText="Contact Us">
            Need assistance with your enrollment? Our admissions team is here to help you through every step of the process.
        </x-faq-section>
    </div>
</div>

    {{-- Sticky Audio Player --}}
    <div id="stickyPlayer" class="fixed bottom-0 left-0 right-0 bg-gray-800 shadow-lg z-50 transition-transform duration-300" style="transform: translateY(100%);">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 py-2 sm:py-3">
            <div class="flex items-center gap-2 sm:gap-4">

                {{-- Close Button --}}
                <button onclick="hidePlayer()" class="flex-shrink-0 text-gray-400 hover:text-white transition p-1">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Song Info — hidden on very small screens to save space --}}
                <div class="hidden xs:flex flex-shrink-0 min-w-0 items-center gap-2 sm:gap-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gray-700 rounded flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 max-w-[80px] sm:max-w-none">
                        <p id="stickyTitle" class="text-white text-[10px] sm:text-sm font-medium truncate">SPCC Hymn</p>
                        <p class="text-gray-400 text-[9px] sm:text-xs hidden sm:block">Hymn</p>
                    </div>
                </div>

                {{-- Play/Pause Button --}}
                <button type="button" onclick="toggleAudio()" class="flex-shrink-0 bg-white hover:bg-gray-100 rounded-full p-2 sm:p-2 transition">
                    <svg id="stickyPlayIcon" class="w-4 h-4 sm:w-5 sm:h-5 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <svg id="stickyPauseIcon" class="w-4 h-4 sm:w-5 sm:h-5 text-gray-800 hidden" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                    </svg>
                </button>

                {{-- Progress Bar + Times --}}
                <div class="flex-1 flex items-center gap-1 sm:gap-3 min-w-0">
                    <span id="stickyCurrentTime" class="text-white text-[9px] sm:text-xs min-w-[28px] sm:min-w-[40px] text-right select-none tabular-nums">0:00</span>

                    {{-- Progress track — tall touch target on mobile --}}
                    <div id="stickyProgressContainer"
                         class="flex-1 flex items-center cursor-pointer select-none"
                         style="height: 44px; touch-action: none;">
                        <div class="relative w-full" id="progressTrack" style="height: 4px;">
                            {{-- Background track --}}
                            <div class="absolute inset-0 bg-gray-600 rounded-full"></div>
                            {{-- Filled bar --}}
                            <div id="stickyProgressBar"
                                 class="absolute left-0 top-0 h-full bg-blue-500 rounded-full pointer-events-none"
                                 style="width: 0%;"></div>
                            {{-- Scrub handle — always visible on mobile, hover-only on desktop --}}
                            <div id="progressHandle"
                                 class="absolute pointer-events-none"
                                 style="width: 16px; height: 16px; top: 50%; transform: translate(-50%, -50%); left: 0%; background: white; border-radius: 50%; box-shadow: 0 1px 4px rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.15s;"></div>
                        </div>
                    </div>

                    <span id="stickyDuration" class="text-white text-[9px] sm:text-xs min-w-[28px] sm:min-w-[40px] select-none tabular-nums">0:00</span>
                </div>

                {{-- Volume Control (desktop only) --}}
                <div class="hidden md:flex items-center gap-2 flex-shrink-0">
                    <button onclick="toggleMute()" class="text-white hover:text-gray-300">
                        <svg id="volumeIcon" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/>
                        </svg>
                        <svg id="muteIcon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
                        </svg>
                    </button>
                    <input type="range" id="stickyVolume" min="0" max="100" value="100" oninput="changeVolume(this.value)" class="w-20 h-1 bg-gray-600 rounded-lg appearance-none cursor-pointer">
                </div>

                {{-- Repeat (desktop only) --}}
                <button onclick="toggleRepeat()" id="repeatBtn" class="hidden md:block flex-shrink-0 text-gray-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 7h10v3l4-4-4-4v3H5v6h2V7zm10 10H7v-3l-4 4 4 4v-3h12v-6h-2v4z"/>
                    </svg>
                </button>
            </div>
        </div>

        <audio id="hymnAudio" preload="metadata">
            <source src="" type="audio/mpeg" id="audioSource">
        </audio>
    </div>

    {{-- Mini Player Button --}}
    <button id="miniPlayerBtn" onclick="showPlayer()" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 bg-blue-600 hover:bg-blue-700 text-white rounded-full p-3 sm:p-4 shadow-2xl z-40 transition-all duration-300 hidden group">
        <svg id="miniPlayIcon" class="w-5 h-5 sm:w-6 sm:h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M8 5v14l11-7z"/>
        </svg>
        <svg id="miniPauseIcon" class="w-5 h-5 sm:w-6 sm:h-6 hidden" fill="currentColor" viewBox="0 0 24 24">
            <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
        </svg>
        <div class="absolute -top-1 -right-1 w-2.5 h-2.5 sm:w-3 sm:h-3 bg-red-500 rounded-full animate-pulse"></div>
        <span class="hidden sm:block absolute bottom-full right-0 mb-2 px-3 py-1 bg-gray-900 text-white text-xs rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity">
            Now Playing
        </span>
    </button>

<style>
    /* xs breakpoint (not in Tailwind by default) */
    @media (min-width: 400px) {
        .hidden.xs\:flex { display: flex !important; }
    }

    /* Always show handle on touch devices */
    @media (hover: none) {
        #progressHandle { opacity: 1 !important; }
    }

    /* Thicker track on mobile */
    @media (max-width: 640px) {
        #progressTrack { height: 5px !important; }
    }

    /* Custom range input styles */
    #stickyVolume::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 12px; height: 12px;
        border-radius: 50%;
        background: white;
        cursor: pointer;
    }
    #stickyVolume::-moz-range-thumb {
        width: 12px; height: 12px;
        border-radius: 50%;
        background: white;
        border: none;
        cursor: pointer;
    }
</style>

<script>
    const hymns = {
        'caloocan': {
            title: 'SPCC Hymn',
            audio: '/audio/spcc-hymn.mp3',
            video: '/videos/spcc-hymn.mp4',
            lyrics: [
                `Your vision in our hearts
                Will shine forevermore
                We'll walk the halls of Systems Plus
                Until we give our all`,
                `The value of your guidance
                The wisdom of your light
                And we will be the children
                Who will live in loyalty`,
                `Commitment to excellence
                That has turned the key
                The promises we made
                Are the dreams we'll (ever make 2x)`,
                `Your vision in our hearts
                Will shine forevermore
                We'll walk in strength and character
                And love will be at sight`,
                `The value of your guidance
                The wisdom of your light
                And we will be the children
                We will be the children (2x)
                Who will teach loyalty`
            ]
        },
        'spcf': {
            title: 'SPCF Hymn',
            audio: '/audio/spcf-hymn.mp3',
            video: '/videos/spcf-hymn.mp4',
            lyrics: [
                `Your vision in our hearts
                Will shine forevermore
                We'll walk the halls of Systems Plus
                Until we give our all`,
                `The value of your guidance
                The wisdom of your light
                And we will be the children
                Who will live in loyalty`,
                `Commitment to excellence
                That has turned the key
                The promises we made
                Are the dreams we'll (ever make 2x)`,
                `Your vision in our hearts
                Will shine forevermore
                We'll walk in strength and character
                And love will be at sight`,
                `The value of your guidance
                The wisdom of your light
                And we will be the children
                We will be the children (2x)
                Who will teach loyalty`
            ]
        }
    };

    // Elements
    const audio             = document.getElementById('hymnAudio');
    const audioSource       = document.getElementById('audioSource');
    const video             = document.getElementById('hymnVideo');
    const thumbnail         = document.getElementById('hymnThumbnail');
    const playOverlay       = document.getElementById('playOverlay');
    const stickyPlayer      = document.getElementById('stickyPlayer');
    const stickyPlayIcon    = document.getElementById('stickyPlayIcon');
    const stickyPauseIcon   = document.getElementById('stickyPauseIcon');
    const stickyProgressBar = document.getElementById('stickyProgressBar');
    const stickyCurrentTime = document.getElementById('stickyCurrentTime');
    const stickyDuration    = document.getElementById('stickyDuration');
    const miniPlayerBtn     = document.getElementById('miniPlayerBtn');
    const miniPlayIcon      = document.getElementById('miniPlayIcon');
    const miniPauseIcon     = document.getElementById('miniPauseIcon');
    const progressContainer = document.getElementById('stickyProgressContainer');
    const progressTrack     = document.getElementById('progressTrack');
    const progressHandle    = document.getElementById('progressHandle');
    const videoContainer    = document.getElementById('videoContainer');

    // State
    let isRepeat = false;
    let isPlayerVisible = false;
    let isDragging = false;
    let wasPlayingBeforeSeek = false;
    let targetSeekTime = null;

    // ====================================
    // SEEK SYNC
    // Waits for video 'seeked' event before resuming, so audio and video
    // always start from the exact same position after a seek.
    // ====================================
    function seekBoth(time, resumeAfter) {
        const clampedTime = Math.max(0, Math.min(time, audio.duration || 0));
        targetSeekTime = clampedTime;

        audio.pause();
        video.pause();
        audio.currentTime = clampedTime;

        const onVideoSeeked = function () {
            video.removeEventListener('seeked', onVideoSeeked);
            targetSeekTime = null;
            if (resumeAfter) {
                audio.play().catch(() => {});
                video.play().catch(() => {});
            }
        };

        video.addEventListener('seeked', onVideoSeeked);
        video.currentTime = clampedTime;

        // Fallback: resume after 400ms if seeked never fires
        setTimeout(() => {
            if (targetSeekTime !== null) {
                video.removeEventListener('seeked', onVideoSeeked);
                targetSeekTime = null;
                if (resumeAfter) {
                    audio.play().catch(() => {});
                    video.play().catch(() => {});
                }
            }
        }, 400);
    }

    // Initialize
    changeVersion();

    // ====================================
    // VIDEO CONTAINER CLICK
    // ====================================
    videoContainer.addEventListener('click', function(e) {
        if (e.target === videoContainer || e.target === thumbnail || e.target === video ||
            e.target.closest('#playOverlay')) {
            toggleVideoPlayback();
        }
    });

    function toggleVideoPlayback() {
        if (audio.paused) {
            playFromVideo();
        } else {
            audio.pause();
            video.pause();
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
            showThumbnail();
            updateMiniPlayer();
        }
    }

    function playFromVideo() {
        if (!isPlayerVisible) {
            stickyPlayer.style.transform = 'translateY(0)';
            isPlayerVisible = true;
        }
        Promise.all([audio.play(), video.play()])
            .then(() => {
                stickyPlayIcon.classList.add('hidden');
                stickyPauseIcon.classList.remove('hidden');
                hideThumbnail();
                updateMiniPlayer();
            })
            .catch(err => console.error('Play error:', err));
    }

    function showThumbnail() {
        thumbnail.style.display = 'block';
        thumbnail.style.opacity = '1';
        playOverlay.style.display = 'flex';
        playOverlay.style.opacity = '1';
    }

    function hideThumbnail() {
        thumbnail.style.opacity = '0';
        playOverlay.style.opacity = '0';
        setTimeout(() => {
            thumbnail.style.display = 'none';
            playOverlay.style.display = 'none';
        }, 300);
    }

    function hidePlayer() {
        stickyPlayer.style.transform = 'translateY(100%)';
        isPlayerVisible = false;
        updateMiniPlayer();
    }

    function showPlayer() {
        stickyPlayer.style.transform = 'translateY(0)';
        isPlayerVisible = true;
        updateMiniPlayer();
    }

    function updateMiniPlayer() {
        if (!isPlayerVisible && !audio.paused) {
            miniPlayerBtn.classList.remove('hidden');
            miniPlayIcon.classList.add('hidden');
            miniPauseIcon.classList.remove('hidden');
        } else {
            miniPlayerBtn.classList.add('hidden');
        }
    }

    function changeVersion() {
        const select = document.getElementById('versionSelect');
        const selectedHymn = hymns[select.value];

        document.getElementById('hymnTitle').textContent = selectedHymn.title;
        document.getElementById('stickyTitle').textContent = selectedHymn.title;

        const lyricsContainer = document.getElementById('lyricsContainer');
        lyricsContainer.innerHTML = selectedHymn.lyrics.map(verse =>
            `<div><p class="text-gray-700 leading-relaxed whitespace-pre-line">${verse}</p></div>`
        ).join('');

        const wasPlaying = !audio.paused;
        audioSource.src = selectedHymn.audio;
        audio.load();
        video.src = selectedHymn.video;
        video.load();
        showThumbnail();

        document.getElementById('downloadLink').href = selectedHymn.audio;
        document.getElementById('downloadLink').download = `${selectedHymn.title.replace(/ /g, '-')}.mp3`;

        if (isPlayerVisible && wasPlaying) {
            audio.play().catch(() => {});
            video.play().catch(() => {});
            hideThumbnail();
        } else {
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
        }
        updateProgressUI(0, 0);
    }

    function toggleAudio() {
        if (audio.paused) {
            audio.play().catch(() => {});
            video.play().catch(() => {});
            stickyPlayIcon.classList.add('hidden');
            stickyPauseIcon.classList.remove('hidden');
            hideThumbnail();
        } else {
            audio.pause();
            video.pause();
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
        }
        updateMiniPlayer();
    }

    // ====================================
    // PROGRESS BAR
    // ====================================

    function getSeekTime(clientX) {
        if (!audio.duration || isNaN(audio.duration) || !isFinite(audio.duration)) return null;
        const rect = progressTrack.getBoundingClientRect();
        const pos = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
        return pos * audio.duration;
    }

    function updateProgressUI(currentTime, duration) {
        const pct = duration > 0 ? (currentTime / duration) * 100 : 0;
        const clamped = Math.max(0, Math.min(100, pct));
        stickyProgressBar.style.width = clamped + '%';
        progressHandle.style.left = clamped + '%';
        stickyCurrentTime.textContent = formatTime(currentTime);
    }

    // Show handle on hover (desktop); always shown on touch via CSS
    progressContainer.addEventListener('mouseenter', () => { progressHandle.style.opacity = '1'; });
    progressContainer.addEventListener('mouseleave', () => { if (!isDragging) progressHandle.style.opacity = '0'; });

    // ---- DESKTOP (mouse) ----
    progressContainer.addEventListener('mousedown', function(e) {
        if (!audio.duration || isNaN(audio.duration)) return;
        e.preventDefault();

        isDragging = true;
        wasPlayingBeforeSeek = !audio.paused;
        progressHandle.style.opacity = '1';

        audio.pause();
        video.pause();

        const time = getSeekTime(e.clientX);
        if (time !== null) {
            audio.currentTime = time;
            video.currentTime = time;
            updateProgressUI(time, audio.duration);
        }

        function onMouseMove(e) {
            const t = getSeekTime(e.clientX);
            if (t !== null) {
                audio.currentTime = t;
                video.currentTime = t;
                updateProgressUI(t, audio.duration);
            }
        }

        function onMouseUp(e) {
            isDragging = false;
            progressHandle.style.opacity = '0';
            document.removeEventListener('mousemove', onMouseMove);
            document.removeEventListener('mouseup', onMouseUp);

            const finalTime = getSeekTime(e.clientX);
            if (finalTime !== null) {
                seekBoth(finalTime, wasPlayingBeforeSeek);
                updateProgressUI(finalTime, audio.duration);
                if (wasPlayingBeforeSeek) {
                    stickyPlayIcon.classList.add('hidden');
                    stickyPauseIcon.classList.remove('hidden');
                    hideThumbnail();
                }
            }
        }

        document.addEventListener('mousemove', onMouseMove);
        document.addEventListener('mouseup', onMouseUp);
    });

    // ---- MOBILE (touch) ----
    progressContainer.addEventListener('touchstart', function(e) {
        if (!audio.duration || isNaN(audio.duration)) return;
        e.preventDefault(); // prevent scroll while scrubbing

        isDragging = true;
        wasPlayingBeforeSeek = !audio.paused;

        audio.pause();
        video.pause();

        const time = getSeekTime(e.touches[0].clientX);
        if (time !== null) {
            audio.currentTime = time;
            video.currentTime = time;
            updateProgressUI(time, audio.duration);
        }

        function onTouchMove(e) {
            e.preventDefault();
            if (!e.touches[0]) return;
            const t = getSeekTime(e.touches[0].clientX);
            if (t !== null) {
                audio.currentTime = t;
                video.currentTime = t;
                updateProgressUI(t, audio.duration);
            }
        }

        function onTouchEnd() {
            isDragging = false;
            document.removeEventListener('touchmove', onTouchMove);
            document.removeEventListener('touchend', onTouchEnd);

            const finalTime = audio.currentTime;
            seekBoth(finalTime, wasPlayingBeforeSeek);
            updateProgressUI(finalTime, audio.duration);

            if (wasPlayingBeforeSeek) {
                stickyPlayIcon.classList.add('hidden');
                stickyPauseIcon.classList.remove('hidden');
                hideThumbnail();
            }
        }

        document.addEventListener('touchmove', onTouchMove, { passive: false });
        document.addEventListener('touchend', onTouchEnd);
    }, { passive: false });

    // ====================================
    // VOLUME
    // ====================================
    function changeVolume(value) {
        audio.volume = value / 100;
        updateVolumeIcon(value);
    }

    function toggleMute() {
        const slider = document.getElementById('stickyVolume');
        if (audio.volume > 0) {
            audio.dataset.previousVolume = audio.volume;
            audio.volume = 0;
            slider.value = 0;
        } else {
            const prev = audio.dataset.previousVolume || 1;
            audio.volume = prev;
            slider.value = prev * 100;
        }
        updateVolumeIcon(audio.volume * 100);
    }

    function updateVolumeIcon(value) {
        document.getElementById('volumeIcon').classList.toggle('hidden', value == 0);
        document.getElementById('muteIcon').classList.toggle('hidden', value != 0);
    }

    function toggleRepeat() {
        isRepeat = !isRepeat;
        const btn = document.getElementById('repeatBtn');
        btn.classList.toggle('text-blue-500', isRepeat);
        btn.classList.toggle('text-gray-400', !isRepeat);
        audio.loop = isRepeat;
    }

    function formatTime(seconds) {
        if (isNaN(seconds) || !isFinite(seconds) || seconds < 0) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return mins + ':' + (secs < 10 ? '0' : '') + secs;
    }

    audio.volume = 1;

    // ====================================
    // TIME UPDATE — audio drives the progress bar
    // ====================================
    audio.addEventListener('timeupdate', function() {
        if (isDragging) return;
        if (!isNaN(audio.duration) && isFinite(audio.duration)) {
            updateProgressUI(audio.currentTime, audio.duration);
        }
    });

    audio.addEventListener('loadedmetadata', function() {
        stickyDuration.textContent = formatTime(audio.duration);
    });

    audio.addEventListener('ended', function() {
        if (!isRepeat) {
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
            updateProgressUI(0, audio.duration);
            audio.currentTime = 0;
            video.currentTime = 0;
            video.pause();
            showThumbnail();
            updateMiniPlayer();
        }
    });
</script>

    <script>
(function() {
    'use strict';

    function initFAQ() {
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach((item, index) => {
            const toggle = item.querySelector('.faq-toggle');
            const content = item.querySelector('.faq-content');
            const icon = item.querySelector('.faq-icon');

            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = content.style.display === 'block';

                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.querySelector('.faq-content').style.display = 'none';
                        otherItem.querySelector('.faq-icon').style.transform = 'rotate(0deg)';
                    }
                });

                content.style.display = isOpen ? 'none' : 'block';
                icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(45deg)';
            });

            item.addEventListener('mouseenter', function() {
                item.style.backgroundColor = '#f9fafb';
                item.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06)';
                faqItems.forEach((other, i) => {
                    if (i !== index) other.style.opacity = '0.5';
                });
            });

            item.addEventListener('mouseleave', function() {
                faqItems.forEach(other => {
                    other.style.backgroundColor = 'white';
                    other.style.boxShadow = '';
                    other.style.opacity = '1';
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFAQ);
    } else {
        initFAQ();
    }
})();
</script>

@endsection

@push('scripts')
@endpush
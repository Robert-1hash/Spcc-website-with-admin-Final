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
                {{-- Video Element (hidden initially, shows when playing) --}}
                <video id="hymnVideo" 
                       class="absolute inset-0 w-full h-full object-cover"
                       muted
                       loop>
                    <source src="/videos/spcc-hymn.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                {{-- Fallback Image (shows when video is not playing) --}}
                <img id="hymnThumbnail"
                     src="/images/about/hymn/music-video.png" 
                     alt="SPCC Hymn Music Video" 
                     class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300"
                     onerror="this.style.display='none'">
                
                {{-- Play Button Overlay (hides when playing) --}}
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
            <div id="lyricsContainer" class="space-y-3 sm:space-y-4 text-center mb-8 sm:mb-12 text-base sm:text-lg font-poppins px-2">
                {{-- Default lyrics will be shown --}}
            </div>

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

    {{-- Sticky Audio Player at Bottom (Hidden by default) --}}
    <div id="stickyPlayer" class="fixed bottom-0 left-0 right-0 bg-gray-800 shadow-lg z-50 transition-transform duration-300" style="transform: translateY(100%);">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 py-2 sm:py-3">
            <div class="flex items-center gap-2 sm:gap-4">
                {{-- Close Button --}}
                <button onclick="hidePlayer()" class="flex-shrink-0 text-gray-400 hover:text-white transition">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                {{-- Song Info --}}
                <div class="flex-shrink-0 min-w-0 flex items-center gap-2 sm:gap-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gray-700 rounded flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p id="stickyTitle" class="text-white text-xs sm:text-sm font-medium truncate">SPCC Hymn</p>
                        <p class="text-gray-400 text-[10px] sm:text-xs">Lyrics</p>
                    </div>
                </div>

                {{-- Play/Pause Button --}}
                <button type="button" onclick="toggleAudio()" class="flex-shrink-0 bg-white hover:bg-gray-100 rounded-full p-1.5 sm:p-2 transition">
                    <svg id="stickyPlayIcon" class="w-4 h-4 sm:w-5 sm:h-5 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <svg id="stickyPauseIcon" class="w-4 h-4 sm:w-5 sm:h-5 text-gray-800 hidden" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                    </svg>
                </button>

                {{-- Progress Bar --}}
                <div class="flex-1 flex items-center gap-2 sm:gap-3">
                    <span id="stickyCurrentTime" class="text-white text-[10px] sm:text-xs min-w-[32px] sm:min-w-[40px] select-none">0:00</span>

                    {{-- 
                        FIXED PROGRESS BAR:
                        - Outer wrapper has large invisible hit area (py-3) so it's easy to click/touch
                        - pointer-events-none on ALL children so getBoundingClientRect always targets the track
                        - The track itself is the only element we measure
                    --}}
                    <div class="flex-1 flex items-center py-3 cursor-pointer" id="stickyProgressContainer">
                        <div class="relative w-full h-1.5 bg-gray-600 rounded-full group-hover:h-2 transition-all" id="progressTrack">
                            <div id="stickyProgressBar" class="absolute left-0 top-0 h-full bg-blue-500 rounded-full pointer-events-none" style="width: 0%;">
                            </div>
                            <div id="progressHandle" class="absolute top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-lg pointer-events-none opacity-0 transition-opacity -translate-x-1/2" style="left: 0%;">
                            </div>
                        </div>
                    </div>

                    <span id="stickyDuration" class="text-white text-[10px] sm:text-xs min-w-[32px] sm:min-w-[40px] select-none">0:00</span>
                </div>

                {{-- Volume Control (Hidden on mobile) --}}
                <div class="hidden md:flex items-center gap-2 flex-shrink-0">
                    <button onclick="toggleMute()" class="text-white hover:text-gray-300">
                        <svg id="volumeIcon" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/>
                        </svg>
                        <svg id="muteIcon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
                        </svg>
                    </button>
                    <input type="range" id="stickyVolume" min="0" max="100" value="70" oninput="changeVolume(this.value)" class="w-16 sm:w-20 h-1 bg-gray-600 rounded-lg appearance-none cursor-pointer">
                </div>

                {{-- Loop & Repeat (Hidden on mobile) --}}
                <button onclick="toggleRepeat()" id="repeatBtn" class="hidden md:block flex-shrink-0 text-gray-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 7h10v3l4-4-4-4v3H5v6h2V7zm10 10H7v-3l-4 4 4 4v-3h12v-6h-2v4z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Hidden Audio Element --}}
        <audio id="hymnAudio" preload="metadata">
            <source src="" type="audio/mpeg" id="audioSource">
            Your browser does not support the audio element.
        </audio>
    </div>

    {{-- Floating Mini Player Button --}}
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

<script>
    // ====================================
    // HYMN DATA
    // ====================================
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
    const audio = document.getElementById('hymnAudio');
    const audioSource = document.getElementById('audioSource');
    const video = document.getElementById('hymnVideo');
    const thumbnail = document.getElementById('hymnThumbnail');
    const playOverlay = document.getElementById('playOverlay');
    const stickyPlayer = document.getElementById('stickyPlayer');
    const stickyPlayIcon = document.getElementById('stickyPlayIcon');
    const stickyPauseIcon = document.getElementById('stickyPauseIcon');
    const stickyProgressBar = document.getElementById('stickyProgressBar');
    const stickyCurrentTime = document.getElementById('stickyCurrentTime');
    const stickyDuration = document.getElementById('stickyDuration');
    const miniPlayerBtn = document.getElementById('miniPlayerBtn');
    const miniPlayIcon = document.getElementById('miniPlayIcon');
    const miniPauseIcon = document.getElementById('miniPauseIcon');
    // FIXED: use the CONTAINER (not the track) for click area, but measure the TRACK for position
    const progressContainer = document.getElementById('stickyProgressContainer');
    const progressTrack = document.getElementById('progressTrack');
    const progressHandle = document.getElementById('progressHandle');
    const videoContainer = document.getElementById('videoContainer');
    
    let isRepeat = false;
    let isPlayerVisible = false;
    let isDragging = false;
    let wasPlayingBeforeSeek = false;
    let pendingSeekTime = null; // tracks where user dragged to, committed on mouseup

    // Initialize
    changeVersion();

    // ====================================
    // VIDEO CLICK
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
            thumbnail.style.display = 'block';
            thumbnail.style.opacity = '1';
            playOverlay.style.display = 'flex';
            playOverlay.style.opacity = '1';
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
                thumbnail.style.opacity = '0';
                playOverlay.style.opacity = '0';
                setTimeout(() => {
                    thumbnail.style.display = 'none';
                    playOverlay.style.display = 'none';
                }, 300);
                updateMiniPlayer();
            })
            .catch(error => console.error('Play error:', error));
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
        
        thumbnail.style.display = 'block';
        thumbnail.style.opacity = '1';
        playOverlay.style.display = 'flex';
        playOverlay.style.opacity = '1';
        
        document.getElementById('downloadLink').href = selectedHymn.audio;
        document.getElementById('downloadLink').download = `${selectedHymn.title.replace(/ /g, '-')}.mp3`;
        
        if (isPlayerVisible && wasPlaying) {
            audio.play();
            video.play();
            thumbnail.style.opacity = '0';
            playOverlay.style.opacity = '0';
            setTimeout(() => {
                thumbnail.style.display = 'none';
                playOverlay.style.display = 'none';
            }, 300);
        } else {
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
        }
        updateProgressUI(0, 0);
    }

    function toggleAudio() {
        if (audio.paused) {
            audio.play();
            video.play();
            stickyPlayIcon.classList.add('hidden');
            stickyPauseIcon.classList.remove('hidden');
            thumbnail.style.opacity = '0';
            playOverlay.style.opacity = '0';
            setTimeout(() => {
                thumbnail.style.display = 'none';
                playOverlay.style.display = 'none';
            }, 300);
        } else {
            audio.pause();
            video.pause();
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
        }
        updateMiniPlayer();
    }

    // ====================================
    // PROGRESS BAR - FIXED
    // ====================================

    /**
     * Core seek function.
     * During drag: only updates the UI and stores pendingSeekTime.
     * Sets audio.currentTime immediately so position is accurate.
     */
    function seekToClientX(clientX) {
        if (!audio.duration || isNaN(audio.duration) || !isFinite(audio.duration)) return;

        const rect = progressTrack.getBoundingClientRect();
        const pos = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
        const newTime = pos * audio.duration;

        // Store the intended time
        pendingSeekTime = newTime;

        // Update audio position (audio is paused during drag so this is safe)
        audio.currentTime = newTime;
        video.currentTime = newTime;

        // Update UI immediately
        updateProgressUI(newTime, audio.duration);
    }

    /**
     * Update progress bar and time displays.
     * Called from both timeupdate and seekToClientX so UI stays in sync.
     */
    function updateProgressUI(currentTime, duration) {
        const pct = duration > 0 ? (currentTime / duration) * 100 : 0;
        stickyProgressBar.style.width = pct + '%';
        progressHandle.style.left = pct + '%';
        stickyCurrentTime.textContent = formatTime(currentTime);
    }

    // Show/hide handle on hover
    progressContainer.addEventListener('mouseenter', () => {
        progressHandle.style.opacity = '1';
    });
    progressContainer.addEventListener('mouseleave', () => {
        if (!isDragging) progressHandle.style.opacity = '0';
    });

    // ---- DESKTOP ----
    progressContainer.addEventListener('mousedown', function(e) {
        if (!audio.duration || isNaN(audio.duration)) return;
        e.preventDefault();

        isDragging = true;
        wasPlayingBeforeSeek = !audio.paused;
        progressHandle.style.opacity = '1';

        // Always pause audio during scrub so timeupdate stops firing
        audio.pause();
        video.pause();

        // Seek immediately on click
        seekToClientX(e.clientX);

        function onMouseMove(e) {
            seekToClientX(e.clientX);
        }

        function onMouseUp() {
            isDragging = false;
            progressHandle.style.opacity = '0';

            // Commit the final seek position
            if (pendingSeekTime !== null) {
                audio.currentTime = pendingSeekTime;
                video.currentTime = pendingSeekTime;
                updateProgressUI(pendingSeekTime, audio.duration);
                pendingSeekTime = null;
            }

            if (wasPlayingBeforeSeek) {
                audio.play().catch(() => {});
                video.play().catch(() => {});
            }

            document.removeEventListener('mousemove', onMouseMove);
            document.removeEventListener('mouseup', onMouseUp);
        }

        document.addEventListener('mousemove', onMouseMove);
        document.addEventListener('mouseup', onMouseUp);
    });

    // ---- MOBILE ----
    progressContainer.addEventListener('touchstart', function(e) {
        if (!audio.duration || isNaN(audio.duration)) return;
        e.preventDefault();

        isDragging = true;
        wasPlayingBeforeSeek = !audio.paused;
        progressHandle.style.opacity = '1';

        audio.pause();
        video.pause();

        seekToClientX(e.touches[0].clientX);

        function onTouchMove(e) {
            e.preventDefault();
            if (e.touches[0]) seekToClientX(e.touches[0].clientX);
        }

        function onTouchEnd() {
            isDragging = false;
            progressHandle.style.opacity = '0';

            // Commit the final seek position
            if (pendingSeekTime !== null) {
                audio.currentTime = pendingSeekTime;
                video.currentTime = pendingSeekTime;
                updateProgressUI(pendingSeekTime, audio.duration);
                pendingSeekTime = null;
            }

            if (wasPlayingBeforeSeek) {
                audio.play().catch(() => {});
                video.play().catch(() => {});
            }

            document.removeEventListener('touchmove', onTouchMove);
            document.removeEventListener('touchend', onTouchEnd);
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
        const volumeSlider = document.getElementById('stickyVolume');
        if (audio.volume > 0) {
            audio.dataset.previousVolume = audio.volume;
            audio.volume = 0;
            volumeSlider.value = 0;
        } else {
            const previousVolume = audio.dataset.previousVolume || 0.7;
            audio.volume = previousVolume;
            volumeSlider.value = previousVolume * 100;
        }
        updateVolumeIcon(audio.volume * 100);
    }

    function updateVolumeIcon(value) {
        const volumeIcon = document.getElementById('volumeIcon');
        const muteIcon = document.getElementById('muteIcon');
        if (value == 0) {
            volumeIcon.classList.add('hidden');
            muteIcon.classList.remove('hidden');
        } else {
            volumeIcon.classList.remove('hidden');
            muteIcon.classList.add('hidden');
        }
    }

    function toggleRepeat() {
        isRepeat = !isRepeat;
        const repeatBtn = document.getElementById('repeatBtn');
        if (isRepeat) {
            repeatBtn.classList.remove('text-gray-400');
            repeatBtn.classList.add('text-blue-500');
            audio.loop = true;
        } else {
            repeatBtn.classList.remove('text-blue-500');
            repeatBtn.classList.add('text-gray-400');
            audio.loop = false;
        }
    }

    function formatTime(seconds) {
        if (isNaN(seconds) || !isFinite(seconds) || seconds < 0) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return mins + ':' + (secs < 10 ? '0' : '') + secs;
    }

    // Initial volume
    audio.volume = 0.7;

    // Sync video playback state with audio
    audio.addEventListener('play', () => video.play().catch(() => {}));
    audio.addEventListener('pause', () => video.pause());

    // ====================================
    // TIME UPDATE — skip when dragging
    // ====================================
    audio.addEventListener('timeupdate', function() {
        if (isDragging || pendingSeekTime !== null) return; // don't override while scrubbing
        if (!isNaN(audio.duration) && isFinite(audio.duration)) {
            updateProgressUI(audio.currentTime, audio.duration);

            // Keep video in sync (allow small drift)
            if (Math.abs(video.currentTime - audio.currentTime) > 0.3) {
                video.currentTime = audio.currentTime;
            }
        }
    });

    // Update total duration once metadata loads
    audio.addEventListener('loadedmetadata', function() {
        stickyDuration.textContent = formatTime(audio.duration);
    });

    // Handle track end
    audio.addEventListener('ended', function() {
        if (!isRepeat) {
            stickyPlayIcon.classList.remove('hidden');
            stickyPauseIcon.classList.add('hidden');
            updateProgressUI(0, audio.duration);
            audio.currentTime = 0;
            video.currentTime = 0;
            video.pause();
            thumbnail.style.display = 'block';
            thumbnail.style.opacity = '1';
            playOverlay.style.display = 'flex';
            playOverlay.style.opacity = '1';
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
                        const otherContent = otherItem.querySelector('.faq-content');
                        const otherIcon = otherItem.querySelector('.faq-icon');
                        otherContent.style.display = 'none';
                        otherIcon.style.transform = 'rotate(0deg)';
                    }
                });

                if (isOpen) {
                    content.style.display = 'none';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    content.style.display = 'block';
                    icon.style.transform = 'rotate(45deg)';
                }
            });

            item.addEventListener('mouseenter', function() {
                item.style.backgroundColor = '#f9fafb';
                item.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';

                faqItems.forEach((otherItem, otherIndex) => {
                    if (otherIndex !== index) {
                        otherItem.style.opacity = '0.5';
                    }
                });
            });

            item.addEventListener('mouseleave', function() {
                faqItems.forEach(otherItem => {
                    otherItem.style.backgroundColor = 'white';
                    otherItem.style.boxShadow = '';
                    otherItem.style.opacity = '1';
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
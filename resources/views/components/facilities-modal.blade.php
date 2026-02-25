{{-- Facilities Modal Styles --}}
<style>
    #facilitiesModal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 12px;
        transition: opacity .3s ease;
        opacity: 0;
        overscroll-behavior: contain;
    }

    #facilitiesModal.is-open {
        display: flex !important;
        opacity: 1;
    }

    #facilitiesModalBox {
        transform: scale(0.96) translateY(12px);
        transition: transform .35s cubic-bezier(.22,.68,0,1.2);
        width: 100%;
        max-width: 1400px;          /* caps width on ultra-wide monitors */
    }

    #facilitiesModal.is-open #facilitiesModalBox {
        transform: scale(1) translateY(0);
    }

    /* ── Mobile (up to 639px) ─────────────────────────────── */
    @media (max-width: 639px) {
        #facilitiesModal {
            padding: 0;
            align-items: flex-end;  /* slide up from bottom like a sheet */
        }
        #facilitiesModalBox {
            border-radius: 20px 20px 0 0 !important;
            height: 93dvh !important;
            max-height: 93dvh !important;
            transform: translateY(40px);
        }
        #facilitiesModal.is-open #facilitiesModalBox {
            transform: translateY(0);
        }
        /* Bigger close button on mobile for easy tapping */
        #facilitiesModalCloseBtn {
            top: 10px !important;
            right: 10px !important;
            width: 40px !important;
            height: 40px !important;
        }
    }

    /* ── Small tablet (640px – 767px) ────────────────────── */
    @media (min-width: 640px) and (max-width: 767px) {
        #facilitiesModal { padding: 12px; }
        #facilitiesModalBox {
            height: 92vh !important;
            max-height: 92vh !important;
        }
    }

    /* ── Tablet / small laptop (768px – 1023px) ──────────── */
    @media (min-width: 768px) and (max-width: 1023px) {
        #facilitiesModalBox {
            height: 91vh !important;
            max-height: 91vh !important;
        }
    }

    /* ── 14" laptop (1024px – 1279px) ───────────────────── */
    @media (min-width: 1024px) and (max-width: 1279px) {
        #facilitiesModal { padding: 14px; }
        #facilitiesModalBox {
            height: 90vh !important;
            max-height: 90vh !important;
        }
    }

    /* ── 15-17" laptop / 1080p monitor (1280px – 1535px) ── */
    @media (min-width: 1280px) and (max-width: 1535px) {
        #facilitiesModal { padding: 16px; }
        #facilitiesModalBox {
            height: 88vh !important;
            max-height: 88vh !important;
        }
    }

    /* ── 1440p / 24" monitor (1536px – 1919px) ──────────── */
    @media (min-width: 1536px) and (max-width: 1919px) {
        #facilitiesModal { padding: 24px; }
        #facilitiesModalBox {
            height: 86vh !important;
            max-height: 86vh !important;
        }
    }

    /* ── 4K / ultra-wide (1920px+) ──────────────────────── */
    @media (min-width: 1920px) {
        #facilitiesModal { padding: 32px; }
        #facilitiesModalBox {
            height: 84vh !important;
            max-height: 84vh !important;
        }
    }

    /* ── Hide scrollbar everywhere ───────────────────────── */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

{{-- Modal HTML --}}
<div id="facilitiesModal">
    <div id="facilitiesModalBox"
         class="relative w-full bg-[#1a1a1a] rounded-2xl overflow-hidden shadow-2xl flex flex-col">

        {{-- Close button --}}
        <button id="facilitiesModalCloseBtn"
            onclick="closeFacilitiesModal()"
            class="absolute top-3 right-3 z-[1000] w-9 h-9 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center text-white hover:bg-red-500/60 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Facilities content --}}
        <div class="w-full h-full overflow-y-auto no-scrollbar">
            @include('homepage.campusfacilities')
        </div>
    </div>
</div>

{{-- Modal Script --}}
<script>
    // ── Preload all facility images on page load so modal opens instantly ──
    (function() {
        const firstImages = [
            '/images/facilities-section/new-building/newbuild.png',
            '/images/facilities-section/sports/casc1.png',
            '/images/facilities-section/canteen/canteen1.png',
            '/images/facilities-section/library/lib1.jpeg',
            '/images/facilities-section/classroom/room1.jpeg',
            '/images/facilities-section/clinic/clinic1.png',
            '/images/facilities-section/comlab/comlab1.jpeg',
            '/images/facilities-section/kitchenlab/kitchen1.jpeg',
            '/images/facilities-section/sciencelab/bio_lab1.jpg',
        ];
        firstImages.forEach(src => { new Image().src = src; });

        setTimeout(() => {
            const allImages = [
                '/images/facilities/brix-2.jpg','/images/facilities/brix-3.jpg',
                '/images/facilities/brix-4.jpg','/images/facilities/brix-5.jpg',
                '/images/facilities-section/sports/casc2.png','/images/facilities-section/sports/casc3.jpg',
                '/images/facilities-section/sports/casc4.jpg','/images/facilities-section/sports/casc5.jpg',
                '/images/facilities-section/canteen/canteen2.png','/images/facilities-section/canteen/canteen3.png',
                '/images/facilities-section/library/lib2.jpeg','/images/facilities-section/library/lib3.jpeg',
                '/images/facilities-section/classroom/room2.jpeg','/images/facilities-section/classroom/room3.jpeg',
                '/images/facilities-section/clinic/clinic2.jpeg','/images/facilities-section/clinic/clinic3.jpeg',
                '/images/facilities-section/comlab/comlab2.jpeg','/images/facilities-section/comlab/comlab3.jpeg',
                '/images/facilities-section/kitchenlab/kitchen2.jpeg','/images/facilities-section/kitchenlab/kitchen3.jpeg',
                '/images/facilities-section/sciencelab/bio_lab2.jpg','/images/facilities-section/sciencelab/chem_lab1.jpg',
            ];
            allImages.forEach(src => { new Image().src = src; });
        }, 3000);
    })();

    // ── Open ──────────────────────────────────────────────────────────────
    function openFacilitiesModal() {
        const modal = document.getElementById('facilitiesModal');
        modal.style.display = 'flex';

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                modal.classList.add('is-open');

                // iOS-safe body scroll lock
                document.body.style.overflow = 'hidden';
                document.body.style.position = 'fixed';
                document.body.style.width = '100%';

                if (typeof window.stopDefaultSlideshow === 'function') window.stopDefaultSlideshow();
                if (typeof window.stopDefaultSlideshowMobile === 'function') window.stopDefaultSlideshowMobile();

                setTimeout(() => {
                    if (typeof window.startModalSlideshow === 'function') window.startModalSlideshow();
                }, 150);
            });
        });
    }

    // ── Close ─────────────────────────────────────────────────────────────
    function closeFacilitiesModal() {
        const modal = document.getElementById('facilitiesModal');
        modal.classList.remove('is-open');

        // Restore body scroll
        document.body.style.overflow = '';
        document.body.style.position = '';
        document.body.style.width = '';

        if (typeof window.stopModalSlideshow === 'function') window.stopModalSlideshow();

        setTimeout(() => {
            modal.style.display = 'none';

            if (document.getElementById('facilities')) {
                if (typeof window.startDefaultSlideshow === 'function') window.startDefaultSlideshow();
                if (typeof window.startDefaultSlideshowMobile === 'function') window.startDefaultSlideshowMobile();
            }
        }, 300);
    }

    // ── Close on backdrop click ───────────────────────────────────────────
    document.getElementById('facilitiesModal').addEventListener('click', function(e) {
        if (e.target === this) closeFacilitiesModal();
    });

    // ── Close on Escape key ───────────────────────────────────────────────
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeFacilitiesModal();
    });

    // ── Swipe down to close on mobile ─────────────────────────────────────
    (function() {
        const box = document.getElementById('facilitiesModalBox');
        let startY = 0, isDragging = false;

        box.addEventListener('touchstart', function(e) {
            // Only trigger swipe when scrollable content is at the top
            const scroller = box.querySelector('.no-scrollbar');
            if (scroller && scroller.scrollTop > 0) return;
            startY = e.touches[0].clientY;
            isDragging = true;
        }, { passive: true });

        box.addEventListener('touchmove', function(e) {
            if (!isDragging) return;
            const deltaY = e.touches[0].clientY - startY;
            if (deltaY > 0) {
                box.style.transform = `translateY(${deltaY * 0.4}px)`;
                box.style.transition = 'none';
            }
        }, { passive: true });

        box.addEventListener('touchend', function(e) {
            if (!isDragging) return;
            isDragging = false;
            const deltaY = e.changedTouches[0].clientY - startY;
            box.style.transition = '';
            box.style.transform = '';

            if (deltaY > 80) {
                closeFacilitiesModal();
            }
        }, { passive: true });
    })();
</script>
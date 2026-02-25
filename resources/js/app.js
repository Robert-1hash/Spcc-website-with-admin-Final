import './bootstrap';


//CAMPUS FACILITIES
document.addEventListener('DOMContentLoaded', function() {
    // Desktop elements
    const backgrounds = document.querySelectorAll('.facility-bg');
    const facilityItems = document.querySelectorAll('.facility-item');
    const facilityDropdown = document.getElementById('facilityDropdown');
    const searchInput = document.getElementById('facilitySearch');
    const dropdownToggle = document.getElementById('dropdownToggle');
    const dropdownIcon = document.getElementById('dropdownIcon');
    const facilityTitle = document.getElementById('facilityTitle');
    const facilityDescription = document.getElementById('facilityDescription');
    const carouselTrack = document.getElementById('carouselTrack');
    const prevSlide = document.getElementById('prevSlide');
    const nextSlide = document.getElementById('nextSlide');
    const dotsContainer = document.getElementById('dotsContainer');
    const locationBtn = document.getElementById('locationBtn');

    // Mobile elements
    const backgroundsMobile = document.querySelectorAll('.facility-bg-mobile');
    const facilityItemsMobile = document.querySelectorAll('.facility-item-mobile');
    const facilityDropdownMobile = document.getElementById('facilityDropdownMobile');
    const searchInputMobile = document.getElementById('facilitySearchMobile');
    const dropdownToggleMobile = document.getElementById('dropdownToggleMobile');
    const dropdownIconMobile = document.querySelector('.dropdownIconMobile');
    const facilityTitleMobile = document.getElementById('facilityTitleMobile');
    const facilityDescriptionMobile = document.getElementById('facilityDescriptionMobile');
    const carouselTrackMobile = document.getElementById('carouselTrackMobile');
    const prevSlideMobile = document.getElementById('prevSlideMobile');
    const nextSlideMobile = document.getElementById('nextSlideMobile');
    const dotsContainerMobile = document.getElementById('dotsContainerMobile');
    const locationBtnMobile = document.getElementById('locationBtnMobile');

    // ⭐ EXIT EARLY if facilities elements don't exist on this page
    if (facilityItems.length === 0 && !facilityDropdown && !carouselTrack) {
        console.log('Campus Facilities section not found on this page');
        return;
    }

    // Shared elements
    const mapModal = document.getElementById('mapModal');
    const closeMapBtn = document.getElementById('closeMapBtn');
    const mapModalContent = document.getElementById('mapModalContent');
    const mapSearch = document.getElementById('mapSearch');

    let currentSlide = 0;
    let currentCarouselSlide = 0;
    let currentSelectedImage = 0;
    let currentFacilityIndex = null; // Set to null for default state
    let slideshowInterval = null;
    let inactivityTimer = null; // Timer for auto-return to slideshow

    // Mobile state
    let currentCarouselSlideMobile = 0;
    let currentSelectedImageMobile = 0;
    let currentFacilityIndexMobile = null; // Set to null for default state
    let slideshowIntervalMobile = null;
    let inactivityTimerMobile = null; // Timer for auto-return to slideshow

    const facilityData = [
           {
            title: 'UPCOMING BUILDING',
            description: 'A multipurpose facility supporting various educational and extracurricular activities. Designed to accommodate different learning and engagement opportunities.',
            images: [
                 '/images/facilities-section/new-building/newbuild.png',
                '/images/facilities/brix-2.jpg',
                '/images/facilities/brix-3.jpg',
                '/images/facilities/brix-4.jpg',
                '/images/facilities/brix-5.jpg',
                '/images/facilities/brix-6.jpg',
                '/images/facilities/brix-7.jpg',
                '/images/facilities/brix-8.jpg',
                '/images/facilities/brix-9.jpg'
            ]
        },
        {
            title: 'CULTURAL AND SPORTS CENTER',
            description: 'Our Sports and Cultural Center is a dynamic multi-purpose venue designed to host athletic events, school programs, performances, assemblies, and community gatherings. It promotes physical fitness, teamwork, creativity, and school spirit in a safe and modern environment.',
            images: [
                '/images/facilities-section/sports/casc1.png',
                '/images/facilities-section/sports/casc2.png',
                '/images/facilities-section/sports/casc3.jpg',
                '/images/facilities-section/sports/casc4.jpg',
                '/images/facilities-section/sports/casc5.jpg',
                '/images/facilities-section/sports/casc6.jpg',
                '/images/facilities-section/sports/casc7.jpg',
                '/images/facilities-section/sports/casc8.jpg',
                '/images/facilities-section/sports/casc9.jpg'
            ]
        },
        {
            title: 'CANTEEN',
            description: 'The school canteen provides nutritious, affordable, and well-prepared meals for students and staff. Designed as a clean and welcoming space, it encourages healthy eating habits while offering a comfortable area for rest and social interaction.',
            images: [
                '/images/facilities-section/canteen/canteen1.png',
                '/images/facilities-section/canteen/canteen2.png',
                '/images/facilities-section/canteen/canteen3.png',
                '/images/facilities-section/canteen/canteen4.png',
                '/images/facilities-section/canteen/canteen5.png',
                '/images/facilities-section/canteen/canteen6.png',
                '/images/facilities-section/canteen/canteen7.png',
            ]
        },
        {
            title: "LIBRARY",
            description: 'The school library serves as a hub for research, reading, and independent learning. With a rich collection of books, reference materials, and digital resources, it cultivates curiosity, critical thinking, and a lifelong love for learning.',
            images: [
                '/images/facilities-section/library/lib1.jpeg',
                '/images/facilities-section/library/lib2.jpeg',
                '/images/facilities-section/library/lib3.jpeg',
                '/images/facilities-section/library/lib4.jpeg',
                '/images/facilities-section/library/lib5.jpeg',
                '/images/facilities-section/library/lib6.jpeg',
                '/images/facilities-section/library/lib7.jpeg',
                '/images/facilities-section/library/lib8.jpeg',
                '/images/facilities-section/library/lib9.jpeg'
            ]
        },
        {
            title: 'CLASSROOM',
            description: 'Our classrooms are thoughtfully designed to foster active and engaging learning. Equipped with proper lighting, ventilation, and instructional technology, they provide a conducive environment that supports collaboration, creativity, and academic excellence.',
            images: [
                '/images/facilities-section/classroom/room1.jpeg',
                '/images/facilities-section/classroom/room2.jpeg',
                '/images/facilities-section/classroom/room3.jpeg',
                '/images/facilities-section/classroom/room4.jpeg',
                '/images/facilities-section/classroom/room5.jpeg',
                '/images/facilities-section/classroom/room6.jpeg',
                '/images/facilities-section/classroom/room7.jpeg',
                '/images/facilities-section/classroom/room8.jpeg',
                '/images/facilities-section/classroom/room9.jpeg'
            ]
        },
        {
            title: 'CLINIC',
            description: 'A dedicated facility space designed for special programs and activities. Provides a comfortable and functional environment for various school initiatives.',
            images: [
                '/images/facilities-section/clinic/clinic1.png',
                '/images/facilities-section/clinic/clinic2.jpeg',
                '/images/facilities-section/clinic/clinic3.jpeg',
                '/images/facilities-section/clinic/clinic4.jpeg',
                '/images/facilities-section/clinic/clinic5.jpeg',
                '/images/facilities-section/clinic/clinic6.jpeg',
                '/images/facilities-section/clinic/clinic7.jpeg',
                '/images/facilities-section/clinic/clinic8.jpeg',
                '/images/facilities-section/clinic/clinic9.jpeg'
            ]
        },

        {
            title: 'COMPUTER LABORATORY',
            description: 'Our Computer Laboratory is equipped with modern technology to enhance digital literacy and innovation. Students develop essential ICT skills, conduct research, and engage in technology-based learning in a structured and supervised environment.',
            images: [
                '/images/facilities-section/comlab/comlab1.jpeg',
                '/images/facilities-section/comlab/comlab2.jpeg',
                '/images/facilities-section/comlab/comlab3.jpeg',
                '/images/facilities-section/comlab/comlab4.jpeg',
                '/images/facilities-section/comlab/comlab5.jpeg',
                '/images/facilities-section/comlab/comlab6.jpeg',
                '/images/facilities-section/comlab/comlab7.jpeg',
                '/images/facilities-section/comlab/comlab8.jpeg',
                '/images/facilities-section/comlab/comlab9.jpeg',
            ]
        },
        {
            title: 'KITCHEN LABORATORY',
            description: 'The Kitchen Laboratory provides hands-on training in culinary arts and hospitality. Fully equipped for both hot and cold food preparation, it allows students to develop practical cooking skills, food safety practices, and industry-standard techniques.',
            images: [
                '/images/facilities-section/kitchenlab/kitchen1.jpeg',
                '/images/facilities-section/kitchenlab/kitchen2.jpeg',
                '/images/facilities-section/kitchenlab/kitchen3.jpeg',
                '/images/facilities-section/kitchenlab/kitchen4.jpeg',
                '/images/facilities-section/kitchenlab/kitchen5.jpeg',
                '/images/facilities-section/kitchenlab/kitchen6.jpeg',
                '/images/facilities-section/kitchenlab/kitchen7.jpeg',
            ]
        },

        {
            title: 'SCIENCE LABORATORIES',
            description: 'Our Science Laboratories are designed to support experiential learning through experiments and scientific investigations. Equipped with appropriate tools and safety features, they empower students to explore scientific concepts in Biology, Chemistry, and Physics with confidence and curiosity.',
            images: [
                '/images/facilities-section/sciencelab/bio_lab1.jpg',
                '/images/facilities-section/sciencelab/bio_lab2.jpg',
                '/images/facilities-section/sciencelab/bio_lab3.jpg',
                '/images/facilities-section/sciencelab/chem_lab1.jpg',
                '/images/facilities-section/sciencelab/chem_lab2.jpg',
                '/images/facilities-section/sciencelab/chem_lab3.jpg',
                '/images/facilities-section/sciencelab/phy_lab1.jpg',
                '/images/facilities-section/sciencelab/phy_lab2.jpg',
                '/images/facilities-section/sciencelab/phy_lab3.jpg'
            ]
        }

    ];

    // Collect one representative image per facility for default slideshow
    const getAllFacilityImages = () => {
        const allImages = [];
        facilityData.forEach(facility => {
            // Only take the first image from each facility
            if (facility.images.length > 0) {
                allImages.push(facility.images[0]);
            }
        });
        return allImages;
    };

    // ==================== INACTIVITY AUTO-RETURN FUNCTIONS ====================
    function startInactivityTimer() {
        // Clear existing timer
        if (inactivityTimer) {
            clearTimeout(inactivityTimer);
        }

        // Start new timer for 5 seconds
        inactivityTimer = setTimeout(() => {
            // Return to default slideshow
            currentFacilityIndex = null;
            if (searchInput) searchInput.value = 'Select a Facility';

            // Remove selection highlight from all items
            facilityItems.forEach(item => {
                item.classList.remove('bg-white/5');
            });

            // Start slideshow
            startDefaultSlideshow();
        }, 30000);
    }

    function resetInactivityTimer() {
        // Clear and restart timer
        startInactivityTimer();
    }

    function stopInactivityTimer() {
        if (inactivityTimer) {
            clearTimeout(inactivityTimer);
            inactivityTimer = null;
        }
    }

    // Mobile versions
    function startInactivityTimerMobile() {
        if (inactivityTimerMobile) {
            clearTimeout(inactivityTimerMobile);
        }

        inactivityTimerMobile = setTimeout(() => {
            currentFacilityIndexMobile = null;
            if (searchInputMobile) searchInputMobile.value = 'Select a Facility';

            facilityItemsMobile.forEach(item => {
                item.classList.remove('bg-white/5');
            });

            startDefaultSlideshowMobile();
        }, 5000);
    }

    function resetInactivityTimerMobile() {
        startInactivityTimerMobile();
    }

    function stopInactivityTimerMobile() {
        if (inactivityTimerMobile) {
            clearTimeout(inactivityTimerMobile);
            inactivityTimerMobile = null;
        }
    }

    // ==================== DEFAULT SLIDESHOW FUNCTIONS ====================
    function startDefaultSlideshow() {
        const allImages = getAllFacilityImages();
        let currentImageIndex = 0;

        // Stop any existing interval
        if (slideshowInterval) {
            clearInterval(slideshowInterval);
        }

        // Stop inactivity timer when slideshow starts
        stopInactivityTimer();

        // Hide the entire bottom content section (parent container)
        const bottomContent = document.querySelector('.hidden.md\\:block .absolute.bottom-0');
        if (bottomContent) {
            bottomContent.style.display = 'none';
        }

        // Hide title, description, and carousel
        if (facilityTitle) facilityTitle.style.display = 'none';
        if (facilityDescription) facilityDescription.style.display = 'none';
        if (carouselTrack && carouselTrack.parentElement) {
            carouselTrack.parentElement.parentElement.style.display = 'none';
        }

        // Set initial image
        if (backgrounds.length > 0) {
            backgrounds.forEach((bg, i) => {
                if (i === 0) {
                    bg.style.backgroundImage = `url('${allImages[0]}')`;
                    bg.classList.add('active');
                    bg.classList.remove('opacity-0');
                } else {
                    bg.classList.add('opacity-0');
                    bg.classList.remove('active');
                }
            });
        }

        // Start slideshow
        slideshowInterval = setInterval(() => {
            currentImageIndex = (currentImageIndex + 1) % allImages.length;

            if (backgrounds.length > 0) {
                // Find currently active background
                const activeIndex = Array.from(backgrounds).findIndex(bg => bg.classList.contains('active'));
                const nextIndex = (activeIndex + 1) % backgrounds.length;

                // Update next background image
                backgrounds[nextIndex].style.backgroundImage = `url('${allImages[currentImageIndex]}')`;

                // Fade transition
                backgrounds[activeIndex].classList.add('opacity-0');
                backgrounds[activeIndex].classList.remove('active');
                backgrounds[nextIndex].classList.remove('opacity-0');
                backgrounds[nextIndex].classList.add('active');
            }
        }, 3000); // Change image every 3 seconds
    }

    function stopDefaultSlideshow() {
        if (slideshowInterval) {
            clearInterval(slideshowInterval);
            slideshowInterval = null;
        }

        // Show the entire bottom content section (parent container)
        const bottomContent = document.querySelector('.hidden.md\\:block .absolute.bottom-0');
        if (bottomContent) {
            bottomContent.style.display = 'block';
        }

        // Show title, description, and carousel
        if (facilityTitle) facilityTitle.style.display = 'block';
        if (facilityDescription) facilityDescription.style.display = 'block';
        if (carouselTrack && carouselTrack.parentElement) {
            carouselTrack.parentElement.parentElement.style.display = 'block';
        }

        // Start inactivity timer
        startInactivityTimer();
    }

    // Mobile slideshow
    function startDefaultSlideshowMobile() {
        const allImages = getAllFacilityImages();
        let currentImageIndex = 0;

        if (slideshowIntervalMobile) {
            clearInterval(slideshowIntervalMobile);
        }

        // Stop inactivity timer when slideshow starts
        stopInactivityTimerMobile();

        // Hide the entire mobile content section (parent container)
        const mobileContent = document.querySelector('.md\\:hidden .relative.w-full.bg-black');
        if (mobileContent) {
            mobileContent.style.display = 'none';
        }

        // Hide title, description, and carousel
        if (facilityTitleMobile) facilityTitleMobile.style.display = 'none';
        if (facilityDescriptionMobile) facilityDescriptionMobile.style.display = 'none';
        if (carouselTrackMobile && carouselTrackMobile.parentElement) {
            carouselTrackMobile.parentElement.parentElement.style.display = 'none';
        }

        // Set initial image
        if (backgroundsMobile.length > 0) {
            backgroundsMobile.forEach((bg, i) => {
                if (i === 0) {
                    bg.style.backgroundImage = `url('${allImages[0]}')`;
                    bg.classList.add('active');
                    bg.classList.remove('opacity-0');
                } else {
                    bg.classList.add('opacity-0');
                    bg.classList.remove('active');
                }
            });
        }

        slideshowIntervalMobile = setInterval(() => {
            currentImageIndex = (currentImageIndex + 1) % allImages.length;

            if (backgroundsMobile.length > 0) {
                const activeIndex = Array.from(backgroundsMobile).findIndex(bg => bg.classList.contains('active'));
                const nextIndex = (activeIndex + 1) % backgroundsMobile.length;

                backgroundsMobile[nextIndex].style.backgroundImage = `url('${allImages[currentImageIndex]}')`;

                backgroundsMobile[activeIndex].classList.add('opacity-0');
                backgroundsMobile[activeIndex].classList.remove('active');
                backgroundsMobile[nextIndex].classList.remove('opacity-0');
                backgroundsMobile[nextIndex].classList.add('active');
            }
        }, 3000);
    }

    function stopDefaultSlideshowMobile() {
        if (slideshowIntervalMobile) {
            clearInterval(slideshowIntervalMobile);
            slideshowIntervalMobile = null;
        }

        // Show the entire mobile content section (parent container)
        const mobileContent = document.querySelector('.md\\:hidden .relative.w-full.bg-black');
        if (mobileContent) {
            mobileContent.style.display = 'block';
        }

        if (facilityTitleMobile) facilityTitleMobile.style.display = 'block';
        if (facilityDescriptionMobile) facilityDescriptionMobile.style.display = 'block';
        if (carouselTrackMobile && carouselTrackMobile.parentElement) {
            carouselTrackMobile.parentElement.parentElement.style.display = 'block';
        }

        // Start inactivity timer
        startInactivityTimerMobile();
    }

    // ==================== MODAL FUNCTIONS ====================

    let scrollPosition = 0;

    function openMapModal() {
        if (!mapModal) return;

        // Save current scroll position
        scrollPosition = window.pageYOffset || document.documentElement.scrollTop;

        // Measure scrollbar width before making any changes
        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

        // Store scrollbar width as CSS variable
        document.documentElement.style.setProperty('--scrollbar-width', scrollbarWidth + 'px');

        // Prevent body scrolling while keeping scrollbar visible
        document.body.style.position = 'fixed';
        document.body.style.top = `-${scrollPosition}px`;
        document.body.style.width = '100%';
        document.body.style.overflowY = 'scroll'; // Keep scrollbar visible

        // Show modal with animation
        mapModal.classList.remove('hidden');
        requestAnimationFrame(() => {
            mapModal.classList.remove('opacity-0');
            if (mapModalContent) {
                mapModalContent.classList.remove('scale-95', 'opacity-0');
                mapModalContent.classList.add('scale-100', 'opacity-100');
            }
        });
    }

    function closeMapModal() {
        if (!mapModal || !mapModalContent) return;

        window.isRestoringScroll = true;

        // Animate out
        mapModalContent.classList.remove('scale-100', 'opacity-100');
        mapModalContent.classList.add('scale-95', 'opacity-0');
        mapModal.classList.add('opacity-0');

        setTimeout(() => {
            mapModal.classList.add('hidden');

            const savedScroll = scrollPosition;

            // Restore body scrolling
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.width = '';
            document.body.style.overflowY = '';

            // Restore scroll position
            requestAnimationFrame(() => {
                window.scrollTo({ top: savedScroll, left: 0, behavior: 'instant' });
                requestAnimationFrame(() => {
                    window.isRestoringScroll = false;
                });
            });
        }, 300);
    }

    // Make closeMapModal available globally for SVG map
    window.closeMapModal = closeMapModal;

    // Helper function to handle touch vs click events
    function addTouchClickListener(element, handler) {
        let touchHandled = false;

        element.addEventListener('touchend', function(e) {
            e.preventDefault();
            touchHandled = true;
            handler.call(this, e);
            setTimeout(() => { touchHandled = false; }, 300);
        });

        element.addEventListener('click', function(e) {
            if (touchHandled) return;
            e.preventDefault();
            handler.call(this, e);
        });
    }

    // Desktop location button
    if (locationBtn) {
        addTouchClickListener(locationBtn, function(e) {
            e.stopPropagation();
            openMapModal();
        });
    }

    // Mobile location button
    if (locationBtnMobile) {
        addTouchClickListener(locationBtnMobile, function(e) {
            openMapModal();
        });
    }

    // Close button
    if (closeMapBtn) {
        addTouchClickListener(closeMapBtn, function(e) {
            closeMapModal();
        });
    }

    // Modal backdrop
    if (mapModal) {
        addTouchClickListener(mapModal, function(e) {
            if (e.target === mapModal) {
                closeMapModal();
            }
        });
    }

    // Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mapModal && !mapModal.classList.contains('hidden')) {
            closeMapModal();
        }
    });

    // ==================== DESKTOP CAROUSEL FUNCTIONS ====================
    function loadFacilityCarousel(facilityIndex) {
        if (!carouselTrack || !dotsContainer) return;

        const facility = facilityData[facilityIndex];
        const images = facility.images;
        const totalSlides = Math.ceil(images.length / 3); // Back to 3 images per slide

        carouselTrack.innerHTML = '';
        dotsContainer.innerHTML = '';

        for (let i = 0; i < totalSlides; i++) {
            const slide = document.createElement('div');
            slide.className = 'carousel-slide min-w-full flex gap-3'; // Smaller gap

            for (let j = 0; j < 3; j++) { // 3 images per slide
                const imgIndex = i * 3 + j;
                if (imgIndex < images.length) {
                    const isFirst = imgIndex === 0;
                    const wrapper = document.createElement('div');
                    wrapper.className = `carousel-image-wrapper flex-1 rounded-lg overflow-hidden border-2 ${isFirst ? 'border-white' : 'border-transparent opacity-60 grayscale'} cursor-pointer transition-all duration-300`;
                    wrapper.setAttribute('data-img-index', imgIndex);

                    const img = document.createElement('img');
                    img.src = images[imgIndex];
                    img.alt = `${facility.title} ${imgIndex + 1}`;
                    img.className = 'w-full h-20 object-cover'; // Fixed height for smaller images

                    wrapper.appendChild(img);
                    slide.appendChild(wrapper);
                }
            }
            carouselTrack.appendChild(slide);
        }

        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('button');
            dot.className = `carousel-dot w-2 h-2 rounded-full ${i === 0 ? 'bg-white' : 'bg-white/30'} transition-all`;
            dot.setAttribute('data-slide', i);
            dotsContainer.appendChild(dot);
        }

        if (backgrounds.length > 0) {
            backgrounds.forEach((bg, i) => {
                if (images[i]) {
                    bg.style.backgroundImage = `url('${images[i]}')`;
                }
            });
        }

        currentCarouselSlide = 0;
        currentSelectedImage = 0;
        carouselTrack.style.transform = 'translateX(0)';

        selectCarouselImage(0);
        attachCarouselImageListeners();
        attachDotListeners();
    }

    function attachCarouselImageListeners() {
        const carouselImages = document.querySelectorAll('.carousel-image-wrapper');
        carouselImages.forEach(img => {
            addTouchClickListener(img, function(e) {
                const imgIndex = parseInt(this.getAttribute('data-img-index'));
                selectCarouselImage(imgIndex);
            });
        });
    }

    function attachDotListeners() {
        const carouselDots = document.querySelectorAll('.carousel-dot');
        carouselDots.forEach(dot => {
            addTouchClickListener(dot, function(e) {
                const slideIndex = parseInt(this.dataset.slide);
                updateCarousel(slideIndex);
            });
        });
    }

    function changeFacility(index) {
        // Stop slideshow when facility is selected
        stopDefaultSlideshow();

        currentFacilityIndex = index;
        if (facilityTitle) facilityTitle.textContent = facilityData[index].title;
        if (facilityDescription) facilityDescription.textContent = facilityData[index].description;

        facilityItems.forEach((item, i) => {
            item.classList.remove('bg-white/5');
            if (i === index) item.classList.add('bg-white/5');
        });

        loadFacilityCarousel(index);
        currentSlide = index;
    }

    window.changeFacility = changeFacility;

    function updateCarousel(slideIndex) {
        if (!carouselTrack) return;

        // Reset inactivity timer on user interaction
        resetInactivityTimer();

        carouselTrack.style.transform = `translateX(-${slideIndex * 100}%)`;
        const carouselDots = document.querySelectorAll('.carousel-dot');
        carouselDots.forEach((dot, i) => {
            if (i === slideIndex) {
                dot.classList.remove('bg-white/30');
                dot.classList.add('bg-white');
            } else {
                dot.classList.remove('bg-white');
                dot.classList.add('bg-white/30');
            }
        });
        currentCarouselSlide = slideIndex;
    }

    function selectCarouselImage(imgIndex) {
        // Reset inactivity timer on user interaction
        resetInactivityTimer();

        const carouselImages = document.querySelectorAll('.carousel-image-wrapper');

        carouselImages.forEach(img => {
            img.classList.remove('border-white', 'opacity-100');
            img.classList.add('border-transparent', 'opacity-60', 'grayscale');
        });

        const selectedImg = document.querySelector(`[data-img-index="${imgIndex}"]`);
        if (selectedImg) {
            selectedImg.classList.remove('border-transparent', 'opacity-60', 'grayscale');
            selectedImg.classList.add('border-white', 'opacity-100');
        }

        if (backgrounds.length > 0) {
            backgrounds.forEach((bg, i) => {
                if (i === imgIndex) {
                    bg.classList.remove('opacity-0');
                    bg.classList.add('active');
                } else {
                    bg.classList.add('opacity-0');
                    bg.classList.remove('active');
                }
            });
        }

        currentSelectedImage = imgIndex;
    }

    // ==================== MOBILE CAROUSEL FUNCTIONS ====================
    function loadFacilityCarouselMobile(facilityIndex) {
        if (!carouselTrackMobile || !dotsContainerMobile) return;

        const facility = facilityData[facilityIndex];
        const images = facility.images;
        const totalSlides = Math.ceil(images.length / 3);

        carouselTrackMobile.innerHTML = '';
        dotsContainerMobile.innerHTML = '';

        for (let i = 0; i < totalSlides; i++) {
            for (let j = 0; j < 3; j++) {
                const imgIndex = i * 3 + j;
                if (imgIndex < images.length) {
                    const img = document.createElement('img');
                    img.src = images[imgIndex];
                    img.alt = `${facility.title} ${imgIndex + 1}`;
                    img.className = 'w-24 h-16 object-cover rounded-lg flex-shrink-0';
                    img.setAttribute('data-mobile-img-index', imgIndex);
                    carouselTrackMobile.appendChild(img);
                }
            }
        }

        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('div');
            dot.className = `w-1.5 h-1.5 rounded-full ${i === 0 ? 'bg-white' : 'bg-white/30'} transition-all`;
            dot.setAttribute('data-mobile-slide', i);
            dotsContainerMobile.appendChild(dot);
        }

        if (backgroundsMobile.length > 0) {
            backgroundsMobile.forEach((bg, i) => {
                if (images[i]) {
                    bg.style.backgroundImage = `url('${images[i]}')`;
                }
            });
        }

        currentCarouselSlideMobile = 0;
        currentSelectedImageMobile = 0;
        carouselTrackMobile.style.transform = 'translateX(0)';

        selectCarouselImageMobile(0);
        attachCarouselImageListenersMobile();
        attachDotListenersMobile();
    }

    function attachCarouselImageListenersMobile() {
        const carouselImages = carouselTrackMobile.querySelectorAll('img');
        carouselImages.forEach(img => {
            addTouchClickListener(img, function(e) {
                const imgIndex = parseInt(this.getAttribute('data-mobile-img-index'));
                selectCarouselImageMobile(imgIndex);
            });
        });
    }

    function attachDotListenersMobile() {
        const dots = dotsContainerMobile.querySelectorAll('div');
        dots.forEach(dot => {
            addTouchClickListener(dot, function(e) {
                const slideIndex = parseInt(this.dataset.mobileSlide);
                updateCarouselMobile(slideIndex);
            });
        });
    }

    function changeFacilityMobile(index) {
        // Stop slideshow when facility is selected
        stopDefaultSlideshowMobile();

        currentFacilityIndexMobile = index;
        if (facilityTitleMobile) facilityTitleMobile.textContent = facilityData[index].title;
        if (facilityDescriptionMobile) facilityDescriptionMobile.textContent = facilityData[index].description;

        facilityItemsMobile.forEach((item, i) => {
            item.classList.remove('bg-white/5');
            if (i === index) item.classList.add('bg-white/5');
        });

        loadFacilityCarouselMobile(index);
    }

    window.changeFacilityMobile = changeFacilityMobile;

    function updateCarouselMobile(slideIndex) {
        if (!carouselTrackMobile) return;

        // Reset inactivity timer on user interaction
        resetInactivityTimerMobile();

        const slideWidth = 104;
        carouselTrackMobile.style.transform = `translateX(-${slideIndex * slideWidth * 3}px)`;

        const dots = dotsContainerMobile.querySelectorAll('div');
        dots.forEach((dot, i) => {
            if (i === slideIndex) {
                dot.classList.remove('bg-white/30');
                dot.classList.add('bg-white');
            } else {
                dot.classList.remove('bg-white');
                dot.classList.add('bg-white/30');
            }
        });
        currentCarouselSlideMobile = slideIndex;
    }

    function selectCarouselImageMobile(imgIndex) {
        // Reset inactivity timer on user interaction
        resetInactivityTimerMobile();

        if (backgroundsMobile.length > 0) {
            backgroundsMobile.forEach((bg, i) => {
                if (i === imgIndex) {
                    bg.classList.remove('opacity-0');
                    bg.classList.add('active');
                } else {
                    bg.classList.add('opacity-0');
                    bg.classList.remove('active');
                }
            });
        }

        currentSelectedImageMobile = imgIndex;
    }

    // ==================== DESKTOP DROPDOWN ====================
    if (dropdownToggle && facilityDropdown && dropdownIcon) {
        addTouchClickListener(dropdownToggle, function(e) {
            e.stopPropagation();
            const isHidden = facilityDropdown.classList.contains('hidden');
            if (isHidden) {
                facilityDropdown.classList.remove('hidden');
                dropdownIcon.style.transform = 'rotate(180deg)';
            } else {
                facilityDropdown.classList.add('hidden');
                dropdownIcon.style.transform = 'rotate(0deg)';
            }
        });
    }

    document.addEventListener('click', (e) => {
        if (searchInput && facilityDropdown && dropdownIcon) {
            const container = searchInput.closest('.relative');
            if (container && !container.contains(e.target)) {
                facilityDropdown.classList.add('hidden');
                dropdownIcon.style.transform = 'rotate(0deg)';
            }
        }
    });

    facilityItems.forEach((item, index) => {
        addTouchClickListener(item, function(e) {
            changeFacility(index);
            if (facilityDropdown) facilityDropdown.classList.add('hidden');
            if (dropdownIcon) dropdownIcon.style.transform = 'rotate(0deg)';
            if (searchInput) searchInput.value = item.querySelector('span').textContent;
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            if (facilityDropdown && !facilityDropdown.classList.contains('hidden')) {
                facilityItems.forEach(item => {
                    const text = item.querySelector('span').textContent.toLowerCase();
                    item.style.display = text.includes(term) ? 'flex' : 'none';
                });
            }
        });
    }

    // ==================== MOBILE DROPDOWN ====================
    if (dropdownToggleMobile && facilityDropdownMobile && dropdownIconMobile) {
        addTouchClickListener(dropdownToggleMobile, function(e) {
            e.stopPropagation();
            const isHidden = facilityDropdownMobile.classList.contains('hidden');
            if (isHidden) {
                facilityDropdownMobile.classList.remove('hidden');
                dropdownIconMobile.style.transform = 'rotate(180deg)';
            } else {
                facilityDropdownMobile.classList.add('hidden');
                dropdownIconMobile.style.transform = 'rotate(0deg)';
            }
        });
    }

    document.addEventListener('click', (e) => {
        if (searchInputMobile && facilityDropdownMobile && dropdownIconMobile) {
            const container = searchInputMobile.closest('.relative');
            if (container && !container.contains(e.target)) {
                facilityDropdownMobile.classList.add('hidden');
                dropdownIconMobile.style.transform = 'rotate(0deg)';
            }
        }
    });

    document.addEventListener('touchend', (e) => {
        if (searchInputMobile && facilityDropdownMobile && dropdownIconMobile) {
            const container = searchInputMobile.closest('.relative');
            if (container && !container.contains(e.target)) {
                facilityDropdownMobile.classList.add('hidden');
                dropdownIconMobile.style.transform = 'rotate(0deg)';
            }
        }
    });

    facilityItemsMobile.forEach((item, index) => {
        addTouchClickListener(item, function(e) {
            changeFacilityMobile(index);
            if (facilityDropdownMobile) facilityDropdownMobile.classList.add('hidden');
            if (dropdownIconMobile) dropdownIconMobile.style.transform = 'rotate(0deg)';
            if (searchInputMobile) searchInputMobile.value = item.querySelector('span').textContent;
        });
    });

    if (searchInputMobile) {
        searchInputMobile.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            if (facilityDropdownMobile && !facilityDropdownMobile.classList.contains('hidden')) {
                facilityItemsMobile.forEach(item => {
                    const text = item.querySelector('span').textContent.toLowerCase();
                    item.style.display = text.includes(term) ? 'flex' : 'none';
                });
            }
        });

        searchInputMobile.addEventListener('touchstart', (e) => {
            e.stopPropagation();
        });

        searchInputMobile.addEventListener('focus', () => {
            if (facilityDropdownMobile && dropdownIconMobile) {
                facilityDropdownMobile.classList.remove('hidden');
                dropdownIconMobile.style.transform = 'rotate(180deg)';
            }
        });
    }

    // ==================== CAROUSEL NAVIGATION ====================
    if (prevSlide) {
        addTouchClickListener(prevSlide, function(e) {
            if (dotsContainer) {
                const totalSlides = dotsContainer.children.length;
                const newSlide = currentCarouselSlide === 0 ? totalSlides - 1 : currentCarouselSlide - 1;
                updateCarousel(newSlide);
            }
        });
    }

    if (nextSlide) {
        addTouchClickListener(nextSlide, function(e) {
            if (dotsContainer) {
                const totalSlides = dotsContainer.children.length;
                const newSlide = (currentCarouselSlide + 1) % totalSlides;
                updateCarousel(newSlide);
            }
        });
    }

    if (prevSlideMobile) {
        addTouchClickListener(prevSlideMobile, function(e) {
            if (dotsContainerMobile) {
                const totalSlides = dotsContainerMobile.children.length;
                const newSlide = currentCarouselSlideMobile === 0 ? totalSlides - 1 : currentCarouselSlideMobile - 1;
                updateCarouselMobile(newSlide);
            }
        });
    }

    if (nextSlideMobile) {
        addTouchClickListener(nextSlideMobile, function(e) {
            if (dotsContainerMobile) {
                const totalSlides = dotsContainerMobile.children.length;
                const newSlide = (currentCarouselSlideMobile + 1) % totalSlides;
                updateCarouselMobile(newSlide);
            }
        });
    }

    // ==================== MAP SEARCH ====================
    if (mapSearch) {
        mapSearch.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            const facilityAreas = document.querySelectorAll('.facility-area');

            facilityAreas.forEach(area => {
                const facilityIndex = parseInt(area.getAttribute('data-facility'));
                if (facilityData[facilityIndex]) {
                    const facilityName = facilityData[facilityIndex].title.toLowerCase();

                    if (term && facilityName.includes(term)) {
                        area.style.filter = 'drop-shadow(0 0 30px rgba(74, 222, 128, 0.8))';
                    } else if (term) {
                        area.style.opacity = '0.3';
                    } else {
                        area.style.filter = '';
                        area.style.opacity = '1';
                    }
                }
            });
        });

        mapSearch.addEventListener('touchstart', (e) => {
            e.stopPropagation();
        });
    }

    // ==================== INITIALIZATION ====================
    // Set placeholder text but don't select any facility
    if (searchInput) searchInput.value = 'Select a Facility';
    if (searchInputMobile) searchInputMobile.value = 'Select a Facility';

    // Start default slideshow for both desktop and mobile
    startDefaultSlideshow();
    startDefaultSlideshowMobile();
});


// VICINITY MAP
document.addEventListener('DOMContentLoaded', function() {
    const firstFloorMap  = document.getElementById('interactiveMap');
    const secondFloorMap = document.getElementById('secondFloorMap');
    const tooltip        = document.getElementById('facilityTooltip');
    const svgContainer   = document.getElementById('svgMapContainer');

    if (!firstFloorMap && !secondFloorMap && !svgContainer) {
        console.log('Vicinity map not found on this page');
        return;
    }

    const toggleFloorBtns = document.querySelectorAll('#toggleFloor');
    const floorIndicator  = document.getElementById('floorIndicator');
    const zoomInBtns      = document.querySelectorAll('#zoomIn');
    const zoomOutBtns     = document.querySelectorAll('#zoomOut');
    const resetViewBtns   = document.querySelectorAll('#resetView');
    const facilitySearch  = document.getElementById('facilitySearch');
    const mapSearch       = document.getElementById('mapSearch');

    const imagePreviewOverlay = document.getElementById('imagePreviewOverlay');
    const imagePreviewFull    = document.getElementById('imagePreviewFull');
    const imagePreviewLabel   = document.getElementById('imagePreviewLabel');
    const imagePreviewClose   = document.getElementById('imagePreviewClose');
    const tooltipImageBtn     = document.getElementById('tooltipImageBtn');

    function openLightbox(src, label) {
        if (!imagePreviewOverlay || !imagePreviewFull) return;
        imagePreviewFull.src = src;
        imagePreviewFull.alt = label || '';
        if (imagePreviewLabel) imagePreviewLabel.textContent = label || '';
        imagePreviewOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        if (!imagePreviewOverlay) return;
        imagePreviewOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (imagePreviewClose) {
        imagePreviewClose.addEventListener('click', closeLightbox);
        imagePreviewClose.addEventListener('touchend', (e) => { e.preventDefault(); closeLightbox(); }, { passive: false });
    }

    if (imagePreviewOverlay) {
        imagePreviewOverlay.addEventListener('click', (e) => {
            if (e.target === imagePreviewOverlay) closeLightbox();
        });
    }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLightbox(); });

    let currentFacilityImage = '';
    let currentFacilityName  = '';

    if (tooltipImageBtn) {
        function triggerLightbox() {
            if (currentFacilityImage) openLightbox(currentFacilityImage, currentFacilityName);
        }
        tooltipImageBtn.addEventListener('click', triggerLightbox);
        tooltipImageBtn.addEventListener('touchend', (e) => { e.stopPropagation(); e.preventDefault(); triggerLightbox(); }, { passive: false });
    }

    let currentFloor = 1;
    const DEFAULT_SCALE = 2.2;

    // ══════════════════════════════════════════════════════════════════
    // FACILITY DATA
    // ══════════════════════════════════════════════════════════════════
    const facilityMapData1 = [
        /* 0  */ { name: 'Management Conference Room (Room 115)', location: '1st Floor, Main Building', image: '/images/facilities/room-115.jpg' },
        /* 1  */ { name: 'ITS & NCLA Office (Room 113)',          location: '1st Floor, Main Building', image: '/images/facilities/room-116.jpg' },
        /* 2  */ { name: 'COMLAB 2 (Room 114)',                   location: '1st Floor, Main Building', image: '/images/facilities/room-117.jpg' },
        /* 3  */ { name: 'School Classroom (Room 115-120)',        location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/classroom.jpeg' },
        /* 4  */ { name: 'Guidance Office (Room 122)',            location: '1st Floor, Main Building', image: '/images/facilities/room-119.jpg' },
        /* 5  */ { name: 'CIT Room (Room 126)',                   location: '1st Floor, Main Building', image: '/images/facilities/room-125.jpg' },
        /* 6  */ { name: 'CIT Computer Laboratory (Room 127)',    location: '1st Floor, Main Building', image: '/images/facilities/room-124.jpg' },
        /* 7  */ { name: 'Human Resources',                       location: '1st Floor, Main Building', image: '/images/facilities/room-123.jpg' },
        /* 8  */ { name: 'Accounting Office (Room 102)',          location: '1st Floor, Main Building', image: '/images/facilities/room-109.jpg' },
        /* 9  */ { name: 'Registrars Office (Room 108)',          location: '1st Floor, Main Building', image: '/images/facilities/room-108.jpg' },
        /* 10 */ { name: 'CIT Room (Room 109-107)',               location: '1st Floor, Main Building', image: '/images/facilities/room-107.jpg' },
        /* 11 */ { name: 'ITSA Office (Room 106)',                location: '1st Floor, Main Building', image: '/images/facilities/room-106.jpg' },
        /* 12 */ { name: 'Marketing Office',                      location: '1st Floor, Main Building', image: '/images/facilities/room-101.jpg' },
        /* 13 */ { name: 'OSSA Office',                           location: '1st Floor, Main Building', image: '/images/facilities/room-113.jpg' },
        /* 14 */ { name: 'Library',                               location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/library.jpeg' },
        /* 15 */ { name: 'Multimedia and Communication Dept. Office (Room 131)', location: '1st Floor, Main Building', image: '/images/facilities/room-120.jpg' },
        /* 16 */ { name: 'BED Faculty (Room 136)',                location: '1st Floor, Main Building', image: '/images/facilities/room-102.jpg' },
        /* 17 */ { name: 'Clinic Room (Room 137)',                location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/clinic.png' },
        /* 18 */ { name: 'Canteen',                               location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/canteen.png' },
        /* 19 */ { name: 'Principal Office',                      location: '1st Floor, Main Building', image: '/images/facilities/faculty-hallway.jpg' },
        /* 20 */ { name: 'Restroom',                              location: '1st Floor, Main Building', image: '/images/facilities/room-127.jpg' },
        /* 21 */ { name: 'Sports & Cultural Center',              location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/sports.jpg' },
        /* 22 */ { name: 'Gate 0',                                location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/sports.jpg' },
        /* 23 */ { name: 'Gate 6',                                location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/sports.jpg' },
        /* 24 */ { name: 'Gate 7',                                location: '1st Floor, Main Building', image: '/images/facilities-section/vicinity-map/sports.jpg' },
    ];

    const facilityMapData2 = [
        /* 0  */ { name: 'Chem Lab Stockroom',                     location: '2nd Floor, Main Building', image: '/images/facilities/chem-lab-stockroom.jpg' },
        /* 1  */ { name: 'Restroom',                               location: '2nd Floor, Main Building', image: '/images/facilities/restroom.jpg' },
        /* 2  */ { name: 'Room 205',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-205.jpg' },
        /* 3  */ { name: 'Room 206',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-206.jpg' },
        /* 4  */ { name: 'CIT Faculty (Room 207)',                 location: '2nd Floor, Main Building', image: '/images/facilities/room-207.jpg' },
        /* 5  */ { name: 'Quality Assurance Department (Room 208)',location: '2nd Floor, Main Building', image: '/images/facilities/room-208.jpg' },
        /* 6  */ { name: 'CBHTM Office (Room 219)',                location: '2nd Floor, Main Building', image: '/images/facilities/room-219.jpg' },
        /* 7  */ { name: 'Conference Room (Room 204)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-204.jpg' },
        /* 8  */ { name: 'CBHTM Storage (Room 203)',               location: '2nd Floor, Main Building', image: '/images/facilities/room-203.jpg' },
        /* 9  */ { name: 'HRM Lab 2 (Room 202)',                   location: '2nd Floor, Main Building', image: '/images/facilities/room-202.jpg' },
        /* 10 */ { name: 'HRM Lab 1 (Room 201)',                   location: '2nd Floor, Main Building', image: '/images/facilities/room-201.jpg' },
        /* 11 */ { name: 'BBP Lab (Room 220)',                     location: '2nd Floor, Main Building', image: '/images/facilities/room-220.jpg' },
        /* 12 */ { name: 'Doña Isabel (Room 221)',                 location: '2nd Floor, Main Building', image: '/images/facilities/room-221.jpg' },
        /* 13 */ { name: 'CBHTM Faculty (Room 209)',               location: '2nd Floor, Main Building', image: '/images/facilities/room-209.jpg' },
        /* 14 */ { name: 'Suite Room (Room 218)',                  location: '2nd Floor, Main Building', image: '/images/facilities/room-218.jpg' },
        /* 15 */ { name: 'CBHTM Classroom (Room 211)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-210.jpg' },
        /* 16 */ { name: 'CBHTM Classroom (Room 210)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-210.jpg' },
        /* 17 */ { name: 'CBHTM Classroom (Room 217)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-217.jpg' },
        /* 18 */ { name: 'CBHTM Classroom (Room 216)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-216.jpg' },
        /* 19 */ { name: 'Biology Laboratory (Room 215)',          location: '2nd Floor, Main Building', image: '/images/facilities/room-215.jpg' },
        /* 20 */ { name: 'Room 238',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-238.jpg' },
        /* 21 */ { name: 'Academic Head Office',                   location: '2nd Floor, Main Building', image: '/images/facilities/academic-head.jpg' },
        /* 22 */ { name: 'Room 237',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-237.jpg' },
        /* 23 */ { name: 'Room 236',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-236.jpg' },
        /* 24 */ { name: 'Room 235',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-235.jpg' },
        /* 25 */ { name: 'Room 234',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-234.jpg' },
        /* 26 */ { name: 'Room 233',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-233.jpg' },
        /* 27 */ { name: 'Room 232',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-232.jpg' },
        /* 28 */ { name: 'Room 231',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-231.jpg' },
        /* 29 */ { name: 'Room 229',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-229.jpg' },
        /* 30 */ { name: 'Room 228',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-228.jpg' },
        /* 31 */ { name: 'Room 227',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-227.jpg' },
        /* 32 */ { name: 'Room 226',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-226.jpg' },
        /* 33 */ { name: 'Room 225',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-225.jpg' },
        /* 34 */ { name: 'Room 224',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-224.jpg' },
        /* 35 */ { name: 'Room 223',                               location: '2nd Floor, Main Building', image: '/images/facilities/room-223.jpg' },
        /* 36 */ { name: 'Audio Visual Room (Room 230)',           location: '2nd Floor, Main Building', image: '/images/facilities/room-230.jpg' },
        /* 37 */ { name: 'Physics Laboratory (Room 214)',          location: '2nd Floor, Main Building', image: '/images/facilities/room-214.jpg' },
        /* 38 */ { name: 'Chemistry Laboratory (Room 213)',        location: '2nd Floor, Main Building', image: '/images/facilities/room-213.jpg' },
        /* 39 */ { name: 'CBHTM Classroom (Room 211)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-211.jpg' },
        /* 40 */ { name: 'CBHTM Classroom (Room 212)',             location: '2nd Floor, Main Building', image: '/images/facilities/room-212.jpg' },
        /* 41 */ { name: 'Stock Room',                             location: '2nd Floor, Main Building', image: '/images/facilities/stock-room.jpg' },
        /* 42 */ { name: 'Restroom',                               location: '2nd Floor, Main Building', image: '/images/facilities/restroom.jpg' },
        /* 43 */ { name: 'Staircase A',                            location: '2nd Floor, Main Building', image: '/images/facilities/staircase.jpg' },
        /* 44 */ { name: 'Staircase B',                            location: '2nd Floor, Main Building', image: '/images/facilities/staircase.jpg' },
    ];

    function getFacilityData(index) {
        return currentFloor === 1 ? facilityMapData1[index] : facilityMapData2[index];
    }

    // ══════════════════════════════════════════════════════════════════
    // ROUTES — 1ST FLOOR
    // ══════════════════════════════════════════════════════════════════
    const GATES_F1 = [
        { id: 'gate0', label: 'Gate 0', facilityIndex: 22, cx: 1160,  cy: 2208 },
        { id: 'gate6', label: 'Gate 6', facilityIndex: 24, cx: 10631, cy: 6950 },
        { id: 'gate7', label: 'Gate 7', facilityIndex: 23, cx: 10631, cy: 1334 },
    ];
    const GATE_INDICES_F1 = new Set([22, 23, 24]);

    const ROUTES_F1 = {
        'gate0-1':  [[1160,2208],[2591,2208],[2591,1729]],
        'gate6-1':  [[10715,6950],[10715,3250],[3400,3250],[3400,2200],[2591,2200],[2591,1729]],
        'gate7-1':  [[10715,1334],[10715,3250],[3400,3250],[3400,2200],[2591,2200],[2591,1729]],
        'gate0-2':  [[1160,2208],[3587,2208],[3587,1729]],
        'gate6-2':  [[10715,6950],[10715,3250],[3400,3250],[3400,2200],[3587,2200],[3587,1729]],
        'gate7-2':  [[10715,1334],[10715,3250],[3400,3250],[3400,2200],[3587,2200],[3587,1729]],
        'gate0-4':  [[1160,2208],[6930,2208],[6930,2858],[7236,2858]],
        'gate6-4':  [[10715,6950],[10715,3250],[6930,3250],[6930,2858],[7236,2858]],
        'gate7-4':  [[10715,1334],[10715,3250],[6930,3250],[6930,2858],[7236,2858]],
        'gate0-7':  [[1160,2208],[3400,2200],[3400,2630],[3008,2630]],
        'gate6-7':  [[10715,6950],[10715,3250],[3400,3250],[3400,2630],[3008,2630]],
        'gate7-7':  [[10715,1334],[10715,3250],[3400,3250],[3400,2630],[3008,2630]],
        'gate0-8':  [[1160,2208],[1629,2208],[1629,2808]],
        'gate6-8':  [[10715,6950],[10715,3250],[3400,3250],[3400,2200],[1650,2200],[1650,2700]],
        'gate7-8':  [[10715,1334],[10715,3250],[3400,3250],[3400,2200],[1650,2200],[1650,2700]],
        'gate0-9':  [[1160,2208],[3400,2200],[3400,3410],[2414,3410]],
        'gate6-9':  [[10715,6950],[10715,3250],[3400,3250],[3400,3410],[2414,3410]],
        'gate7-9':  [[10715,1334],[10715,3250],[3400,3250],[3400,3410],[2414,3410]],
        'gate0-10': [[1160,2208],[2744,2208],[2744,3140],[3700,3140],[3700,4663],[2433,4663]],
        'gate6-10': [[10631,6950],[1160,6950],[1160,2208],[2744,2208],[2744,3140],[3700,3140],[3700,4663],[2433,4663]],
        'gate7-10': [[10631,1334],[1160,1334],[1160,2208],[2744,2208],[2744,3140],[3700,3140],[3700,4663],[2433,4663]],
        'gate0-11': [[1160,2208],[3400,2200],[3400,3410],[2854,3410],[2854,5123],[2433,5123]],
        'gate6-11': [[10715,6950],[10715,3250],[3400,3250],[3400,3410],[2854,3410],[2854,5123],[2433,5123]],
        'gate7-11': [[10715,1334],[10715,3250],[3400,3250],[3400,3410],[2854,3410],[2854,5123],[2433,5123]],
        'gate0-12': [[1160,2208],[3400,2200],[3400,3410],[3224,3410],[3224,3722]],
        'gate6-12': [[10715,6950],[10715,3250],[3400,3250],[3400,3410],[3224,3410],[3224,3722]],
        'gate7-12': [[10715,1334],[10715,3250],[3400,3250],[3400,3410],[3224,3410],[3224,3722]],
        'gate0-13': [[1160,2208],[3400,2200],[3400,3410],[3474,3410],[3474,3722]],
        'gate6-13': [[10715,6950],[10715,3250],[3474,3250],[3474,3722]],
        'gate7-13': [[10715,1334],[10715,3250],[3474,3250],[3474,3722]],
        'gate0-14': [[1160,2208],[3400,2200],[3400,3410],[3650,3410],[3650,4726],[3277,4726]],
        'gate6-14': [[10715,6950],[10715,3250],[3650,3250],[3650,3410],[3650,4726],[3277,4726]],
        'gate7-14': [[10715,1334],[10715,3250],[3650,3250],[3650,3410],[3650,4726],[3277,4726]],
        'gate0-15': [[1160,2208],[3400,2200],[3400,3410],[3950,3410],[3950,5311],[4433,5311]],
        'gate6-15': [[10715,6950],[10715,3250],[3950,3250],[3950,3410],[3950,5311],[4433,5311]],
        'gate7-15': [[10715,1334],[10715,3250],[3950,3250],[3950,3410],[3950,5311],[4433,5311]],
        'gate0-16': [[1160,2208],[6930,2208],[6930,3250],[6456,3250],[6456,3697]],
        'gate6-16': [[10715,6950],[10715,3250],[6456,3250],[6456,3697]],
        'gate7-16': [[10715,1334],[10715,3250],[6456,3250],[6456,3697]],
        'gate0-17': [[1160,2208],[6930,2208],[6930,3250],[7598,3250],[7598,3697]],
        'gate6-17': [[10715,6950],[10715,3250],[7598,3250],[7598,3697]],
        'gate7-17': [[10715,1334],[10715,3250],[7598,3250],[7598,3697]],
        'gate0-18': [[1160,2208],[6930,2208],[6930,3250],[9200,3250],[9200,3697]],
        'gate6-18': [[10715,6950],[10715,3250],[9200,3250],[9200,3697]],
        'gate7-18': [[10715,1334],[10715,3250],[9200,3250],[9200,3697]],
        'gate0-19': [[1160,2208],[3400,2200],[3400,3250],[10715,3250],[10715,6334],[10212,6334]],
        'gate6-19': [[10715,6950],[10715,6334],[10212,6334]],
        'gate7-19': [[10715,1334],[10715,6334],[10212,6334]],
        'gate0-21': [[1160,2208],[6930,2208],[6930,3250],[9072,3250],[9072,2265]],
        'gate6-21': [[10715,6950],[10715,3250],[9072,3250],[9072,2265]],
        'gate7-21': [[10715,1334],[10715,3250],[9072,3250],[9072,2265]],
    };

    // ══════════════════════════════════════════════════════════════════
    // ROUTES — 2ND FLOOR
    // ══════════════════════════════════════════════════════════════════
    const GATES_F2 = [
        { id: 'stairA', label: 'Staircase A', facilityIndex: 43, cx: 2050, cy: 1220 },
        { id: 'stairB', label: 'Staircase B', facilityIndex: 44, cx: 2112, cy: 3608 },
    ];
    const GATE_INDICES_F2 = new Set([43, 44]);

    const ROUTES_F2 = {
        'stairA-4':  [[2050,1220],[2350,1220],[2350,800],[1584,800],[1584,355]],
        'stairB-4':  [[2112,3608],[2112,2600],[2350,2600],[2350,800],[1584,800],[1584,355]],
        'stairA-5':  [[2050,1220],[2350,1220],[2350,800],[2184,800],[2184,355]],
        'stairB-5':  [[2112,3608],[2112,2600],[2350,2600],[2350,800],[2184,800],[2184,355]],
        'stairA-6':  [[2050,1220],[2350,1220],[2350,2884],[2768,2884]],
        'stairB-6':  [[2112,3608],[2112,2884],[2768,2884]],
        'stairA-7':  [[2050,1220],[2350,1220],[2350,1929],[2042,1929]],
        'stairB-7':  [[2112,3608],[2112,2600],[2350,2600],[2350,1929],[2042,1929]],
        'stairA-12': [[2050,1220],[2350,1220],[2350,3760],[2150,3760],[2150,4583],[2679,4583]],
        'stairB-12': [[2112,3608],[2112,3300],[2350,3300],[2350,3760],[2150,3760],[2150,4583],[2679,4583]],
        'stairA-13': [[2050,1220],[2939,1220],[2939,448]],
        'stairB-13': [[2112,3608],[2112,2600],[2350,2600],[2350,1220],[2939,1220],[2939,448]],
        'stairA-14': [[2050,1220],[2050,1901],[2922,1901]],
        'stairB-14': [[2112,3608],[2112,2390],[2050,2390],[2050,1901],[2922,1901]],
        'stairA-21': [[2050,1220],[2050,2390],[6840,2390],[6840,2929]],
        'stairB-21': [[2112,3608],[2112,2390],[6840,2390],[6840,2929]],
        'stairA-36': [[2050,1220],[2050,2390],[11608,2390],[11608,6399],[11192,6399]],
        'stairB-36': [[2112,3608],[2112,2390],[11608,2390],[11608,6399],[11192,6399]],
    };

    function getGates()       { return currentFloor === 1 ? GATES_F1        : GATES_F2; }
    function getGateIndices() { return currentFloor === 1 ? GATE_INDICES_F1 : GATE_INDICES_F2; }
    function getRoutes()      { return currentFloor === 1 ? ROUTES_F1       : ROUTES_F2; }
    function getSvgEl()       { return currentFloor === 1 ? firstFloorMap   : secondFloorMap; }

    // ══════════════════════════════════════════════════════════════════
    // ROUTE DRAW / CLEAR
    // ══════════════════════════════════════════════════════════════════
    function getOrCreateRouteLayer(svgEl) {
        let layer = svgEl.getElementById('routeLayer');
        if (!layer) {
            layer = document.createElementNS('http://www.w3.org/2000/svg', 'g');
            layer.setAttribute('id', 'routeLayer');
            svgEl.appendChild(layer);
        }
        return layer;
    }

    function clearRoute() {
        [firstFloorMap, secondFloorMap].forEach(svgEl => {
            if (!svgEl) return;
            const layer = svgEl.getElementById('routeLayer');
            if (layer) layer.innerHTML = '';
        });
    }

    function drawRoute(waypoints, gateLabel, destLabel) {
        if (!waypoints || waypoints.length < 2) return;
        const svgEl = getSvgEl();
        if (!svgEl) return;
        const layer = getOrCreateRouteLayer(svgEl);
        layer.innerHTML = '';
        const ns = 'http://www.w3.org/2000/svg';
        const d  = waypoints.map((pt, i) => `${i === 0 ? 'M' : 'L'}${pt[0]},${pt[1]}`).join(' ');
        const defs = document.createElementNS(ns, 'defs');
        defs.innerHTML = `
            <marker id="routeArrow" markerWidth="120" markerHeight="84"
                    refX="110" refY="42" orient="auto" markerUnits="userSpaceOnUse">
                <polygon points="0 0, 120 42, 0 84" fill="#00C2FF"/>
            </marker>
            <filter id="routeGlow" x="-20%" y="-20%" width="140%" height="140%">
                <feGaussianBlur stdDeviation="20" result="blur"/>
                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
            <filter id="lblShadow">
                <feDropShadow dx="0" dy="0" stdDeviation="30" flood-color="#000" flood-opacity="0.85"/>
            </filter>`;
        layer.appendChild(defs);
        const shadow = document.createElementNS(ns, 'path');
        shadow.setAttribute('d', d); shadow.setAttribute('fill', 'none');
        shadow.setAttribute('stroke', '#001E5B'); shadow.setAttribute('stroke-width', '90');
        shadow.setAttribute('stroke-linecap', 'round'); shadow.setAttribute('stroke-linejoin', 'round');
        shadow.setAttribute('opacity', '0.35');
        layer.appendChild(shadow);
        const path = document.createElementNS(ns, 'path');
        path.setAttribute('d', d); path.setAttribute('fill', 'none');
        path.setAttribute('stroke', '#00C2FF'); path.setAttribute('stroke-width', '30');
        path.setAttribute('stroke-linecap', 'round'); path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('stroke-dasharray', '100 55');
        path.setAttribute('marker-end', 'url(#routeArrow)');
        path.setAttribute('filter', 'url(#routeGlow)');
        const anim = document.createElementNS(ns, 'animate');
        anim.setAttribute('attributeName', 'stroke-dashoffset');
        anim.setAttribute('from', '0'); anim.setAttribute('to', '-310');
        anim.setAttribute('dur', '1.3s'); anim.setAttribute('repeatCount', 'indefinite');
        path.appendChild(anim);
        layer.appendChild(path);
        function addPin(cx, cy, color, label) {
            const ring = document.createElementNS(ns, 'circle');
            ring.setAttribute('cx', cx); ring.setAttribute('cy', cy);
            ring.setAttribute('r', '60'); ring.setAttribute('fill', 'none');
            ring.setAttribute('stroke', color); ring.setAttribute('stroke-width', '22');
            ring.setAttribute('opacity', '0.7');
            ring.innerHTML = `
                <animate attributeName="r"       values="60;160;60"  dur="1.8s" repeatCount="indefinite"/>
                <animate attributeName="opacity" values="0.7;0;0.7"  dur="1.8s" repeatCount="indefinite"/>`;
            layer.appendChild(ring);
            const dot = document.createElementNS(ns, 'circle');
            dot.setAttribute('cx', cx); dot.setAttribute('cy', cy);
            dot.setAttribute('r', '58'); dot.setAttribute('fill', color);
            dot.setAttribute('stroke', 'white'); dot.setAttribute('stroke-width', '20');
            layer.appendChild(dot);
            const txt = document.createElementNS(ns, 'text');
            txt.setAttribute('x', cx); txt.setAttribute('y', String(cy - 100));
            txt.setAttribute('text-anchor', 'middle'); txt.setAttribute('font-size', '68');
            txt.setAttribute('font-weight', '800'); txt.setAttribute('fill', color);
            txt.setAttribute('filter', 'url(#lblShadow)');
            txt.textContent = label;
            layer.appendChild(txt);
        }
        const start = waypoints[0], end = waypoints[waypoints.length - 1];
        addPin(start[0], start[1], '#58FF1B', '📍 ' + gateLabel);
        addPin(end[0],   end[1],   '#FF3B3B', '🏁 ' + destLabel);
    }

    // ══════════════════════════════════════════════════════════════════
    // ROUTE BUTTON INJECTION
    // ══════════════════════════════════════════════════════════════════
    function injectRouteButton(facilityIndex) {
        if (!tooltip) return;
        const old = tooltip.querySelector('.route-ui');
        if (old) old.remove();
        if (getGateIndices().has(facilityIndex)) return;
        const gates     = getGates();
        const routes    = getRoutes();
        const available = gates.filter(g => routes[`${g.id}-${facilityIndex}`]);
        const ui = document.createElement('div');
        ui.className = 'route-ui';
        ui.style.cssText = 'margin-top:8px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.12);';
        const btnLabel = currentFloor === 1 ? 'Get Route From Gate' : 'Get Route From Staircase';
        if (available.length === 0) {
            ui.innerHTML = `<div style="color:rgba(255,255,255,0.35);font-size:11px;text-align:center;padding:4px 0;letter-spacing:0.04em;">🗺️ Route guidance coming soon</div>`;
            tooltip.appendChild(ui);
            return;
        }
        ui.innerHTML = `
            <div style="font-size:10px;color:rgba(255,255,255,0.5);font-weight:700;letter-spacing:0.09em;text-transform:uppercase;margin-bottom:6px;">🧭 ${btnLabel}</div>
            <div class="route-gate-btns" style="display:flex;gap:5px;flex-wrap:wrap;">
                ${available.map(g => `<button class="route-gate-btn" data-gate="${g.id}"
                    style="flex:1;min-width:62px;padding:6px 10px;border-radius:8px;background:rgba(88,255,27,0.1);color:#58FF1B;border:1.5px solid rgba(88,255,27,0.35);font-size:12px;font-weight:700;cursor:pointer;transition:background .15s,box-shadow .15s;white-space:nowrap;">${g.label}</button>`).join('')}
                <button class="route-clear-btn" style="padding:6px 11px;border-radius:8px;background:rgba(255,59,59,0.1);color:#FF6B6B;border:1.5px solid rgba(255,59,59,0.3);font-size:13px;font-weight:700;cursor:pointer;transition:background .15s;">✕</button>
            </div>
            <div class="route-status" style="display:none;margin-top:6px;padding:5px 9px;border-radius:7px;background:rgba(0,194,255,0.1);border:1px solid rgba(0,194,255,0.3);color:#00C2FF;font-size:11px;font-weight:600;line-height:1.4;"></div>`;
        const content = document.getElementById('tooltipContent');
        if (content) content.appendChild(ui);
        else tooltip.appendChild(ui);
        ui.querySelectorAll('.route-gate-btn').forEach(btn => {
            btn.addEventListener('mouseenter', () => { if (!btn.classList.contains('route-active')) btn.style.background = 'rgba(88,255,27,0.22)'; });
            btn.addEventListener('mouseleave', () => { if (!btn.classList.contains('route-active')) btn.style.background = 'rgba(88,255,27,0.1)'; });
            function activate() {
                const gateId   = btn.dataset.gate;
                const key      = `${gateId}-${facilityIndex}`;
                const gate     = getGates().find(g => g.id === gateId);
                const fd       = getFacilityData(facilityIndex);
                const destName = fd ? fd.name.replace(/\s*\(.*?\)/, '') : 'Destination';
                ui.querySelectorAll('.route-gate-btn').forEach(b => {
                    b.classList.remove('route-active');
                    b.style.background = 'rgba(88,255,27,0.1)';
                    b.style.boxShadow = ''; b.style.borderColor = 'rgba(88,255,27,0.35)';
                });
                btn.classList.add('route-active');
                btn.style.background  = 'rgba(88,255,27,0.3)';
                btn.style.boxShadow   = '0 0 18px rgba(88,255,27,0.55)';
                btn.style.borderColor = '#58FF1B';
                clearRoute();
                const wp = getRoutes()[key];
                if (wp) drawRoute(wp, gate.label, destName);
                const status = ui.querySelector('.route-status');
                status.style.display = 'block';
                status.textContent   = `Showing route from ${gate.label} to ${destName}`;
            }
            btn.addEventListener('click',    (e) => { e.stopPropagation(); activate(); });
            btn.addEventListener('touchend', (e) => { e.stopPropagation(); e.preventDefault(); activate(); }, { passive: false });
        });
        const clearBtn = ui.querySelector('.route-clear-btn');
        clearBtn.addEventListener('mouseenter', () => clearBtn.style.background = 'rgba(255,59,59,0.22)');
        clearBtn.addEventListener('mouseleave', () => clearBtn.style.background = 'rgba(255,59,59,0.1)');
        function doClear() {
            clearRoute();
            ui.querySelectorAll('.route-gate-btn').forEach(b => {
                b.classList.remove('route-active');
                b.style.background = 'rgba(88,255,27,0.1)';
                b.style.boxShadow = ''; b.style.borderColor = 'rgba(88,255,27,0.35)';
            });
            const status = ui.querySelector('.route-status');
            if (status) status.style.display = 'none';
        }
        clearBtn.addEventListener('click',    (e) => { e.stopPropagation(); doClear(); });
        clearBtn.addEventListener('touchend', (e) => { e.stopPropagation(); e.preventDefault(); doClear(); }, { passive: false });
    }

    // ══════════════════════════════════════════════════════════════════
    // PAN & ZOOM
    // ══════════════════════════════════════════════════════════════════
    let isPanning        = false;
    let didDrag          = false;
    let startPoint       = { x: 0, y: 0 };
    let currentTransform = { x: 0, y: 0, scale: DEFAULT_SCALE };
    const minScale = 0.3, maxScale = 6, zoomStep = 1.15;

    function updateTransform() {
        const activeMap = currentFloor === 1 ? firstFloorMap : secondFloorMap;
        if (!activeMap) return;
        activeMap.style.transform       = `translate(calc(-50% + ${currentTransform.x}px), calc(-50% + ${currentTransform.y}px)) scale(${currentTransform.scale})`;
        activeMap.style.transformOrigin = 'center center';
    }
    updateTransform();

    // ══════════════════════════════════════════════════════════════════
    // TOOLTIP STATE
    // ══════════════════════════════════════════════════════════════════
    let isPinned = false;

    // Clear all search highlight classes and reset every search input value
    function clearSearch() {
        document.querySelectorAll('.facility-area').forEach(a => a.classList.remove('facility-matched', 'facility-dimmed'));
        [
            document.getElementById('facilitySearch'),
            document.getElementById('mapSearch'),
            document.getElementById('facilitySearchMobile'),
        ].forEach(el => { if (el) el.value = ''; });
    }

    function unpinTooltip() {
        isPinned = false;
        clearRoute();
        const emptyState = document.getElementById('tooltipEmptyState');
        const content    = document.getElementById('tooltipContent');
        if (emptyState) emptyState.classList.remove('hidden');
        if (content)    { content.classList.add('hidden'); content.style.display = 'none'; }
    }

    // ══════════════════════════════════════════════════════════════════
    // FLOOR SWITCHING
    // ══════════════════════════════════════════════════════════════════
    function switchFloor(floor) {
        currentFloor = floor;
        if (floor === 1) {
            if (firstFloorMap)  { firstFloorMap.classList.remove('hidden'); firstFloorMap.style.opacity = '1'; }
            if (secondFloorMap) { secondFloorMap.style.opacity = '0'; setTimeout(() => secondFloorMap.classList.add('hidden'), 300); }
            if (floorIndicator) floorIndicator.textContent = '1st Floor';
        } else {
            if (secondFloorMap) { secondFloorMap.classList.remove('hidden'); void secondFloorMap.offsetHeight; secondFloorMap.style.opacity = '1'; }
            if (firstFloorMap)  { firstFloorMap.style.opacity = '0'; setTimeout(() => firstFloorMap.classList.add('hidden'), 300); }
            if (floorIndicator) floorIndicator.textContent = '2nd Floor';
        }
        currentTransform = { x: 0, y: 0, scale: DEFAULT_SCALE };
        if (firstFloorMap)  firstFloorMap.style.transform  = '';
        if (secondFloorMap) secondFloorMap.style.transform = '';
        if (svgContainer)   { svgContainer.scrollTop = 0; svgContainer.scrollLeft = 0; }
        updateTransform();
        clearRoute();
        clearSearch();
        unpinTooltip();
        initializeFacilityAreas();
    }

    // ══════════════════════════════════════════════════════════════════
    // MAP CONTROL LISTENERS
    // ══════════════════════════════════════════════════════════════════
    function addMapControlListenerAll(nodeList, action) {
        nodeList.forEach(el => {
            if (!el) return;
            el.addEventListener('click',    (e) => { e.stopPropagation(); action(); });
            el.addEventListener('touchend', (e) => { e.stopPropagation(); e.preventDefault(); action(); }, { passive: false });
        });
    }

    addMapControlListenerAll(toggleFloorBtns, () => switchFloor(currentFloor === 1 ? 2 : 1));
    addMapControlListenerAll(zoomInBtns,  () => { if (currentTransform.scale < maxScale) { currentTransform.scale = Math.min(currentTransform.scale * zoomStep, maxScale); updateTransform(); } });
    addMapControlListenerAll(zoomOutBtns, () => { if (currentTransform.scale > minScale) { currentTransform.scale = Math.max(currentTransform.scale / zoomStep, minScale); updateTransform(); } });
    addMapControlListenerAll(resetViewBtns, () => { currentTransform = { x: 0, y: 0, scale: DEFAULT_SCALE }; updateTransform(); if (svgContainer) { svgContainer.scrollTop = 0; svgContainer.scrollLeft = 0; } });

    // ── Mouse pan ─────────────────────────────────────────────────────
    if (svgContainer) {
        svgContainer.addEventListener('mousedown', (e) => {
            if (e.target.closest('.facility-area')) return;
            if (e.target.closest('#facilityTooltip')) return;
            if (e.target.closest('#toggleFloor, #zoomIn, #zoomOut, #resetView')) return;
            if (e.target.closest('#mapSearch, #facilitySearch, #facilitySearchMobile')) return;
            isPanning  = true; didDrag = false;
            startPoint = { x: e.clientX - currentTransform.x, y: e.clientY - currentTransform.y };
            svgContainer.classList.add('panning');
        });

        svgContainer.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta    = e.deltaY > 0 ? (1 / zoomStep) : zoomStep;
            const newScale = currentTransform.scale * delta;
            if (newScale >= minScale && newScale <= maxScale) {
                const rect    = svgContainer.getBoundingClientRect();
                const cx      = rect.width / 2, cy = rect.height / 2;
                const offsetX = (e.clientX - rect.left) - cx - currentTransform.x;
                const offsetY = (e.clientY - rect.top)  - cy - currentTransform.y;
                currentTransform.x -= offsetX * (delta - 1);
                currentTransform.y -= offsetY * (delta - 1);
                currentTransform.scale = newScale;
                updateTransform();
            }
        }, { passive: false });
    }

    document.addEventListener('mousemove', (e) => {
        if (!isPanning) return;
        e.preventDefault(); didDrag = true;
        currentTransform.x = e.clientX - startPoint.x;
        currentTransform.y = e.clientY - startPoint.y;
        updateTransform();
    });

    document.addEventListener('mouseup', () => {
        isPanning = false;
        if (svgContainer) svgContainer.classList.remove('panning');
    });

    // ── Touch pan + pinch ─────────────────────────────────────────────
    let lastPinchDistance = null;
    let didTouchDrag      = false;
    let touchStartX       = 0;
    let touchStartY       = 0;
    const DRAG_THRESHOLD  = 8;

    function getTouchDistance(touches) {
        const dx = touches[0].clientX - touches[1].clientX;
        const dy = touches[0].clientY - touches[1].clientY;
        return Math.sqrt(dx * dx + dy * dy);
    }

    function blurAllSearchInputs() {
        ['facilitySearch', 'mapSearch', 'facilitySearchMobile'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.blur();
        });
    }

    if (svgContainer) {
        svgContainer.addEventListener('touchstart', (e) => {
            if (e.target.closest('.facility-area')) return;
            if (e.target.closest('#facilityTooltip')) return;
            if (e.target.closest('#toggleFloor, #zoomIn, #zoomOut, #resetView')) return;
            if (e.target.closest('#mapSearch, #facilitySearch, #facilitySearchMobile')) return;
            blurAllSearchInputs(); // dismiss keyboard when touching the map
            e.preventDefault();
            if (e.touches.length === 1) {
                isPanning    = true;
                didTouchDrag = false;
                touchStartX  = e.touches[0].clientX;
                touchStartY  = e.touches[0].clientY;
                startPoint   = { x: e.touches[0].clientX - currentTransform.x, y: e.touches[0].clientY - currentTransform.y };
            } else if (e.touches.length === 2) {
                isPanning         = false;
                lastPinchDistance = getTouchDistance(e.touches);
            }
        }, { passive: false });

        svgContainer.addEventListener('touchmove', (e) => {
            if (e.target.closest('#toggleFloor, #zoomIn, #zoomOut, #resetView')) return;
            if (e.target.closest('#facilityTooltip')) return;
            if (!isPanning && e.touches.length === 1) return;
            e.preventDefault();
            if (e.touches.length === 1 && isPanning) {
                const dx = e.touches[0].clientX - touchStartX;
                const dy = e.touches[0].clientY - touchStartY;
                if (Math.sqrt(dx * dx + dy * dy) > DRAG_THRESHOLD) didTouchDrag = true;
                currentTransform.x = e.touches[0].clientX - startPoint.x;
                currentTransform.y = e.touches[0].clientY - startPoint.y;
                updateTransform();
            } else if (e.touches.length === 2 && lastPinchDistance !== null) {
                didTouchDrag = true;
                const newDist     = getTouchDistance(e.touches);
                const scaleFactor = newDist / lastPinchDistance;
                const newScale    = Math.min(maxScale, Math.max(minScale, currentTransform.scale * scaleFactor));
                const midX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
                const midY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
                const rect = svgContainer.getBoundingClientRect();
                const x = midX - rect.left, y = midY - rect.top;
                currentTransform.x = x - (x - currentTransform.x) * (newScale / currentTransform.scale);
                currentTransform.y = y - (y - currentTransform.y) * (newScale / currentTransform.scale);
                currentTransform.scale = newScale;
                lastPinchDistance = newDist;
                updateTransform();
            }
        }, { passive: false });

        svgContainer.addEventListener('touchend', (e) => {
            if (e.touches.length < 2) lastPinchDistance = null;
            if (e.touches.length === 0) isPanning = false;
        }, { passive: true });
    }

    // ══════════════════════════════════════════════════════════════════
    // SEARCH
    // ══════════════════════════════════════════════════════════════════
    function handleSearch(searchTerm) {
        searchTerm = searchTerm.toLowerCase().trim();
        const areas = document.querySelectorAll(`.facility-area[data-floor="${currentFloor}"]`);
        if (searchTerm === '') { areas.forEach(a => a.classList.remove('facility-matched', 'facility-dimmed')); return; }
        areas.forEach((area) => {
            const idx = parseInt(area.getAttribute('data-facility'));
            const fd  = getFacilityData(idx);
            area.classList.remove('facility-matched', 'facility-dimmed');
            if (!fd) { area.classList.add('facility-dimmed'); return; }
            `${fd.name} ${fd.location}`.toLowerCase().includes(searchTerm)
                ? area.classList.add('facility-matched')
                : area.classList.add('facility-dimmed');
        });
    }

    // ── Search listeners (desktop + map modal + mobile) ───────────────
    if (facilitySearch)  facilitySearch.addEventListener('input',  (e) => handleSearch(e.target.value));

    // FIX: mapSearch — stop all pointer/touch events from bubbling up
    // so the svgContainer's touch-action:none doesn't swallow the input
    if (mapSearch) {
        mapSearch.addEventListener('input',      (e) => handleSearch(e.target.value));
        mapSearch.addEventListener('click',      (e) => e.stopPropagation());
        mapSearch.addEventListener('mousedown',  (e) => e.stopPropagation());
        mapSearch.addEventListener('touchstart', (e) => e.stopPropagation(), { passive: true });
        mapSearch.addEventListener('touchend',   (e) => { e.stopPropagation(); }, { passive: true });
    }

    // Also protect the entire search wrapper row in the modal from being
    // intercepted by the svgContainer pan/zoom listeners
    const mapSearchWrapper = document.getElementById('mapSearch')?.closest('.relative');
    if (mapSearchWrapper) {
        mapSearchWrapper.addEventListener('mousedown',  (e) => e.stopPropagation());
        mapSearchWrapper.addEventListener('touchstart', (e) => e.stopPropagation(), { passive: true });
        mapSearchWrapper.addEventListener('touchend',   (e) => e.stopPropagation(),   { passive: true });
    }

    // FIX 1: Wire up the mobile search input
    const facilitySearchMobile = document.getElementById('facilitySearchMobile');
    if (facilitySearchMobile) {
        facilitySearchMobile.addEventListener('input',      (e) => handleSearch(e.target.value));
        facilitySearchMobile.addEventListener('click',      (e) => e.stopPropagation());
        facilitySearchMobile.addEventListener('mousedown',  (e) => e.stopPropagation());
        facilitySearchMobile.addEventListener('touchstart', (e) => e.stopPropagation(), { passive: true });
        facilitySearchMobile.addEventListener('touchend',   (e) => { e.stopPropagation(); }, { passive: true });
    }

    // ══════════════════════════════════════════════════════════════════
    // FACILITY AREAS
    // ══════════════════════════════════════════════════════════════════
    function initializeFacilityAreas() {
        const areas = document.querySelectorAll(`.facility-area[data-floor="${currentFloor}"]`);
        areas.forEach((area) => {
            const clone = area.cloneNode(true);
            area.parentNode.replaceChild(clone, area);
        });

        document.querySelectorAll(`.facility-area[data-floor="${currentFloor}"]`).forEach((area) => {
            const facilityIndex = parseInt(area.getAttribute('data-facility'));
            const fd = getFacilityData(facilityIndex);
            if (!fd || !tooltip) return;

            function populateTooltip() {
                const tooltipTitle    = document.getElementById('tooltipTitle');
                const tooltipImage    = document.getElementById('tooltipImage');
                const tooltipLocation = document.getElementById('tooltipLocation');
                const emptyState      = document.getElementById('tooltipEmptyState');
                const content         = document.getElementById('tooltipContent');
                if (tooltipTitle)    tooltipTitle.textContent    = fd.name;
                if (tooltipLocation) tooltipLocation.textContent = fd.location;
                if (tooltipImage)    { tooltipImage.src = fd.image; tooltipImage.alt = fd.name; }
                currentFacilityImage = fd.image;
                currentFacilityName  = fd.name;
                if (emptyState) emptyState.classList.add('hidden');
                if (content)    { content.classList.remove('hidden'); content.style.display = 'flex'; }
                injectRouteButton(facilityIndex);
            }

            area.addEventListener('mouseenter', () => { if (!isPinned) populateTooltip(); });
            area.addEventListener('mouseleave', () => { if (!isPinned) unpinTooltip(); });
            area.addEventListener('click', (e) => {
                e.stopPropagation();
                if (isPinned && tooltip.dataset.pinnedIndex === String(facilityIndex)) { unpinTooltip(); return; }
                populateTooltip();
                tooltip.dataset.pinnedIndex = String(facilityIndex);
                isPinned = true;
            });

            let touchStartedOnThisArea = false;

            area.addEventListener('touchstart', (e) => {
                touchStartedOnThisArea = true;
                touchStartX  = e.touches[0].clientX;
                touchStartY  = e.touches[0].clientY;
                didTouchDrag = false;
                isPanning    = false;
                blurAllSearchInputs(); // dismiss keyboard when tapping a room
            }, { passive: true });

            area.addEventListener('touchend', (e) => {
                if (!touchStartedOnThisArea) return;
                touchStartedOnThisArea = false;
                if (didTouchDrag) return;
                e.stopPropagation();
                e.preventDefault();
                if (isPinned && tooltip.dataset.pinnedIndex === String(facilityIndex)) {
                    unpinTooltip();
                    return;
                }
                populateTooltip();
                tooltip.dataset.pinnedIndex = String(facilityIndex);
                isPinned = true;
            }, { passive: false });
        });
    }

    // ── Desktop: click on empty map area to unpin ─────────────────────
    document.addEventListener('click', (e) => {
        if (didDrag) { didDrag = false; return; }
        if (!isPinned) return;
        if (tooltip && tooltip.contains(e.target)) return;
        if (e.target.closest('.facility-area')) return;
        unpinTooltip();
    });

    // FIX 2: Mobile — tap on empty map area (non-facility) to unpin
    if (svgContainer) {
        svgContainer.addEventListener('touchend', (e) => {
            if (didTouchDrag) return;
            if (!isPinned) return;
            if (e.target.closest('.facility-area')) return;
            if (tooltip && tooltip.contains(e.target)) return;
            unpinTooltip();
        }, { passive: true });
    }

    initializeFacilityAreas();
});
//END VICINITY MAP


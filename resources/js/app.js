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
        }, 10000); // 5 seconds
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
    // Map elements
    const firstFloorMap = document.getElementById('interactiveMap');
    const secondFloorMap = document.getElementById('secondFloorMap');
    const tooltip = document.getElementById('facilityTooltip');
    const svgContainer = document.getElementById('svgMapContainer');

    // ⭐ EXIT EARLY if map elements don't exist on this page
    if (!firstFloorMap && !secondFloorMap && !svgContainer) {
        console.log('Vicinity map not found on this page');
        return;
    }

    // Controls
    const toggleFloorBtn = document.getElementById('toggleFloor');
    const floorIndicator = document.getElementById('floorIndicator');
    const zoomInBtn = document.getElementById('zoomIn');
    const zoomOutBtn = document.getElementById('zoomOut');
    const resetViewBtn = document.getElementById('resetView');

    // Search inputs
    const facilitySearch = document.getElementById('facilitySearch');
    const mapSearch = document.getElementById('mapSearch');

    // Current floor state
    let currentFloor = 1;

    // Facility data for both floors
    const facilityMapData = [
        // Floor 1 facilities (0-24)
        {
            name: 'Management Conference Room (Room 115)',
            description: 'Dedicated classroom for junior high school students, equipped with modern learning tools and comfortable seating arrangements.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-115.jpg'
        },
        {
            name: 'ITS & NCLA Office (Room 113)',
            description: 'Spacious classroom designed for interactive junior high school education with multimedia capabilities.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-116.jpg'
        },
        {
            name: 'COMLAB 2 (Room 114)',
            description: 'Well-lit classroom environment fostering collaborative learning for junior high school students.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-117.jpg'
        },
        {
            name: 'SCHOOL CLASSROOM (Room 115-120)',
            description: 'Modern classroom space with ergonomic furniture and advanced teaching aids for junior high school.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/vicinity-map/classroom.jpeg'
        },
        {
            name: 'Guidance Office (Room 122)',
            description: 'Comfortable learning environment equipped with essential educational resources for junior high students.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-119.jpg'
        },
        {
            name: 'CIT Room (Room 126)',
            description: 'Versatile classroom designed to accommodate various teaching methods and learning styles.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-125.jpg'
        },
        {
            name: 'CIT Computer Laboratory (Room 127)',
            description: 'Bright and welcoming classroom space optimized for student engagement and academic success.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-124.jpg'
        },
        {
            name: 'Human Resources',
            description: 'Well-equipped educational space promoting active learning and student participation.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-123.jpg'
        },
        {
            name: 'Accounting Office (Room 102)',
            description: 'Administrative support office providing assistance and coordination for school operations.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-109.jpg'
        },
        {
            name: 'Registrars Office (Room 108)',
            description: 'Information and Communication Technology hub managing digital infrastructure and technical support.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-108.jpg'
        },
        {
            name: 'CIT Room (Room 109-107)',
            description: 'General administrative office space for staff and faculty coordination.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-107.jpg'
        },
        {
            name: 'ITSA Office (Room 106)',
            description: 'Presidential office serving as the central administrative command center.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-106.jpg'
        },
        {
            name: 'Marketing Office',
            description: 'Multi-purpose venue suitable for events, gatherings, and special school activities.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-101.jpg'
        },
        {
            name: 'OSSA Office',
            description: 'Professional office space for administrative meetings and consultations.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-113.jpg'
        },
        {
            name: 'Library',
            description: 'Comfort room facilities maintained to high hygiene standards for student and staff use.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/vicinity-map/library.jpeg'
        },
        {
            name: 'Multimedia and Communication Dept. Office (Room 131)',
            description: 'Advanced classroom equipped for senior high school academic programs and specialized subjects.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-120.jpg'
        },
        {
            name: 'BED Faculty (Room 136)',
            description: 'Finance and accounting department managing school fiscal operations and budgeting.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-102.jpg'
        },
        {
            name: 'Clinic Room (Room 137)',
            description: 'Dedicated space for faculty meetings, collaboration, and professional development.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/vicinity-map/clinic.png'
        },
        {
            name: 'Canteen',
            description: 'Staff lounge and work area providing a comfortable environment for school personnel.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/vicinity-map/canteen.png'
        },
        {
            name: 'Principal Office',
            description: 'Additional faculty gathering space facilitating communication and teamwork.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/faculty-hallway.jpg'
        },
        {
            name: 'Restroom',
            description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
            location: '1st Floor, Main Building',
            image: '/images/facilities/room-127.jpg'
        },
        {
            name: 'Sports & Cultural Center',
            description: 'Multi-purpose sports and cultural facility for athletics and events.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/vicinity-map/sports.jpg'
        },
        {
            name: 'Storage Room',
            description: 'Secure storage facility for equipment and supplies.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/new-gym.png'
        },
        {
            name: 'Entrance/Exit',
            description: 'Main entrance and exit points for building access.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/new-gym.png'
        },
        {
            name: 'Fire Exit',
            description: 'Emergency exit for fire safety compliance.',
            location: '1st Floor, Main Building',
            image: '/images/facilities-section/new-gym.png'
        },

        // Floor 2 facilities (25-74)
        {
            name: 'CAS Faculty (Room 201)',
            description: 'College of Arts and Sciences faculty workspace with modern amenities.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-201.jpg'
        },
        {
            name: 'CAS Room (Room 202)',
            description: 'Classroom for College of Arts and Sciences students.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-202.jpg'
        },
        {
            name: 'CAS Room (Room 203)',
            description: 'Additional CAS classroom space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-203.jpg'
        },
        {
            name: 'Room 204',
            description: 'Multi-purpose classroom.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-204.jpg'
        },
        {
            name: 'Room 205',
            description: 'Standard classroom facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-205.jpg'
        },
        {
            name: 'Room 206',
            description: 'Educational space for various programs.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-206.jpg'
        },
        {
            name: 'Room 207',
            description: 'Classroom with multimedia capabilities.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-207.jpg'
        },
        {
            name: 'Room 208',
            description: 'Modern learning environment.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-208.jpg'
        },
        {
            name: 'Room 209',
            description: 'Spacious classroom for group activities.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-209.jpg'
        },
        {
            name: 'CAS Dean (Room 210)',
            description: 'Office of the College of Arts and Sciences Dean.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-210.jpg'
        },
        {
            name: 'Room 211',
            description: 'Academic classroom space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-211.jpg'
        },
        {
            name: 'Room 212',
            description: 'Teaching and learning space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-212.jpg'
        },
        {
            name: 'Room 213',
            description: 'Classroom facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-213.jpg'
        },
        {
            name: 'Room 214',
            description: 'Educational classroom.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-214.jpg'
        },
        {
            name: 'Room 215',
            description: 'Multi-purpose room.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-215.jpg'
        },
        {
            name: 'Room 216',
            description: 'Academic space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-216.jpg'
        },
        {
            name: 'Room 217',
            description: 'Classroom facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-217.jpg'
        },
        {
            name: 'Room 218',
            description: 'Teaching space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-218.jpg'
        },
        {
            name: 'Room 219',
            description: 'Learning environment.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-219.jpg'
        },
        {
            name: 'Room 220',
            description: 'Office space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-220.jpg'
        },
        {
            name: 'Room 221',
            description: 'Administrative office.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-221.jpg'
        },
        {
            name: 'Room 222',
            description: 'Support office.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-222.jpg'
        },
        {
            name: 'Room 223',
            description: 'Classroom space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-223.jpg'
        },
        {
            name: 'Room 224',
            description: 'Academic room.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-224.jpg'
        },
        {
            name: 'Room 225',
            description: 'Learning space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-225.jpg'
        },
        {
            name: 'Room 226',
            description: 'Teaching facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-226.jpg'
        },
        {
            name: 'Room 227',
            description: 'Multi-purpose area.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-227.jpg'
        },
        {
            name: 'Room 228',
            description: 'Educational space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-228.jpg'
        },
        {
            name: 'Room 229',
            description: 'Classroom facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-229.jpg'
        },
        {
            name: 'Room 230',
            description: 'Learning environment.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-230.jpg'
        },
        {
            name: 'Room 231',
            description: 'Academic classroom.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-231.jpg'
        },
        {
            name: 'Room 232',
            description: 'Teaching space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-232.jpg'
        },
        {
            name: 'Room 233',
            description: 'Educational facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-233.jpg'
        },
        {
            name: 'Room 234',
            description: 'Classroom area.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-234.jpg'
        },
        {
            name: 'Room 235',
            description: 'Learning space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-235.jpg'
        },
        {
            name: 'CTE Faculty (Room 236)',
            description: 'College of Teacher Education faculty room.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-236.jpg'
        },
        {
            name: 'Room 237',
            description: 'Academic space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-237.jpg'
        },
        {
            name: 'CITE Dean (Room 238)',
            description: 'Office of the College of Information Technology Education Dean.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-238.jpg'
        },
        {
            name: 'Room 239',
            description: 'Classroom facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-239.jpg'
        },
        {
            name: 'Room 240',
            description: 'Teaching room.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-240.jpg'
        },
        {
            name: 'Room 241',
            description: 'Educational space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-241.jpg'
        },
        {
            name: 'Vice Principal (Room 242)',
            description: 'Vice Principal\'s administrative office.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-242.jpg'
        },
        {
            name: 'Room 243',
            description: 'Academic classroom.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-243.jpg'
        },
        {
            name: 'Room 244',
            description: 'Learning environment.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-244.jpg'
        },
        {
            name: 'Room 245',
            description: 'Teaching space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-245.jpg'
        },
        {
            name: 'Room 246',
            description: 'Classroom facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-246.jpg'
        },
        {
            name: 'Room 247',
            description: 'Educational room.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-247.jpg'
        },
        {
            name: 'Room 248',
            description: 'Academic space.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-248.jpg'
        },
        {
            name: 'Room 249',
            description: 'Multi-purpose classroom.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/room-249.jpg'
        },
        {
            name: 'Restroom (2nd Floor)',
            description: 'Clean restroom facilities.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/restroom.jpg'
        },
        {
            name: 'Canteen (2nd Floor)',
            description: 'Dining area and food service.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/canteen.jpg'
        },
        {
            name: 'Sports & Cultural Center',
            description: 'Athletic and cultural activities center.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/sports-center.jpg'
        },
        {
            name: 'Storage (2nd Floor)',
            description: 'Storage facility.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/storage.jpg'
        },
        {
            name: 'Exit (2nd Floor)',
            description: 'Emergency exit.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/exit.jpg'
        },
        {
            name: 'Fire Exit (2nd Floor)',
            description: 'Fire safety exit.',
            location: '2nd Floor, Main Building',
            image: '/images/facilities/fire-exit.jpg'
        }
    ];

    // ── PAN & ZOOM STATE ────────────────────────────────────────────
    let isPanning = false;
    let startPoint = { x: 0, y: 0 };
    let currentTransform = { x: 0, y: 0, scale: 1 };
    const minScale = 0.5;
    const maxScale = 3;

    function updateTransform() {
        const activeMap = currentFloor === 1 ? firstFloorMap : secondFloorMap;
        if (activeMap) {
            if (currentTransform.scale !== 1 || currentTransform.x !== 0 || currentTransform.y !== 0) {
                activeMap.style.transform = `translate(calc(-50% + ${currentTransform.x}px), calc(-50% + ${currentTransform.y}px)) scale(${currentTransform.scale})`;
                activeMap.style.transformOrigin = 'center center';
            } else {
                activeMap.style.transform = '';
            }
        }
    }

    // ── FLOOR SWITCHING ─────────────────────────────────────────────
    function switchFloor(floor) {
        currentFloor = floor;

        if (floor === 1) {
            if (firstFloorMap) {
                firstFloorMap.classList.remove('hidden');
                firstFloorMap.style.opacity = '1';
            }
            if (secondFloorMap) {
                secondFloorMap.style.opacity = '0';
                setTimeout(() => secondFloorMap.classList.add('hidden'), 300);
            }
            if (floorIndicator) floorIndicator.textContent = '1st Floor';
        } else {
            if (secondFloorMap) {
                secondFloorMap.classList.remove('hidden');
                void secondFloorMap.offsetHeight;
                secondFloorMap.style.opacity = '1';
            }
            if (firstFloorMap) {
                firstFloorMap.style.opacity = '0';
                setTimeout(() => firstFloorMap.classList.add('hidden'), 300);
            }
            if (floorIndicator) floorIndicator.textContent = '2nd Floor';
        }

        // Reset transform when switching floors
        currentTransform = { x: 0, y: 0, scale: 1 };
        if (firstFloorMap) firstFloorMap.style.transform = '';
        if (secondFloorMap) secondFloorMap.style.transform = '';
        if (svgContainer) {
            svgContainer.scrollTop = 0;
            svgContainer.scrollLeft = 0;
        }

        initializeFacilityAreas();
    }

    // ── HELPER: attach action to both click AND touchend ────────────
    // Fixes mobile controls being swallowed by the pan container's
    // passive:false touchmove + e.preventDefault() combo.
    function addMapControlListener(element, action) {
        if (!element) return;

        element.addEventListener('click', (e) => {
            e.stopPropagation();
            action();
        });

        element.addEventListener('touchend', (e) => {
            e.stopPropagation();  // prevent pan handler from receiving this touch
            e.preventDefault();  // suppress delayed synthetic click
            action();
        }, { passive: false });
    }

    // ── FLOOR TOGGLE BUTTON ─────────────────────────────────────────
    addMapControlListener(toggleFloorBtn, () => {
        switchFloor(currentFloor === 1 ? 2 : 1);
    });

    // ── ZOOM IN BUTTON ──────────────────────────────────────────────
    addMapControlListener(zoomInBtn, () => {
        if (currentTransform.scale < maxScale) {
            currentTransform.scale = Math.min(currentTransform.scale * 1.2, maxScale);
            updateTransform();
        }
    });

    // ── ZOOM OUT BUTTON ─────────────────────────────────────────────
    addMapControlListener(zoomOutBtn, () => {
        if (currentTransform.scale > minScale) {
            currentTransform.scale = Math.max(currentTransform.scale / 1.2, minScale);
            updateTransform();
        }
    });

    // ── RESET VIEW BUTTON ───────────────────────────────────────────
    addMapControlListener(resetViewBtn, () => {
        currentTransform = { x: 0, y: 0, scale: 1 };
        const activeMap = currentFloor === 1 ? firstFloorMap : secondFloorMap;
        if (activeMap) activeMap.style.transform = '';
        if (svgContainer) {
            svgContainer.scrollTop = 0;
            svgContainer.scrollLeft = 0;
        }
    });

    // ── MOUSE: PAN ──────────────────────────────────────────────────
    if (svgContainer) {
        svgContainer.addEventListener('mousedown', (e) => {
            if (e.target.closest('.facility-area')) return;
            if (e.target.closest('#toggleFloor, #zoomIn, #zoomOut, #resetView')) return;
            isPanning = true;
            startPoint = { x: e.clientX - currentTransform.x, y: e.clientY - currentTransform.y };
            svgContainer.classList.add('panning');
        });

        // ── MOUSE: WHEEL ZOOM ───────────────────────────────────────
        svgContainer.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = e.deltaY > 0 ? 0.9 : 1.1;
            const newScale = currentTransform.scale * delta;

            if (newScale >= minScale && newScale <= maxScale) {
                const rect = svgContainer.getBoundingClientRect();

                // Cursor position relative to the container center
                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;

                // Offset of cursor from the current transformed center
                const offsetX = mouseX - cx - currentTransform.x;
                const offsetY = mouseY - cy - currentTransform.y;

                // Adjust translation so the point under cursor stays fixed
                currentTransform.x -= offsetX * (delta - 1);
                currentTransform.y -= offsetY * (delta - 1);
                currentTransform.scale = newScale;
                updateTransform();
            }
        }, { passive: false });
    }

    document.addEventListener('mousemove', (e) => {
        if (!isPanning) return;
        e.preventDefault();
        currentTransform.x = e.clientX - startPoint.x;
        currentTransform.y = e.clientY - startPoint.y;
        updateTransform();
    });

    document.addEventListener('mouseup', () => {
        isPanning = false;
        if (svgContainer) svgContainer.classList.remove('panning');
    });

    // ── TOUCH: PAN + PINCH-TO-ZOOM ──────────────────────────────────
    let lastPinchDistance = null;

    function getTouchDistance(touches) {
        const dx = touches[0].clientX - touches[1].clientX;
        const dy = touches[0].clientY - touches[1].clientY;
        return Math.sqrt(dx * dx + dy * dy);
    }

    if (svgContainer) {
        svgContainer.addEventListener('touchstart', (e) => {
            // Let facility areas and control buttons handle their own touches
            if (e.target.closest('.facility-area')) return;
            if (e.target.closest('#toggleFloor, #zoomIn, #zoomOut, #resetView')) return;

            if (e.touches.length === 1) {
                isPanning = true;
                startPoint = {
                    x: e.touches[0].clientX - currentTransform.x,
                    y: e.touches[0].clientY - currentTransform.y
                };
            } else if (e.touches.length === 2) {
                isPanning = false;
                lastPinchDistance = getTouchDistance(e.touches);
            }
        }, { passive: true });

        svgContainer.addEventListener('touchmove', (e) => {
            // Don't interfere with control buttons
            if (e.target.closest('#toggleFloor, #zoomIn, #zoomOut, #resetView')) return;

            e.preventDefault(); // stops the page from scrolling while panning the map

            if (e.touches.length === 1 && isPanning) {
                currentTransform.x = e.touches[0].clientX - startPoint.x;
                currentTransform.y = e.touches[0].clientY - startPoint.y;
                updateTransform();

            } else if (e.touches.length === 2 && lastPinchDistance !== null) {
                const newDist = getTouchDistance(e.touches);
                const scaleFactor = newDist / lastPinchDistance;
                const newScale = Math.min(maxScale, Math.max(minScale, currentTransform.scale * scaleFactor));

                // Zoom centered on the midpoint between both fingers
                const midX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
                const midY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
                const rect = svgContainer.getBoundingClientRect();
                const x = midX - rect.left;
                const y = midY - rect.top;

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

    // ── SEARCH ──────────────────────────────────────────────────────
    function handleSearch(searchTerm) {
        searchTerm = searchTerm.toLowerCase().trim();
        const facilityAreas = document.querySelectorAll(`.facility-area[data-floor="${currentFloor}"]`);

        if (searchTerm === '') {
            facilityAreas.forEach(area => {
                area.classList.remove('facility-matched', 'facility-dimmed');
            });
            return;
        }

        facilityAreas.forEach((area) => {
            const facilityIndex = parseInt(area.getAttribute('data-facility'));
            const facilityData = facilityMapData[facilityIndex];

            area.classList.remove('facility-matched', 'facility-dimmed');

            if (!facilityData) {
                area.classList.add('facility-dimmed');
                return;
            }

            const searchableText = `${facilityData.name} ${facilityData.description} ${facilityData.location}`.toLowerCase();
            if (searchableText.includes(searchTerm)) {
                area.classList.add('facility-matched');
            } else {
                area.classList.add('facility-dimmed');
            }
        });
    }

    if (facilitySearch) {
        facilitySearch.addEventListener('input', (e) => handleSearch(e.target.value));
    }
    if (mapSearch) {
        mapSearch.addEventListener('input', (e) => handleSearch(e.target.value));
    }

    // ── FACILITY AREAS: TOOLTIPS + CLICKS ───────────────────────────
    function initializeFacilityAreas() {
        const facilityAreas = document.querySelectorAll(`.facility-area[data-floor="${currentFloor}"]`);

        // Remove old event listeners by cloning and replacing
        facilityAreas.forEach((area) => {
            const newArea = area.cloneNode(true);
            area.parentNode.replaceChild(newArea, area);
        });

        // Re-query after replacement
        const newFacilityAreas = document.querySelectorAll(`.facility-area[data-floor="${currentFloor}"]`);

        newFacilityAreas.forEach((area) => {
            const facilityIndex = parseInt(area.getAttribute('data-facility'));
            const facilityData = facilityMapData[facilityIndex];

            if (!facilityData || !tooltip) return;

            // Helper to populate tooltip content
            function showTooltip() {
                const tooltipTitle = document.getElementById('tooltipTitle');
                const tooltipImage = document.getElementById('tooltipImage');
                const tooltipDescription = document.getElementById('tooltipDescription');
                const tooltipLocation = document.getElementById('tooltipLocation');

                if (tooltipTitle) tooltipTitle.textContent = facilityData.name;
                if (tooltipImage) {
                    tooltipImage.src = facilityData.image;
                    tooltipImage.alt = facilityData.name;
                }
                if (tooltipDescription) tooltipDescription.textContent = facilityData.description;
                if (tooltipLocation) tooltipLocation.textContent = facilityData.location;

                tooltip.classList.remove('hidden');
            }

            // ── MOUSE EVENTS ──
            area.addEventListener('mouseenter', showTooltip);

            area.addEventListener('mousemove', (e) => {
                const tooltipRect = tooltip.getBoundingClientRect();
                let left = e.clientX + 20;
                let top = e.clientY - tooltipRect.height / 2;

                if (left + tooltipRect.width > window.innerWidth) left = e.clientX - tooltipRect.width - 20;
                if (top < 0) top = 10;
                if (top + tooltipRect.height > window.innerHeight) top = window.innerHeight - tooltipRect.height - 10;

                tooltip.style.left = `${left}px`;
                tooltip.style.top = `${top}px`;
            });

            area.addEventListener('mouseleave', () => {
                tooltip.classList.add('hidden');
            });

            // ── TOUCH EVENTS ──
            let touchTooltipTimer = null;

            area.addEventListener('touchstart', (e) => {
                e.stopPropagation(); // prevent map pan from firing

                showTooltip();

                // Position tooltip above the tapped element
                const rect = area.getBoundingClientRect();
                const tooltipRect = tooltip.getBoundingClientRect();
                let left = Math.max(8, Math.min(rect.left, window.innerWidth - tooltipRect.width - 8));
                let top = rect.top - tooltipRect.height - 10;
                if (top < 8) top = rect.bottom + 10; // flip below if not enough room above

                tooltip.style.left = `${left}px`;
                tooltip.style.top = `${top}px`;

                // Auto-hide after 2 seconds
                clearTimeout(touchTooltipTimer);
                touchTooltipTimer = setTimeout(() => tooltip.classList.add('hidden'), 2000);
            }, { passive: true });

            area.addEventListener('touchend', () => {
                // Short delay so the tooltip is visible before the click fires
                clearTimeout(touchTooltipTimer);
                touchTooltipTimer = setTimeout(() => tooltip.classList.add('hidden'), 1500);
            }, { passive: true });

            // ── CLICK (works on both desktop and mobile) ──
            area.addEventListener('click', () => {
                if (window.changeFacility) {
                    window.changeFacility(facilityIndex);
                    const mapModal = document.getElementById('mapModal');
                    if (mapModal && !mapModal.classList.contains('hidden')) {
                        if (window.closeMapModal) window.closeMapModal();
                    }
                }
            });
        });
    }

    // Initialize on load
    initializeFacilityAreas();
});

//END VICINITY MAP

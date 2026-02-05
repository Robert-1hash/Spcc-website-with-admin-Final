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
    
    // Shared elements
    const mapModal = document.getElementById('mapModal');
    const closeMapBtn = document.getElementById('closeMapBtn');
    const mapModalContent = document.getElementById('mapModalContent');
    const mapSearch = document.getElementById('mapSearch');

    let currentSlide = 0;
    let currentCarouselSlide = 0;
    let currentSelectedImage = 0;
    let currentFacilityIndex = 0;
    
    // Mobile state
    let currentCarouselSlideMobile = 0;
    let currentSelectedImageMobile = 0;
    let currentFacilityIndexMobile = 0;

    const facilityData = [
        {
            title: 'CULTURAL AND SPORTS CENTER',
            description: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat',
            images: [
                '/images/facilities-section/new-gym.png',
                '/images/facilities-section/new-gym2.png',
                '/images/facilities/gym-3.jpg',
                '/images/facilities/gym-4.jpg',
                '/images/facilities/gym-5.jpg',
                '/images/facilities/gym-6.jpg',
                '/images/facilities/gym-7.jpg',
                '/images/facilities/gym-8.jpg',
                '/images/facilities/gym-9.jpg'
            ]
        },
        {
            title: 'CANTEEN',
            description: 'A modern dining facility offering nutritious meals and refreshments for students and staff. Features comfortable seating and a clean, welcoming environment.',
            images: [
                '/images/facilities-section/canteen.png',
                '/images/facilities/canteen-2.jpg',
                '/images/facilities/canteen-3.jpg',
                '/images/facilities/canteen-4.jpg',
                '/images/facilities/canteen-5.jpg',
                '/images/facilities/canteen-6.jpg',
                '/images/facilities/canteen-7.jpg',
                '/images/facilities/canteen-8.jpg',
                '/images/facilities/canteen-9.jpg'
            ]
        },
        {
            title: "PRINCIPAL'S OFFICE",
            description: 'The administrative hub of the school where leadership decisions are made. A professional space designed for meetings, consultations, and school management.',
            images: [
                '/images/facilities/principal-1.jpg',
                '/images/facilities/principal-2.jpg',
                '/images/facilities/principal-3.jpg',
                '/images/facilities/principal-4.jpg',
                '/images/facilities/principal-5.jpg',
                '/images/facilities/principal-6.jpg',
                '/images/facilities/principal-7.jpg',
                '/images/facilities/principal-8.jpg',
                '/images/facilities/principal-9.jpg'
            ]
        },
        {
            title: 'AUDIO VISUAL ROOM',
            description: 'State-of-the-art multimedia facility equipped with modern audio and visual technology for presentations, lectures, and interactive learning experiences.',
            images: [
                '/images/facilities/avr-1.jpg',
                '/images/facilities/avr-2.jpg',
                '/images/facilities/avr-3.jpg',
                '/images/facilities/avr-4.jpg',
                '/images/facilities/avr-5.jpg',
                '/images/facilities/avr-6.jpg',
                '/images/facilities/avr-7.jpg',
                '/images/facilities/avr-8.jpg',
                '/images/facilities/avr-9.jpg'
            ]
        },
        {
            title: 'BAHAY NI SHE',
            description: 'A dedicated facility space designed for special programs and activities. Provides a comfortable and functional environment for various school initiatives.',
            images: [
                '/images/facilities/she-1.jpg',
                '/images/facilities/she-2.jpg',
                '/images/facilities/she-3.jpg',
                '/images/facilities/she-4.jpg',
                '/images/facilities/she-5.jpg',
                '/images/facilities/she-6.jpg',
                '/images/facilities/she-7.jpg',
                '/images/facilities/she-8.jpg',
                '/images/facilities/she-9.jpg'
            ]
        },
        {
            title: 'BAHAY NI BRIX',
            description: 'A multipurpose facility supporting various educational and extracurricular activities. Designed to accommodate different learning and engagement opportunities.',
            images: [
                '/images/facilities/brix-1.jpg',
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
            title: 'BAHAY NI BERT',
            description: 'A versatile space equipped for diverse educational purposes. Features flexible arrangements to support different teaching and learning activities.',
            images: [
                '/images/facilities/bert-1.jpg',
                '/images/facilities/bert-2.jpg',
                '/images/facilities/bert-3.jpg',
                '/images/facilities/bert-4.jpg',
                '/images/facilities/bert-5.jpg',
                '/images/facilities/bert-6.jpg',
                '/images/facilities/bert-7.jpg',
                '/images/facilities/bert-8.jpg',
                '/images/facilities/bert-9.jpg'
            ]
        }
    ];

    // ==================== MODAL FUNCTIONS ====================
    let scrollPosition = 0;
    
    function openMapModal() {
        if (!mapModal) return;
        
        // Save current scroll position
        scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
        
        mapModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        document.body.style.position = 'fixed';
        document.body.style.width = '100%';
        document.body.style.top = `-${scrollPosition}px`;
        
        requestAnimationFrame(() => {
            mapModal.classList.remove('opacity-0');
            setTimeout(() => {
                if (mapModalContent) {
                    mapModalContent.classList.remove('scale-95', 'opacity-0');
                    mapModalContent.classList.add('scale-100', 'opacity-100');
                }
            }, 50);
        });
    }

    function closeMapModal() {
        if (!mapModal || !mapModalContent) return;
        
        mapModalContent.classList.remove('scale-100', 'opacity-100');
        mapModalContent.classList.add('scale-95', 'opacity-0');
        mapModal.classList.add('opacity-0');
        
        setTimeout(() => {
            mapModal.classList.add('hidden');
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.width = '';
            document.body.style.top = '';
            
            // Restore scroll position
            window.scrollTo(0, scrollPosition);
        }, 300);
    }

    // Make closeMapModal available globally for SVG map
    window.closeMapModal = closeMapModal;

    // Desktop location button
    if (locationBtn) {
        locationBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            openMapModal();
        });
    }

    // Mobile location button
    if (locationBtnMobile) {
        let touchStartY = 0;
        let touchEndY = 0;
        
        locationBtnMobile.addEventListener('touchstart', function(e) {
            touchStartY = e.touches[0].clientY;
        }, { passive: true });
        
        locationBtnMobile.addEventListener('touchend', function(e) {
            touchEndY = e.changedTouches[0].clientY;
            // Only trigger if it's a tap (not a scroll)
            if (Math.abs(touchEndY - touchStartY) < 10) {
                e.preventDefault();
                openMapModal();
            }
        });
        
        // Fallback for desktop testing
        locationBtnMobile.addEventListener('click', function(e) {
            e.preventDefault();
            openMapModal();
        });
    }

    // Close button
    if (closeMapBtn) {
        let touchStartY = 0;
        let touchEndY = 0;
        
        closeMapBtn.addEventListener('touchstart', function(e) {
            touchStartY = e.touches[0].clientY;
        }, { passive: true });
        
        closeMapBtn.addEventListener('touchend', function(e) {
            touchEndY = e.changedTouches[0].clientY;
            if (Math.abs(touchEndY - touchStartY) < 10) {
                e.preventDefault();
                closeMapModal();
            }
        });
        
        closeMapBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeMapModal();
        });
    }

    // Modal backdrop
    if (mapModal) {
        mapModal.addEventListener('click', (e) => {
            if (e.target === mapModal) {
                closeMapModal();
            }
        });
        mapModal.addEventListener('touchend', (e) => {
            if (e.target === mapModal) {
                e.preventDefault();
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
        const totalSlides = Math.ceil(images.length / 3);

        carouselTrack.innerHTML = '';
        dotsContainer.innerHTML = '';

        for (let i = 0; i < totalSlides; i++) {
            const slide = document.createElement('div');
            slide.className = 'carousel-slide min-w-full flex gap-4';

            for (let j = 0; j < 3; j++) {
                const imgIndex = i * 3 + j;
                if (imgIndex < images.length) {
                    const isFirst = imgIndex === 0;
                    const wrapper = document.createElement('div');
                    wrapper.className = `carousel-image-wrapper flex-1 aspect-video rounded-lg overflow-hidden border-4 ${isFirst ? 'border-white' : 'border-transparent opacity-50 grayscale'} cursor-pointer transition-all duration-300`;
                    wrapper.setAttribute('data-img-index', imgIndex);

                    const img = document.createElement('img');
                    img.src = images[imgIndex];
                    img.alt = `${facility.title} ${imgIndex + 1}`;
                    img.className = 'w-full h-full object-cover';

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
            img.addEventListener('click', function(e) {
                e.preventDefault();
                const imgIndex = parseInt(this.getAttribute('data-img-index'));
                selectCarouselImage(imgIndex);
            });
            img.addEventListener('touchend', function(e) {
                e.preventDefault();
                const imgIndex = parseInt(this.getAttribute('data-img-index'));
                selectCarouselImage(imgIndex);
            });
        });
    }

    function attachDotListeners() {
        const carouselDots = document.querySelectorAll('.carousel-dot');
        carouselDots.forEach(dot => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                const slideIndex = parseInt(dot.dataset.slide);
                updateCarousel(slideIndex);
            });
            dot.addEventListener('touchend', (e) => {
                e.preventDefault();
                const slideIndex = parseInt(dot.dataset.slide);
                updateCarousel(slideIndex);
            });
        });
    }

    function changeFacility(index) {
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

    // Make changeFacility available globally for SVG map
    window.changeFacility = changeFacility;

    function updateCarousel(slideIndex) {
        if (!carouselTrack) return;
        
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
        const carouselImages = document.querySelectorAll('.carousel-image-wrapper');

        carouselImages.forEach(img => {
            img.classList.remove('border-white', 'opacity-100');
            img.classList.add('border-transparent', 'opacity-50', 'grayscale');
        });

        const selectedImg = document.querySelector(`[data-img-index="${imgIndex}"]`);
        if (selectedImg) {
            selectedImg.classList.remove('border-transparent', 'opacity-50', 'grayscale');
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
            img.addEventListener('click', function(e) {
                e.preventDefault();
                const imgIndex = parseInt(this.getAttribute('data-mobile-img-index'));
                selectCarouselImageMobile(imgIndex);
            });
            img.addEventListener('touchend', function(e) {
                e.preventDefault();
                const imgIndex = parseInt(this.getAttribute('data-mobile-img-index'));
                selectCarouselImageMobile(imgIndex);
            });
        });
    }

    function attachDotListenersMobile() {
        const dots = dotsContainerMobile.querySelectorAll('div');
        dots.forEach(dot => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                const slideIndex = parseInt(dot.dataset.mobileSlide);
                updateCarouselMobile(slideIndex);
            });
            dot.addEventListener('touchend', (e) => {
                e.preventDefault();
                const slideIndex = parseInt(dot.dataset.mobileSlide);
                updateCarouselMobile(slideIndex);
            });
        });
    }

    function changeFacilityMobile(index) {
        currentFacilityIndexMobile = index;
        if (facilityTitleMobile) facilityTitleMobile.textContent = facilityData[index].title;
        if (facilityDescriptionMobile) facilityDescriptionMobile.textContent = facilityData[index].description;

        facilityItemsMobile.forEach((item, i) => {
            item.classList.remove('bg-white/5');
            if (i === index) item.classList.add('bg-white/5');
        });

        loadFacilityCarouselMobile(index);
    }

    // Make changeFacilityMobile available globally
    window.changeFacilityMobile = changeFacilityMobile;

    function updateCarouselMobile(slideIndex) {
        if (!carouselTrackMobile) return;
        
        const slideWidth = 104; // 96px width + 8px gap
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
        const toggleDropdown = (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isHidden = facilityDropdown.classList.contains('hidden');
            if (isHidden) {
                facilityDropdown.classList.remove('hidden');
                dropdownIcon.style.transform = 'rotate(180deg)';
            } else {
                facilityDropdown.classList.add('hidden');
                dropdownIcon.style.transform = 'rotate(0deg)';
            }
        };

        dropdownToggle.addEventListener('click', toggleDropdown);
    }

    // Close desktop dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (searchInput && facilityDropdown && dropdownIcon) {
            const container = searchInput.closest('.relative');
            if (container && !container.contains(e.target)) {
                facilityDropdown.classList.add('hidden');
                dropdownIcon.style.transform = 'rotate(0deg)';
            }
        }
    });

    // Desktop facility items
    facilityItems.forEach((item, index) => {
        const selectFacility = (e) => {
            e.preventDefault();
            changeFacility(index);
            if (facilityDropdown) facilityDropdown.classList.add('hidden');
            if (dropdownIcon) dropdownIcon.style.transform = 'rotate(0deg)';
            if (searchInput) searchInput.value = item.querySelector('span').textContent;
        };

        item.addEventListener('click', selectFacility);
        item.addEventListener('touchend', selectFacility);
    });

    // Desktop search input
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
        let touchStartY = 0;
        let touchEndY = 0;
        
        dropdownToggleMobile.addEventListener('touchstart', function(e) {
            touchStartY = e.touches[0].clientY;
        }, { passive: true });
        
        dropdownToggleMobile.addEventListener('touchend', function(e) {
            touchEndY = e.changedTouches[0].clientY;
            if (Math.abs(touchEndY - touchStartY) < 10) {
                e.preventDefault();
                e.stopPropagation();
                const isHidden = facilityDropdownMobile.classList.contains('hidden');
                if (isHidden) {
                    facilityDropdownMobile.classList.remove('hidden');
                    dropdownIconMobile.style.transform = 'rotate(180deg)';
                } else {
                    facilityDropdownMobile.classList.add('hidden');
                    dropdownIconMobile.style.transform = 'rotate(0deg)';
                }
            }
        });
        
        // Fallback for desktop
        dropdownToggleMobile.addEventListener('click', function(e) {
            e.preventDefault();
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

    // Close mobile dropdown when clicking outside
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

    // Mobile facility items
    facilityItemsMobile.forEach((item, index) => {
        const selectFacilityMobile = (e) => {
            e.preventDefault();
            changeFacilityMobile(index);
            if (facilityDropdownMobile) facilityDropdownMobile.classList.add('hidden');
            if (dropdownIconMobile) dropdownIconMobile.style.transform = 'rotate(0deg)';
            if (searchInputMobile) searchInputMobile.value = item.querySelector('span').textContent;
        };

        item.addEventListener('click', selectFacilityMobile);
        item.addEventListener('touchend', selectFacilityMobile);
    });

    // Mobile search input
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
    // Desktop
    if (prevSlide) {
        const prevHandler = (e) => {
            e.preventDefault();
            if (dotsContainer) {
                const totalSlides = dotsContainer.children.length;
                const newSlide = currentCarouselSlide === 0 ? totalSlides - 1 : currentCarouselSlide - 1;
                updateCarousel(newSlide);
            }
        };
        prevSlide.addEventListener('click', prevHandler);
        prevSlide.addEventListener('touchend', prevHandler);
    }

    if (nextSlide) {
        const nextHandler = (e) => {
            e.preventDefault();
            if (dotsContainer) {
                const totalSlides = dotsContainer.children.length;
                const newSlide = (currentCarouselSlide + 1) % totalSlides;
                updateCarousel(newSlide);
            }
        };
        nextSlide.addEventListener('click', nextHandler);
        nextSlide.addEventListener('touchend', nextHandler);
    }

    // Mobile
    if (prevSlideMobile) {
        const prevHandlerMobile = (e) => {
            e.preventDefault();
            if (dotsContainerMobile) {
                const totalSlides = dotsContainerMobile.children.length;
                const newSlide = currentCarouselSlideMobile === 0 ? totalSlides - 1 : currentCarouselSlideMobile - 1;
                updateCarouselMobile(newSlide);
            }
        };
        prevSlideMobile.addEventListener('click', prevHandlerMobile);
        prevSlideMobile.addEventListener('touchend', prevHandlerMobile);
    }

    if (nextSlideMobile) {
        const nextHandlerMobile = (e) => {
            e.preventDefault();
            if (dotsContainerMobile) {
                const totalSlides = dotsContainerMobile.children.length;
                const newSlide = (currentCarouselSlideMobile + 1) % totalSlides;
                updateCarouselMobile(newSlide);
            }
        };
        nextSlideMobile.addEventListener('click', nextHandlerMobile);
        nextSlideMobile.addEventListener('touchend', nextHandlerMobile);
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
    // Load desktop carousel if elements exist
    if (carouselTrack && dotsContainer) {
        loadFacilityCarousel(0);
    }

    // Load mobile carousel if elements exist
    if (carouselTrackMobile && dotsContainerMobile) {
        loadFacilityCarouselMobile(0);
    }
});
//END CAMPUS FACILITIES

// VICINITY MAP
document.addEventListener('DOMContentLoaded', function() {
    const svg = document.getElementById('interactiveMap');
    const tooltip = document.getElementById('facilityTooltip');
    const facilityAreas = document.querySelectorAll('.facility-area');
    const svgContainer = document.getElementById('svgMapContainer');
    const zoomInBtn = document.getElementById('zoomIn');
    const zoomOutBtn = document.getElementById('zoomOut');
    const resetViewBtn = document.getElementById('resetView');

    // Get both search inputs (one in main view, one in modal)
    const facilitySearch = document.getElementById('facilitySearch');
    const mapSearch = document.getElementById('mapSearch');

    // Facility data matching your existing facility system
    const facilityMapData = [
    // 0
    {
        name: 'Management Conference Room (Room 115)',
        description: 'Dedicated classroom for junior high school students, equipped with modern learning tools and comfortable seating arrangements.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-115.jpg'
    },
    // 1
    {
        name: 'ITS & NCLA Office (Room 113)',
        description: 'Spacious classroom designed for interactive junior high school education with multimedia capabilities.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-116.jpg'
    },
    // 2
    {
        name: 'COMLAB 2 (Room 114)',
        description: 'Well-lit classroom environment fostering collaborative learning for junior high school students.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-117.jpg'
    },
    // 3
    {
        name: 'SCHOOL CLASSROOM (Room 115-120)',
        description: 'Modern classroom space with ergonomic furniture and advanced teaching aids for junior high school.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-118.jpg'
    },
    // 4
    {
        name: 'Guidance Office (Room 122)',
        description: 'Comfortable learning environment equipped with essential educational resources for junior high students.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-119.jpg'
    },
    // 5
    {
        name: 'CIT Room (Room 126)',
        description: 'Versatile classroom designed to accommodate various teaching methods and learning styles.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-125.jpg'
    },
    // 6
    {
        name: 'CIT Computer Laboratory (Room 127)',
        description: 'Bright and welcoming classroom space optimized for student engagement and academic success.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-124.jpg'
    },
    // 7
    {
        name: 'Human Resources',
        description: 'Well-equipped educational space promoting active learning and student participation.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-123.jpg'
    },
    // 8
    {
        name: 'Accounting Office (Room 102)',
        description: 'Administrative support office providing assistance and coordination for school operations.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-109.jpg'
    },
    // 9
    {
        name: 'Registrars Office (Room 108)',
        description: 'Information and Communication Technology hub managing digital infrastructure and technical support.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-108.jpg'
    },
    // 10
    {
        name: 'CIT Room (Room 109-107)',
        description: 'General administrative office space for staff and faculty coordination.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-107.jpg'
    },
    // 11
    {
        name: 'ITSA Office (Room 106)',
        description: 'Presidential office serving as the central administrative command center.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-106.jpg'
    },
    // 12
    {
        name: 'Marketing Office',
        description: 'Multi-purpose venue suitable for events, gatherings, and special school activities.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-101.jpg'
    },
    // 13
    {
        name: 'OSSA Office',
        description: 'Professional office space for administrative meetings and consultations.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-113.jpg'
    },
    // 14
    {
        name: 'Library',
        description: 'Comfort room facilities maintained to high hygiene standards for student and staff use.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-114.jpg'
    },
    // 15
    {
        name: 'Multimedia and Communication Dept. Office (Room 131)',
        description: 'Advanced classroom equipped for senior high school academic programs and specialized subjects.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-120.jpg'
    },
    // 16
    {
        name: 'BED Faculty (Room 136)',
        description: 'Finance and accounting department managing school fiscal operations and budgeting.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-102.jpg'
    },
    // 17
    {
        name: 'Clinic Room (Room 137)',
        description: 'Dedicated space for faculty meetings, collaboration, and professional development.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/faculty-102.jpg'
    },
    // 18
    {
        name: 'Canteen',
        description: 'Staff lounge and work area providing a comfortable environment for school personnel.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/staff-102.jpg'
    },
    // 19
    {
        name: 'Principal Office',
        description: 'Additional faculty gathering space facilitating communication and teamwork.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/faculty-hallway.jpg'
    },
    // 20
    {
        name: 'Restroom',
        description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-127.jpg'
    },

     // 21
    {
        name: 'Sports & Cultural Center',
        description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities-section/new-gym.png'
    },

      // 22
    {
        name: 'Storage Room',
        description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities-section/new-gym.png'
    },

     // 23
    {
        name: 'Entrance/Exit',
        description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities-section/new-gym.pn'
    },

     // 24
    {
        name: 'Fire Exit',
        description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities-section/new-gym.pn'
    },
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

    // FIXED SEARCH: Immediately filters without changing all colors first
    function handleSearch(searchTerm) {
        searchTerm = searchTerm.toLowerCase().trim();

        if (searchTerm === '') {
            // Reset all facilities to normal state - FORCE REMOVAL
            facilityAreas.forEach(area => {
                area.classList.remove('facility-matched');
                area.classList.remove('facility-dimmed');
            });
            return;
        }

        // IMMEDIATE FILTERING: Process each facility with forced class updates
        facilityAreas.forEach((area) => {
            const facilityIndex = parseInt(area.getAttribute('data-facility'));
            const facilityData = facilityMapData[facilityIndex];

            // ALWAYS remove both classes first to reset state
            area.classList.remove('facility-matched');
            area.classList.remove('facility-dimmed');

            if (!facilityData) {
                // If no data, immediately dim it
                area.classList.add('facility-dimmed');
                return;
            }

            const searchableText = `${facilityData.name} ${facilityData.description} ${facilityData.location}`.toLowerCase();

            if (searchableText.includes(searchTerm)) {
                // Match found - add matched class
                area.classList.add('facility-matched');
            } else {
                // No match - add dimmed class IMMEDIATELY
                area.classList.add('facility-dimmed');
            }
        });
    }

    // Attach search to both search inputs
    if (facilitySearch) {
        facilitySearch.addEventListener('input', function(e) {
            handleSearch(e.target.value);
        });
    }

    if (mapSearch) {
        mapSearch.addEventListener('input', function(e) {
            handleSearch(e.target.value);
        });
    }

    // Tooltip functionality
    facilityAreas.forEach((area, index) => {
        const facilityIndex = parseInt(area.getAttribute('data-facility'));
        const facilityData = facilityMapData[facilityIndex];

        if (!facilityData) return;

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

//END VICINITY MAP

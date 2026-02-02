import './bootstrap';


//CAMPUS FACILITIES

document.addEventListener('DOMContentLoaded', function() {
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
    const mapModal = document.getElementById('mapModal');
    const closeMapBtn = document.getElementById('closeMapBtn');
    const mapModalContent = document.getElementById('mapModalContent');
    const mapSearch = document.getElementById('mapSearch');

    let currentSlide = 0;
    let currentCarouselSlide = 0;
    let currentSelectedImage = 0;
    let currentFacilityIndex = 0;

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

    function openMapModal() {
        mapModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            mapModal.classList.remove('opacity-0');
            setTimeout(() => {
                mapModalContent.classList.remove('scale-95', 'opacity-0');
                mapModalContent.classList.add('scale-100', 'opacity-100');
            }, 50);
        });
    }

    function closeMapModal() {
        mapModalContent.classList.remove('scale-100', 'opacity-100');
        mapModalContent.classList.add('scale-95', 'opacity-0');
        mapModal.classList.add('opacity-0');
        setTimeout(() => {
            mapModal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }

    // Make closeMapModal available globally for SVG map
    window.closeMapModal = closeMapModal;

    locationBtn.addEventListener('click', openMapModal);
    closeMapBtn.addEventListener('click', closeMapModal);

    mapModal.addEventListener('click', (e) => {
        if (e.target === mapModal) {
            closeMapModal();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !mapModal.classList.contains('hidden')) {
            closeMapModal();
        }
    });

    function loadFacilityCarousel(facilityIndex) {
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

        backgrounds.forEach((bg, i) => {
            if (images[i]) {
                bg.style.backgroundImage = `url('${images[i]}')`;
            }
        });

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
            img.addEventListener('click', function() {
                const imgIndex = parseInt(this.getAttribute('data-img-index'));
                selectCarouselImage(imgIndex);
            });
        });
    }

    function attachDotListeners() {
        const carouselDots = document.querySelectorAll('.carousel-dot');
        carouselDots.forEach(dot => {
            dot.addEventListener('click', () => {
                const slideIndex = parseInt(dot.dataset.slide);
                updateCarousel(slideIndex);
            });
        });
    }

    function changeFacility(index) {
        currentFacilityIndex = index;
        facilityTitle.textContent = facilityData[index].title;
        facilityDescription.textContent = facilityData[index].description;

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

        backgrounds.forEach((bg, i) => {
            if (i === imgIndex) {
                bg.classList.remove('opacity-0');
                bg.classList.add('active');
            } else {
                bg.classList.add('opacity-0');
                bg.classList.remove('active');
            }
        });

        currentSelectedImage = imgIndex;
    }

    loadFacilityCarousel(0);

    prevSlide.addEventListener('click', () => {
        const totalSlides = dotsContainer.children.length;
        const newSlide = currentCarouselSlide === 0 ? totalSlides - 1 : currentCarouselSlide - 1;
        updateCarousel(newSlide);
    });

    nextSlide.addEventListener('click', () => {
        const totalSlides = dotsContainer.children.length;
        const newSlide = (currentCarouselSlide + 1) % totalSlides;
        updateCarousel(newSlide);
    });

    dropdownToggle.addEventListener('click', (e) => {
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

    document.addEventListener('click', (e) => {
        const container = searchInput.closest('.relative');
        if (!container.contains(e.target)) {
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
        }
    });

    facilityItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            changeFacility(index);
            facilityDropdown.classList.add('hidden');
            dropdownIcon.style.transform = 'rotate(0deg)';
            searchInput.value = item.querySelector('span').textContent;
        });
    });

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        if (!facilityDropdown.classList.contains('hidden')) {
            facilityItems.forEach(item => {
                const text = item.querySelector('span').textContent.toLowerCase();
                item.style.display = text.includes(term) ? 'flex' : 'none';
            });
        }
    });

    // Map search functionality
    if (mapSearch) {
        mapSearch.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            const facilityAreas = document.querySelectorAll('.facility-area');

            facilityAreas.forEach(area => {
                const facilityIndex = parseInt(area.getAttribute('data-facility'));
                const facilityName = facilityData[facilityIndex].title.toLowerCase();

                if (term && facilityName.includes(term)) {
                    area.style.filter = 'drop-shadow(0 0 30px rgba(74, 222, 128, 0.8))';
                } else if (term) {
                    area.style.opacity = '0.3';
                } else {
                    area.style.filter = '';
                    area.style.opacity = '1';
                }
            });
        });
    }
});

//END CAMPUS FACILITIES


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

// VICINITY MAP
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
    // 0
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 115)',
        description: 'Dedicated classroom for junior high school students, equipped with modern learning tools and comfortable seating arrangements.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-115.jpg'
    },
    // 1
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 116)',
        description: 'Spacious classroom designed for interactive junior high school education with multimedia capabilities.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-116.jpg'
    },
    // 2
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 117)',
        description: 'Well-lit classroom environment fostering collaborative learning for junior high school students.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-117.jpg'
    },
    // 3
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 118)',
        description: 'Modern classroom space with ergonomic furniture and advanced teaching aids for junior high school.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-118.jpg'
    },
    // 4
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 119)',
        description: 'Comfortable learning environment equipped with essential educational resources for junior high students.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-119.jpg'
    },
    // 5
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 125)',
        description: 'Versatile classroom designed to accommodate various teaching methods and learning styles.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-125.jpg'
    },
    // 6
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 124)',
        description: 'Bright and welcoming classroom space optimized for student engagement and academic success.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-124.jpg'
    },
    // 7
    {
        name: 'JUNIOR HIGH SCHOOL CLASSROOM (Room 123)',
        description: 'Well-equipped educational space promoting active learning and student participation.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-123.jpg'
    },
    // 8
    {
        name: 'PRE OFFICE (Room 109)',
        description: 'Administrative support office providing assistance and coordination for school operations.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-109.jpg'
    },
    // 9
    {
        name: 'ICT OFFICE (Room 108)',
        description: 'Information and Communication Technology hub managing digital infrastructure and technical support.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-108.jpg'
    },
    // 10
    {
        name: 'OFFICE (Room 107)',
        description: 'General administrative office space for staff and faculty coordination.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-107.jpg'
    },
    // 11
    {
        name: 'PRES OFFICE (Room 106)',
        description: 'Presidential office serving as the central administrative command center.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-106.jpg'
    },
    // 12
    {
        name: 'FACILITY VENUE (Room 101)',
        description: 'Multi-purpose venue suitable for events, gatherings, and special school activities.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-101.jpg'
    },
    // 13
    {
        name: 'OFFICE VENUE (Room 113)',
        description: 'Professional office space for administrative meetings and consultations.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-113.jpg'
    },
    // 14
    {
        name: 'COMFORT (Room 114)',
        description: 'Comfort room facilities maintained to high hygiene standards for student and staff use.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-114.jpg'
    },
    // 15
    {
        name: 'SENIOR HIGH SCHOOL CLASSROOM (Room 120)',
        description: 'Advanced classroom equipped for senior high school academic programs and specialized subjects.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-120.jpg'
    },
    // 16
    {
        name: 'ACCOUNTING OFFICE (Room 102)',
        description: 'Finance and accounting department managing school fiscal operations and budgeting.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-102.jpg'
    },
    // 17
    {
        name: 'FACULTY VENUE (Room 102)',
        description: 'Dedicated space for faculty meetings, collaboration, and professional development.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/faculty-102.jpg'
    },
    // 18
    {
        name: 'STAFF VENUE (Room 102)',
        description: 'Staff lounge and work area providing a comfortable environment for school personnel.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/staff-102.jpg'
    },
    // 19
    {
        name: 'FACULTY VENUE (Room 102 - Hallway)',
        description: 'Additional faculty gathering space facilitating communication and teamwork.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/faculty-hallway.jpg'
    },
    // 20
    {
        name: 'COMPUTER LABORATORY (Room 127)',
        description: 'State-of-the-art computer lab with modern workstations for digital literacy and technology education.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-127.jpg'
    },
    // 21
    {
        name: 'OFFICE (Room 126)',
        description: 'Administrative office providing support services and student assistance.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-126.jpg'
    },
    // 22
    {
        name: 'FACILITY VENUE (Room 128)',
        description: 'Flexible space accommodating various educational activities and programs.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-128.jpg'
    },
    // 23
    {
        name: 'FACILITY VENUE (Room 135)',
        description: 'Versatile room designed for workshops, seminars, and group activities.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-135.jpg'
    },
    // 24
    {
        name: 'ESAT FACILITY (Room 122)',
        description: 'Specialized facility for ESAT programs and related educational activities.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-122.jpg'
    },
    // 25
    {
        name: 'CLINIC ESPACIO (Room 137)',
        description: 'Health and wellness center providing medical care and first aid services to students and staff.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-137.jpg'
    },
    // 26
    {
        name: 'CANTEEN',
        description: 'Modern dining facility offering nutritious meals and refreshments in a comfortable environment.',
        location: 'Main Building, Central Area',
        image: '/images/facilities-section/canteen.png'
    },
    // 27
    {
        name: 'FACILITY VENUE (Room 129)',
        description: 'Additional multi-purpose space for diverse educational and extracurricular uses.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-129.jpg'
    },
    // 28
    {
        name: 'FACILITY VENUE (Room 134)',
        description: 'Dedicated venue for special projects and collaborative learning initiatives.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-134.jpg'
    },
    // 29
    {
        name: 'RESTROOM (Room 135)',
        description: 'Clean and well-maintained restroom facilities ensuring student comfort and hygiene.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/restroom-135.jpg'
    },
    // 30
    {
        name: 'FACILITY VENUE (Room 130)',
        description: 'Functional space supporting various academic and administrative purposes.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-130.jpg'
    },
    // 31
    {
        name: 'FACILITY VENUE (Room 133)',
        description: 'Adaptable room for student activities, meetings, and educational programs.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-133.jpg'
    },
    // 32
    {
        name: 'RESTROOM',
        description: 'Additional restroom facilities strategically located for convenient access.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/restroom.jpg'
    },
    // 33
    {
        name: 'FACILITY VENUE (Room 131)',
        description: 'Multipurpose area designed to accommodate changing educational needs.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-131.jpg'
    },
    // 34
    {
        name: 'FACILITY VENUE (Room 132)',
        description: 'Flexible learning space equipped for various teaching methodologies.',
        location: 'Main Building, Floor TBD',
        image: '/images/facilities/room-132.jpg'
    },
    // 35
    {
        name: 'RESTROOM',
        description: 'Well-maintained sanitary facilities with modern fixtures and amenities.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/restroom-2.jpg'
    },
    // 36
    {
        name: 'SENIOR HIGH SCHOOL (Room 148)',
        description: 'Specialized classroom for senior high school programs with advanced learning resources.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-148.jpg'
    },
    // 37
    {
        name: 'SENIOR HIGH SCHOOL (Room 147)',
        description: 'Modern classroom environment supporting senior high school academic excellence.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-147.jpg'
    },
    // 38
    {
        name: 'SENIOR HIGH SCHOOL (Room 146)',
        description: 'Well-equipped space for senior high school students pursuing specialized tracks.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-146.jpg'
    },
    // 39
    {
        name: 'STORAGE',
        description: 'Secure storage area for school supplies, equipment, and educational materials.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/storage.jpg'
    },
    // 40
    {
        name: 'FACULTY & STORAGE (Room 146)',
        description: 'Combined faculty workspace and storage facility for efficient resource management.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/faculty-storage-146.jpg'
    },
    // 41
    {
        name: 'RESTROOM (East Wing)',
        description: 'Conveniently located restroom facilities serving the east wing area.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/restroom-east.jpg'
    },
    // 42
    {
        name: 'SENIOR HIGH SCHOOL (Room 138) - 1',
        description: 'Dedicated senior high school classroom with modern educational technology.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-138-1.jpg'
    },
    // 43
    {
        name: 'SENIOR HIGH SCHOOL (Room 138) - 2',
        description: 'Additional senior high school classroom promoting interactive learning.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-138-2.jpg'
    },
    // 44
    {
        name: 'SENIOR HIGH SCHOOL (Room 138) - 3',
        description: 'Comfortable classroom space designed for senior high school academic programs.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-138-3.jpg'
    },
    // 45
    {
        name: 'SENIOR HIGH SCHOOL (Room 138) - 4',
        description: 'Modern learning environment equipped for specialized senior high school subjects.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-138-4.jpg'
    },
    // 46
    {
        name: 'SENIOR HIGH SCHOOL (Room 138) - 5',
        description: 'Well-appointed classroom facilitating quality education for senior high students.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-138-5.jpg'
    },
    // 47
    {
        name: 'SENIOR HIGH SCHOOL (Room 138) - 6',
        description: 'Spacious classroom providing an optimal learning atmosphere for senior high school.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/room-138-6.jpg'
    },
    // 48
    {
        name: 'RESTROOM (Room 138 Area)',
        description: 'Accessible restroom facilities maintaining high standards of cleanliness.',
        location: 'East Wing, Floor TBD',
        image: '/images/facilities/restroom-138.jpg'
    },
    // 49
    {
        name: 'FACILITY UNDER CONSTRUCTION',
        description: 'New facility currently under development to expand educational capabilities and student services.',
        location: 'South Area',
        image: '/images/facilities/under-construction.jpg'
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

//END VICINITY MAP



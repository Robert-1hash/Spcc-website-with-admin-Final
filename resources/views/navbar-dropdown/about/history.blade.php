@extends('layouts.breadcrumbs')
@section('title', 'History')

@section('breadcrumbs')
    <a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">About</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">History</span>
@endsection

@section('content')
    <div class="bg-white min-h-screen w-full">
        {{-- Header --}}
        <x-sub-page-header title="HISTORY" />

        <div class="history-container pb-8 sm:pb-12 lg:pb-16">

            {{-- 1985 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spcfmain.png" alt="1985 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">1985</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Where It All Began</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        Systems Plus Inc. was organized in Balibago, Angeles City, Pampanga. It started with its tutorial programs for students and professionals.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">SYSTEMS PLUS INC.</h3>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full history-img-tall bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/spcf(1).png" alt="SYSTEMS PLUS INC. Gate" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full history-img-tall bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/spcf(2).png" alt="SYSTEMS PLUS INC. Building" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 1989 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mb-4 sm:mb-6">
                    <img src="/images/about/history/spcccubao.png" alt="1989 Background" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">1989</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Expanding Horizons</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        Marked the opening of the Systems Plus Inc. Campus in Cubao, Quezon City and the inauguration of the new building in Miranda, Angeles City – extension of Systems Plus, Balibago.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">SPCC CUBAO</h3>
                    <div class="w-full history-img-wide bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/spcccubao1.png" alt="Blessing" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 1994 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spcfmain.png" alt="1995 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">1994</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">A New Name, A Bolder Purpose</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        The name of the school was changed to its present name: Systems Plus Computer Foundation Inc., with its unique vision, mission and goals.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">SPCF, Inc.</h3>
                    <div class="w-full history-img-wide bg-white flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/spcflogo.png" alt="SPCF Inc. Logo" class="w-auto h-full object-contain p-4">
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 1997 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spcfmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">1997</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">One Roof, Endless Opportunities.</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        Systems Plus Computer College of Caloocan Inc. was established. It offered four (4) level of schooling: Pre-school, Elementary, Secondary and College.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">SPCC CALOOCAN</h3>
                    <div class="w-full history-img-wide bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/spcccaloocan.png" alt="SPCC Caloocan" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2000–2004 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spccmain.png" alt="2000 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2000 - 2004</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Keeping Pace with the Future</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        Due to the rapid growth of technology, SPCC integrated the Revised Basic Education Curriculum (RBEC) into its academic and technology programs.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">RBEC</h3>
                    <div class="w-full history-img-wide bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/rbec.png" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2005–2006 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spccmain.png" alt="2005 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2005 - 2006</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Going Global, Staying Grounded</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        Preschool, Elementary, and Secondary levels were merged under the Basic Education Department. Additionally, SPCC went 'global' in English, Mathematics, Science, and Computer subjects.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">BASIC EDUCATION</h3>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full history-img-tall bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/basiced1.png" alt="Basic Education 1" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full history-img-tall bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/basiced2.png" alt="Basic Education 2" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2006–2017 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spccmain.png" alt="2006 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2006 - 2017</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Growing Together</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        - Due to the growing population, the Basic Education Department was divided into two (2) departments: Grade School and High School, with each department having its own Principal.
                    </p>
                </div>
                <div class="mb-6 sm:mb-8 w-full">
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        - With the continuous improvement of education in the Philippines and the emergence of a new curriculum, the Grade School and High School levels were merged into the Basic Education Department and the Senior High School level was added, which helped attract more enrollees.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">K-12 Program (Basic Education)</h3>
                    <div class="flex flex-col gap-2 sm:gap-3">
                        <div class="grid grid-cols-2 gap-2 sm:gap-3">
                            <div class="w-full history-img-med bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/basiced2.png" alt="K-12 Classroom" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full history-img-med bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/jhs.png" alt="K-12 Students" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="w-full history-img-med bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/shs.png" alt="K-12 Assembly" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2017–2018 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spccmain.png" alt="2017 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2017 - 2018</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Building More Than Structures</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        - Marked as the "Golden Years of Infrastructure" due to the simultaneous development of buildings, such as the Lourdes Building for Senior High School students, and the SPCC New Gymnasium, which helped the school gain greater popularity in sports.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">FACILITIES</h3>
                    <div class="flex flex-col gap-2 sm:gap-3">
                        <div class="grid grid-cols-3 gap-2 sm:gap-3">
                            <div class="w-full history-img-sm bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/room3.png" alt="Classroom" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full history-img-sm bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/casc5.png" alt="Gymnasium" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full history-img-sm bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/comlab4.png" alt="Computer Lab" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 sm:gap-3 md:w-2/3 mx-auto">
                            <div class="w-full history-img-sm bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/lib1.png" alt="Library" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full history-img-sm bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/kitchen1.png" alt="Canteen" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2018–2019 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spccmain.png" alt="2018 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2018 - 2019</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Three Departments, One Vision</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        - The Basic Education Department was divided into three (3) departments: Grade School, Junior High School, and Senior High School, with each department having its own set of administrators.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">BASIC EDUCATION DEPARTMENT</h3>
                    <div class="flex flex-col gap-2 sm:gap-3">
                        <div class="grid grid-cols-2 gap-2 sm:gap-3">
                            <div class="w-full history-img-med bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/basiced2.png" alt="K-12 Classroom" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full history-img-med bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/jhs.png" alt="K-12 Students" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="w-full history-img-med bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/shs.png" alt="K-12 Assembly" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2020–2021 Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/clinic1.png" alt="2020 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2020 - 2021</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">Unbreakable in the Face of Crisis</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        The unprecedented outbreak caused by COVID-19 greatly affected the Education System in the Philippines. Coping with the New Normal, Systems Plus Computer College, Caloocan has developed its Learning Continuity Program in which the students can continue their studies in Distance Learning (Online Distance Learning and Modular Distance Learning).
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">LEARNING CONTINUITY PROGRAM</h3>
                    <div class="w-full history-img-wide bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/covid1.png" alt="Learning Continuity" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

            {{-- 2022–Present Section --}}
            <div class="history-section">
                <div class="year-banner relative overflow-hidden bg-gray-300 rounded mt-5 mb-4 sm:mb-6">
                    <img src="/images/about/history/spccmain.png" alt="2022 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="history-year font-black text-white">2022 - Present</h2>
                    </div>
                </div>
                <div class="history-desc-gap">
                    <p class="font-poppins tracking-wider text-gray-800 history-subtitle leading-relaxed text-justify mb-3 font-bold">New Spaces, New Possibilities</p>
                    <p class="tracking-wider text-gray-800 history-body leading-relaxed text-justify">
                        Systems Plus Computer College has developed new facilities, like CBHTM building, for students of Business Management, Hospitality Management, and Tourism Management. Additionally, Computer Units were added to the Computer Laboratories for Information Technology students.
                    </p>
                </div>
                <div class="w-full mb-30">
                    <h3 class="history-section-title mb-4 sm:mb-6 uppercase font-bold">CBHTM/CIT BUILDING</h3>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full history-img-tall bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/cbhtm.png" alt="CBHTM Building" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full history-img-tall bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/comlab.png" alt="Computer Lab" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<style>
    .history-container {
        width: 100%;
        max-width: clamp(640px, 90%, 1100px);
        margin-left: auto;
        margin-right: auto;
        padding-left: clamp(1rem, 3vw, 2.5rem);
        padding-right: clamp(1rem, 3vw, 2.5rem);
    }
    .history-section {
        margin-bottom: clamp(2rem, 4vw, 4rem);
    }
    .year-banner {
        height: clamp(7rem, 10vw, 8rem);
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
    }
    .history-year {
        font-size: clamp(2rem, 4vw, 3.5rem);
    }
    .history-subtitle {
        font-size: clamp(1.25rem, 2vw, 1.875rem);
    }
    .history-body {
        font-size: clamp(0.95rem, 1.1vw, 1.1rem);
    }
    .history-section-title {
        font-size: clamp(1.25rem, 2.5vw, 2.25rem);
    }
    .history-desc-gap {
        margin-bottom: clamp(1.25rem, 3vw, 3rem);
    }
    /* Image heights — fluid via clamp */
    .history-img-wide {
        height: clamp(180px, 20vw, 320px);
    }
    .history-img-tall {
        height: clamp(160px, 18vw, 288px);
    }
    .history-img-med {
        height: clamp(150px, 16vw, 240px);
    }
    .history-img-sm {
        height: clamp(120px, 13vw, 208px);
    }
</style>
@endsection
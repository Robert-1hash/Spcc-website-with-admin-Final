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

        <div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 sm:pb-12 lg:pb-16">
            {{-- 1985 Section --}}
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spcfmain.png" alt="1985 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">1985</h2>
                    </div>
                </div>

                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                        Where It All Began
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                        Systems Plus Inc. was organized in Balibago, Angeles City, Pampanga. It started with its tutorial programs for students and professionals.
                    </p>
                </div>

                {{-- Systems plus --}}
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">SYSTEMS PLUS INC.</h3>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full h-44 sm:h-56 md:h-64 lg:h-72 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/spcf(1).png" alt="SYSTEMS PLUS INC. Gate" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full h-44 sm:h-56 md:h-64 lg:h-72 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/spcf(2).png" alt="SYSTEMS PLUS INC. Building" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
        <div class="border-t border-black-400 mb-8 sm:mb-12"></div>
            {{-- 1989 Section --}}
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded">
                    <img src="/images/about/history/spcccubao.png" 
                         alt="1989 Background" 
                         class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">1989</h2>
                    </div>
                </div>

                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                        Expanding Horizons
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                        Marked the opening of the Systems Plus Inc. Campus in Cubao, Quezon City and the inauguration of the new building in Miranda, Angeles City – extension of Systems Plus, Balibago.
                    </p>
                </div>

                {{-- Blessing --}}
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">SPCC CUBAO</h3>
                    <div class="w-full h-56 sm:h-64 md:h-72 lg:h-80 bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/spcccubao1.png" 
                             alt="Blessing" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

                <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spcfmain.png" alt="1995 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">1994</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                        A New Name, A Bolder Purpose
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                        The name of the school was changed to its present name: Systems Plus Computer Foundation Inc., with its unique vision, mission and goals.
                    </p>    
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">SPCF, Inc.</h3>
                    <div class="w-full h-56 sm:h-64 md:h-72 lg:h-80 bg-white flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/spcflogo.png" alt="SPCF Inc. Logo" class="w-auto h-full object-contain p-4">
                    </div>
                </div>

                 <div class="border-t border-black-400 mb-8 sm:mb-12"></div>

                 <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spcfmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">1997</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                        A New Name, A Bolder One Roof, Endless Opportunities.
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       Systems Plus Computer College of Caloocan Inc. was established. It offered four (4) level of schooling: Pre-school, Elementary, Secondary and College.
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">SPCC CALOOCAN</h3>
                    <div class="w-full h-56 sm:h-64 md:h-72 lg:h-80 bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/spcccaloocan.png" 
                             alt="Blessing" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
                             <div class="border-t border-black-400 mb-8 sm:mb-12"></div>
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spccmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2000 - 2004</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       Keeping Pace with the Future
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       Due to the rapid growth of technology, SPCC integrated the Revised Basic Education Curriculum (RBEC) into its academic and technology programs.
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">RBEC</h3>
                    <div class="w-full h-56 sm:h-64 md:h-72 lg:h-80 bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/rbec.png" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
                                            <div class="border-t border-black-400 mb-8 sm:mb-12"></div>
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spccmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2005 - 2006</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       Going Global, Staying Grounded
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       Preschool, Elementary, and Secondary levels were merged under the Basic Education Department. Additionally, SPCC went 'global' in English, Mathematics, Science, and Computer subjects.
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">BASIC EDUCATION</h3>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full h-44 sm:h-56 md:h-64 lg:h-72 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/basiced1.png" alt="SYSTEMS PLUS INC. Gate" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full h-44 sm:h-56 md:h-64 lg:h-72 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/basiced2.png" alt="SYSTEMS PLUS INC. Building" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
                                                 <div class="border-t border-black-400 mb-8 sm:mb-12"></div>
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spccmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2006 - 2017</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       Growing Together
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       - Due to the growing population, the Basic Education Department was divided into two (2) departments: Grade School and High School, with each department having its own Principal.
                </div>
                <div class="mb-6 sm:mb-8 w-full">
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       - With the continuous improvement of education in the Philippines and the emergence of a new curriculum, the Grade School and High School levels were merged into the Basic Education Department and the Senior High School level was added, which helped attract more enrollees.
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">K-12 Program (Basic Education)</h3>
                        <div class="flex flex-col gap-2 sm:gap-3">
                    {{-- Top row: 2 images side by side --}}
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full h-44 sm:h-52 md:h-60 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/basiced2.png" alt="K-12 Classroom" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full h-44 sm:h-52 md:h-60 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/jhs.png" alt="K-12 Students" class="w-full h-full object-cover">
                        </div>
                    </div>
                    {{-- Bottom row: 1 full-width image --}}
                    <div class="w-full h-44 sm:h-52 md:h-60 bg-gray-200 overflow-hidden rounded">
                        <img src="/images/about/history/shs.png" alt="K-12 Assembly" class="w-full h-full object-cover">
                    </div>
                </div>
                </div>
            </div>                                     
                                                             <div class="border-t border-black-400 mb-8 sm:mb-12"></div>
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spccmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2017 - 2018</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       Building More Than Structures
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       - Marked as the "Golden Years of Infrastructure" due to the simultaneous development of buildings, such as the Lourdes Building for Senior High School students, and the SPCC New Gymnasium, which helped the school gain greater popularity in sports.
                </div>

                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">FACILITIES</h3>
                <div class="flex flex-col gap-2 sm:gap-3">
                        {{-- Top row: 3 images --}}
                        <div class="grid grid-cols-3 gap-2 sm:gap-3">
                            <div class="w-full h-36 sm:h-44 md:h-52 bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/room3.png" alt="Classroom" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full h-36 sm:h-44 md:h-52 bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/casc5.png" alt="Gymnasium" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full h-36 sm:h-44 md:h-52 bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/comlab4.png" alt="Computer Lab" class="w-full h-full object-cover">
                            </div>
                        </div>
                        {{-- Bottom row: 2 images centered --}}
                        <div class="grid grid-cols-2 gap-2 sm:gap-3 md:w-2/3 mx-auto">
                            <div class="w-full h-36 sm:h-44 md:h-52 bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/lib1.png" alt="Library" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full h-36 sm:h-44 md:h-52 bg-gray-200 overflow-hidden rounded">
                                <img src="/images/about/history/kitchen1.png" alt="Canteen" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>  
                                                     <div class="border-t border-black-400 mb-8 sm:mb-12"></div>                    
                        <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spccmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2018 - 2019</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       Three Departments, One Vision
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       - The Basic Education Department was divided into three (3) departments: Grade School, Junior High School, and Senior High School, with each department having its own set of administrators.
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">BASIC EDUCATION DEPARTMENT</h3>
                        <div class="flex flex-col gap-2 sm:gap-3">
                    {{-- Top row: 2 images side by side --}}
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full h-44 sm:h-52 md:h-60 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/basiced2.png" alt="K-12 Classroom" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full h-44 sm:h-52 md:h-60 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/jhs.png" alt="K-12 Students" class="w-full h-full object-cover">
                        </div>
                    </div>
                    {{-- Bottom row: 1 full-width image --}}
                    <div class="w-full h-44 sm:h-52 md:h-60 bg-gray-200 overflow-hidden rounded">
                        <img src="/images/about/history/shs.png" alt="K-12 Assembly" class="w-full h-full object-cover">
                    </div>
                </div>
                </div>
            </div>   
                                                <div class="border-t border-black-400 mb-8 sm:mb-12"></div> 
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/clinic1.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2020 - 2021</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       Unbreakable in the Face of Crisis
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       The unprecedented outbreak caused by COVID-19 greatly affected the Education System in the Philippines. Coping with the New Normal, Systems Plus Computer College, Caloocan has developed its Learning Continuity Program in which the students can continue their studies in Distance Learning (Online Distance Learning and Modular Distance Learning).
                </div>
              <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">LEARNING CONTINUITY PROGRAM</h3>
                    <div class="w-full h-56 sm:h-64 md:h-72 lg:h-80 bg-gray-200 flex items-center justify-center overflow-hidden rounded">
                        <img src="/images/about/history/covid1.png" alt="SYSTEMS PLUS INC." class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
                                              <div class="border-t border-black-400 mb-8 sm:mb-12"></div> 
            <div class="mb-12 sm:mb-16 w-full">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 sm:h-28 md:h-32 mb-4 sm:mb-6 overflow-hidden bg-gray-300 rounded mt-5">
                    <img src="/images/about/history/spccmain.png" alt="1997 Background" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/20"></div>
                    <div class="relative z-10 h-full flex items-center px-4 sm:px-6 md:px-8">
                        <h2 class="text-4xl sm:text-4xl md:text-5xl font-black text-white">2022 - Present</h2>
                    </div>
                </div>
                {{-- Description Text --}}
                <div class="mb-18 sm:mb-20 w-full">
                    <p class="font-poppins tracking-wider text-gray-800 text-2xl sm:text-3xl leading-relaxed text-justify mb-3 font-bold">
                       New Spaces, New Possibilities
                    </p>
                    <p class="tracking-wider text-gray-800 text-lg sm:text-xl leading-relaxed text-justify">
                       Systems Plus Computer College has developed new facilities, like CBHTM building, for students of Business Management, Hospitality Management, and Tourism Management. Additionally, Computer Units were added to the Computer Laboratories for Information Technology students.
                </div>
                <div class="w-full mb-30">
                    <h3 class="poppins-font text-2xl sm:text-3xl md:text-4xl mb-4 sm:mb-6 uppercase font-bold">CBHTM/CIT BUILDING</h3>
                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                        <div class="w-full h-44 sm:h-56 md:h-64 lg:h-72 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/cbhtm.png" alt="SYSTEMS PLUS INC. Gate" class="w-full h-full object-cover">
                        </div>
                        <div class="w-full h-44 sm:h-56 md:h-64 lg:h-72 bg-gray-200 overflow-hidden rounded">
                            <img src="/images/about/history/comlab.png" alt="SYSTEMS PLUS INC. Building" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
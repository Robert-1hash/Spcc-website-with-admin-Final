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
    <div class="bg-white min-h-screen">
        {{-- Header --}}
<x-sub-page-header title="HISTORY" />

        <div class="max-w-5xl mx-auto px-6 pb-16">
            {{-- 1985 Section --}}
            <div class="mb-16">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 mb-6 overflow-hidden bg-gray-300">
                    <img src="/images/about/history/SPCF4.png" alt="1985 Background" class="absolute inset-0 w-full h-full object-cover"onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black-800 to-black-200"></div>
                    <div class="relative z-10 h-full flex items-center px-8">
                        <h2 class="text-5xl font-bold text-white">1985</h2>
                    </div>
                </div>

                {{-- Description Text --}}
                <div class="mb-6">
                    <p class="text-gray-800 text-sm leading-relaxed text-justify">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </p>
                </div>

                {{-- Flag Ceremony --}}
                <div>
                    <h3 class="poppins-font text-4xl mb-6 uppercase font-bold">FLAG CEREMONY</h3>
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center overflow-hidden">
                        <img src="/images/about/history/SPCF2.png" alt="Flag Ceremony" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            {{-- 1989 Section --}}
            <div class="mb-16">
                {{-- Year Banner with Background Image --}}
                <div class="relative h-32 mb-6 overflow-hidden bg-gray-300">
                    <img src="/images/about/history/MAIN11.png" 
                         alt="1989 Background" 
                         class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-black-800 to-black-200"></div>
                    <div class="relative z-10 h-full flex items-center px-8">
                        <h2 class="text-5xl font-bold text-white">1989</h2>
                    </div>
                </div>

                {{-- Description Text --}}
                <div class="mb-6">
                    <p class="text-gray-800 text-sm leading-relaxed text-justify">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </p>
                </div>

                {{-- Blessing --}}
                <div>
                    <h3 class="poppins-font text-4xl mb-6 uppercase font-bold">BLESSING</h3>
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center overflow-hidden">
                        <img src="/images/about/history/MAIN4.png" 
                             alt="Blessing" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'Page')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Prevent horizontal scroll */
        body, html {
            overflow-x: hidden;
            max-width: 100vw;
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">

    {{-- Sticky Navbar --}}
    <div class="flex-shrink-0 z-50">
        @include('components.navbar')
    </div>

    {{-- Sticky Breadcrumbs --}}
    <div class="flex-shrink-0 z-40 bg-[#E2E2E2] border-b px-4 sm:px-8 md:px-12 lg:px-24 py-2">
        <nav class="text-xs text-gray-600 flex items-center space-x-1 overflow-x-auto whitespace-nowrap">
            @yield('breadcrumbs')
        </nav>
    </div>

    {{-- Scrollable area below navbar + breadcrumbs --}}
    <div class="flex-1 min-h-0 overflow-y-auto overflow-x-hidden flex flex-col">

        {{-- Page Content --}}
        <main class="flex-1 px-0 sm:px-8 md:px-12 lg:px-24 bg-gray-300">
            @yield('content')
        </main>

        @include('components.footer')

    </div>
@include('components.facilities-modal')
</body>
</html>

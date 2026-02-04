<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Page')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex flex-col h-screen">

    {{-- Sticky Navbar --}}
    <div class="sticky top-0 z-50 flex-shrink-0">
        @include('components.navbar')
    </div>

    {{-- Sticky Breadcrumbs --}}
    <div class="sticky top-[64px] z-40 bg-[#E2E2E2] border-b px-24 py-2 flex-shrink-0">
        <nav class="text-xs text-gray-600 flex items-center space-x-1">
            @yield('breadcrumbs')
        </nav>
    </div>

    {{-- Main Layout - Takes remaining space --}}
    <div class="flex flex-1 min-h-0">

        {{-- Left Spacer --}}
        <div class="w-24 border-r border-black bg-white flex-shrink-0"></div>

        {{-- Sticky Sidebar with its own scroll --}}
        <aside class="w-[200px] bg-[#E2E2E2] border-r border-black flex-shrink-0 overflow-y-auto">
            @include('components.sidebaracademics.sidebar')
        </aside>

        {{-- Scrollable Content Area --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <main class="flex-1 px-8 py-8">
                @yield('content')
            </main>

            {{-- Footer inside scrollable area --}}
            <div class="mt-auto">
                @include('components.footer')
            </div>
        </div>

        {{-- Right Spacer --}}
        <div class="w-24 border-l border-black bg-white flex-shrink-0"></div>

    </div>

</body>
</html>

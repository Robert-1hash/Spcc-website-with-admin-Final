<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Page')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navbar (Sticky at top) -->
    <div class="sticky top-0 z-50">
        @include('components.navbar')
    </div>

    <!-- Breadcrumbs (Sticky below navbar) -->
    <div class="bg-[#E2E2E2] border-b px-24 py-2 sticky top-[115px] z-40">
        <nav class="text-xs text-gray-600 flex items-center space-x-1">
            @yield('breadcrumbs')
        </nav>
    </div>

    <!-- Sidebar + Content Layout -->
    <div class="flex">

        <!-- Left Padding Spacer -->
        <div class="w-24 border-r border-black bg-white"></div>

        <!-- Sidebar (Sticky below breadcrumbs) -->
        <aside class="no-scrollbar scroll-smooth w-[200px] border-r border-black sticky top-[147px] h-[calc(100vh-158px)] overflow-y-auto bg-[#E2E2E2]">
            @include('components.sidebaracademics.sidebar')
        </aside>

        <!-- Main Content -->
        <main class="flex-1 px-8 py-8">
            @yield('content')
        </main>

        <!-- Right Padding Spacer (optional for symmetry) -->
        <div class="w-24 border-l border-black bg-white"></div>

    </div>

    @include('components.footer')



</body>
</html>

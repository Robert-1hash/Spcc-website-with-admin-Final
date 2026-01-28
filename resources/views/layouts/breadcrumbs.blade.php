<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Page')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    @include('components.navbar')

    <!-- Breadcrumbs -->
    <div class="bg-[#E2E2E2] border-b px-24 py-2 sticky top-[115px] z-40">
        <nav class="text-xs text-gray-600 flex items-center space-x-1 ">
            @yield('breadcrumbs')
        </nav>
    </div>

    <!-- Page Content -->
    <main class="px-24 bg-gray-300">
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>

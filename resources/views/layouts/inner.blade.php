{{-- layouts/sidebar-layout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPCC - Caloocan Campus')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">

    {{-- Include Navbar --}}

        @include('components.navbar')


    {{-- Main Container with padding-top to account for fixed navbar --}}
    <main class="flex-1">
        @yield('content')
    </main>


    {{-- Footer --}}
    @include('components.footer')

</body>
</html>

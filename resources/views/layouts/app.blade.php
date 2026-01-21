<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'My App')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <script>
        
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

        <div class="fixed top-0 left-0 right-0 z-50 w-full">
        @include('components.navbar')
    </div>


    <main class="flex-1">
        @yield('content')
    </main>

    {{-- @include('components.footer') --}}

</body>
</html>

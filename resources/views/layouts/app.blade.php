    <!DOCTYPE html>
    <html lang="en" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title', 'SPCC')</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Judson:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Scroll Snap Configuration */
        html {
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
            overflow-y: scroll;
            height: 100vh;
        }

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Make each section snap to viewport - WITHOUT forcing min-height */
        .snap-section {
            scroll-snap-align: start;
            scroll-snap-stop: always;
        }

        /* ONLY apply min-height to sections that need it */
        .snap-section.full-height {
            min-height: 100vh;
        }

        /* Adjust navbar to not interfere with snapping */
        .fixed.top-0 {
            scroll-snap-align: none;
        }

        /* Better mobile experience - less strict snapping */
        @media (max-width: 767px) {
            html {
                scroll-snap-type: y proximity;
            }
        }

        /* Hide scrollbar but keep functionality */
        .hide-scrollbar {
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge */
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none; /* Chrome/Safari/Opera */
        }
    </style>
    </head>
    <body class="hide-scrollbar">

        <div class="fixed top-0 left-0 right-0 z-50 w-full">
            @include('components.navbar')
        </div>

        <main class="flex-1">
            @yield('content')
        </main>

        @include('components.footer')
        @include('components.facilities-modal')

    </body>
    </html>

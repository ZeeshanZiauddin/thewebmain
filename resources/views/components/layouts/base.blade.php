<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-layouts.seo />
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="Trips & holiday" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:wght@400;500;600;700&family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />



    <script src="{{ asset('assets/gsap/dist/gsap.min.js') }}"></script>

    <script src="{{ asset('assets/gsap/dist/ScrollTrigger.min.js') }}"></script>
    <!-- ScrollSmoother requires ScrollTrigger -->
    <script src="{{ asset('assets/gsap/dist/ScrollSmoother.min.js') }}"></script>

    <script src="{{ asset('assets/lodash/lodash.min.js') }}"></script>
    <script src="{{ asset('assets/vanilla-calendar-pro/index.js') }}"></script>
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <style>
        .vc-date[data-vc-date-selected] {
            background-color: var(--color-primary) !important;
            color: var(--color-ink) !important;
            font-weight: bold;
        }

        :is(.vc-date[data-vc-date-hover=first][data-vc-date-selected], .vc-date[data-vc-date-hover=last][data-vc-date-selected], .vc-date[data-vc-date-selected=first], .vc-date[data-vc-date-selected=last]):before {
            background-color: var(--color-primary);
        }

        .vc-date[aria-current="date"] {
            background-color: color-mix(in oklab, var(--color-white) 5%, transparent) !important;
            color: #fff !important;
            font-weight: bold;

        }

        .vc-date[data-vc-date-selected="middle"] {
            background-color: color-mix(in oklab, var(--color-white) 5%, transparent) !important;
            color: #fff !important;
            font-weight: bold;

        }

        .dark .vc:not([data-vc-theme=light]) {
            border-color: color-mix(in oklab, var(--color-border) 70%, transparent);
            background-color: #0D132E;
        }

        .vc-date:hover:before {
            border-color: color-mix(in oklab, var(--color-border) 70%, transparent);
        }
    </style>
    @livewireStyles
</head>

<body class="antialiased">
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:bg-surface focus:text-text focus:px-4 focus:py-2 focus:rounded-lg focus:ring-2 focus:ring-primary"
        href="#main">Skip to content</a>

    <!-- Background Aurora -->
    <x-layouts.background-aroura />

    <!-- ========== HEADER ========== -->
    <x-layouts.navbar defer />
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <!-- ========== END HEADER ========== -->
            @yield('body')
            <!-- ========== FOOTER ========== -->
            <livewire:layouts.footer defer />
            <!-- ========== END FOOTER ========== -->
        </div>
    </div>

    @livewireScripts
    @stack('scripts')

    <script>
        gsap.registerPlugin(ScrollTrigger, ScrollSmoother);

        // create the smooth scroller FIRST!
        let smoother = ScrollSmoother.create({
            smooth: 1.5,
            effects: true,
            normalizeScroll: true
        });

        if (smoother) {
            console.log('Smooth Scroll Enabled..');
        }
    </script>



</body>

</html>
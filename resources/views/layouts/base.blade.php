<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-layouts.seo />
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <meta name="apple-mobile-web-app-title" content="Trips & holiday" />
    @laravelPWA

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:wght@400;500;600;700&family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <script src="{{ asset('assets/vanilla-calendar-pro/index.js') }}"></script>
    <script src="{{ asset('assets/lodash/lodash.min.js') }}"></script>
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="antialiased">
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:bg-surface focus:text-text focus:px-4 focus:py-2 focus:rounded-lg focus:ring-2 focus:ring-primary"
        href="#main">Skip to content</a>

    <livewire:main.background-aroura lazy />

    <!-- ========== HEADER ========== -->
    @persist('navbar')
    <livewire:main.header />
    @endpersist
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <!-- ========== END HEADER ========== -->
            @yield('body')
            <!-- ========== FOOTER ========== -->
            <livewire:main.footer defer />
            <!-- ========== END FOOTER ========== -->
        </div>
    </div>
    <livewire:widgets.pwa-install-popup />
    <livewire:widgets.call-back-widget defer />

    @livewireScripts
    @stack('scripts')

    <script>
        window.deferredPromptEvent = null;

        window.addEventListener('beforeinstallprompt', (e) => {
            console.log('Global install event captured');
            e.preventDefault();
            window.deferredPromptEvent = e;
        });
    </script>



</body>

</html>
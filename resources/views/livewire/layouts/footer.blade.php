<footer class="border-t border-border/70 bg-surface/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <a class="group inline-flex items-center gap-3 rounded-xl  focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('home') }}">
                    <img loading="lazy" class="w-16 " src="{{ asset('logo.png') }}" alt="Trips & Holiday - UK">


                    <span class="leading-tight">
                        <span class="block font-semibold tracking-tight text-text">Trips & Holiday</span>
                        <span class="block text-xs text-muted">Where Journey Begans</span>
                    </span>
                </a>
                <p class="mt-4 text-sm text-muted max-w-xl">
                    Use this template as a starting point for a travel agency, tour
                    operator, or itinerary builder. Replace prices, imagery, and add
                    your booking API when ready.
                </p>
            </div>
            <div>
                <p class="text-sm font-semibold text-text">Explore</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li>
                        <a class="text-muted hover:text-text transition-colors" href="#destinations">Destinations</a>
                    </li>
                    <li>
                        <a class="text-muted hover:text-text transition-colors" href="#booking">Booking
                            preview</a>
                    </li>
                    <li>
                        <a class="text-muted hover:text-text transition-colors" href="#testimonials">Traveler
                            stories</a>
                    </li>
                    <li>
                        <a class="text-muted hover:text-text transition-colors" href="#planner">Trip planner</a>
                    </li>
                </ul>
            </div>
            @php
                $site = db_config('website.site', [
                    'email' => 'hello@auroraatlas.example',
                    'phone' => '+1 (555) 013-2025',
                    'phone2' => '',
                    'whatsapp' => '',
                    'hours' => 'Mon–Sun • 9am–9pm',
                ]);
            @endphp
            <div>
                <p class="text-sm font-semibold text-text">Contact</p>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li>{{ $site['email'] }}</li>
                    <li>{{ $site['phone'] }}</li>

                    @if($site['phone2'] != '')
                        <li>{{ $site['phone2'] }}</li>
                    @endif
                    <li>Mon–Sun • 9am–9pm</li>
                </ul>
            </div>
        </div>
        <div
            class="mt-10 flex flex-col md:flex-row md:items-center md:justify-between gap-3 border-t border-border/70 pt-8 text-xs text-muted">
            <p>© 2025 {{ db_config('website.seo.name') }}. All rights reserved.</p>
            <div class="flex gap-6">
                <a class="hover:text-text transition-colors" href="{{ url('policies/privacy-policy') }}">Privacy
                    Policy</a>
                <a class="hover:text-text transition-colors" href="{{ url('policies/terms-and-condition') }}">Terms &
                    Conditions</a>
                <a class="hover:text-text transition-colors" href="#">Accessibility</a>
            </div>
        </div>
    </div>
</footer>
@extends('layouts.app')
@section('content')

@section('title', 'Contact Us - Trips And Holiday | UK')


    <main id="main" class="pt-28">
        <section id="policy_hero" class="relative py-20 border-b border-[#00FF00]/20 overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <img class="w-full h-full object-cover bg-center bg-no-repeat " alt="Policy Background"
                    src="{{ asset('storage/' . db_config('website.backgrounds.0.image')) }}" />
            </div>

            <div class="max-w-7xl mx-auto px-4 relative z-10">
                <div
                    class="inline-flex items-center justify-center rounded-xl px-4 py-1 text-xs font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary animate-pulse">
                    Get personilized Travel Experiences
                </div>

                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    <span
                        class="bg-gradient-to-r from-primary via-accent to-accent2 bg-clip-text text-transparent neon-text">
                        Contact Us
                    </span>
                </h1>

                <p class="text-xl text-muted max-w-2xl mb-8">
                    Trips And Holiday is a travel metasearch site that finds and compares the best offers on flights,
                    hotels, car rentals and package holidays. We're free, which means that we never add any booking fees,
                    and we never use cookies to inflate price
                </p>
            </div>
        </section>

        <section id="booking_preview_no_commitment" class="py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-12 gap-8 items-start">
                    <div class="col-span-12">
                        <h2 class="font-heading text-3xl sm:text-4xl text-text">
                            Get in touch with us for more personilized plans
                        </h2>
                        <p class="mt-3 text-muted">
                            Have questions or need travel assistance? Reach out to our expert team and we'll help you plan
                            your perfect trip.
                        </p>
                    </div>
                    <div class="lg:col-span-7">
                        <div class="rounded-2xl border border-border/70 bg-surface/60 shadow-glow overflow-hidden">
                            <div class="p-5 sm:p-6 border-b border-border/70">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-text">
                                            Contact Overview
                                        </p>
                                        <p class="mt-1 text-sm text-muted">
                                            Fill out the form and our travel experts will get back to you promptly.
                                        </p>
                                    </div>
                                    <span id="dealBadge"
                                        class="hidden sm:inline-flex items-center rounded-full border border-border/70 bg-white/5 px-3 py-1 text-xs text-muted">
                                        Trusted Service
                                    </span>
                                </div>

                            </div>
                            <div class="p-5 sm:p-6 grid gap-4">
                                <div class="grid sm:grid-cols-3 gap-4">
                                    <!-- Fast Response Time -->
                                    <div class="rounded-2xl border border-border/70 bg-white/5 p-4">
                                        <p class="text-xs text-muted">Average response time</p>
                                        <p class="mt-2 text-xl font-semibold text-text">
                                            Under 15 minutes
                                        </p>
                                        <p class="mt-2 text-xs text-muted">
                                            Calls, WhatsApp & email support
                                        </p>
                                    </div>
                                    <!-- Trustpilot Reviews -->
                                    <div class="rounded-2xl border border-border/70 bg-white/5 p-4">
                                        <p class="text-xs text-muted">Trustpilot rating</p>
                                        <p class="mt-2 text-xl font-semibold text-text">
                                            ★★★★★ {{ db_config('website.site.trustpiolet') }}/5
                                        </p>
                                        <p class="mt-2 text-xs text-muted">
                                            Rated by real travelers worldwide
                                        </p>
                                    </div>

                                    <!-- Peace of Mind -->
                                    <div class="rounded-2xl border border-border/70 bg-white/5 p-4">
                                        <p class="text-xs text-muted">Travel with confidence</p>
                                        <p class="mt-2 text-xl font-semibold text-text">
                                            ATOL protected
                                        </p>
                                        <p class="mt-2 text-xs text-muted">
                                            Secure bookings & trusted partners
                                        </p>
                                    </div>
                                </div>
                                <div class="rounded-2xl border border-border/70 bg-surface2/60 p-5">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold">Get in touch</p>
                                        <p class="text-xs text-muted">We’re here to help</p>
                                    </div>

                                    <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
                                        <!-- Phone -->
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-primary/15 text-primary border border-border/70">
                                                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M22 16.9v3a2 2 0 0 1-2.2 2
                                                                                                                                                                         19.8 19.8 0 0 1-8.6-3
                                                                                                                                                                         19.5 19.5 0 0 1-6-6
                                                                                                                                                                         19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3
                                                                                                                                                                         a2 2 0 0 1 2 1.7
                                                                                                                                                                         12.8 12.8 0 0 0 .7 2.8
                                                                                                                                                                         2 2 0 0 1-.5 2.1L8.1 9.9
                                                                                                                                                                         a16 16 0 0 0 6 6l1.3-1.3
                                                                                                                                                                         a2 2 0 0 1 2.1-.5
                                                                                                                                                                         12.8 12.8 0 0 0 2.8.7
                                                                                                                                                                         a2 2 0 0 1 1.7 2Z"
                                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                </svg>
                                            </span>
                                            <div>
                                                <p class="font-medium text-text">Phone</p>
                                                <p class="text-muted text-sm">
                                                    {{ db_config('website.site.phone') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-accent/15 text-accent border border-border/70">

                                                <x-heroicon-o-envelope class="h-4 w-4" />
                                            </span>
                                            <div>
                                                <p class="font-medium text-text">Email</p>
                                                <p class="text-muted text-sm">
                                                    {{ db_config('website.site.email') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- WhatsApp -->
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-good/15 text-good border border-border/70">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-4 2-4"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
                                                </svg>
                                            </span>
                                            <div>
                                                <p class="font-medium text-text">WhatsApp</p>
                                                <p class="text-muted text-sm">
                                                    {{ db_config('website.site.whatsapp') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Address -->
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="mt-1 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-good/15 text-good border border-border/70">
                                                <x-heroicon-o-map-pin class="h-4 w-4" />
                                            </span>
                                            <div>
                                                <p class="font-medium text-text">Office address</p>
                                                <p class="text-muted text-sm">
                                                    {{ db_config('website.site.address') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-3">
                                    <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                                        href="{{route('home')  }}">Plan Your Trip
                                        <x-heroicon-s-arrow-top-right-on-square class="w-5 h-5 ms-2" />
                                    </a>
                                    <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                                        href="{{ url('policies/terms-and-condition') }}">Terms and Condition</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <div class=" rounded-2xl border border-border/70 bg-surface/60 p-5 sm:p-6 shadow-glow">
                            <livewire:forms.contact lazy />
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <x-sections.spread-the-cost />
        <x-sections.airline-slider />
        <x-sections.newsletter />
    </main>

@endsection
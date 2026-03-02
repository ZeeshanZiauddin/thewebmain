<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<header class="fixed top-0 left-0 right-0 z-50">
    <nav
        class="mx-auto mt-4 w-[min(1120px,calc(100%-2rem))] rounded-2xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow">
        <div class="flex items-center justify-between px-4 py-4 sm:px-6">
            <a class="group inline-flex items-center gap-3 rounded-xl  focus:outline-none focus:ring-2 focus:ring-primary"
                href="{{ route('home') }}" wire:navigate>

                <img loading="lazy" class="w-16 " src="{{ asset('logo.png') }}" alt="Trips & Holiday - UK">

                <span class="leading-tight">
                    <span class="block font-semibold tracking-tight text-text">Trips & Holiday</span>
                    <span class="block text-xs text-muted">Where Journey Begans</span>
                </span>

            </a>

            <!-- Desktop links -->

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-1">
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-muted hover:text-text hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('home') }}" wire:navigate.hover>Home</a>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-muted hover:text-text hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('about') }}" wire:navigate.hover>About</a>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-muted hover:text-text hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('contact') }}" wire:navigate.hover>Contact</a>
                <a class="rounded-xl px-3 py-2 text-sm font-medium text-muted hover:text-text hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('umrah.list') }}" wire:navigate.hover>Umrah</a>
            </div>
            <div class="hidden md:flex items-center gap-3">
                <a class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('contact') }}">Get a quote</a>
                <a class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary"
                    href="{{ route('home') }}">Book Flights</a>
            </div>

            <!-- Mobile Toggle -->
            <button id="menuBtn"
                class="md:hidden inline-flex items-center justify-center rounded-xl p-2 text-muted hover:text-text hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                aria-controls="mobileMenu" aria-expanded="false" aria-haspopup="dialog">
                <span class="sr-only">Open menu</span>
                <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    </path>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile menu dialog -->
    <div id="mobileMenu" class="fixed inset-0 z-[60] hidden" aria-label="Mobile navigation" aria-modal="true"
        role="dialog">
        <div id="menuBackdrop" class="absolute inset-0 bg-black/60"></div>
        <div class="absolute inset-x-0 top-0 p-4">
            <div class="mx-auto w-[min(640px,calc(100%-0rem))] rounded-2xl border border-border bg-surface shadow-glow">
                <div class="flex items-center justify-between px-4 py-4">
                    <span class="font-semibold">Aurora Atlas</span>
                    <button id="menuClose"
                        class="inline-flex items-center justify-center rounded-xl p-2 text-muted hover:text-text hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                        <span class="sr-only">Close menu</span>
                        <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"></path>
                        </svg>
                    </button>
                </div>
                <div class="px-4 pb-4">
                    <div class="grid gap-2">
                        <a class="rounded-xl px-3 py-3 text-sm font-medium bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                            href="#destinations">Destinations</a>
                        <a class="rounded-xl px-3 py-3 text-sm font-medium bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary hidden md:block"
                            href="#booking">Booking preview</a>
                        <a class="rounded-xl px-3 py-3 text-sm font-medium bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                            href="#testimonials">Stories</a>
                        <a class="rounded-xl px-3 py-3 text-sm font-medium bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                            href="#planner">Trip planner</a>
                    </div>
                    <div class="mt-4 grid gap-2">
                        <a class="inline-flex items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold border border-border bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                            href="#booking">Get a quote</a>
                        <a class="inline-flex items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors focus:outline-none focus:ring-2 focus:ring-primary hidden md:inline-flex"
                            href="#planner">Start Trip Planner</a>
                    </div>
                    <p class="mt-4 text-xs text-muted">
                        Tip: press
                        <kbd class="rounded bg-white/10 px-1 py-0.5">Esc</kbd> to close.
                    </p>
                </div>
            </div>
        </div>
    </div>
</header>
@extends('components.layouts.app')
@section('content')




    <main id="main" class="pt-28">
        <!-- Hero -->
        <x-sections.hero2 />
        <!-- Trust Strip -->
        <x-sections.trust-strip />
        <!-- Spread The Cost -->
        <x-sections.spread-the-cost />

        <livewire:section.destination-section defer />

        <!-- Airline Slider -->
        <x-sections.airline-slider />

        <!-- Install Pwa Section -->
        <x-sections.pwa-install />

        <!-- Reviews Sections -->
        <livewire:section.review />

        <!-- News Letter Sections -->
        <x-sections.newsletter />
    </main>


@endsection
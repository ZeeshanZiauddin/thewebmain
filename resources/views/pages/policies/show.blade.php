<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

@extends('components.layouts.app')
@section('content')


@section('title', $policy->meta_title)

@section('description', content: $policy->meta_description)


    <main id="main" class="pt-28">
        <!-- Hero Section -->
        <section id="policy_hero" class="relative py-20 border-b border-[#00FF00]/20 overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <img class="w-full h-full object-cover bg-center bg-no-repeat " alt="Policy Background"
                    src="{{ asset('storage/' . db_config('website.backgrounds.0.image')) }}" />
            </div>

            <div class="max-w-7xl mx-auto px-4 relative z-10">
                <div
                    class="inline-flex items-center justify-center rounded-xl px-4 py-1 text-xs font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary animate-pulse">
                    {{ $policy->meta_title }}
                </div>

                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    <span
                        class="bg-gradient-to-r from-primary via-accent to-accent2 bg-clip-text text-transparent neon-text">
                        {{ $policy->title }}
                    </span>
                </h1>

                <p class="text-xl text-muted max-w-2xl mb-8">
                    {{ $policy->meta_description }}
                </p>
            </div>
        </section>

        <!-- Policy Content Section -->
        <section class="py-24 border-t grid gap-4 rounded-2xl border-border/70 p-5 sm:p-6">
            <div class="max-w-7xl mx-auto px-4">
                <article class="prose dark:prose-invert sm:w-[80%]">
                    {{ \Filament\Forms\Components\RichEditor\RichContentRenderer::make($policy->content) }}
                </article>
            </div>
        </section>
        <x-sections.newsletter />
    </main>

@endsection
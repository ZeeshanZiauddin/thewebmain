<?php

use Livewire\Component;

new class extends Component {
    // Define the properties that can be passed to this component
    public $title = 'Default Title';
    public $badge = '';
    public $image = '';
    public $border = 'border-[#00FF00]/20';
    public $description = '';

    // If you use this as a nested component, mount will catch the passed data
    public function mount($title = null, $badge = null, $image = null, $description = null)
    {
        $this->title = $title ?? $this->title;
        $this->badge = $badge ?? $this->badge;
        $this->image = $image ?? asset('storage/' . db_config('website.image.2'));
        $this->description = $description ?? $this->description;
    }
};
?>

<section id="hero_section" class="relative pt-20 pb-12 border-b {{ $border }} overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <img class="w-full h-full object-cover" src="{{ $image }}" alt="{{ $title }}" />
    </div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        @if($badge)
            <div
                class="inline-flex items-center justify-center rounded-xl px-4 py-1 text-xs font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary animate-pulse mb-1">
                {{ $badge }}
            </div>
        @endif

        <h1 class="text-5xl md:text-7xl font-bold text-white mb-4 leading-tight">
            <span class="bg-gradient-to-r from-primary via-accent to-accent2 bg-clip-text text-transparent neon-text">
                {{ $title }}
            </span>
        </h1>

        <div class="text-xl text-muted max-w-2xl mb-8">
            @if($description)
                {{ $description }}
            @else
                {{ $slot }}
            @endif
        </div>

        {{-- For Livewire, we can also use a named slot for buttons/actions --}}
        @if(isset($actions))
            <div class="mt-4 flex gap-4">
                {{ $actions }}
            </div>
        @endif
    </div>
</section>
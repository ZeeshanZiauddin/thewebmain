<?php

use Livewire\Component;
use Livewire\Attributes\Computed;

new class extends Component {
    public $activeFilter = 'all';
    public $siteCurrency = '$';

    public $destinations = [
        [
            'name' => 'Santorini',
            'type' => 'beach',
            'tagline' => 'Aegean Blue',
            'desc' => 'Sunset sails, cliffside stays, slow mornings.',
            'price' => 1120,
            'img' => 'https://images.unsplash.com/photo-1504512485720-7d83a16ee930?auto=format&fit=crop&q=80&w=300',
            'btn_text' => 'View trip',
            'btn_type' => 'primary',
        ],
        [
            'name' => 'Tokyo',
            'type' => 'city',
            'tagline' => 'Neon Nights',
            'desc' => 'Food trails, design districts, quiet temples.',
            'price' => 1640,
            'img' => 'https://images.unsplash.com/photo-1549692520-acc6669e2f0c?auto=format&fit=crop&q=80&w=300',
            'btn_text' => 'Watch prices',
            'btn_type' => 'secondary',
        ],
        [
            'name' => 'Patagonia',
            'type' => 'mountain',
            'tagline' => 'Wild Green',
            'desc' => 'Hikes, glaciers, and wind-in-your-hair views.',
            'price' => 2090,
            'img' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&q=80&w=300',
            'btn_text' => 'View trip',
            'btn_type' => 'primary',
        ],
        [
            'name' => 'Marrakech',
            'type' => 'city',
            'tagline' => 'Spice Gold',
            'desc' => 'Souks, riads, rooftop tea at golden hour.',
            'price' => 980,
            'img' => 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&q=80&w=300',
            'btn_text' => 'Build itinerary',
            'btn_type' => 'secondary',
        ],
        [
            'name' => 'Tromsø',
            'type' => 'aurora mountain',
            'tagline' => 'Aurora Violet',
            'desc' => 'Aurora hunts, fjords, cozy cabins, polar nights.',
            'price' => 1520,
            'img' => 'https://images.unsplash.com/photo-1482192505345-5655af888cc4?auto=format&fit=crop&q=80&w=300',
            'btn_text' => 'View trip',
            'btn_type' => 'primary',
        ],
        [
            'name' => 'Bali',
            'type' => 'beach',
            'tagline' => 'Lagoon Cyan',
            'desc' => 'Surf breaks, temples, rice terraces, sunsets.',
            'price' => 1240,
            'img' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&q=80&w=300',
            'btn_text' => 'Save spot',
            'btn_type' => 'secondary',
        ],
    ];

    public function mount()
    {
        // Fallback to '$' if the helper isn't available
        $this->siteCurrency = function_exists('db_config')
            ? db_config('website.site.currency')
            : '$';
    }

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    #[Computed]
    public function filteredDestinations()
    {
        return $this->activeFilter === 'all'
            ? $this->destinations
            : array_filter($this->destinations, fn($d) => in_array($this->activeFilter, explode(' ', $d['type'])));
    }
};
?>

<section id="destinations_in_vibrant_color" class="py-14 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div>
                <h2 class="font-heading text-3xl sm:text-4xl text-text">
                    Destinations in vibrant color
                </h2>
                <p class="mt-3 text-muted max-w-2xl">
                    Pick a vibe. We’ll match flights, stays, and experiences to your pace.
                </p>
            </div>

            <div class="flex flex-wrap gap-2" aria-label="Destination filters" role="group">
                @foreach(['all', 'beach', 'city', 'mountain', 'aurora'] as $filter)
                            <button wire:click="setFilter('{{ $filter }}')" wire:loading.attr="disabled"
                                wire:target="setFilter('{{ $filter }}')" class="flex items-center rounded-full border border-border/70 px-4 py-2 text-sm font-medium transition-all
                                        {{ $activeFilter === $filter
                    ? 'bg-white/10 text-text border-border/70 cursor-not-allowed'
                    : 'bg-white/5 text-muted border-border/70 cursor-pointer hover:bg-white/10' }}"
                                aria-pressed="{{ $activeFilter === $filter ? 'true' : 'false' }}" {{ $activeFilter === $filter ? 'disabled' : '' }}>

                                <span wire:loading wire:target="setFilter('{{ $filter }}')"
                                    class="animate-spin inline-block w-4 h-4 border-2 border-current border-t-transparent rounded-full mr-2">
                                </span>
                                <span>{{ ucfirst($filter) }}</span>
                            </button>
                @endforeach
            </div>
        </div>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($this->filteredDestinations as $dest)
                <article class="destinationCard group rounded-2xl border border-border/70 bg-surface/60 overflow-hidden shadow-glow
                                    transform transition-transform duration-300 hover:scale-[1.02]"
                    wire:key="dest-{{ Str::slug($dest['name']) }}" wire:transition>
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary/15 via-accent/10 to-transparent"></div>
                        <img loading="lazy" class="h-52 w-full object-cover" alt="{{ $dest['name'] }}"
                            src="{{ $dest['img'] }}" />
                        <span
                            class="absolute top-4 left-4 inline-flex items-center rounded-full bg-canvas/70 backdrop-blur px-3 py-1 text-xs font-medium text-text border border-border/70">
                            {{ $dest['tagline'] }}
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-text">{{ $dest['name'] }}</h3>
                        <p class="mt-1 text-sm text-muted">{{ $dest['desc'] }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <p class="text-sm text-muted">
                                from <span class="text-text font-semibold">{{ $siteCurrency }}{{ $dest['price'] }}</span>
                            </p>
                            <button class="cursor-pointer inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold
                                    {{ $dest['btn_type'] === 'primary' ? 'text-ink bg-primary hover:bg-primaryHover' : 'text-text border border-border/70 bg-white/5 hover:bg-white/10' }}
                                    transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                                {{ $dest['btn_text'] }}
                                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="{{ $dest['btn_type'] === 'primary' ? 'M5 12h14m-6-6 6 6-6 6' : 'M19 21 12 16 5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z' }}"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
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
                    <button wire:click="{{ $activeFilter !== $filter ? "setFilter('$filter')" : '' }}"
                        wire:loading.attr="disabled" wire:target="setFilter('{{ $filter }}')"
                        class="filterBtn flex items-center rounded-full border border-border/70 px-4 py-2 text-sm font-medium
                           {{ $activeFilter === $filter ? 'bg-white/10 text-text border-border/70 cursor-not-allowed' : 'bg-white/5 text-muted border-border/70 cursor-pointer' }}"
                        aria-pressed="{{ $activeFilter === $filter ? 'true' : 'false' }}" {{ $activeFilter === $filter ? 'disabled' : '' }}>
                        <span wire:loading wire:target="setFilter('{{ $filter }}')"
                            class="animate-spin inline-block w-4 h-4 border-2 border-current border-t-transparent rounded-full mr-2">
                        </span>
                        <span x-text="'{{ ucfirst($filter) }}'"></span>
                    </button>

                @endforeach

            </div>

        </div>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($filteredDestinations as $dest)
                <article class="destinationCard group rounded-2xl border border-border/70 bg-surface/60 overflow-hidden shadow-glow
                                               transform transition-transform duration-300 hover:scale-[1.02]"
                    wire:transition>
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary/15 via-accent/10 to-transparent">
                        </div>
                        <img loading="lazy" class="h-52 w-full object-cover" alt="{{ $dest['name'] }}" loading="lazy"
                            src="{{ $dest['img'] }}" sizes="(max-width: 768px) 100vw, 360px" />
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
                            <button
                                class="cursor-pointer inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold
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
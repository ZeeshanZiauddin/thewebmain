<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Review as ReviewModel;

new class extends Component {
    public bool $umrah = false; // default

    #[Computed]
    public function reviews()
    {
        return ReviewModel::active()
            ->when($this->umrah, function ($query) {
                $query->where('platform', \App\Enums\ReviewPlatform::Umrah);
            })
            ->latest()
            ->get();
    }
};
?>

<section id="traveler_stories" x-data="{
        index: 0,
        perPage: 1,
        cardWidth: 0,
        total: {{ $this->reviews->count() }},
        init() {
            this.updatePerPage()
            window.addEventListener('resize', () => this.updatePerPage())
        },
        updatePerPage() {
            this.perPage = window.innerWidth >= 768 ? 3 : 1
            this.cardWidth = this.$refs.viewport.offsetWidth / this.perPage
            this.index = Math.min(this.index, this.total - this.perPage)
        },
        next() {
            if (this.index < this.total - this.perPage) this.index++
        },
        prev() {
            if (this.index > 0) this.index--
        }
    }" class="py-14 sm:py-16 overflow-hidden">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div>
                <h2 class="font-heading text-3xl sm:text-4xl text-text">
                    Traveler stories
                </h2>
                <p class="mt-3 text-muted max-w-2xl">
                    A few notes from people who wanted the magic <span class="italic">&amp;</span> the logistics.
                </p>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <button @click="prev" :disabled="index === 0"
                    class="rounded-xl border border-border/70 bg-surface/60 cursor-pointer disabled:cursor-not-allowed px-4 py-2 text-sm disabled:opacity-40 transition-opacity">
                    ← Prev
                </button>

                <button @click="next" :disabled="index >= total - perPage"
                    class="rounded-xl border border-border/70 bg-surface/60 cursor-pointer disabled:cursor-not-allowed px-4 py-2 text-sm disabled:opacity-40 transition-opacity">
                    Next →
                </button>
            </div>
        </div>

        <div class="relative mt-8 overflow-hidden" x-ref="viewport">
            <div class="flex gap-6 transition-transform duration-500 ease-out"
                :style="`transform: translateX(-${index * cardWidth}px)`">

                @foreach ($this->reviews as $review)
                    <figure wire:key="review-{{ $review->id }}"
                        class="flex-shrink-0 rounded-2xl border border-border/70 bg-surface/60 p-6 shadow-glow flex flex-col justify-between"
                        :style="`width: ${cardWidth}px`" style="min-width: 0;">
                        <blockquote class="text-sm text-muted">
                            “{{ $review->message }}”
                        </blockquote>

                        <figcaption class="mt-5 flex items-center gap-3">
                            <span
                                class="h-10 w-10 p-1 rounded-xl bg-gradient-to-br from-accent/30 to-accent2/25 border overflow-hidden border-border/70">
                                <img src="{{ asset('images/socials/trust-piolet.webp') }}" loading="lazy"
                                    class="w-full object-contain" alt="Trustpilot">
                            </span>

                            <div>
                                <p class="text-sm font-semibold text-text">
                                    {{ $review->customer_name ?? 'Happy Traveler' }}
                                </p>
                                <p class="text-xs text-muted">
                                    {{ $review->agent_name ?? 'Our Travel Expert' }}
                                </p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>

        <div class="flex md:hidden justify-center mt-6 items-center gap-3">
            <button @click="prev" :disabled="index === 0"
                class="rounded-xl flex items-center border border-border/70 bg-surface/60 cursor-pointer px-4 py-2 text-sm disabled:opacity-40">
                ← Prev
            </button>

            <button @click="next" :disabled="index >= total - perPage"
                class="rounded-xl flex items-center border border-border/70 bg-surface/60 cursor-pointer px-4 py-2 text-sm disabled:opacity-40">
                Next →
            </button>
        </div>
    </div>
</section>
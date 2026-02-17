<section id="hero" class="relative">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-18 lg:py-20">
        <div class="grid lg:grid-cols-12 order-reverse gap-10 items-center">
            <div class="lg:col-span-6">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-border/70 bg-white/5 px-4 py-2 text-sm text-muted">
                    <span
                        class="inline-flex h-2 w-2 rounded-full bg-good shadow-[0_0_0_4px_rgba(34,197,94,0.18)]"></span>
                    New: Aurora itineraries for winter skies
                </div>
                <h1 class="mt-5 font-heading text-4xl sm:text-5xl lg:text-6xl tracking-tight text-text">
                    Find your next
                    <span
                        class="bg-gradient-to-r from-primary via-accent to-accent2 bg-clip-text text-transparent">glow-worthy</span>
                    getaway.
                </h1>
                <p class="mt-5 text-lg text-muted max-w-xl">
                    Explore vibrant destinations, preview real-world booking
                    options, and build a day-by-day itinerary — all without losing
                    the spark.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary"
                        href="#planner">Start Trip Planner</a>
                    <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                        href="#destinations">Browse destinations</a>
                </div>
                <dl class="mt-10 grid grid-cols-3 gap-3 max-w-xl">
                    <div class="rounded-2xl border border-border/70 bg-surface/60 p-4">
                        <dt class="text-xs text-muted">Avg. quote time</dt>
                        <dd class="mt-1 text-lg font-semibold text-text">45 sec</dd>
                    </div>
                    <div class="rounded-2xl border border-border/70 bg-surface/60 p-4">
                        <dt class="text-xs text-muted">Traveler rating</dt>
                        <dd class="mt-1 text-lg font-semibold text-text">4.9/5</dd>
                    </div>
                    <div class="rounded-2xl border border-border/70 bg-surface/60 p-4">
                        <dt class="text-xs text-muted">Trips planned</dt>
                        <dd class="mt-1 text-lg font-semibold text-text">12k+</dd>
                    </div>
                </dl>
            </div>
            <div class="lg:col-span-6">
                <div class="relative">
                    <div
                        class="absolute -inset-8 rounded-[2rem] aurora-layer opacity-50 blur-2xl reduce-motion:no-anim animate-aurora">
                    </div>
                    <div
                        class="relative rounded-[2rem] border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow overflow-hidden">
                        <div class="p-5 sm:p-6">
                            @livewire('main-form')
                        </div>
                        <div class="border-t border-border/70 bg-surface2/60 p-5 sm:p-6">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium">Highlights</p>
                                <p class="text-xs text-muted">Curated for first-timers</p>
                            </div>
                            <ul class="mt-4 grid sm:grid-cols-2 gap-3 text-sm text-muted">
                                <li class="flex gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-primary"></span>
                                    Cheapest fares guaranteed
                                </li>
                                <li class="flex gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-accent"></span>
                                    Fast & easy booking
                                </li>
                                <li class="flex gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-accent2"></span>
                                    Handpicked popular destinations
                                </li>
                                <li class="flex gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-warn"></span>
                                    Flexible cancellation policies
                                </li>

                            </ul>
                        </div>


                    </div>
                    <div class="absolute -bottom-6 -left-4 hidden sm:block" x-data="{
        percentage: 0,
        init() {
            const storedPercentage = localStorage.getItem('livePricePercentage');
            const storedTime = localStorage.getItem('livePriceTimestamp');
            const now = Date.now();

            if (storedPercentage && storedTime && now - storedTime < 15) {
                // Use stored value if less than 15 minutes old
                this.percentage = storedPercentage;
            } else {
                // Generate new random percentage 4-12
                this.percentage = Math.floor(Math.random() * 9) + 4;
                localStorage.setItem('livePricePercentage', this.percentage);
                localStorage.setItem('livePriceTimestamp', now);
            }
        }
     }" x-init="init()">
                        <div
                            class="reduce-motion:no-anim animate-floaty rounded-2xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow px-4 py-3">
                            <p class="text-xs text-muted">Live price watch</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                Fares ↘ <span x-text="percentage"></span>% this week
                            </p>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</section>
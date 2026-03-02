<section id="hero" x-data="bgSlider()" x-init="start()" class="relative mb-42">
    <!-- Background images -->
    <template x-for="(image, index) in images" :key="index">
        <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 z-0"
            :style="`background-image: url('${image}')`" :class="current === index ? 'opacity-100' : 'opacity-0'">
        </div>
    </template>

    <!-- Overlay -->
    <div class="absolute inset-0 bg-[#231e55]/70 z-2"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6  lg:px-8 py-14 sm:py-18 lg:py-20  z-3">
        <div class=" order-reverse gap-10 items-center">
            <div class="mb-4 mb-30">
                <div
                    class="inline-flex items-center gap-2  rounded-full border border-border/70 bg-white/5 px-4 py-2 text-sm text-muted">
                    <span
                        class="inline-flex h-2 w-2 rounded-full bg-good shadow-[0_0_0_4px_rgba(34,197,94,0.18)]"></span>
                    New: Aurora itineraries for winter skies
                </div>
                <h1 class="mt-5 font-heading text-4xl sm:text-5xl  lg:text-6xl tracking-tight text-text">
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
                <!-- <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary"
                        href="#planner">Start Trip Planner</a>
                    <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                        href="#destinations">Browse destinations</a>
                </div> -->
            </div>
            <div class="md:absolute -bottom-[30%]  w-full md:w-[90%] lg:w-7xl">
                <livewire:forms.main lazy />
            </div>
        </div>
    </div>
</section>
<script>
    function bgSlider() {
        return {
            images: [
                "{{ asset('storage/' . db_config('website.image.0')) }} ",
                "{{ asset('storage/' . db_config('website.image.1')) }} ",
                "{{ asset('storage/' . db_config('website.image.2')) }} ",
            ],
            current: 0,
            start() {
                setInterval(() => {
                    this.current = (this.current + 1) % this.images.length
                }, 5000) // change every 5 seconds
            }
        }
    }
</script>
<?php

use Livewire\Component;

new class extends Component {
    public array $bgImages = [];

    public function mount()
    {
        // Fetch once and store in a public property
        // This assumes db_config returns the array or null
        $images = db_config('settings-umrah.umrah_bg_images') ?: [];

        // Map paths to full URLs immediately
        $this->bgImages = array_map(fn($path) => asset('storage/' . $path), $images);
        // dd($this->bgImages);
    }
};
?>

<section id="umrah-hero" x-data="bgSlider({{ json_encode($bgImages) }})" x-init="start()" class="relative mb-42">

    <template x-for="(image, index) in images" :key="index">
        <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000"
            :style="`background-image: url('${image}')`"
            :class="current === index ? 'opacity-100 z-1' : 'opacity-0 z-0'">
        </div>
    </template>

    <div class="absolute inset-0 bg-surface/70 z-2"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-18 lg:py-20 z-3">
        <div class="order-reverse gap-10 items-center">
            <div class="mb-4 mb-16">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-border/70 bg-white/5 px-4 py-2 text-sm text-muted">
                    <span
                        class="inline-flex h-2 w-2 rounded-full bg-good shadow-[0_0_0_4px_rgba(34,197,94,0.18)]"></span>
                    2026 Umrah Packages – UK Departures
                </div>

                <h1 class="mt-5 font-heading text-3xl sm:text-4xl lg:text-5xl tracking-tight text-text">
                    Begin your
                    <span class="bg-gradient-to-r from-primary via-accent to-accent2 bg-clip-text text-transparent">
                        Umrah journey
                    </span>
                    with ease
                </h1>

                <p class="mt-4 text-base text-muted max-w-lg">
                    Trusted Umrah packages from the UK with flights, hotels near Haram, and visa support —
                    designed for a smooth and comfortable spiritual journey.
                </p>
            </div>

            <div class="md:absolute -bottom-[30%] w-full md:w-[90%] lg:w-7xl">
                <livewire:forms.umrah lazy />
            </div>
        </div>
    </div>
</section>

<script>
    function bgSlider(initialImages) {
        return {
            images: initialImages,
            current: 0,
            start() {
                if (this.images.length === 0) return;
                setInterval(() => {
                    this.current = (this.current + 1) % this.images.length
                }, 5000)
            }
        }
    }
</script>
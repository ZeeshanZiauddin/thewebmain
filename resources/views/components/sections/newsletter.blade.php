<section id="trip-newsletter" class="py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] border border-border/70 bg-surface/70 shadow-glow">
            <div class="absolute -inset-16 aurora-layer opacity-60 blur-2xl reduce-motion:no-anim animate-aurora"
                aria-hidden="true"></div>
            <div class="relative p-8 sm:p-10 lg:p-12">
                <div class="grid lg:grid-cols-12 gap-8 items-center">

                    <!-- Left: Newsletter Info -->
                    <div class="lg:col-span-7">
                        <h2 class="font-heading text-3xl sm:text-4xl text-text">
                            Get Updated When Price is Lower.
                        </h2>
                        <p class="mt-3 text-muted max-w-2xl">
                            We respect your privacy. Your information is used only to send price alerts
                            and travel updates related to your request. We never sell or share your data
                            with third parties. You can unsubscribe anytime.
                        </p>
                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                                href="{{ route('home') }}">Plan Your Trip</a>
                            <a class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary"
                                href="{{ route('home') }}">Specialized Plans</a>
                        </div>
                        <p class="mt-4 text-xs text-muted">
                            Your Information is Safe With us. We'll never share information with third party
                        </p>
                    </div>

                    <!-- Right: Form & Snapshot -->
                    <div class="lg:col-span-5">
                        <livewire:forms.newsletter defer />

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
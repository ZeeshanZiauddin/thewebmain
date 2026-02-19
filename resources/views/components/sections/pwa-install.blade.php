<section id="trip-newsletter" class="py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] border border-border/70 bg-surface/70 shadow-glow">
            <div class="absolute -inset-16 aurora-layer opacity-60 blur-2xl reduce-motion:no-anim animate-aurora"
                aria-hidden="true"></div>
            <div class="relative p-8 sm:p-10 lg:p-12">
                <div class="grid lg:grid-cols-12 gap-8 items-center">
                    <!-- Right: Form & Snapshot -->
                    <div class="lg:col-span-4">
                        <img src="{{ asset('images/pwa-banner.webp') }}" class="max-w-full rounded-2xl "
                            alt="Install PWA" loading="lazy">
                    </div>

                    <!-- Left: Newsletter Info -->
                    <div class="lg:col-span-8">
                        <h2 class="font-heading text-3xl sm:text-4xl text-text">Get the Best Experience!</h2>
                        <p class="text-muted mb-4">
                            Install the Trips & Holiday app to make your travel planning faster, easier, and more
                            enjoyable.
                            Access your bookings, discover top destinations, and stay updated with the latest travel
                            deals right from your device.
                        </p>

                        <ul class="space-y-2 text-muted">
                            <li class="flex items-start">
                                <span class="text-red-600 mr-2 mt-1">✔</span>
                                <span><strong>Access Anytime:</strong> View your trips and plans even when you’re
                                    offline or traveling abroad.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-600 mr-2 mt-1">✔</span>
                                <span><strong>Stay Informed:</strong> Get instant notifications about new deals,
                                    discounts, and exclusive offers.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-600 mr-2 mt-1">✔</span>
                                <span><strong>Quick Bookings:</strong> Find and book flights, hotels, and experiences in
                                    just a few taps.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-600 mr-2 mt-1">✔</span>
                                <span><strong>Seamless Experience:</strong> Enjoy smooth navigation and app-like
                                    performance without downloading from the store.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-600 mr-2 mt-1">✔</span>
                                <span><strong>Always Up-to-Date:</strong> Get the latest travel deals and updates
                                    automatically, no manual updates needed.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-red-600 mr-2 mt-1">✔</span>
                                <span><strong>Save Data & Time:</strong> The app loads quickly and reduces unnecessary
                                    data usage, so you can plan trips efficiently.</span>
                            </li>
                        </ul>

                        <div x-data="pwaInstall()">
                            <button
                                class=" rounded-xl mt-4 px-5 py-3 flex items-center text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors focus:outline-none focus:ring-2 focus:ring-primary"
                                @click="installPWA()">
                                <svg width="20" class="me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor" aria-hidden="true" data-slot="icon">
                                    <path
                                        d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z">
                                    </path>
                                    <path
                                        d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z">
                                    </path>
                                </svg> <span x-text="buttonText">Install App</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<script>
    function pwaInstall() {
        return {
            deferredPrompt: null,
            isInstalled: false,
            buttonText: 'Install App',

            init() {
                // Listen for PWA install availability
                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    this.deferredPrompt = e;
                });

                // Detect when app is installed
                window.addEventListener('appinstalled', () => {
                    this.isInstalled = true;
                    this.buttonText = 'App Installed ✅';
                });

                // Check if app is already installed (for iOS/Chrome)
                if (window.matchMedia('(display-mode: standalone)').matches) {
                    this.isInstalled = true;
                    this.buttonText = 'App Installed ✅';
                }
            },

            async installPWA() {
                if (this.isInstalled) {
                    alert('App is already installed!');
                    return;
                }

                if (this.deferredPrompt) {
                    this.deferredPrompt.prompt();
                    const {
                        outcome
                    } = await this.deferredPrompt.userChoice;

                    if (outcome === 'accepted') {
                        this.isInstalled = true;
                        this.buttonText = 'App Installed ✅';
                        alert('App installed successfully!');
                    } else {
                        alert('Installation cancelled.');

                    }

                    this.deferredPrompt = null;
                } else {
                    alert('Installation not available on this device.');
                }
            }
        }
    }
</script>
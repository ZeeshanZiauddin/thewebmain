<?php

use Livewire\Component;
use Illuminate\Support\Carbon;


new class extends Component {

    public bool $shouldShow = false;

    public function mount()
    {
        $dismissedUntil = session('pwa_dismissed_until');

        if (!$dismissedUntil || Carbon::now()->greaterThan($dismissedUntil)) {
            $this->shouldShow = true;
        }
    }

    public function dismiss()
    {
        session([
            'pwa_dismissed_until' => Carbon::tomorrow()
        ]);

        $this->shouldShow = false;
    }
};
?>

<div>
    @if($shouldShow)
        <div x-data="pwaPopup(@entangle('shouldShow'))" x-init="init()" x-show="visible" x-transition x-cloak
            class="fixed bottom-6 right-6 w-80 px-4 py-3 z-20 rounded-2xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow">
            <div class="flex justify-between items-start">
                <h3 class="font-heading text-lg text-text">
                    Install Trips & Holiday
                </h3>

                <button wire:click="dismiss" @click="visible = false"
                    class="text-gray-200 hover:text-gray-400 transition cursor-pointer duration-200 ease-in-out transform hover:scale-110">
                    <x-heroicon-c-x-mark width="26" />
                </button>
            </div>

            <p class="text-sm text-muted mt-2">
                Install the app for faster bookings, offline access, and instant travel deal alerts.
            </p>

            <div class="mt-4 flex gap-3">
                <button @click="install()"
                    class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-2 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary">
                    <span x-text="buttonText"></span>
                </button>

                <button wire:click="dismiss" @click="visible = false"
                    class="inline-flex cursor-pointer items-center justify-center rounded-xl px-5 py-2 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                    Later
                </button>
            </div>
        </div>
    @endif
</div>

<script>
    function pwaPopup(entangledVisible) {
        return {
            deferredPrompt: null,
            visible: entangledVisible,
            buttonText: 'Install',

            init() {
                // If already installed → hide permanently
                if (window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true) {
                    this.visible = false;
                    return;
                }

                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    this.deferredPrompt = e;

                    setTimeout(() => {
                        if (this.visible !== false) {
                            this.visible = true;
                        }
                    }, 3000);
                });

                window.addEventListener('appinstalled', () => {
                    this.visible = false;
                });
            },

            async install() {
                if (!this.deferredPrompt) return;

                this.deferredPrompt.prompt();
                const {
                    outcome
                } = await this.deferredPrompt.userChoice;

                if (outcome === 'accepted') {
                    this.buttonText = 'Installed ✅';
                    this.visible = false;
                }

                this.deferredPrompt = null;
            }
        }
    }
</script>
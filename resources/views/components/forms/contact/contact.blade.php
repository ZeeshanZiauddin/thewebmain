<div>
    @placeholder
    <div class="space-y-4 w-full max-w-2xl mx-auto animate-pulse">
        <div>
            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
            <div class="h-13 bg-white/5 border border-border/70 rounded-xl w-full "></div>
        </div>

        <div>
            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
            <div class="h-13 bg-white/5 border border-border/70 rounded-xl w-full "></div>
        </div>

        <div>
            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
            <div class="h-13 bg-white/5 border border-border/70 rounded-xl w-full "></div>
        </div>

        <div>
            <div class="h-4 bg-white/5 rounded w-20 mb-3"></div>
            <div class="h-32 bg-white/5 border border-border/70 rounded-xl w-full "></div>
        </div>

        <div class="flex justify-end">
            <div class="h-13 bg-primary shadow-lg shadow-primary/20 rounded-xl w-full sm:w-40"></div>
        </div>
    </div>
    @endplaceholder


    <form wire:submit.prevent="submit" class="space-y-4 w-full max-w-2xl mx-auto">
        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium mb-1 text-text">Name</label>
            <input type="text" id="name" wire:model="name" placeholder="John Doe"
                class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium mb-1 text-text">Email</label>
            <input type="email" id="email" wire:model="email" placeholder="example@email.com"
                class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">
            @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-medium mb-1 text-text">Phone</label>
            <input type="tel" id="phone" wire:model="phone" placeholder="+44 20 1234 5678"
                class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">
            @error('phone') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Message -->
        <div>
            <label for="message" class="block text-sm font-medium mb-1 text-text">Message</label>
            <textarea id="message" wire:model="message" placeholder="Your message here..."
                class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary resize-none h-32"></textarea>
            @error('message') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" wire:loading.attr="disabled"
                class="w-full sm:w-auto inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary">
                <span wire:loading
                    class="animate-spin inline-block size-4 border-3 border-current border-t-transparent rounded-[999px] text-primary-foreground"
                    role="status" aria-label="loading">
                    <span class="sr-only">Submiting...</span>
                </span>
                <span wire:loading.remove>Send Message</span>
                <span wire:loading>Submitting...</span>

                <svg wire:loading.remove class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </button>
        </div>

    </form>

    <!-- Success Notification -->
    <script>
        window.addEventListener('notify', event => {
            alert(event.detail.message);
        });
    </script>

</div>
<div x-data="{ open: @entangle('open') }" class="fixed right-6 bottom-20 z-50 flex flex-col items-end gap-2">

    {{-- Call Back Form --}}
    <div x-show="open" x-transition
        class="rounded-2xl border p-3 border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow">
        <p class="font-heading text-lg  text-text">Get a call back from us now</p>
        <p class="text-sm text-muted mb-3">Enter your phone number below and we will call you soon.</p>

        <form wire:submit.prevent="submit" class="flex flex-col gap-2">
            <input type="tel" wire:model.defer="phone"
                class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="+44 7700 900123">
            @error('phone') <span class="text-xs text-red-500">{{ $message }}</span> @enderror

            <button type="submit"
                class="cursor-pointer mt-2  w-full inline-flex items-center justify-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-ink bg-primary disabled:opacity-50  hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary  transition">
                Request Call
            </button>
        </form>

        @if($message)
            <p class="text-xs text-green-600 mt-2">{{ $message }}</p>
        @endif
    </div>

    {{-- Phone Icon --}}
    <button @click="open = !open"
        class="flex items-center justify-center w-16 h-16 bg-blue-500 rounded-full shadow-lg hover:bg-blue-600 transition-colors"
        title="Request a Call Back">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path
                d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.58.57 1 1 0 011 1v3.5a1 1 0 01-1 1A19.93 19.93 0 014 5a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.21 1.11l-2.24 2.2z" />
        </svg>
    </button>
</div>
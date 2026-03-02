<?php

use Livewire\Component;

new class extends Component {

    public bool $open = false; // controls visibility of the form
    public string $phone = '';
    public string $message = '';

    protected $rules = [
        'phone' => 'required|min:6|max:15',
    ];

    public function toggleForm()
    {
        $this->open = !$this->open;
        $this->message = '';
    }

    public function submit()
    {
        $this->validate();

        // Save the phone number or send notification
        // Example: dispatch event, save to database, send email, etc.
        // For demonstration, we just show a success message
        $this->message = $this->phone . " Thank you! We'll call you soon.";

        // Clear phone input after submit
        $this->phone = '';

        // Optionally, auto-close after 5 seconds
        $this->dispatchBrowserEvent('callback-submitted');
    }
};
?>

<div x-data="{ open: @entangle('open') }" class="fixed right-6 bottom-6 z-10 flex flex-col items-end gap-2">

    {{-- Call Back Form --}}
    {{-- Call Back Form --}}
    <div x-show="open" x-transition
        class="rounded-2xl border p-3 border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow">

        <!-- Header with Close Button -->
        <div class="flex items-start justify-between">
            <div>
                <p class="font-heading text-lg text-text">Get a call back from us now</p>
                <p class="text-sm text-muted">Enter your phone number below and we will call you soon.</p>
            </div>

            <!-- Close Button -->
            <button @click="open = false"
                class="ml-3 cursor-pointer text-muted hover:text-text transition-colors focus:outline-none"
                type="button">
                <x-heroicon-c-x-mark width="26" />
            </button>

        </div>

        <form wire:submit.prevent="submit" class="flex flex-col gap-2 mt-3">
            <input type="tel" wire:model.defer="phone"
                class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="+44 7700 900123">
            @error('phone') <span class="text-xs text-red-500">{{ $message }}</span> @enderror

            <button type="submit"
                class="cursor-pointer mt-2 w-full inline-flex items-center justify-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary">
                Request Call
            </button>
        </form>

        @if($message)
            <p class="text-xs text-green-600 mt-2">{{ $message }}</p>
        @endif
    </div>

    {{-- Phone Icon --}}
    <button @click="open = !open"
        class="flex shake-hover items-center justify-center rounded-full cursor-pointer w-16 h-16 text-sm font-semibold text-ink bg-primary disabled:opacity-50  hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary transition-colors"
        title="Request a Call Back">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path
                d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.58.57 1 1 0 011 1v3.5a1 1 0 01-1 1A19.93 19.93 0 014 5a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.21 1.11l-2.24 2.2z" />
        </svg>
    </button>
</div>
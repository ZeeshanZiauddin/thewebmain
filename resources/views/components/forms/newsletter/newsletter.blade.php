<div class="rounded-2xl border border-border/70 bg-white/5 p-5">
    <p class="text-sm font-semibold text-text">
        Subscribe to Our Newsletter
    </p>

    @if (session()->has('message'))
        <div class="mt-4 p-4 bg-green-600 text-white rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- Form -->
    <form wire:submit.prevent="submit" class="mt-4 grid grid-cols-2 gap-4">

        <div>
            <input type="text" wire:model="from" name="from" placeholder="From"
                class="w-full rounded-xl border border-border/70 bg-surface/60 px-4 py-3" required>
            @error('from') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <input type="text" wire:model="to" name="to" placeholder="To"
                class="w-full rounded-xl border border-border/70 bg-surface/60 px-4 py-3" required>
            @error('to') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="col-span-2">
            <x-form-fields.date-picker type="single" wire:model="departure_date" background="bg-surface/60" />
            @error('departure_date') <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <input type="email" name="email" autocomplete="email" wire:model="email" placeholder="Email"
                class="w-full rounded-xl border border-border/70 bg-surface/60 px-4 py-3" required>
            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <input type="text" name="phone" autocomplete="phone" wire:model="phone" placeholder="Phone"
                class="w-full rounded-xl border border-border/70 bg-surface/60 px-4 py-3" required>
            @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Button spans all columns -->
        <div class="sm:col-span-2  mt-2">
            <button type="submit"
                class="w-full rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                Submit & Subscribe
            </button>
        </div>
    </form>

    <p class="mt-3 text-xs text-muted">
        (Fill the form and let us help you)
    </p>
</div>
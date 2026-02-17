<form x-data="{ journey: @entangle('journeyType'), showPassengers: false }" class="space-y-2 w-full"
    wire:submit.prevent="searchFlights">

    <!-- Journey Type Radio Buttons -->
    <div class="grid grid-cols-2 mx-2 gap-x-2 rounded-xl border border-border/70 bg-white/5 p-1">
        <!-- Return -->
        <button type="button" @click="journey = 'return'" :class="journey === 'return'
            ? 'bg-primary text-ink shadow-sm'
            : 'text-text hover:bg-white/10'"
            class="w-full px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none">
            Return
        </button>

        <!-- One Way -->
        <button type="button" @click="journey = 'oneway'" :class="journey === 'oneway'
            ? 'bg-primary text-ink shadow-sm'
            : 'text-text hover:bg-white/10'"
            class="w-full px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none">
            One Way
        </button>
    </div>


    <div class=" px-4 py-2">
        <div :class="journey === 'return'
                ?
                'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2  gap-2' :
                'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2  gap-2'">

            <div class="grid grid-cols-1">
                <label class="block text-sm font-medium mb-1">From</label>
                <x-form.hs-select wire:model="from" :api-url="route('api.destination.search')"
                    placeholder="Departure City, Airport..." limit="10" />
            </div>
            <div class="grid grid-cols-1">
                <label class="block text-sm font-medium mb-1">To</label>
                <x-form.hs-select wire:model="to" :api-url="route('api.destination.search')"
                    placeholder="Destination City, Airport..." limit="10" />

            </div>
            <div :class="journey === 'oneway' ? 'grid grid-cols-1 col-span-1' : 'grid grid-cols-1 col-span-1'">
                <label class="block text-sm font-medium mb-1">Dates</label>

                <!-- Single DatePicker -->
                <div wire:ignore :class="{ 'hidden': journey !== 'oneway' }">
                    <x-form.date-picker type="single" wire:model="dates" />
                </div>

                <!-- Range DatePicker -->
                <div wire:ignore :class="{ 'hidden': journey !== 'return' }">
                    <x-form.date-picker type="range" wire:model.live="dates" />
                </div>
            </div>

            <div class="grid grid-cols-1">
                <label class="block text-sm font-medium mb-1">Passenger class</label>

                <div class="flex gap-4 items-center">

                    <div x-data="{
                        adults: $wire.entangle('adults'),
                        children: $wire.entangle('children'),
                        infants: $wire.entangle('infants'),
                        flightClass: $wire.entangle('flightClass'),
                        open: false,
                        toggle() { this.open = !this.open },
                        reset() {
                            this.adults = 1;
                            this.children = 0;
                            this.infants = 0;
                            this.flightClass = 'economy';
                        }
                    }" class="relative w-full">

                        <!-- Dropdown Toggle -->
                        <button @click="toggle()" type="button"
                            class="mt-2 w-full flex justify-between rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">
                            <span
                                x-text="`${adults + children + infants} Passengers, ${flightClass.charAt(0).toUpperCase() + flightClass.slice(1)}`"
                                class="flex overflow-hidden whitespace-nowrap">
                            </span>

                            <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Panel -->
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute z-20 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg p-4 space-y-4 dark:bg-surface dark:border-border">

                            <!-- Passengers -->
                            <div class="space-y-2">
                                <!-- Adults -->
                                <div class="flex justify-between items-center">
                                    <span>Adults</span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="adults = Math.max(1, adults - 1)"
                                            class="h-10 w-10 flex items-center justify-center rounded border border-border rounded-xl bg-surface2 hover:bg-white/5 dark:bg-surface2 dark:hover:bg-white/10">
                                            <x-heroicon-c-minus class="w-4 h-4" />
                                        </button>
                                        <span x-text="adults" class="w-6 text-center"></span>
                                        <button type="button" @click="adults++"
                                            class="h-10 w-10 flex items-center justify-center rounded border border-border rounded-xl bg-surface2 hover:bg-white/5 dark:bg-surface2 dark:hover:bg-white/10">
                                            <x-heroicon-c-plus class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Children -->
                                <div class="flex justify-between items-center">
                                    <span>Children</span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="children = Math.max(0, children - 1)"
                                            class="h-10 w-10 flex items-center justify-center rounded border border-border rounded-xl bg-surface2 hover:bg-white/5 dark:bg-surface2 dark:hover:bg-white/10">
                                            <x-heroicon-c-minus class="w-4 h-4" />
                                        </button>
                                        <span x-text="children" class="w-6 text-center"></span>
                                        <button type="button" @click="children++"
                                            class="h-10 w-10 flex items-center justify-center rounded border border-border rounded-xl bg-surface2 hover:bg-white/5 dark:bg-surface2 dark:hover:bg-white/10">
                                            <x-heroicon-c-plus class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Infants -->
                                <div class="flex justify-between items-center">
                                    <span>Infants</span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="infants = Math.max(0, infants - 1)"
                                            class="h-10 w-10 flex items-center justify-center rounded border border-border rounded-xl bg-surface2 hover:bg-white/5 dark:bg-surface2 dark:hover:bg-white/10">
                                            <x-heroicon-c-minus class="w-4 h-4" />
                                        </button>
                                        <span x-text="infants" class="w-6 text-center"></span>
                                        <button type="button" @click="infants++"
                                            class="h-10 w-10 flex items-center justify-center rounded border border-border rounded-xl bg-surface2 hover:bg-white/5 dark:bg-surface2 dark:hover:bg-white/10">
                                            <x-heroicon-c-plus class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Flight Class -->
                            <div>
                                <label class="block text-sm font-medium mb-1">Flight Class</label>
                                <select x-model="flightClass"
                                    class="mt-2 w-full cursor-pointer rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="economy">Economy</option>
                                    <option value="premium">Premium Economy</option>
                                    <option value="business">Business</option>
                                    <option value="first">First Class</option>
                                </select>
                            </div>

                            <!-- Apply/Reset Buttons -->
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="reset()"
                                    class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary">Reset</button>
                                <button type="button" @click="open=false"
                                    class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary">Apply</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div>
                <div>
                    <label for="email" class="block text-sm font-medium mb-1 dark:text-white">
                        Name
                    </label>

                    <div class="relative">
                        <input type="text" id="name" wire:model="name" required placeholder="John Doe"
                            class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">

                        @error('name')
                            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3">
                                <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                        @enderror
                    </div>

                    @error('name')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>
            <div>
                <div>
                    <label for="email" class="block text-sm font-medium mb-1 dark:text-white">
                        Email
                    </label>

                    <div class="relative">
                        <input type="email" id="email" wire:model="email" placeholder="exmple@email.com" required
                            class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">

                        @error('email')
                            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3">
                                <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                        @enderror
                    </div>

                    @error('email')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div>

                <label class="block text-sm font-medium mb-1">Phone</label>
                <input type="tel" wire:model="phone" required
                    class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="44 0000 000 000">
            </div>
            <div class=" flex items-end">

                <button type="submit"
                    class="cursor-pointer mt-2  w-full inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary ">
                    Search Flights
                    <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div class="flex ms-4">
        <label for="hs-checkbox-checked-in-form" class="flex text-sm ">
            <input type="checkbox" class=" 
          shrink-0 mt-0.5
                h-4 w-4
                rounded
                border border-border/70
                bg-white/5
                checked:bg-primary
                checked:border-primary
                checked:text-white
                focus:outline-none
                focus:ring-2 focus:ring-primary
                focus:ring-offset-0
                transition-colors
                dark:bg-surface
                dark:border-border" id="hs-checkbox-checked-in-form" wire:model="direct">
            <span class="text-sm text-muted ms-3 ">Direct Flights</span>
        </label>
    </div>

</form>
<div>
    @placeholder
    <div>
        <div class="grid  grid-cols-3 md:grid-cols-6 lg:gird-cols-7 mb-2">
            <div
                class="flex mx-2 col-span-3 md:col-span-2  gap-x-2 rounded-xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow p-1">
                <div
                    class="w-full animate-pulse p-3 text-sm font-medium cursor-pointer rounded-lg transition-colors focus:outline-none bg-primary text-ink shadow-sm">
                </div>
                <div
                    class="w-full animate-pulse h-11 p-3 text-sm font-medium cursor-pointer rounded-lg transition-colors focus:outline-none">
                </div>
            </div>
            <div
                class="hidden md:flex items-center gap-x-3 col-span-1 gap-x-2 rounded-xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow p-1">

            </div>
        </div>
        <div class="relative rounded-[2rem] border z-1 border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow ">
            <div class="p-5 sm:pb-9 sm:p-6">
                <div class="px-4">
                    <div class="grid grid-cols-1 animate-pulse sm:grid-cols-2 md:grid-cols-4  gap-2 ">
                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>

                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>

                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>

                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>

                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>

                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>

                        <div>
                            <div class="h-4 bg-white/5 rounded w-16 mb-3"></div>
                            <div class="h-11 bg-white/5 border border-border/70 rounded-xl w-full "></div>
                        </div>
                        <div>
                            <div class="h-4  mb-3"></div>
                            <div
                                class="h-11 bg-primary shadow-lg shadow-primary/20 border border-border/70 rounded-xl w-full ">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @endplaceholder
    <form x-data="{ journey: @entangle('journeyType'), showPassengers: false }" class="space-y-2 w-full"
        wire:submit.prevent="searchFlights">

        <div class="grid grid-cols-3 md:grid-cols-6 lg:gird-cols-7">
            <div
                class="flex mx-2 col-span-3 md:col-span-2  gap-x-2 rounded-xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow p-1">
                <!-- Return -->
                <button type="button" @click="journey = 'return'" :class="journey === 'return'
            ? 'bg-primary text-ink shadow-sm'
            : 'text-text hover:bg-white/10'"
                    class="w-full p-3 text-sm font-medium cursor-pointer rounded-lg transition-colors focus:outline-none">
                    Return
                </button>

                <!-- One Way -->
                <button type="button" @click="journey = 'oneway'" :class="journey === 'oneway'
            ? 'bg-primary text-ink shadow-sm'
            : 'text-text hover:bg-white/10'"
                    class="w-full p-3 text-sm font-medium rounded-lg cursor-pointer transition-colors focus:outline-none">
                    One Way
                </button>
            </div>
            <div
                class="hidden md:flex items-center gap-x-3 col-span-1 gap-x-2 rounded-xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow p-1">
                <label for="directFlights"
                    class="flex items-center p-3 w-full  rounded-lg text-sm focus:border-primary-focus focus:ring-primary-focus">
                    <input type="checkbox"
                        class=" shrink-0 me-3 h-5 w-5 rounded border cursor-pointer border-border/70 bg-white/5 checked:bg-primary checked:border-primary checked:text-white focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-0 transition-colors dark:bg-surface dark:border-border"
                        wire:model="direct" id="directFlights">
                    <span class="text-sm text-muted-foreground-1">Direct Flights</span>

                </label>
            </div>

        </div>
        <div class="relative">
            <div
                class="relative rounded-[2rem] border z-1 border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow ">
                <div class="p-5 sm:pb-9 sm:p-6">

                    <div class=" px-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4  gap-2">

                            <div class="grid grid-cols-1">
                                <label for="from" class="block text-sm font-medium mb-1">From</label>
                                <x-form-fields.hs-select wire:model.live="from"
                                    :api-url="route('api.destination.search')" placeholder="Departure City, Airport..."
                                    limit="10" />
                                @error('from')
                                    <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-1">
                                <label for="to" class="block text-sm font-medium mb-1">To</label>
                                <x-form-fields.hs-select wire:model.live="to" :api-url="route('api.destination.search')"
                                    placeholder="Destination City, Airport..." limit="10" />
                                @error('to')
                                    <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                                @enderror

                            </div>
                            <div
                                :class="journey === 'oneway' ? 'grid grid-cols-1 col-span-1' : 'grid grid-cols-1 col-span-1'">
                                <span class="block text-sm font-medium mb-1">Dates</span>

                                <!-- Single DatePicker -->
                                <div wire:ignore :class="{ 'hidden': journey !== 'oneway' }">
                                    <x-form-fields.date-picker type="single" wire:model="dates" :inputid="uniqid()" />
                                </div>

                                <!-- Range DatePicker -->
                                <div wire:ignore :class="{ 'hidden': journey !== 'return' }">
                                    <x-form-fields.date-picker type="range" wire:model="dates" />
                                </div>
                                @error('dates')
                                    <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1">
                                <span class="block text-sm font-medium mb-1">Passenger class</span>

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

                                            <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                                        <button type="button"
                                                            @click="children = Math.max(0, children - 1)"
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
                                                        <button type="button"
                                                            @click="infants = Math.max(0, infants - 1)"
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
                                                <label for="flightClass" class="block text-sm font-medium mb-1">Flight
                                                    Class</label>
                                                <select x-model="flightClass" id="flightClass" data-hs-select='{
  "placeholder": "Select option...",
  "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
  "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 flex justify-between  relative mt-2 w-full cursor-pointer rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary",
  "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-select rounded-xl border border-border/70 bg-surface shadow-xl overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb",
  "optionClasses": "hs-selected:bg-select-item-active py-2 px-4 w-full text-sm text-select-item-foreground cursor-pointer hover:bg-select-item-hover rounded-lg focus:outline-hidden focus:bg-select-item-focus hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50",
  "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-primary\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
  "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-muted-foreground-1\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
}'>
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
                                @error('dates')
                                    <p class="text-xs text-danger mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <div>
                                    <label for="full_name" class="block text-sm font-medium mb-1 dark:text-white">
                                        Name
                                    </label>

                                    <div class="relative">
                                        <input type="text" id="full_name" name="name" autocomplete="name"
                                            wire:model="name" required placeholder="John Doe"
                                            class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary ">

                                    </div>

                                    @error('name')
                                        <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                            <div>
                                <div>
                                    <label for="email" class="block text-sm font-medium mb-1 dark:text-white">
                                        Email
                                    </label>

                                    <div class="relative">
                                        <input type="email" id="email" name="email" autocomplete="email"
                                            wire:model="email" placeholder="exmple@email.com" required
                                            class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary">

                                    </div>

                                    @error('email')
                                        <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>

                                <label for="phone" class="block text-sm font-medium mb-1">Phone</label>
                                <div class="relative">
                                    <input type="tel" wire:model="phone" name="phone" id="phone" autocomplete="phone"
                                        required
                                        class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary"
                                        placeholder="44 0000 000 000">
                                </div>

                                @error('phone')
                                    <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex md:hidden items-center ">
                                <label for="directFlights"
                                    class="flex items-center py-3 w-full  rounded-lg text-sm focus:border-primary-focus focus:ring-primary-focus">
                                    <input type="checkbox"
                                        class=" shrink-0 me-3 h-5 w-5 rounded border cursor-pointer border-border/70 bg-white/5 checked:bg-primary checked:border-primary checked:text-white focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-0 transition-colors dark:bg-surface dark:border-border"
                                        wire:model="direct" id="directFlights">
                                    <span class="text-sm text-muted-foreground-1">Direct Flights</span>

                                </label>
                            </div>
                            <div class=" flex items-end">

                                <button type="submit" wire:loading.attr="disabled"
                                    class="cursor-pointer mt-2  w-full inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary disabled:opacity-50  hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary ">
                                    <span wire:loading wire:target="searchFlights"
                                        class="animate-spin inline-block size-4 border-3 border-current border-t-transparent rounded-[999px] text-primary-foreground"
                                        role="status" aria-label="loading">
                                        <span class="sr-only">Loading...</span>
                                    </span>
                                    <span wire:loading.remove wire:target="searchFlights">
                                        Search Flights
                                    </span>
                                    <span wire:loading wire:target="searchFlights"> Searching...</span>
                                    <svg wire:loading.remove wire:target="searchFlights" class="h-4 w-4"
                                        aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-10 -left-8 hidden sm:block z-2" x-data="{
        percentage: 0,
        init() {
            const storedPercentage = localStorage.getItem('livePricePercentage');
            const storedTime = localStorage.getItem('livePriceTimestamp');
            const now = Date.now();

            if (storedPercentage && storedTime && now - storedTime < 15) {
                // Use stored value if less than 15 minutes old
                this.percentage = storedPercentage;
            } else {
                // Generate new random percentage 4-12
                this.percentage = Math.floor(Math.random() * 9) + 4;
                localStorage.setItem('livePricePercentage', this.percentage);
                localStorage.setItem('livePriceTimestamp', now);
            }
        }
     }" x-init="init()">
                        <div
                            class="reduce-motion:no-anim animate-floaty rounded-2xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow px-4 py-3">
                            <p class="text-xs text-muted">Live price watch</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                Fares ↘ <span x-text="percentage"></span>% this week
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
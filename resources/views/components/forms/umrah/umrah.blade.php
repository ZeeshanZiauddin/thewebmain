<div>
    @placeholder
    <div>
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
    <form wire:submit="submit">
        @if(session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="relative">
            <div
                class="relative rounded-[2rem] border z-1 border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow ">
                <div class="p-5 sm:pb-9 sm:p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4  gap-2">
                        <div class="grid grid-cols-1">
                            <label for="from" class="block text-sm font-medium mb-1">From</label>
                            <x-form-fields.hs-select wire:model.live="departure_from"
                                :api-url="route('api.destination.search')" placeholder="Departure City, Airport..."
                                limit="10" />
                            @error('departure_from')
                                <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 col-span-1">
                            <span class="block text-sm font-medium mb-1">Dates</span>

                            <!-- Single DatePicker -->
                            <x-form-fields.date-picker type="single" wire:model="date" :inputid="uniqid()" />
                            @error('date')
                                <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 col-span-1">
                            <label for="nights" class="block text-sm font-medium mb-1 dark:text-white">
                                Nights
                            </label>
                            <div class="relative">
                                <input type="text" name="nights" id="nights" wire:model="nights" type="number"
                                    class="mt-2 w-full rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary ">
                            </div>

                            @error('nights')
                                <p class="text-xs text-danger mt-1 font-medium ms-2">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="grid grid-cols-1 col-span-1">
                            <label for="hotelClass" class="block text-sm font-medium mb-1 dark:text-white">
                                Passengers & Hotel Class
                            </label>
                            <div class="relative w-full" x-data="{
    adults: $wire.entangle('adults'),
    children: $wire.entangle('children'),
    infants: $wire.entangle('infants'),
    hotelClass: $wire.entangle('hotel_class'),
    packageType: $wire.entangle('package_type'),
    open: false,
    
    // Instant Label Calculation
    get summary() {
        let total = parseInt(this.adults || 0) + parseInt(this.children || 0) + parseInt(this.infants || 0);
        let label = total + (total === 1 ? ' Passenger' : ' Passengers');
        let classLabel = this.hotelClass ? ' - ' + this.hotelClass.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) : '';
        return label + classLabel;
    }
}">
                                <button @click="open = !open" type="button"
                                    :class="{ 'border-danger': {{ $errors->hasAny(['hotel_class', 'package_type', 'adults', 'children', 'infants']) ? 'true' : 'false' }} }"
                                    class="flex items-center justify-between w-full mt-2 rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary">

                                    <span class="truncate" x-text="summary"></span>

                                    <svg class="w-5 h-5 ml-2 transition-transform" :class="open ? 'rotate-180' : ''"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>


                                <div x-show="open" @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute z-50 w-full mt-2 bg-slate-900 border border-white/10 rounded-2xl shadow-2xl p-6 min-w-[320px] max-w-[400px]"
                                    style="display: none;">
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Hotel Class</label>
                                        <select wire:model="hotel_class"
                                            class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-white focus:ring-primary focus:border-primary">
                                            <option value="2_star">2 Star</option>
                                            <option value="3_star">3 Star</option>
                                            <option value="4_star">4 Star</option>
                                            <option value="5_star">5 Star</option>
                                        </select>
                                        @error('hotel_class') <p class="text-xs text-danger mt-1 font-medium ms-2">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Package Type</label>
                                        <select wire:model="package_type"
                                            class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-white focus:ring-primary focus:border-primary">
                                            <option value="shifting">Shifting</option>
                                            <option value="non-shifting">Non-shifting</option>
                                        </select>
                                        @error('package_type') <p class="text-xs text-danger mt-1 font-medium ms-2">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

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

                                    <div class="mt-6 pt-4 border-t border-white/10 text-right">
                                        <button @click="open = false" type="button"
                                            class="px-4 py-2 bg-primary hover:bg-primaryHover text-ink text-sm font-bold rounded-xl transition-colors">
                                            Done
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @if($errors->hasAny(['hotel_class', 'package_type', 'adults', 'children', 'infants']))
                                <span class="text-xs text-danger mt-1 font-medium ms-2">Please check passenger
                                    details</span>
                            @endif
                        </div>
                        <div>
                            <div>
                                <label for="full_name" class="block text-sm font-medium mb-1 dark:text-white">
                                    Name
                                </label>

                                <div class="relative">
                                    <input type="text" id="full_name" name="name" autocomplete="name" wire:model="name"
                                        required placeholder="John Doe"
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
                                    <input type="email" id="email" name="email" autocomplete="email" wire:model="email"
                                        placeholder="exmple@email.com" required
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
                        <div class=" flex items-end">

                            <button type="submit" wire:loading.attr="disabled"
                                class="cursor-pointer mt-2  w-full inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-ink bg-primary disabled:opacity-50  hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary ">
                                <span wire:loading wire:target="submit"
                                    class="animate-spin inline-block size-4 border-3 border-current border-t-transparent rounded-[999px] text-primary-foreground"
                                    role="status" aria-label="loading">
                                    <span class="sr-only">Loading...</span>
                                </span>
                                <span wire:loading.remove wire:target="submit">
                                    Search Packages
                                </span>
                                <span wire:loading wire:target="submit"> Searching...</span>
                                <svg wire:loading.remove wire:target="submit" class="h-4 w-4" aria-hidden="true"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
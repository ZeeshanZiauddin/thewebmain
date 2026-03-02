<div x-data="{
      open: false,
      passengers: { adults: 1, children: 0, infants: 0 },
      flightClass: 'economy',
      toggle() { this.open = !this.open },
      reset() { this.passengers = { adults: 1, children: 0, infants: 0 }; this.flightClass = 'economy' }
    }" class="relative w-full">

    <!-- Dropdown Toggle -->
    <button @click="toggle()" type="button"
        class="bg-white flex items-center  justify-between py-3 px-4 w-full border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-500 focus:outline-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200">
        <span
            x-text="`${passengers.adults + passengers.children + passengers.infants} Passengers, ${flightClass.charAt(0).toUpperCase() + flightClass.slice(1)}`"
            class="flex overflow-hidden whitespace-nowrap"></span>

        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" @click.away="open = false" x-transition
        class="absolute z-20 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg p-4 space-y-4 dark:bg-neutral-900 dark:border-neutral-700">

        <!-- Passengers -->
        <div class="space-y-2">
            <template x-for="key in Object.keys(passengers)" :key="key">
                <div class="flex justify-between items-center">
                    <span x-text="key.charAt(0).toUpperCase() + key.slice(1)"></span>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            @click="passengers[key] = Math.max(key === 'adults' ? 1 : 0, passengers[key] - 1)"
                            class="px-2 py-1 rounded border bg-gray-100 hover:bg-gray-200 dark:bg-neutral-700 dark:hover:bg-neutral-600">-</button>
                        <span x-text="passengers[key]" class="w-6 text-center"></span>
                        <button type="button" @click="passengers[key]++"
                            class="px-2 py-1 rounded border bg-gray-100 hover:bg-gray-200 dark:bg-neutral-700 dark:hover:bg-neutral-600">+</button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Flight Class -->
        <div>
            <label class="block text-sm font-medium mb-1">Flight Class</label>
            <select x-model="flightClass"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white text-sm focus:outline-none focus:ring-1 focus:ring-yellow-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200">
                <option value="economy">Economy</option>
                <option value="premium">Premium Economy</option>
                <option value="business">Business</option>
                <option value="first">First Class</option>
            </select>
        </div>


        <!-- Apply/Reset Buttons -->
        <div class="flex justify-end gap-2">
            <button type="button" @click="reset()"
                class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300 text-sm dark:bg-neutral-700 dark:hover:bg-neutral-600">Reset</button>
            <button type="button" @click="open=false"
                class="px-3 py-2 bg-yellow-600 rounded hover:bg-yellow-700 text-white text-sm">Apply</button>
        </div>
    </div>
</div>
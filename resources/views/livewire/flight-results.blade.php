<div class="bg-slate-100">
    <div class="container max-w-[1200px] mx-auto">
        <div class="grid grid-cols-6 gap-x-4">
            @if($showFilters)
                <div class="col-span-2 px-2">
                    <div class="hs-accordion-group grid grid-cols-1" data-hs-accordion-always-open="">
                        <div class="hs-accordion active border-b-2 border-gray-300 " id="hs-basic-always-open-heading-one">
                            <button
                                class="hs-accordion-toggle py-4 inline-flex items-center justify-between text-lg px-4 gap-x-3 w-full font-bold text-start text-gray-800 hover:text-gray-500 focus:outline-hidden focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-neutral-200 dark:hover:text-neutral-400 dark:focus:text-neutral-400"
                                aria-expanded="true" aria-controls="hs-basic-always-open-collapse-one">
                                Stops
                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m18 15-6-6-6 6"></path>
                                </svg>
                            </button>
                            <div id="hs-basic-always-open-collapse-one"
                                class="hs-accordion-content  w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-basic-always-open-heading-one">
                                <div class=" grid grid-cols-1 gap-2 px-2 py-2">

                                    <!-- All -->
                                    <label
                                        class="flex items-center rounded-lg bg-white px-4 py-2 cursor-pointer transition duration-200
                                      hover:bg-blue-100  {{ !$selectedStop ? 'ring-2  ring-yellow-500 ring-offset-2' : '' }}">
                                        <input type="radio" wire:model.live="selectedStop" value="" class="hidden">
                                        <span class="font-medium">All</span>
                                    </label>

                                    @foreach(['Direct', '1 stop', '2 stops'] as $stop)
                                        @php
                                            $price = $cheapestStopPrices[$stop] ?? null;
                                        @endphp

                                        <label
                                            class="flex items-center border border-blue-100 shadow-sm rounded-lg px-3 py-2 cursor-pointer transition duration-200 bg-white
                                                                                                                                                                                                                                                                                                                                              hover:bg-blue-100 @if($selectedStop === $stop) ring-2  ring-yellow-500 ring-offset-2 @endif">
                                            <input type="radio" wire:model.live="selectedStop" value="{{ $stop }}"
                                                class="hidden">
                                            <span class="font-medium">{{ $stop }}</span>
                                            @if($price)
                                                <span class="ml-2 text-sm font-normal">£{{ $price }}</span>
                                            @endif
                                        </label>
                                    @endforeach

                                </div>
                            </div>
                        </div>

                        <div class="hs-accordion active border-b-2 border-gray-300 " id="hs-basic-always-open-heading-two">
                            <button
                                class="hs-accordion-toggle    py-4 inline-flex items-center justify-between px-4 text-lg gap-x-3 w-full font-bold text-start text-gray-800 hover:text-gray-500 focus:outline-hidden focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-neutral-200 dark:hover:text-neutral-400 dark:focus:text-neutral-400"
                                aria-expanded="true" aria-controls="hs-basic-always-open-collapse-two">
                                Airlines
                                <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"></path>
                                </svg>
                                <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m18 15-6-6-6 6"></path>
                                </svg>
                            </button>
                            <div id="hs-basic-always-open-collapse-two"
                                class="hs-accordion-content  w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-basic-always-open-heading-two">
                                <div class="grid gird-cols-1 gap-2 px-2 py-2">
                                    <!-- All -->
                                    <label
                                        class="border border-blue-100 shadow-sm rounded-lg px-3 py-2 cursor-pointer transition duration-200 bg-white
                                      hover:bg-blue-100 @if(!$selectedAirline) ring-2 ring-yellow-500 ring-offset-2 @endif">
                                        <input type="radio" wire:model.live="selectedAirline" value="" class="hidden">
                                        <span class="font-medium">All Airlines</span>
                                    </label>
                                    @foreach($allAirlines as $airline)
                                        @php
                                            $logo = collect($allFlights)->firstWhere(
                                                'airline_name',
                                                $airline
                                            )['airline_logo'] ?? null;
                                            $price = $cheapestAirlinePrices[$airline] ?? null;
                                        @endphp

                                        <label
                                            class=" border border-blue-100 shadow-sm rounded-lg px-3 py-2 cursor-pointer transition duration-200 bg-white hover:bg-blue-100 {{ $selectedAirline === $airline ? 'ring-2  ring-yellow-500 ring-offset-2' : '' }} ">
                                            <input type="radio" wire:model.live="selectedAirline" value="{{ $airline }}"
                                                class="hidden">
                                            <div class="grid grid-cols-5 items-center gap-3 w-full">
                                                @if($logo)
                                                    <div class="col-span-1">
                                                        <img src="{{ $logo }}" alt="{{ $airline }}" class="h-12 mr-2">
                                                    </div>
                                                @endif
                                                <div class="col-span-4">
                                                    <p class="font-medium w-full">{{ $airline }}</p>
                                                    @if($price)
                                                        <p class="text-sm font-normal">£{{ $price }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endif
            <div class="{{ $showFilters ? 'col-span-4' : 'col-span-6' }}">
                @if ($showFilters)
                    <div class="mb-4 space-y-4">
                        <!-- Sort filter -->
                        <div>
                            <span class="font-bold">Sort By:</span>
                            <label class="inline-flex items-center mr-4">
                                <input type="radio" wire:model.live="sortBy" value="price" class="mr-1">
                                Cheapest
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model.live="sortBy" value="duration" class="mr-1">
                                Fastest
                            </label>
                        </div>

                    </div>
                @endif

                <!-- Flight cards -->
                <div class="grid  {{ $showFilters ? "grid-cols-1" : "grid-cols-2" }} gap-4">
                    @forelse($flights as $flight)
                        <x-partials.flights.flight-card :flight="$flight" />
                    @empty
                        <p class="col-span-2 text-center text-gray-500">No flights found for selected filters.</p>
                    @endforelse
                </div>
            </div>
        </div>



    </div>
</div>
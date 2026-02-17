<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
    <div class="max-w-2xl mx-auto text-center mb-10 lg:mb-14">
        <p class="text-xs font-semibold text-gray-500 uppercase mb-3 dark:text-neutral-200">
            Explore the world with confidence
        </p>
        <h1 class="text-xl text-gray-900 font-bold sm:text-5xl lg:text-4xl lg:leading-tight dark:text-neutral-200">
            This Year's <span
                class="relative text-blue-500 before:absolute before:bottom-[-3px] before:start-0 before:-rotate-1 before:-z-1 before:w-full before:h-1.5 before:rounded-xl before:bg-yellow-400">
                Favorite destinations
            </span>
        </h1>
        <p class="mt-1 text-gray-600 dark:text-neutral-400">
            Answers to the most frequently asked questions about flights, hotels, and bookings.
        </p>
    </div>

    <!-- Image Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach($destinations as $index => $destination)
            <a class="group block relative overflow-hidden rounded-lg {{ $index === 0 ? 'row-span-2 ' : '' }} "
                href="{{  route('destination.show', $destination->slug) }}"
                id="destination_{{ $destination->slug }}_{{ $index }}">
                <img class=" h-full object-cover bg-gray-100 rounded-lg dark:bg-neutral-800"
                    src="{{ asset('storage/' . $destination->images[0]) }}" alt="{{ $destination->title }}">

                <div
                    class="absolute bottom-1 left-1/2  end-1 w-[95%] translate-x-[-50%] opacity-0 group-hover:opacity-100 transition">
                    <div
                        class="flex items-center justify-center hover:text-yellow-500 gap-x-1 py-1 px-2 bg-white hove:bg-yellow-500  border border-gray-200 text-gray-800 rounded-lg dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200">
                        <span class="text-md font-semibold">{{ $destination->title }}</span>
                    </div>
                </div>

                <div class="absolute top-[20px] right-[-40px]  end-1 w-[40%] rotate-45  transition">
                    <div
                        class="flex items-center justify-center gap-x-1 py-1 px-2 bg-yellow-500   border border-yellow-600 text-slate-900 rounded-lg dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200">
                        <span class="text-md font-semibold">20%</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    <!-- End Image Grid -->
</div>
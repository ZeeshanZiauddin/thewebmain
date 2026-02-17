<!-- FAQ -->
<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">

    <!-- Title -->
    <div class="max-w-2xl mx-auto text-center mb-10 lg:mb-14">
        <p class="text-xs font-semibold text-gray-500 uppercase mb-3 dark:text-neutral-200">
            Explore the world with confidence
        </p>
        <h1 class="text-xl text-gray-900 font-bold sm:text-5xl lg:text-4xl lg:leading-tight dark:text-neutral-200">
            People Ask These
            <span
                class="text-blue-500 relative before:absolute before:bottom-[-3px] before:start-0 before:-rotate-1 before:-z-1 before:w-full before:h-1.5 before:rounded-xl before:bg-yellow-400">
                Questions Frequently
            </span>
        </h1>
        <p class="mt-1 text-gray-600 dark:text-neutral-400">
            Answers to the most frequently asked questions about flights, hotels, and bookings.
        </p>
    </div>
    <!-- End Title -->

    <div class="max-w-2xl mx-auto">
        <!-- Accordion -->
        <div class="hs-accordion-group">

            @foreach ($faqs as $index => $faq)
                <div class="hs-accordion hs-accordion-active:bg-gray-100 rounded-xl p-6 dark:hs-accordion-active:bg-white/10 {{ $index === 0 ? 'active' : '' }}"
                    id="faq-heading-{{ $index }}">
                    <button
                        class="hs-accordion-toggle group pb-3 inline-flex items-center justify-between gap-x-3 w-full md:text-lg font-semibold text-start text-gray-800 rounded-lg transition hover:text-gray-500 dark:text-neutral-200"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faq-collapse-{{ $index }}">
                        {{ $faq['question'] }}
                        <svg class="hs-accordion-active:hidden block shrink-0 size-5 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="m6 9 6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg class="hs-accordion-active:block hidden shrink-0 size-5 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="m18 15-6-6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div id="faq-collapse-{{ $index }}"
                        class="hs-accordion-content {{ $index === 0 ? '' : 'hidden' }} w-full overflow-hidden transition-[height] duration-300"
                        role="region" aria-labelledby="faq-heading-{{ $index }}">
                        <p class="text-gray-800 dark:text-neutral-200">
                        <div class="prose-sm max-w-none">
                            {!! Illuminate\Mail\Markdown::parse($faq['answer']) !!}
                        </div>
                        </p>
                    </div>
                </div>
            @endforeach

        </div>
        <!-- End Accordion -->
    </div>
</div>
<!-- End FAQ -->
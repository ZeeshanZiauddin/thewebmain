@props([
    'apiUrl',
    'placeholder' => 'Select...',
    'limit' => 10,
    'model' => null,
])

@php
    // Robustly get the model name (handles .live, .defer, etc.)
    $modelName = $attributes->wire('model')->value();

    // Check if the select is configured for multiple selections
    $isMultiple = $attributes->has('multiple');
@endphp

<div wire:ignore x-data="{ 
        // 1. Manually get the Livewire model value 
        livewireValue: @entangle($attributes->wire('model')), 
    
        init() {
            // 2. Wait for HSSelect to be initialized
            this.$nextTick(() => {
            if (typeof HSStaticMethods !== 'undefined') {
            HSStaticMethods.autoInit();
        }
                const selectElement = this.$refs.hsSelect;
                
                // 3. Listen for the custom HSSelect change event
                selectElement.addEventListener('change.hs.select', (e) => {
                    // Update the Alpine variable, which is entangled with the Livewire property
                    this.livewireValue = selectElement.value;
                });
                
                // 4. Manual Sync (Required for initialization and if Livewire updates the value)
                this.$watch('livewireValue', (value) => {
                    // Get the HSSelect instance
                    const instance = HSSelect.getInstance(selectElement);
                    if (instance) {
                        // Set the value on the HSSelect instance
                        instance.setValue(value);
                    }
                });

                // Set initial value based on Livewire's current model value
                const instance = HSSelect.getInstance(selectElement);
                if (instance && this.livewireValue) {
             instance.setValue(this.livewireValue);
         }
                                       });
                                        }
                                    }" x-init="init()" class="w-full">

    <select {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => 'hidden']) }} x-ref="hsSelect"
        id="{{ $modelName }}" data-hs-select='{
            "apiUrl": "{{ $apiUrl }}",
            "apiQuery": "limit={{ $limit }}",
            "apiSearchQueryKey": "q",
            "apiDataPart": "results",
            "apiFieldsMap": {
                "id": "id",
                "val": "id",
                "title": "title",
                "icon": "thumbnail",
                "description": "description"
            },
            "apiIconTag": "<img />",
            "isSelectedOptionOnTop": true,
            "hasSearch": true,
            "searchPlaceholder": "Search...",
            "searchClasses": "block w-full rounded-xl border border-border/70 bg-white/5 px-4 py-2 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary",
            "searchWrapperClasses": " p-2 -mx-1 -mt-1 sticky top-0 bg-surface",
            "placeholder": "{{ $placeholder }}",
            "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span data-title></span></button>",
            "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative flex  mt-2 w-full cursor-pointer rounded-xl border border-border/70 bg-white/5 px-4 py-3 text-sm text-text focus:outline-none focus:ring-2 focus:ring-primary",
                            "dropdownClasses": "mt-2 max-h-72 pb-1 px-1 space-y-0.5 z-50 w-full bg-surface border border-border/70 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-surface dark:[&::-webkit-scrollbar-thumb]:bg-surface2  dark:border-border/70",
                            "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-surface/70 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-surface2 dark:hover:bg-white/10 dark:text-neutral-200 dark:focus:bg-neutral-800",
                            "optionTemplate": "<div class=\"flex items-center\"><div class=\"size-8 border border-gray-200 overflow-hidden flex-none rounded-full me-2 dark:border-neutral-700\" data-icon></div><div><div class=\"text-sm font-semibold text-gray-800 dark:text-neutral-200\" data-title></div><div class=\"text-xs text-gray-500 dark:text-neutral-500\" data-description></div></div><div class=\"ms-auto\"><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-4 text-yellow-600\" xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" viewBox=\"0 0 16 16\"><path d=\"M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z\"/></svg></span></div></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
     }'>
        <option value="">Choose</option>
    </select>
</div>
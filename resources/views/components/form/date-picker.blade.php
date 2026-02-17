@props([
'type' => 'range',
'selectedDates' => [],
'disablePast' => true,
'dateMax' => '2050-12-31',
'monthsToShow' => 2,
'separator' => ' ⟶ ',
'placeholder' => 'Select date',
'background' => 'bg-white/5'
])

@php
use Carbon\Carbon;

// Convert Livewire $dates string to array for Preline
$selectedDatesArray = [];

if(!empty($selectedDates)) {
$selectedDatesArray = $selectedDates;
} elseif (!empty($modelName) && $attributes->wire('model')->value()) {
$livewireDates = $attributes->wire('model')->value();
if (is_string($livewireDates)) {
$selectedDatesArray = [$livewireDates];
}
}

// Fallback defaults
if (empty($selectedDatesArray)) {
$today = Carbon::today()->format('Y-m-d');
$tenDaysAhead = Carbon::today()->addDays(10)->format('Y-m-d');
$selectedDatesArray = $type === 'range' ? [$today . ' ' . $tenDaysAhead] : [$today];
}

$input_id = 'datepicker-' . uniqid();

$datepickerOptions = [
"applyUtilityClasses" => true,
'type' => $type === 'single' ? 'default' : 'multiple',
'selectionDatesMode' => $type === 'range' ? 'multiple-ranged' : 'single',
'displayMonthsCount' => $type === 'single' ? 1 : 2,
'disableDatesPast' => $disablePast,
'dateMax' => $dateMax,
'selectedDates' => $selectedDatesArray,
'dateFormat' => 'D MMM, YYYY',
'mode' => 'custom-select',
'inputModeOptions' => [
'itemsSeparator' => $separator,
],
"templates" => [
"arrowPrev" => '<button data-vc-arrow="prev"><svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round">
        <path d="m15 18-6-6 6-6"></path>
    </svg></button>',
"arrowNext" => '<button data-vc-arrow="next"><svg class="shrink-0 size-4" width="24" height="24" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="m9 18 6-6-6-6"></path>
    </svg></button>'
]
];

$modelName = $attributes->wire('model')->value();
@endphp

<div wire:ignore x-data="{
    initDatepicker() {
        const input = this.$refs.pickerInput;
        
        // Correctly listen to Preline's specific event
        input.addEventListener('change.hs.datepicker', (evt) => {
            const val = evt.detail.formattedDate || input.value;
            @this.set('{{ $modelName }}', val);
        });

        // Manual fallback
        input.addEventListener('blur', () => {
            @this.set('{{ $modelName }}', input.value);
        });
    }
}" x-init="initDatepicker()">
    <input {{ $attributes->whereDoesntStartWith('wire:model')->merge([
            'class' => "hs-datepicker mt-2 w-full rounded-xl border border-border/70 $background px-4 py-3 text-sm text-text placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-primary z-30", 
        ]) }} id="{{ $input_id }}" x-ref="pickerInput" type="text" placeholder="{{ $placeholder }}"
        data-hs-datepicker='@json($datepickerOptions)'>
</div>
<?php

namespace App\Livewire;

use Filament\Widgets\ChartWidget;

class DailyFlightPriceChart extends ChartWidget
{
    protected ?string $heading = 'Daily Flight Prices in January';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        // Dummy data for 31 days
        $prices = [
            450,
            460,
            470,
            440,
            430,
            420,
            435,
            440,
            450,
            460,
            470,
            480,
            490,
            500,
            510,
            520,
            530,
            540,
            550,
            560,
            570,
            580,
            590,
            600,
            610,
            620,
            630,
            640,
            650,
            660,
            670
        ];

        return [
            'labels' => range(1, count($prices)), // Days 1-31
            'datasets' => [
                [
                    'label' => 'Price ( £ )',
                    'data' => $prices,
                    'borderColor' => '#f59e0b',      // line color
                    'backgroundColor' => '#f59f0b1d', // fill under line
                    'fill' => true,
                    'tension' => 0.3,                // smooth line
                    'pointRadius' => 4,              // circle size
                    'pointBackgroundColor' => '#f59e0b',
                    'pointBorderColor' => '#f59e0b',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'labels' => [
                        'color' => '#1f2937',
                        'font' => ['size' => 14, 'weight' => '600'],
                    ],
                ],
                'tooltip' => [
                    'enabled' => true,
                    'backgroundColor' => '#111827',
                    'titleColor' => '#facc15',
                    'bodyColor' => '#fff',
                    'callbacks' => [
                        'label' => function ($tooltipItem) {
                            $day = $tooltipItem['label'];
                            $price = $tooltipItem['parsed']['y'];
                            return "Day $day:  £ $price";
                        },
                        'title' => function () {
                            return "Flight Prices";
                        },
                    ],
                ],
            ],
            'scales' => [
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Day of Month',
                        'color' => '#374151',
                        'font' => ['size' => 13, 'weight' => '500'],
                    ],
                    'ticks' => ['color' => '#374151', 'font' => ['size' => 13]],
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Price ( £ )',
                        'color' => '#374151',
                        'font' => ['size' => 13, 'weight' => '500'],
                    ],
                    'ticks' => ['color' => '#374151', 'font' => ['size' => 13]],
                    'grid' => ['color' => '#e5e7eb', 'borderDash' => [4, 2]],
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }
}




// <?php

// namespace App\Livewire;

// use Filament\Widgets\ChartWidget;
// use Illuminate\Support\Facades\Http;
// use Carbon\Carbon;

// class DailyFlightPriceChart extends ChartWidget
// {
//     protected ?string $heading = 'Daily Flight Prices';
//     protected ?string $description = null;

//     protected function getType(): string
//     {
//         return 'line';
//     }

//     protected function getData(): array
//     {
//         $month = '2026-02';

//         $response = Http::withHeaders([
//             'x-access-token' => config('services.travelpayouts.token'),
//         ])->get('https://api.travelpayouts.com/v1/prices/calendar', [
//             'depart_date' => $month,
//             'origin'      => 'LHR',
//             'destination' => 'DXB',
//             'currency'    => 'GBP',
//         ]);

//         $apiData = $response->json('data') ?? [];

//         // Ensure chronological order
//         ksort($apiData);

//         $labels = [];
//         $prices = [];

//         $cheapestPrice = null;
//         $cheapestDate  = null;

//         foreach ($apiData as $date => $item) {
//             $price = $item['price'];

//             $labels[] = Carbon::parse($date)->format('d M');
//             $prices[] = $price;

//             if ($cheapestPrice === null || $price < $cheapestPrice) {
//                 $cheapestPrice = $price;
//                 $cheapestDate  = $date;
//             }
//         }

//         // 🔹 Dynamic panel description
//         if (!empty($apiData)) {
//             $dates = array_keys($apiData);

//             $start = Carbon::parse(reset($dates))->format('M Y');
//             $end   = Carbon::parse(end($dates))->format('M Y');

//             $this->description = sprintf(
//                 'Cheapest fare from %s to %s: £%s on %s',
//                 $start,
//                 $end,
//                 $cheapestPrice,
//                 Carbon::parse($cheapestDate)->format('d M Y')
//             );
//         }

//         return [
//             'labels' => $labels,
//             'datasets' => [
//                 [
//                     'label' => 'Price ( £ )',
//                     'data' => $prices,
//                     'borderColor' => '#f59e0b',
//                     'backgroundColor' => '#f59e0b1d',
//                     'fill' => true,
//                     'tension' => 0.3,
//                     'pointRadius' => 4,
//                     'pointBackgroundColor' => '#f59e0b',
//                     'pointBorderColor' => '#f59e0b',
//                     'borderWidth' => 2,
//                 ],
//             ],
//         ];
//     }
// }
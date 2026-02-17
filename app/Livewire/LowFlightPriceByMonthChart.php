<?php

namespace App\Livewire;

use Filament\Widgets\ChartWidget;


class LowFlightPriceByMonthChart extends ChartWidget
{
    protected ?string $heading = 'Lowest Flight Prices by Month';

    // protected static ?int $sort = 2;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Average Flight Price ( £ )',
                    'data' => [
                        450, // Jan
                        420, // Feb
                        460, // Mar
                        500, // Apr
                        520, // May
                        600, // Jun
                        650, // Jul
                        620, // Aug
                        480, // Sep
                        440, // Oct
                        430, // Nov
                        470, // Dec
                    ],

                    'backgroundColor' => [

                        '#f59e0b', // Apr
                        // '#f59e0b', // May

                    ],
                    'borderColor' => 'transparent',
                    'borderWidth' => 0,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'May',
                'Jun',
                'Jul',
                'Aug',
                'Sep',
                'Oct',
                'Nov',
                'Dec',
            ],
        ];
    }
    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'x', // horizontal or vertical bars
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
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
                ],
            ],
            'scales' => [
                'x' => [
                    'ticks' => [
                        'color' => '#374151',
                        'font' => ['size' => 13],
                    ],
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'ticks' => [
                        'color' => '#374151',
                        'font' => ['size' => 13],
                    ],
                    'grid' => ['color' => '#e5e7eb', 'borderDash' => [4, 2]],
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}


// <?php

// namespace App\Livewire;

// use Carbon\Carbon;
// use Filament\Widgets\ChartWidget;
// use Illuminate\Support\Facades\Http;


// class LowFlightPriceByMonthChart extends ChartWidget
// {
//     protected ?string $heading = 'Lowest Flight Prices by Month';

//     // protected static ?int $sort = 2;

//     protected function getData(): array
//     {
//         $response = Http::withHeaders([
//             'x-access-token' => config('services.travelpayouts.token'),
//         ])->get('http://api.travelpayouts.com/v1/prices/monthly', [
//                     'currency' => 'GBP',
//                     'origin' => 'LHR',
//                     'destination' => 'DXB',
//                 ]);

//         $apiData = $response->json('data') ?? [];
//         // dd($apiData);

//         // Fixed months
//         $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
//         $prices = array_fill(0, 12, null);
//         $colors = array_fill(0, 12, '#e5e7eb'); // default gray

//         foreach ($apiData as $yearMonth => $item) {
//             $monthIndex = Carbon::createFromFormat('Y-m', $yearMonth)->month - 1;

//             $prices[$monthIndex] = $item['price'];
//             $colors[$monthIndex] = '#f59e0b'; // highlight months with data
//         }

//         return [
//             'datasets' => [
//                 [
//                     'label' => 'Lowest Flight Price ( £ )',
//                     'data' => $prices,
//                     'backgroundColor' => $colors,
//                     'borderColor' => 'transparent',
//                     'borderWidth' => 0,
//                     'borderRadius' => 6,
//                 ],
//             ],
//             'labels' => $labels,
//         ];
//     }
//     protected function getOptions(): array
//     {
//         return [
//             'indexAxis' => 'x', // horizontal or vertical bars
//             'plugins' => [
//                 'legend' => [
//                     'display' => true,
//                     'position' => 'bottom',
//                     'labels' => [
//                         'color' => '#1f2937',
//                         'font' => ['size' => 14, 'weight' => '600'],
//                     ],
//                 ],
//                 'tooltip' => [
//                     'enabled' => true,
//                     'backgroundColor' => '#111827',
//                     'titleColor' => '#facc15',
//                     'bodyColor' => '#fff',
//                 ],
//             ],
//             'scales' => [
//                 'x' => [
//                     'ticks' => [
//                         'color' => '#374151',
//                         'font' => ['size' => 13],
//                     ],
//                     'grid' => ['display' => false],
//                 ],
//                 'y' => [
//                     'ticks' => [
//                         'color' => '#374151',
//                         'font' => ['size' => 13],
//                     ],
//                     'grid' => ['color' => '#e5e7eb', 'borderDash' => [4, 2]],
//                 ],
//             ],
//             'responsive' => true,
//             'maintainAspectRatio' => false,
//         ];
//     }

//     protected function getType(): string
//     {
//         return 'bar';
//     }
// }
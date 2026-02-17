<?php

namespace App\Livewire;

use Filament\Widgets\ChartWidget;

class MonthlyFlightPriceChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Flight Prices';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        // Dummy data for 12 months
        $prices = [
            // Winter
            500,
            520,
            480,
            // Spring
            470,
            490,
            500,
            // Summer
            510,
            530,
            510,
            // Autumn
            500,
            490,
            470,
            600,
            450,
        ];


        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'datasets' => [
                [
                    'label' => 'Price ( £ )',
                    'data' => $prices,
                    'borderColor' => '#f59e0b',       // line color
                    'backgroundColor' => 'transparent', // no fill under the line
                    'fill' => false,
                    'tension' => 0.4,                 // smooth curve
                    'pointRadius' => 0,               // hide points
                    'borderWidth' => 4,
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
                            $month = $tooltipItem['label'];
                            $price = $tooltipItem['parsed']['y'];
                            return "Price in $month:  £ $price";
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
                        'text' => 'Month',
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
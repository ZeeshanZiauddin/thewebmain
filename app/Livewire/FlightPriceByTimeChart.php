<?php

namespace App\Livewire;

use Filament\Widgets\ChartWidget;

class FlightPriceByTimeChart extends ChartWidget
{
    protected ?string $heading = 'Flight Prices by Time of Day';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        // Dummy data for times of day
        $prices = [
            450, // Morning
            520, // Noon
            500, // Afternoon
            480, // Evening
        ];

        return [
            'labels' => ['Morning', 'Noon', 'Afternoon', 'Evening'],
            'datasets' => [
                [
                    'label' => 'Price ( £ )',
                    'data' => $prices,
                    'backgroundColor' => '#f59e0b', // different color per time
                    'borderColor' => 'transparent',
                    'borderWidth' => 0,
                    'borderRadius' => 6,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false, // optional, hide legend
                ],
                'tooltip' => [
                    'enabled' => true,
                    'backgroundColor' => '#111827',
                    'titleColor' => '#facc15',
                    'bodyColor' => '#fff',
                    'callbacks' => [
                        'label' => function ($tooltipItem) {
                            $time = $tooltipItem['label'];
                            $price = $tooltipItem['parsed']['y'];
                            return "Price in $time:  £ $price";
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
                        'text' => 'Time of Day',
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
                    'grid' => ['color' => '#e5e7eb', 'borderDash' => [4, 5]],
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];
    }
}
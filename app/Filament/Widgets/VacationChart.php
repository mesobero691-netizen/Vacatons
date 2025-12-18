<?php

namespace App\Filament\Widgets;

use App\Models\Vacation;
use Filament\Widgets\ChartWidget;

class VacationChart extends ChartWidget
{
    protected ?string $heading = 'Vacation Chart';

    protected function getData(): array
    {
         $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $data[] = Vacation::whereMonth('created_at', $month)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Vacations ',
                    'data' => $data,
                ],
            ],
            'labels' => ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

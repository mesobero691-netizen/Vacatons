<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Employee;

class EmployeeChart extends ChartWidget
{
    protected ?string $heading = 'Employee Chart';

    protected function getData(): array
    {
         $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $data[] = Employee::whereMonth('created_at', $month)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Employee ',
                    'data' => $data,
                ],
            ],
            'labels' => ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

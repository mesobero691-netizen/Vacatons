<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Vacation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
              Stat::make('Total Users', User::count())
                ->description('Registered users')
                ->color('primary'),

            Stat::make('Total Vacations', Vacation::count())
                ->description('Available Vacations')
                ->color('info'),
        ];
    }
}

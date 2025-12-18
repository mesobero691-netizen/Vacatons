<?php

namespace App\Filament\Resources\VacationBalances\Pages;

use App\Filament\Resources\VacationBalances\VacationBalanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVacationBalances extends ListRecords
{
    protected static string $resource = VacationBalanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

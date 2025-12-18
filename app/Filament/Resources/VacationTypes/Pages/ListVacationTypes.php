<?php

namespace App\Filament\Resources\VacationTypes\Pages;

use App\Filament\Resources\VacationTypes\VacationTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVacationTypes extends ListRecords
{
    protected static string $resource = VacationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

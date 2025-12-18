<?php

namespace App\Filament\Resources\VacationTypes\Pages;

use App\Filament\Resources\VacationTypes\VacationTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVacationType extends EditRecord
{
    protected static string $resource = VacationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

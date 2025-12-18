<?php

namespace App\Filament\Resources\VacationBalances\Pages;

use App\Filament\Resources\VacationBalances\VacationBalanceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVacationBalance extends EditRecord
{
    protected static string $resource = VacationBalanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

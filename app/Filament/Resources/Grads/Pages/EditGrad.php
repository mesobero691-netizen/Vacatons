<?php

namespace App\Filament\Resources\Grads\Pages;

use App\Filament\Resources\Grads\GradResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGrad extends EditRecord
{
    protected static string $resource = GradResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

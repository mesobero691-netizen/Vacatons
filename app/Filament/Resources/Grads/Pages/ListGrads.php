<?php

namespace App\Filament\Resources\Grads\Pages;

use App\Filament\Resources\Grads\GradResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGrads extends ListRecords
{
    protected static string $resource = GradResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

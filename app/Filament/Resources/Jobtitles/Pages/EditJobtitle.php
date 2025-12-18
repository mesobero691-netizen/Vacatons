<?php

namespace App\Filament\Resources\Jobtitles\Pages;

use App\Filament\Resources\Jobtitles\JobtitleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJobtitle extends EditRecord
{
    protected static string $resource = JobtitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

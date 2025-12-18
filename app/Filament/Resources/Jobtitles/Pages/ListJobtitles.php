<?php

namespace App\Filament\Resources\Jobtitles\Pages;

use App\Filament\Resources\Jobtitles\JobtitleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJobtitles extends ListRecords
{
    protected static string $resource = JobtitleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

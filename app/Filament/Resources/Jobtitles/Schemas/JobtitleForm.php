<?php

namespace App\Filament\Resources\Jobtitles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JobtitleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('job_name')
                    ->required(),
            ]);
    }
}

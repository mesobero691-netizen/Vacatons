<?php

namespace App\Filament\Resources\VacationTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VacationTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('vac_type')
                    ->required(),
            ]);
    }
}

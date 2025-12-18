<?php

namespace App\Filament\Resources\VacationBalances\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VacationBalanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('year_num')
                    ->required()
                    ->numeric(),
                TextInput::make('day_num')
                    ->required()
                    ->numeric(),
            ]);
    }
}

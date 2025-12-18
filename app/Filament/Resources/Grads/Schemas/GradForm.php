<?php

namespace App\Filament\Resources\Grads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GradForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('grad_name')
                    ->required(),
            ]);
    }
}

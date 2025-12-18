<?php

namespace App\Filament\Resources\Employees\Schemas;

use Faker\Guesser\Name;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use function Laravel\Prompts\select;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('father_name')
                    ->required(),
                TextInput::make('mother_name')
                    ->required(),
                DatePicker::make('birth_date')
                    ->required(),
                Select::make('sex')
                    ->options(['male' => 'Male', 'female' => 'Female'])
                    ->required(),
                DatePicker::make('direct_date')
                    ->required(),
                Select::make('depart_id')
                    ->label('Depart')
                    ->relationship('department','depart_name') 
                    ->required(),
                Select::make('grade_id')
                    ->label('Grad')
                    ->relationship('grad','grad_name') 
                    ->required(),
                Select::make('cert_id')
                    ->label('certificate')
                    ->relationship('certificate','certificate_name') 
                    ->required(),
                Select::make('jobtit_id')
                    ->label('jobtiltle')
                    ->relationship('jobtitle','job_name') 
                    ->required(),
            ]);
    }
}


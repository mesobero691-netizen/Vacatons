<?php

namespace App\Filament\Resources\Vacations\Schemas;

//use Filament\Forms\Components\DatePicker;
//use Filament\Forms\Components\Select;
//use Filament\Forms\Components\TextInput;
//use Filament\Tables\Columns\TextColumn;
//use Filament\Tables\Table;
//use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Carbon\Carbon;

class VacationForm
{
    protected static function calculateVacationPeriod(callable $set, callable $get): void
    {
        $start = $get('beg_vacation');
        $end   = $get('end_vacation');

        if ($start && $end) {
            $days = Carbon::parse($start)
                ->diffInDays(Carbon::parse($end)) + 1;

            $set('vacation_period', $days);
        }
    }
    public static function configure(Schema $schema): Schema
    {
        
        return $schema
            ->components([
                Select::make('vacation_type_id')
                   ->label('VacationType')
                   ->relationship('vacation_types','vac_type')
                   ->required(),
                Select::make('employee_id')
                    ->label('Employees')
                    ->relationship('employee','first_name')
                    ->required(),

                TextInput::make('vacation_num')
                    ->required(),
                DatePicker::make('vacation_date')
                    ->required(),
                DatePicker::make('beg_vacation')
                    ->required(),
                TextInput::make('vacation_period')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(['accept'=>'Accept','refuse'=>'Refuse','pending'=>'Pending'])
                    ->default('pending')  
                    ->disabled()         
                    ->dehydrated(),
            ]);
    }
}

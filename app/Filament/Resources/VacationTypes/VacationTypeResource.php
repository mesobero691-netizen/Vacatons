<?php

namespace App\Filament\Resources\VacationTypes;

use App\Filament\Resources\VacationTypes\Pages\CreateVacationType;
use App\Filament\Resources\VacationTypes\Pages\EditVacationType;
use App\Filament\Resources\VacationTypes\Pages\ListVacationTypes;
use App\Filament\Resources\VacationTypes\Schemas\VacationTypeForm;
use App\Filament\Resources\VacationTypes\Tables\VacationTypesTable;
use App\Models\VacationType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class VacationTypeResource extends Resource
{
    protected static ?string $model = VacationType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = 'Type & Balance';
    public static function form(Schema $schema): Schema
    {
        return VacationTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VacationTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVacationTypes::route('/'),
            'create' => CreateVacationType::route('/create'),
            'edit' => EditVacationType::route('/{record}/edit'),
        ];
    }
}

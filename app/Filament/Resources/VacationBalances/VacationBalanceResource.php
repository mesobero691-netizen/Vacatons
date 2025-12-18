<?php

namespace App\Filament\Resources\VacationBalances;

use App\Filament\Resources\VacationBalances\Pages\CreateVacationBalance;
use App\Filament\Resources\VacationBalances\Pages\EditVacationBalance;
use App\Filament\Resources\VacationBalances\Pages\ListVacationBalances;
use App\Filament\Resources\VacationBalances\Schemas\VacationBalanceForm;
use App\Filament\Resources\VacationBalances\Tables\VacationBalancesTable;
use App\Models\VacationBalance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class VacationBalanceResource extends Resource
{
    protected static ?string $model = VacationBalance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CalendarDays;
    protected static string|UnitEnum|null $navigationGroup = 'Type & Balance';
    public static function form(Schema $schema): Schema
    {
        return VacationBalanceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VacationBalancesTable::configure($table);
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
            'index' => ListVacationBalances::route('/'),
            'create' => CreateVacationBalance::route('/create'),
            'edit' => EditVacationBalance::route('/{record}/edit'),
        ];
    }
}

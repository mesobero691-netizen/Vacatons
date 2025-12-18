<?php

namespace App\Filament\Resources\Grads;

use App\Filament\Resources\Grads\Pages\CreateGrad;
use App\Filament\Resources\Grads\Pages\EditGrad;
use App\Filament\Resources\Grads\Pages\ListGrads;
use App\Filament\Resources\Grads\Schemas\GradForm;
use App\Filament\Resources\Grads\Tables\GradsTable;
use App\Models\Grad;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class GradResource extends Resource
{
    protected static ?string $model = Grad::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChartBar;
    protected static string|UnitEnum|null $navigationGroup = 'Grad & Certificate';
    public static function form(Schema $schema): Schema
    {
        return GradForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GradsTable::configure($table);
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
            'index' => ListGrads::route('/'),
            'create' => CreateGrad::route('/create'),
            'edit' => EditGrad::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Jobtitles;

use App\Filament\Resources\Jobtitles\Pages\CreateJobtitle;
use App\Filament\Resources\Jobtitles\Pages\EditJobtitle;
use App\Filament\Resources\Jobtitles\Pages\ListJobtitles;
use App\Filament\Resources\Jobtitles\Schemas\JobtitleForm;
use App\Filament\Resources\Jobtitles\Tables\JobtitlesTable;
use App\Models\Jobtitle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class JobtitleResource extends Resource
{
    protected static ?string $model = Jobtitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;
    protected static ?string $navigationLabel = 'Jobs';
    protected static string|UnitEnum|null $navigationGroup = 'Jobs & Department';
    public static function form(Schema $schema): Schema
    {
        return JobtitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobtitlesTable::configure($table);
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
            'index' => ListJobtitles::route('/'),
            'create' => CreateJobtitle::route('/create'),
            'edit' => EditJobtitle::route('/{record}/edit'),
        ];
    }
}

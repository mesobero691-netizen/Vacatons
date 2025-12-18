<?php

namespace App\Filament\Resources\Vacations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
class VacationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vacation_types.vac_type')
                    ->label('Vacation Type')
                    ->searchable(),
                TextColumn::make('employee.first_name')
                    ->label('Employee')
                    ->searchable(),
                TextColumn::make('vacation_num')
                    ->searchable(),
                TextColumn::make('vacation_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('beg_vacation')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_vacation')
                    ->state(function ($record) {
                        if ($record->beg_vacation && $record->vacation_period) {
                            $start = strtotime($record->beg_vacation);
                            $end = $start + (($record->vacation_period - 1) * 86400);
                            return date('d F Y', $end);
                        }
                        return '-';
                    }),
                TextColumn::make('vacation_period')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('status')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

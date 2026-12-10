<?php

namespace App\Filament\Resources\Locations\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class LocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('city')
                    ->label('Ort')
                    ->searchable(),

                TextColumn::make('slug')
                    ->label('Adresse')
                    ->formatStateUsing(fn (string $state) => '/webdesign-'.$state),

                TextColumn::make('projects_count')
                    ->label('Projekte')
                    ->counts('projects'),

                ToggleColumn::make('is_active')
                    ->label('Online'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}

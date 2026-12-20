<?php

namespace App\Filament\Resources\Pets\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->emptyStateIcon('heroicon-o-heart')
            ->emptyStateHeading('No pets found')
            ->emptyStateDescription('Register a pet with an existing owner before scheduling a visit.')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('species')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('breed')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('age')
                    ->label('Age (years)')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}

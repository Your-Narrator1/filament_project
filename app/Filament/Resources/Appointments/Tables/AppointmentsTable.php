<?php

namespace App\Filament\Resources\Appointments\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AppointmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('appointment_at')
            ->emptyStateIcon('heroicon-o-calendar-days')
            ->emptyStateHeading('No appointments found')
            ->emptyStateDescription('Clear any filters or use New appointment to schedule a visit.')
            ->columns([
                TextColumn::make('appointment_at')
                    ->label('Appointment')
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),
                TextColumn::make('pet.name')
                    ->label('Pet')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('pet.owner.name')
                    ->label('Owner')
                    ->searchable(),
                TextColumn::make('reason')
                    ->limit(40)
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Completed' => 'success',
                        'Scheduled' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Scheduled' => 'Scheduled',
                        'Completed' => 'Completed',
                        'Cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Appointments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Appointment details')
                    ->description('Select a pet, set the visit time and record the reason.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('pet_id')
                            ->label('Pet')
                            ->relationship('pet', 'name', fn ($query) => $query->with('owner'))
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name.' - '.$record->owner->name)
                            ->searchable()
                            ->preload()
                            ->required(),
                        DateTimePicker::make('appointment_at')
                            ->label('Appointment date and time')
                            ->seconds(false)
                            ->required(),
                        Select::make('status')
                            ->options([
                                'Scheduled' => 'Scheduled',
                                'Completed' => 'Completed',
                                'Cancelled' => 'Cancelled',
                            ])
                            ->default('Scheduled')
                            ->required(),
                        Textarea::make('reason')
                            ->rows(3)
                            ->columnSpanFull()
                            ->required(),
                    ]),
            ]);
    }
}

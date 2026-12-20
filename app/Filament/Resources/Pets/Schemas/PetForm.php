<?php

namespace App\Filament\Resources\Pets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pet details')
                    ->description('Enter the name, species, breed and age of the pet.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('species')
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('breed')
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('age')
                            ->label('Age (years)')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(255)
                            ->required(),
                    ]),
                Section::make('Owner')
                    ->description('Select the person responsible for this pet.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('owner_id')
                            ->columnSpanFull()
                            ->label('Owner')
                            ->relationship('owner', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),
            ]);
    }
}

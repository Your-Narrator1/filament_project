<?php

namespace App\Filament\Resources\Owners\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OwnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Owner details')
                    ->description('Enter contact details and choose whether the owner is active.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('contact_number')
                            ->tel()
                            ->maxLength(30)
                            ->required(),
                        Textarea::make('address')
                            ->rows(3)
                            ->columnSpanFull()
                            ->required(),
                        Toggle::make('active')
                            ->default(true),
                    ]),
            ]);
    }
}

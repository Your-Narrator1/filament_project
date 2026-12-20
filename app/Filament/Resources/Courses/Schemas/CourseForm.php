<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('course_code')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('course_name')
                    ->maxLength(255)
                    ->required(),
                Textarea::make('description')
                    ->rows(4)
                    ->columnSpanFull()
                    ->required(),
                Toggle::make('status')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}

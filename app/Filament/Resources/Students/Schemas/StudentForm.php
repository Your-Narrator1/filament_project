<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id_number')
                    ->label('Student ID Number')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('full_name')
                    ->maxLength(255)
                    ->required(),
                Select::make('gender')
                    ->options(['Male' => 'Male', 'Female' => 'Female', 'Other' => 'Other'])
                    ->required(),
                TextInput::make('contact_number')
                    ->tel()
                    ->maxLength(255)
                    ->required(),
                Select::make('year_level')
                    ->options([
                        '1st Year' => '1st Year',
                        '2nd Year' => '2nd Year',
                        '3rd Year' => '3rd Year',
                        '4th Year' => '4th Year',
                        '5th Year' => '5th Year',
                    ])
                    ->required(),
                Select::make('course_id')
                    ->label('Course')
                    ->relationship('course', 'course_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Toggle::make('status')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}

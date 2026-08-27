<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('teacher')
                    ->required(),
                Toggle::make('published')
                    ->required(),
                \Filament\Forms\Components\Select::make('students')
                    ->relationship('students', 'name')
                    ->preload()
                    ->multiple()
                    ->label('Enrolled Students'),
            ]);
    }
}

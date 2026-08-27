<?php

namespace App\Filament\Student\Resources\Courses;

use App\Filament\Student\Resources\Courses\Pages\CreateCourse;
use App\Filament\Student\Resources\Courses\Pages\EditCourse;
use App\Filament\Student\Resources\Courses\Pages\ListCourses;
use App\Filament\Student\Resources\Courses\Schemas\CourseForm;
use App\Filament\Student\Resources\Courses\Tables\CoursesTable;
use App\Models\Course;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Courses';

    public static function form(Schema $schema): Schema
    {
        return CourseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('title')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('teacher'),
                \Filament\Tables\Columns\TextColumn::make('lessons_count')
                    ->counts('lessons')
                    ->label('Lessons'),
            ])
            ->recordUrl(
                fn($record) => \App\Filament\Student\Resources\Courses\CourseResource::getUrl('view', ['record' => $record])

            );
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'view' => Pages\ViewCourse::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::getModel()::query()
        ->whereHas('students', fn(Builder $query) => $query->whereKey(Auth::id()));
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Infolists\Components\TextEntry::make('title'),
                \Filament\Infolists\Components\TextEntry::make('teacher'),
                \Filament\Infolists\Components\TextEntry::make('description')
                    ->columnSpanFull(),
                \Filament\Infolists\Components\RepeatableEntry::make('lessons')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('title'),
                        \Filament\Infolists\Components\TextEntry::make('content')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

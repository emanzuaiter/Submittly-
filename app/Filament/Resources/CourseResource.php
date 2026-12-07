<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Models\Course;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Courses';
    protected static ?string $navigationGroup = 'Academics';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Grid::make(2)->schema([

                TextInput::make('course_name')
                    ->label('Course Name')
                    ->required()
                    ->maxLength(255),

                Select::make('semester')
                    ->label('Semester')
                    ->options([
                        'First Semester' => 'First Semester',
                        'Second Semester' => 'Second Semester',
                        'Summer Semester' => 'Summer Semester',
                    ])
                    ->required(),

                Select::make('instructor_id')
                    ->label('Instructor')
                    ->relationship(
                        name: 'instructor',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query->where('role_id', 2)
                    )
                    ->getOptionLabelFromRecordUsing(fn(User $record) => $record->full_name)
                    ->searchable(['name', 'second_name', 'last_name'])
                    ->preload()
                    ->required(),

                Select::make('students')
                    ->label('Students')
                    ->multiple()
                    ->options(
                        fn() =>
                        User::where('role_id', 3)
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn(User $u) => [$u->id => $u->full_name])
                            ->toArray()
                    )
                    ->default(
                        fn(?Course $record) =>
                        $record?->students()->pluck('users.id')->toArray()
                    )
                    ->dehydrated(false)
                    ->saveRelationshipsUsing(
                        fn(?Course $record, $state) =>
                        $record?->students()->sync($state ?? [])
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
            ]),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('course_name')
                    ->label('Course Name')
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('semester')
                    ->label('Semester')
                    ->colors([
                        'warning' => 'First Semester',
                        'success' => 'Second Semester',
                        'primary' => 'Summer Semester',
                    ])
                    ->sortable(),

                TextColumn::make('instructor.full_name')
                    ->label('Instructor')
                    ->color('white')
                    ->weight('bold')
                    ->sortable(),


                TextColumn::make('students_count')
                    ->counts('students')
                    ->label('Students')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;


    protected static ?string $navigationGroup = 'Academics';
    protected static ?string $navigationLabel = 'Courses';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';

    /*  FORM  */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('course_name')
                ->required()
                ->label('Course Name'),

            Forms\Components\Select::make('semester')
    ->label('Semester')
    ->options([
        'First Semester' => 'First Semester',
        'Second Semester' => 'Second Semester',
        'Summer Semester' => 'Summer Semester',
    ])
    ->required(),

            Forms\Components\Select::make('instructor_id')
                ->label('Instructor')
                ->options(
                    User::where('role_id', 2)
                        ->get()
                        ->pluck('full_name', 'id')
                )
                ->required(),

            // ✅ Students - الاسم الكامل + ظهور مباشر
            Forms\Components\MultiSelect::make('students')
                ->relationship('students', 'name')
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->full_name)
                ->preload()
                ->searchable(),
        ]);
    }

    /*  TABLE  */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('course_name')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->size('xl')
                    ->color('warning')
                    ->extraAttributes([
                        'class' => 'text-lg',
                    ])
                    ->url(
                        fn($record) =>
                        route('filament.admin.resources.courses.view', $record)
                    ),



                BadgeColumn::make('semester')
                    ->label('Semester')
                    ->badge()
                    ->colors([
                        'info' => 'First Semester',
                        'success' => 'Second Semester',
                        'warning' => 'Summer Semester',
                    ])
                    ->icons([
                        'heroicon-o-bolt' => 'First Semester',
                        'heroicon-o-check-circle' => 'Second Semester',
                        'heroicon-o-sun' => 'Summer Semester',
                    ])
                    ->sortable(),



                TextColumn::make('instructor.full_name')
                    ->icon('heroicon-o-user')
                    ->color('gray')
                    ->size('sm'),


                BadgeColumn::make('students_count')
                    ->counts('students')
                    ->label('Students')
                    ->icon('heroicon-o-users')
                    ->color('info')
                    ->sortable(),
            ])


            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil-square')
                    ->label('')
                    ->tooltip('Edit course')
                    ->color('warning'),
            ])



            ->defaultSort('course_name');
    }

    /*  RELATIONS  */
    public static function getRelations(): array
    {
        return [
            RelationManagers\StudentsRelationManager::class,
            RelationManagers\AssignmentsRelationManager::class,
        ];
    }

    /*  QUERY  */
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        $query = parent::getEloquentQuery()->with('instructor');

        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isTeacher()) {
            return $query->where('instructor_id', $user->id);
        }

        if ($user->isStudent()) {
            return $query->whereHas(
                'students',
                fn($q) => $q->where('users.id', $user->id)
            );
        }

        return $query->whereRaw('1 = 0');
    }

    /*  PAGES  */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
            'view' => Pages\ViewCourse::route('/{record}/view'),
            'select-assignment-type' => Pages\SelectAssignmentType::route('/{record}/select-assignment-type'),

        ];
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }
}

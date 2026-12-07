<?php

namespace App\Filament\Resources;

use App\Models\Assignment;
use Filament\Forms\Form;
use Illuminate\Support\HtmlString;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Component;
use App\Filament\Resources\AssignmentResource\Pages;
use Illuminate\Database\Eloquent\Builder;

class AssignmentResource extends Resource
{
    protected static ?string $model = Assignment::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationGroup = 'Assignments Management';
    protected static ?string $navigationLabel = 'Assignments';
    public static function shouldRegisterNavigation(): bool
    {
        return !auth()->user()->isAdmin();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Hidden::make('course_id')
                ->default(fn() => request('course_id'))
                ->required(),

            Hidden::make('assignment_type')
                ->default(fn() => request('type') === 'ai' ? 'ai' : 'classic')
                ->dehydrated(),

            TextInput::make('title')
                ->label('Assignment Title')
                ->required(),

            Textarea::make('description')
                ->label('Description')
                ->rows(4)
                ->nullable(),

            DatePicker::make('due_date')
                ->label('Due Date')
                ->nullable(),

            FileUpload::make('attachment')
                ->label('Upload File')
                ->directory('assignments')
                ->disk('public')
                ->nullable()
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',

                    // Images
                    'image/jpeg',
                    'image/png',

                    // Code files
                    'text/plain',
                    'text/html',
                    'text/css',
                    'application/javascript',
                    'application/x-httpd-php',

                    // Archives (optional)
                    'application/zip',
                ]),

            /* =======================
                AI SETTINGS
            ======================= */
            Section::make('AI Evaluation Settings')
                ->description('Define how this assignment will be evaluated by AI')
                ->visible(fn(callable $get) => $get('assignment_type') === 'ai')
                ->schema([

                    Textarea::make('ai_prompt')
                        ->label('AI Evaluation Instructions')
                        ->rows(4)
                        ->required(),

                    /* ===== Rubrics Repeater ONLY ===== */
                    Repeater::make('rubrics')
                        ->label('Evaluation Rubrics')
                        ->schema([

                            TextInput::make('criterion')
                                ->required(),

                            Textarea::make('description')
                                ->rows(3)
                                ->required(),

                            TextInput::make('points')
                                ->numeric()
                                ->minValue(0)
                                ->required()
                                ->rule(function (callable $get) {
                                    return function ($attr, $value, $fail) use ($get) {
                                        $total = collect($get('../../rubrics') ?? [])
                                            ->sum(fn($r) => (int) ($r['points'] ?? 0));

                                        if ($total > 100) {
                                            $fail("Total rubric points cannot exceed 100.");
                                        }
                                    };
                                }),
                        ])
                        ->minItems(1)
                        ->reactive()
                        ->required()
                        ->addable(
                            fn(callable $get) =>
                            collect($get('rubrics') ?? [])
                                ->sum(fn($r) => (int) ($r['points'] ?? 0)) < 100
                        )
                        ->helperText(
                            fn(callable $get) =>
                            collect($get('rubrics') ?? [])
                                ->sum(fn($r) => (int) ($r['points'] ?? 0)) >= 100
                            ? 'You have reached the maximum total of 100 points.'
                            : null
                        ),

                    /* ===== Total Points ===== */
                    TextInput::make('total_points')
                        ->label('Total Rubric Points')
                        ->disabled()
                        ->dehydrated(false)
                        ->reactive()
                        ->afterStateHydrated(
                            fn(Component $component, callable $get) =>
                            $component->state(
                                collect($get('rubrics') ?? [])
                                    ->sum(fn($r) => (int) ($r['points'] ?? 0))
                            )
                        )
                        ->afterStateUpdated(
                            fn(Component $component, callable $get) =>
                            $component->state(
                                collect($get('rubrics') ?? [])
                                    ->sum(fn($r) => (int) ($r['points'] ?? 0))
                            )
                        )
                        ->helperText('Total points must equal 100'),
                ]),
        ]);
    }

   public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(
                        fn($state): HtmlString =>
                        new HtmlString(
                            '<span class="text-slate-900 dark:text-white font-semibold">'
                            . e($state) .
                            '</span>'
                        )
                    )
                    ->html(),

                TextColumn::make('course.course_name')
                    ->label('Course')
                    ->formatStateUsing(
                        fn($state): HtmlString =>
                        new HtmlString(
                            '<span class="text-gray-950 dark:text-white">'
                            . e($state) .
                            '</span>'
                        )
                    )
                    ->html(),

                TextColumn::make('due_date')
                    ->date()
                    ->formatStateUsing(
                        fn($state): HtmlString =>
                        new HtmlString(
                            '<span class="text-gray-950 dark:text-white">'
                            . e($state) .
                            '</span>'
                        )
                    )
                    ->html(),
            ])

            // ✅ هون مكانها الصح
            ->recordUrl(
                fn($record) =>
                auth()->user()->isStudent()
                ? url("/submit-assignment/{$record->id}")
                : static::getUrl('edit', ['record' => $record])
            )

            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn() => auth()->user()->isTeacher()),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn() => auth()->user()->isTeacher()),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        if ($user->isAdmin())
            return parent::getEloquentQuery();

        if ($user->isTeacher()) {
            return parent::getEloquentQuery()
                ->whereHas('course', fn($q) => $q->where('instructor_id', $user->id));
        }

        if ($user->isStudent()) {
            return parent::getEloquentQuery()
                ->whereHas('course.students', fn($q) => $q->where('users.id', $user->id));
        }

        return parent::getEloquentQuery()->whereRaw('1 = 0');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAssignments::route('/'),
            'create' => Pages\CreateAssignment::route('/create'),
            'edit' => Pages\EditAssignment::route('/{record}/edit'),
            'submissions' => Pages\AssignmentSubmissions::route('/{record}/submissions'),
        ];
    }

    public static function canCreate(): bool
    {
        return auth()->user()->isTeacher();
    }
}

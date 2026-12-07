<?php

namespace App\Filament\Resources\AssignmentResource\Pages;

use App\Filament\Resources\AssignmentResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class AssignmentSubmissions extends ManageRelatedRecords
{
    protected static string $resource = AssignmentResource::class;
    protected static string $relationship = 'submissions';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return 'Submissions';
    }

    /**
     * ✅ من يقدر يدخل صفحة submissions
     */
    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()->isAdmin()
            || auth()->user()->isTeacher()
            || auth()->user()->isStudent();
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('file')
            ->columns([

                // 👤 STUDENT
                Tables\Columns\TextColumn::make('student.full_name')
                    ->label('Student')
                    ->weight('bold')
                    ->sortable()
                    ->searchable(),

                // 📎 FILE
                Tables\Columns\TextColumn::make('file')
                    ->label('File')
                    ->url(fn ($record) => asset('storage/' . $record->file))
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary'),

                // 🧠 AI SCORE
                Tables\Columns\TextColumn::make('ai_score')
                    ->label('AI Score')
                    ->badge()
                    ->color(fn ($state) =>
                        $state === null
                            ? 'gray'
                            : ($state >= 80 ? 'success'
                                : ($state >= 50 ? 'warning' : 'danger'))
                    )
                    ->sortable(),

                // ⏱️ GRADED AT
                Tables\Columns\TextColumn::make('graded_at')
                    ->label('Evaluated At')
                    ->since()
                    ->toggleable(),
            ])

            ->actions([

                /**
                 * 👁️ VIEW REPORT
                 */
                Action::make('view_report')
                    ->label('View Report')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => route('submissions.report', $record->id))
                    ->openUrlInNewTab(),

                /**
                 * ✏️ TEACHER REVIEW
                 */
                Action::make('review')
                    ->label('Review')
                    ->icon('heroicon-o-pencil-square')
                    ->visible(fn () => auth()->user()->isTeacher())
                    ->form([
                        TextInput::make('final_score')
                            ->label('Final Score')
                            ->numeric()
                            ->required(),

                        Textarea::make('teacher_note')
                            ->label('Teacher Note'),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'final_score' => $data['final_score'],
                            'teacher_note' => $data['teacher_note'],
                            'reviewed_by_teacher' => true,
                        ]);
                    }),
            ])

            ->headerActions([])
            ->bulkActions([]);
    }
}
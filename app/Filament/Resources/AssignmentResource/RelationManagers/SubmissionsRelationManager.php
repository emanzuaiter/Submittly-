<?php

namespace App\Filament\Resources\AssignmentResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table; // صح
use Filament\Forms\Form;   // صح
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\FileColumn;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

class SubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';
    protected static ?string $recordTitleAttribute = 'user.name';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                RichEditor::make('content')
                    ->label('Student Answer')
                    ->nullable(),
                FileUpload::make('files')
                    ->label('Upload Files')
                    ->multiple()
                    ->directory('submissions')
                    ->disk('public')
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Student'),
                TextColumn::make('created_at')->label('Submitted At')->dateTime(),
                FileColumn::make('files')
                    ->label('Uploaded Files')
                    ->disk('public')
                    ->downloadable(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('viewSubmissionSimple')
                    ->label('View Submission')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Submission Details')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalContent(fn($record) => view('filament.submissions.view-submission-simple', [
                        'submission' => $record,
                    ])),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}

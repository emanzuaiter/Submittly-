<?php

namespace App\Filament\Resources\CourseResource\Infolists;

use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\RepeatableEntry;

class CourseInfolist
{
    public static function make(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Your Assignments')
                    ->schema([
                        RepeatableEntry::make('assignments')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('title')
                                    ->label('Title')
                                    ->weight('bold')
                                    ->size('lg'),

                                \Filament\Infolists\Components\TextEntry::make('due_date')
                                    ->label('Due Date'),

                                \Filament\Infolists\Components\TextEntry::make('description')
                                    ->label('Description')
                                    ->limit(100),
                            ])
                            ->columnSpanFull()
                            ->hiddenLabel()
                            ->visible(fn ($record) => $record->assignments->count() > 0)
                            ->state(fn ($record) => $record->assignments),
                    ])
                    ->columnSpanFull(),

                
                Section::make()
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('no_assignments')
                            ->default('No assignments yet.')
                            ->visible(fn ($record) => $record->assignments->count() == 0),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

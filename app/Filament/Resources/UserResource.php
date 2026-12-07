<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;


class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?string $label = 'Profile';
    protected static ?int $navigationSort = 1100;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdmin();
    }

    /* =========================
        FORM
    ========================= */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('User Details')
                ->description('Manage basic user information and roles.')
                ->schema([

                    Forms\Components\Grid::make(3)
                        ->schema([
                            TextInput::make('name')
                                ->label('First Name')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('second_name')
                                ->label('Second Name')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('last_name')
                                ->label('Last Name')
                                ->required()
                                ->maxLength(255)
                                ->rules([
                                    function (Forms\Get $get) {
                                        return function (string $attribute, $value, $fail) use ($get) {
                                            $name = $get('name');
                                            $secondName = $get('second_name');
                                            $lastName = $value;

                                            $exists = \App\Models\User::where('name', $name)
                                                ->where('second_name', $secondName)
                                                ->where('last_name', $lastName)
                                                ->when($get('id'), fn($query) => $query->where('id', '!=', $get('id')))
                                                ->exists();

                                            if ($exists) {
                                                $fail('This full name combination already exists.');
                                            }
                                        };
                                    },
                                ]),
                        ]),

                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255),

                    Select::make('role_id')
                        ->label('Role')
                        ->relationship('role', 'name')
                        ->required(),

                    DateTimePicker::make('email_verified_at'),

                    TextInput::make('password')
                        ->password()
                        ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                        ->required(fn(string $context) => $context === 'create')
                        ->dehydrated(fn($state) => filled($state))
                        ->maxLength(255),
                ]),
        ]);
    }

    /* =========================
        TABLE
    ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serial_no')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('full_name')
                    ->label('Full Name')
                    ->searchable(['name', 'second_name', 'last_name'])
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role.name')
                    ->label('Role')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Admin' => 'danger',
                        'Doctor' => 'info',
                        'Student' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('id', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->relationship('role', 'name')
                    ->label('Filter by Role'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
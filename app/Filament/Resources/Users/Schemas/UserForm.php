<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Support\StrongPassword;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 3])
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->columnSpan(['lg' => 2])
                            ->schema([
                                Section::make('Account Details')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('email')
                                            ->email()
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(255),
                                        TextInput::make('password')
                                            ->password()
                                            ->revealable()
                                            ->required(fn (string $operation): bool => $operation === 'create')
                                            ->rules(StrongPassword::rules())
                                            ->extraInputAttributes(fn (string $operation): array => StrongPassword::inputAttributes($operation !== 'create'))
                                            ->dehydrated(fn (?string $state): bool => filled($state))
                                            ->helperText('8-20 chars with uppercase, lowercase, number, and special character. Leave blank on edit to keep current.')
                                            ->maxLength(StrongPassword::MAX_LENGTH)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Access & Roles')
                                    ->schema([
                                        Select::make('roles')
                                            ->relationship('roles', 'name')
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->required()
                                            ->helperText('Assign super_admin, admin, or security (Ticket Scanner only) for /portal.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}

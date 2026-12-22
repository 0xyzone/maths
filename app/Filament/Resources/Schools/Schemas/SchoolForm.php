<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('School Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('School Email')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('website')
                            ->label('School Website')
                            ->url()
                            ->placeholder('https://example.edu')
                            ->maxLength(255),
                        FileUpload::make('logo')
                            ->label('School Logo')
                            ->image()
                            ->disk('public')
                            ->directory('school-logos'),
                        Textarea::make('address')
                            ->label('School Address')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('School Portal Login (/school)')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Active for School Login')
                            ->default(true)
                            ->helperText('Allows this school to sign in at /school using its email and password.'),
                        TextInput::make('password')
                            ->label('Portal Password')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->helperText('Leave blank on edit to keep the existing password.')
                            ->maxLength(255),
                    ]),

                Section::make('School Contacts')
                    ->schema([
                        Repeater::make('contacts')
                            ->relationship('contacts')
                            ->columns(3)
                            ->defaultItems(0)
                            ->addActionLabel('Add School Contact')
                            ->schema([
                                TextInput::make('relation')
                                    ->label('Relation to School')
                                    ->datalist([
                                        'Representative',
                                        'Principal',
                                        'Coordinator',
                                        'Teacher',
                                        'Administrator',
                                    ])
                                    ->placeholder('e.g. Representative')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('name')
                                    ->label('Contact Name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('email')
                                    ->label('Email Address')
                                    ->email()
                                    ->maxLength(255),
                                TextInput::make('phone')
                                    ->label('Phone Number')
                                    ->tel()
                                    ->maxLength(50),
                                TextInput::make('alt_phone')
                                    ->label('Alt Phone Number')
                                    ->tel()
                                    ->maxLength(50),
                                Toggle::make('is_primary')
                                    ->label('Primary Contact')
                                    ->default(false)
                                    ->inline(false),
                            ]),
                    ]),
            ]);
    }
}

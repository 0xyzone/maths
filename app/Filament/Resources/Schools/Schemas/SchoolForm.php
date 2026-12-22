<?php

namespace App\Filament\Resources\Schools\Schemas;

use App\Models\School;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class SchoolForm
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
                                Section::make('School Information')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('School Name')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),
                                        TextInput::make('email')
                                            ->label('School Email')
                                            ->email()
                                            ->unique(ignoreRecord: true)
                                            ->required(fn (Get $get): bool => (bool) $get('is_active'))
                                            ->helperText('Required when School Portal Login is active.')
                                            ->maxLength(255),
                                        TextInput::make('website')
                                            ->label('School Website')
                                            ->url()
                                            ->placeholder('https://example.edu')
                                            ->maxLength(255),
                                        Textarea::make('address')
                                            ->label('School Address')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('School Contacts')
                                    ->description('Representatives, principals, coordinators, or teachers linked to this school.')
                                    ->schema([
                                        Repeater::make('contacts')
                                            ->relationship('contacts')
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->addActionLabel('Add School Contact')
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                            ->collapsible()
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
                                                TextInput::make('phone')
                                                    ->label('Phone Number')
                                                    ->tel()
                                                    ->maxLength(50),
                                                TextInput::make('alt_phone')
                                                    ->label('Alt Phone Number')
                                                    ->tel()
                                                    ->maxLength(50),
                                                TextInput::make('email')
                                                    ->label('Email Address')
                                                    ->email()
                                                    ->maxLength(255),
                                                Toggle::make('is_primary')
                                                    ->label('Primary Contact')
                                                    ->default(false)
                                                    ->inline(false),
                                            ]),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('School Logo')
                                    ->schema([
                                        FileUpload::make('logo')
                                            ->hiddenLabel()
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('school-logos'),
                                    ]),

                                Section::make('School Portal Access (/school)')
                                    ->schema([
                                        Select::make('status')
                                            ->label('Approval Status')
                                            ->options([
                                                School::STATUS_PENDING_VERIFICATION => 'Pending Verification',
                                                School::STATUS_PENDING_APPROVAL => 'Pending Approval',
                                                School::STATUS_APPROVED => 'Approved',
                                                School::STATUS_REJECTED => 'Rejected',
                                            ])
                                            ->default(School::STATUS_APPROVED)
                                            ->native(false)
                                            ->required(),
                                        Toggle::make('is_active')
                                            ->label('Active for School Login')
                                            ->default(false)
                                            ->live()
                                            ->helperText('Allows this school to sign in at /school using its School Email and Password.'),
                                        TextInput::make('password')
                                            ->label('Portal Password')
                                            ->password()
                                            ->revealable()
                                            ->visible(fn (Get $get): bool => (bool) $get('is_active'))
                                            ->required(fn (Get $get, ?School $record): bool => (bool) $get('is_active') && blank($record?->password))
                                            ->dehydrated(fn (?string $state): bool => filled($state))
                                            ->suffixAction(
                                                Action::make('generatePassword')
                                                    ->icon(Heroicon::OutlinedSparkles)
                                                    ->tooltip('Generate strong password')
                                                    ->action(fn (Set $set) => $set('password', Str::password(12, symbols: false)))
                                            )
                                            ->helperText('Leave blank on edit to keep the existing password.')
                                            ->maxLength(255),
                                        TextInput::make('max_participants')
                                            ->label('Max Participants Cap')
                                            ->numeric()
                                            ->default(50)
                                            ->minValue(1)
                                            ->maxValue(1000)
                                            ->required(),
                                        Toggle::make('registration_locked')
                                            ->label('Lock Participant Edits')
                                            ->default(false)
                                            ->helperText('Freeze participant additions/edits from the /school portal.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}

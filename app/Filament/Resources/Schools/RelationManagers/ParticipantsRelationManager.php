<?php

namespace App\Filament\Resources\Schools\RelationManagers;

use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'participants';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    Group::make()
                        ->columnSpan(['lg' => 2])
                        ->schema([
                            Section::make('Participant Details')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Participant Name')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('grade')
                                        ->label('Grade')
                                        ->placeholder('e.g. Grade 8')
                                        ->maxLength(50),
                                ]),

                            Section::make('Participant Contacts (Parent / Guardian)')
                                ->schema([
                                    Repeater::make('contacts')
                                        ->relationship('contacts')
                                        ->columns(2)
                                        ->defaultItems(0)
                                        ->addActionLabel('Add Contact')
                                        ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                        ->collapsible()
                                        ->schema([
                                            TextInput::make('relation')
                                                ->label('Relation')
                                                ->datalist([
                                                    'Parent',
                                                    'Father',
                                                    'Mother',
                                                    'Guardian',
                                                    'Sibling',
                                                    'Other',
                                                ])
                                                ->placeholder('e.g. Mother, Father, Guardian')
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
                            Section::make('Age & Birthdate')
                                ->schema([
                                    DatePicker::make('date_of_birth')
                                        ->label('Date of Birth')
                                        ->maxDate(now())
                                        ->live()
                                        ->afterStateUpdated(function (?string $state, Set $set): void {
                                            if (filled($state)) {
                                                $set('age', Carbon::parse($state)->age);
                                            }
                                        }),
                                    TextInput::make('age')
                                        ->label('Age')
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(100)
                                        ->helperText('Auto-calculated from Date of Birth, or enter directly.'),
                                ]),
                        ]),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('grade')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('age')
                    ->label('Age')
                    ->getStateUsing(fn ($record): ?int => $record->resolved_age),
                TextColumn::make('contacts_count')
                    ->counts('contacts')
                    ->label('Contacts'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

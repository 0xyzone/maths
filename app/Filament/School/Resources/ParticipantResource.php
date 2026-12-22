<?php

namespace App\Filament\School\Resources;

use App\Filament\School\Resources\ParticipantResource\Pages\CreateParticipant;
use App\Filament\School\Resources\ParticipantResource\Pages\EditParticipant;
use App\Filament\School\Resources\ParticipantResource\Pages\ListParticipants;
use App\Models\Participant;
use App\Models\School;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ParticipantResource extends Resource
{
    protected static ?string $model = Participant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Participants';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('school_id', auth('school')->id())
            ->with('contacts');
    }

    public static function canViewAny(): bool
    {
        return auth('school')->check();
    }

    public static function canCreate(): bool
    {
        /** @var School|null $school */
        $school = auth('school')->user();

        return $school !== null
            && $school->canManageParticipants()
            && ! $school->hasReachedParticipantLimit();
    }

    public static function canEdit(Model $record): bool
    {
        /** @var School|null $school */
        $school = auth('school')->user();

        return $school !== null
            && $school->canManageParticipants()
            && (int) $record->getAttribute('school_id') === (int) $school->getKey();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function form(Schema $schema): Schema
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('grade')
                    ->searchable()
                    ->sortable()
                    ->default('—'),
                TextColumn::make('age')
                    ->label('Age')
                    ->getStateUsing(fn (Participant $record): ?int => $record->resolved_age)
                    ->default('—'),
                TextColumn::make('primary_contact')
                    ->label('Primary Contact')
                    ->getStateUsing(function (Participant $record): string {
                        $primary = $record->contacts->firstWhere('is_primary', true) ?? $record->contacts->first();
                        if ($primary === null) {
                            return '—';
                        }

                        $relation = $primary->relation ? " ({$primary->relation})" : '';
                        $phone = $primary->phone ? " · {$primary->phone}" : '';

                        return "{$primary->name}{$relation}{$phone}";
                    }),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParticipants::route('/'),
            'create' => CreateParticipant::route('/create'),
            'edit' => EditParticipant::route('/{record}/edit'),
        ];
    }
}

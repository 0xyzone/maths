<?php

namespace App\Filament\Resources\Participants\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ParticipantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(static::components(includeSchoolSelect: true));
    }

    /**
     * @return array<int, mixed>
     */
    public static function components(bool $includeSchoolSelect = true): array
    {
        $details = [];

        if ($includeSchoolSelect) {
            $details[] = Select::make('school_id')
                ->relationship('school', 'name')
                ->searchable()
                ->preload()
                ->required();
        }

        $details[] = TextInput::make('name')
            ->label('Participant Name')
            ->required()
            ->maxLength(255);

        $details[] = TextInput::make('grade')
            ->label('Grade')
            ->placeholder('e.g. Grade 8')
            ->maxLength(50);

        $details[] = DatePicker::make('date_of_birth')
            ->label('Date of Birth (Optional)')
            ->maxDate(now())
            ->live()
            ->afterStateUpdated(function (?string $state, Set $set): void {
                if (filled($state)) {
                    $set('age', Carbon::parse($state)->age);
                }
            });

        $details[] = TextInput::make('age')
            ->label('Age')
            ->numeric()
            ->minValue(1)
            ->maxValue(100)
            ->helperText('Auto-calculated when Date of Birth is picked, or enter directly.');

        return [
            Section::make('Participant Details')
                ->columns(2)
                ->schema($details),

            Section::make('Participant Contacts (Parent / Guardian)')
                ->schema([
                    Repeater::make('contacts')
                        ->relationship('contacts')
                        ->columns(3)
                        ->defaultItems(0)
                        ->addActionLabel('Add Contact')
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
        ];
    }
}

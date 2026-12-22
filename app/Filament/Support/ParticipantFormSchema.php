<?php

namespace App\Filament\Support;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;

class ParticipantFormSchema
{
    /**
     * @return array<string, string>
     */
    public static function gradeOptions(): array
    {
        $options = ['Kindergarten' => 'Kindergarten'];

        for ($grade = 1; $grade <= 12; $grade++) {
            $label = "Grade {$grade}";
            $options[$label] = $label;
        }

        return $options;
    }

    /**
     * @return array<int, Grid>
     */
    public static function components(): array
    {
        return [
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    Group::make()
                        ->columnSpan(['lg' => 2])
                        ->schema([
                            Section::make('Participant Details')
                                ->columns(['default' => 1, 'sm' => 2])
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Participant Name')
                                        ->required()
                                        ->maxLength(255),
                                    Select::make('grade')
                                        ->label('Grade')
                                        ->options(static::gradeOptions())
                                        ->native(false)
                                        ->searchable()
                                        ->placeholder('Select grade'),
                                ]),

                            Section::make('Participant Contacts (Parent / Guardian)')
                                ->schema([
                                    Repeater::make('contacts')
                                        ->relationship('contacts')
                                        ->columns(['default' => 1, 'sm' => 2])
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
                                        ->native(false)
                                        ->displayFormat('M j, Y')
                                        ->closeOnDateSelection()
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
        ];
    }
}

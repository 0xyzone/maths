<?php

namespace App\Filament\Support;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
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
                                ->description('At least 1 contact and 1 primary contact required.')
                                ->schema([
                                    ContactRepeaterSchema::make([
                                        'Parent',
                                        'Father',
                                        'Mother',
                                        'Guardian',
                                        'Sibling',
                                        'Other',
                                    ], 'Add Contact'),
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
                                            $set('age', filled($state) ? Carbon::parse($state)->age : null);
                                        }),
                                    TextInput::make('age')
                                        ->label('Age')
                                        ->numeric()
                                        ->disabled()
                                        ->dehydrated(true)
                                        ->visible(fn (Get $get): bool => filled($get('date_of_birth')))
                                        ->extraInputAttributes([
                                            'style' => 'opacity: 0.65; cursor: not-allowed;',
                                        ])
                                        ->helperText('Automatically calculated from Date of Birth.'),
                                ]),
                        ]),
                ]),
        ];
    }
}

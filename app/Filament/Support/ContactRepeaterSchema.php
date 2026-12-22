<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class ContactRepeaterSchema
{
    /**
     * @param  list<string>  $relationSuggestions
     */
    public static function make(array $relationSuggestions, string $addActionLabel = 'Add Contact'): Repeater
    {
        return Repeater::make('contacts')
            ->relationship('contacts')
            ->columns(['default' => 1, 'sm' => 2])
            ->minItems(1)
            ->defaultItems(1)
            ->addActionLabel($addActionLabel)
            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
            ->collapsible()
            ->rules([
                fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_array($value) || count($value) < 1) {
                        $fail('At least one contact is required.');

                        return;
                    }

                    $primaryCount = collect($value)
                        ->filter(fn (mixed $item): bool => is_array($item) && (bool) ($item['is_primary'] ?? false))
                        ->count();

                    if ($primaryCount !== 1) {
                        $fail('Exactly one contact must be marked as Primary.');
                    }
                },
            ])
            ->schema([
                TextInput::make('relation')
                    ->label('Relation')
                    ->datalist($relationSuggestions)
                    ->placeholder('e.g. '.($relationSuggestions[0] ?? 'Representative'))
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
                    ->inline(false)
                    ->live()
                    ->afterStateUpdated(function (?bool $state, Get $get, Set $set, Toggle $component): void {
                        if (! $state) {
                            return;
                        }

                        $statePath = $component->getStatePath();
                        $allContacts = $get('../../contacts');
                        if (! is_array($allContacts)) {
                            return;
                        }

                        foreach (array_keys($allContacts) as $itemKey) {
                            if (! str_contains($statePath, ".{$itemKey}.")) {
                                $set("../../contacts.{$itemKey}.is_primary", false);
                            }
                        }
                    }),
            ]);
    }
}

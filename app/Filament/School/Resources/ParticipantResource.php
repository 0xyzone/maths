<?php

namespace App\Filament\School\Resources;

use App\Filament\School\Resources\ParticipantResource\Pages\ListParticipants;
use App\Models\Participant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('grade')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('age')
                    ->label('Age')
                    ->getStateUsing(fn (Participant $record): ?int => $record->resolved_age),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ->recordActions([])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParticipants::route('/'),
        ];
    }
}

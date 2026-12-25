<?php

namespace App\Filament\School\Resources;

use App\Filament\School\Resources\ParticipantResource\Pages\CreateParticipant;
use App\Filament\School\Resources\ParticipantResource\Pages\EditParticipant;
use App\Filament\School\Resources\ParticipantResource\Pages\ListParticipants;
use App\Filament\Support\ParticipantFormSchema;
use App\Models\Participant;
use App\Models\School;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ParticipantResource extends Resource
{
    protected static ?string $model = Participant::class;

    protected static ?string $slug = 'students';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Students';

    protected static ?string $modelLabel = 'Student';

    protected static ?string $pluralModelLabel = 'Students';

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
        return $schema->components(ParticipantFormSchema::components());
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

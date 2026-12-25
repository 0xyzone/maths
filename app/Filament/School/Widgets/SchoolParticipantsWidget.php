<?php

namespace App\Filament\School\Widgets;

use App\Filament\School\Resources\ParticipantResource;
use App\Models\Participant;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Livewire\Attributes\On;

class SchoolParticipantsWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Students Associated with School';

    #[On('school-data-updated')]
    public function refreshOnBroadcast(): void
    {
        // Triggers Livewire table re-render without full page reload
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Participant::query()
                    ->where('school_id', auth('school')->id())
                    ->with('contacts')
                    ->latest()
            )
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->headerActions([
                Action::make('createParticipant')
                    ->label('New student')
                    ->icon(Heroicon::OutlinedPlus)
                    ->url(fn (): string => ParticipantResource::getUrl('create'))
                    ->visible(fn (): bool => ParticipantResource::canCreate()),
            ])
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
            ]);
    }
}

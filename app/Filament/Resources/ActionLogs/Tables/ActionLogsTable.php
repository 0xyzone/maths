<?php

namespace App\Filament\Resources\ActionLogs\Tables;

use App\Filament\Resources\ActionLogs\ActionLogResource;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Spatie\Activitylog\Models\Activity;

class ActionLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['causer', 'subject']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime()
                    ->since()
                    ->tooltip(fn (Activity $record): string => $record->created_at?->toDateTimeString() ?? '')
                    ->sortable(),
                TextColumn::make('causer.name')
                    ->label('Who')
                    ->default('System')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('log_name')
                    ->label('Resource')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('subject_type')
                    ->label('Record')
                    ->formatStateUsing(fn (?string $state, Activity $record): string => ActionLogResource::formatSubjectLabel($record)),
                TextColumn::make('description')
                    ->label('Changes')
                    ->html()
                    ->formatStateUsing(fn (?string $state, Activity $record): HtmlString => ActionLogResource::renderChangesHtml($record))
                    ->tooltip(fn (Activity $record): string => ActionLogResource::formatChangeSummary($record))
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),
                SelectFilter::make('log_name')
                    ->label('Resource')
                    ->options([
                        'user' => 'User',
                        'school' => 'School',
                        'participant' => 'Participant',
                        'contact' => 'Contact',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalWidth('2xl'),
            ])
            ->toolbarActions([]);
    }
}

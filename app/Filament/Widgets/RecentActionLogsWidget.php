<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ActionLogs\ActionLogResource;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\HtmlString;
use Spatie\Activitylog\Models\Activity;

class RecentActionLogsWidget extends TableWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Action Logs';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Activity::query()
                    ->with(['causer', 'subject'])
                    ->latest('created_at')
                    ->limit(6)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->since()
                    ->tooltip(fn (Activity $record): string => $record->created_at?->toDateTimeString() ?? ''),
                TextColumn::make('causer.name')
                    ->label('Who')
                    ->default('System'),
                TextColumn::make('event')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('log_name')
                    ->label('Resource')
                    ->badge()
                    ->color('info'),
                TextColumn::make('subject_type')
                    ->label('Record')
                    ->formatStateUsing(fn (?string $state, Activity $record): string => ActionLogResource::formatSubjectLabel($record)),
                TextColumn::make('description')
                    ->label('Changes')
                    ->html()
                    ->formatStateUsing(fn (?string $state, Activity $record): HtmlString => ActionLogResource::renderChangesHtml($record))
                    ->tooltip(fn (Activity $record): string => ActionLogResource::formatChangeSummary($record)),
            ]);
    }
}

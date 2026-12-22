<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Schools\SchoolResource;
use App\Models\School;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestSchoolsWidget extends TableWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Recently Registered Schools';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                School::query()
                    ->withCount('participants')
                    ->latest()
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                ImageColumn::make('logo')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->weight('semibold')
                    ->url(fn (School $record): string => SchoolResource::getUrl('edit', ['record' => $record])),
                TextColumn::make('email')
                    ->default('—'),
                TextColumn::make('participants_count')
                    ->label('Participants')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('Portal Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Registered')
                    ->since(),
            ]);
    }
}

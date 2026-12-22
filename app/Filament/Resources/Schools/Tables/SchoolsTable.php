<?php

namespace App\Filament\Resources\Schools\Tables;

use App\Filament\Resources\Schools\SchoolResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchoolsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->default('—'),
                TextColumn::make('participants_count')
                    ->counts('participants')
                    ->label('Participants')
                    ->badge()
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Portal Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Portal Active' : 'Not Activated')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                SchoolResource::resetPasswordAction(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

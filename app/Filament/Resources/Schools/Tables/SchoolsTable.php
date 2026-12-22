<?php

namespace App\Filament\Resources\Schools\Tables;

use App\Filament\Resources\Schools\SchoolResource;
use App\Models\School;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SchoolsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('logo')
                    ->disk('public')
                    ->circular(),
                ImageColumn::make('pending_logo')
                    ->label('Pending Logo')
                    ->disk('public')
                    ->circular()
                    ->toggleable(),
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
                TextColumn::make('status')
                    ->label('Approval Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        School::STATUS_PENDING_VERIFICATION => 'Pending Verification',
                        School::STATUS_PENDING_APPROVAL => 'Pending Approval',
                        School::STATUS_REJECTED => 'Rejected',
                        default => 'Approved',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        School::STATUS_PENDING_VERIFICATION => 'warning',
                        School::STATUS_PENDING_APPROVAL => 'info',
                        School::STATUS_REJECTED => 'danger',
                        default => 'success',
                    })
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
                SelectFilter::make('status')
                    ->options([
                        School::STATUS_PENDING_APPROVAL => 'Pending Approval',
                        School::STATUS_PENDING_VERIFICATION => 'Pending Verification',
                        School::STATUS_APPROVED => 'Approved',
                        School::STATUS_REJECTED => 'Rejected',
                    ]),
            ])
            ->recordActions([
                SchoolResource::approveAction(),
                SchoolResource::rejectAction(),
                SchoolResource::approveLogoAction(),
                SchoolResource::rejectLogoAction(),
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

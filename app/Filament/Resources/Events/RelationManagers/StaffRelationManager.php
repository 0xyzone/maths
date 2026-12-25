<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\EventStaff;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StaffRelationManager extends RelationManager
{
    protected static string $relationship = 'staffMembers';

    protected static ?string $title = 'Event Staff & Mathematicians';

    protected static ?string $modelLabel = 'Staff Member';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('role')
                    ->options([
                        EventStaff::ROLE_COORDINATOR => 'Coordinator',
                        EventStaff::ROLE_PRO_MATHEMATICIAN => 'Pro Mathematician',
                        EventStaff::ROLE_JUDGE => 'Judge',
                        EventStaff::ROLE_VOLUNTEER => 'Volunteer',
                        EventStaff::ROLE_OPERATIONS => 'Operations',
                    ])
                    ->default(EventStaff::ROLE_COORDINATOR)
                    ->native(false)
                    ->required(),
                Select::make('user_id')
                    ->label('Linked Portal User (Optional)')
                    ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable(),
                TextInput::make('assigned_zone')
                    ->label('Assigned Zone / Hall')
                    ->maxLength(100),
                TextInput::make('phone')
                    ->tel()
                    ->maxLength(50),
                TextInput::make('email')
                    ->email()
                    ->maxLength(255),
                Textarea::make('notes')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('role')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ucwords(str_replace('_', ' ', (string) $state))),
                TextColumn::make('assigned_zone')
                    ->label('Zone')
                    ->default('—'),
                TextColumn::make('phone')
                    ->default('—'),
                TextColumn::make('email')
                    ->default('—'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

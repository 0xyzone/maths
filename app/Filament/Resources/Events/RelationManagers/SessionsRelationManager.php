<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\EventSession;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SessionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sessions';

    protected static ?string $title = 'Schedule & Demonstrations';

    protected static ?string $modelLabel = 'Session';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Session Title')
                    ->required()
                    ->maxLength(255),
                Select::make('session_type')
                    ->label('Type')
                    ->options([
                        EventSession::TYPE_DEMONSTRATION => 'Maths Demonstration',
                        EventSession::TYPE_KEYNOTE => 'Pro Mathematician Keynote',
                        EventSession::TYPE_WORKSHOP => 'Interactive Workshop',
                        EventSession::TYPE_JUDGING => 'Judging / Review',
                        EventSession::TYPE_CEREMONY => 'Opening / Closing Ceremony',
                    ])
                    ->default(EventSession::TYPE_DEMONSTRATION)
                    ->native(false)
                    ->required(),
                TextInput::make('speaker_name')
                    ->label('Speaker / Mathematician')
                    ->maxLength(255),
                TextInput::make('zone_or_hall')
                    ->label('Zone / Hall')
                    ->maxLength(100),
                DateTimePicker::make('starts_at')
                    ->label('Starts At')
                    ->native(false),
                DateTimePicker::make('ends_at')
                    ->label('Ends At')
                    ->native(false),
                Textarea::make('description')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('session_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ucwords(str_replace('_', ' ', (string) $state))),
                TextColumn::make('speaker_name')
                    ->label('Speaker')
                    ->default('—'),
                TextColumn::make('zone_or_hall')
                    ->label('Zone')
                    ->default('—'),
                TextColumn::make('starts_at')
                    ->label('Starts')
                    ->dateTime('M j, g:i A')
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

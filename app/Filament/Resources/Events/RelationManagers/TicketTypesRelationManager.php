<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\Event;
use App\Models\TicketType;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketTypesRelationManager extends RelationManager
{
    protected static string $relationship = 'ticketTypes';

    protected static ?string $title = 'Ticket Passes & Pricing';

    protected static ?string $modelLabel = 'Ticket Type';

    public function form(Schema $schema): Schema
    {
        /** @var Event $event */
        $event = $this->getOwnerRecord();

        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Pass Name')
                    ->placeholder('e.g. General Visitor, Student Pass, VIP')
                    ->required()
                    ->maxLength(255),
                TextInput::make('price')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->required(),
                TextInput::make('currency')
                    ->default($event->currency ?? 'NPR')
                    ->maxLength(10)
                    ->required(),
                TextInput::make('quantity_limit')
                    ->label('Quantity Cap')
                    ->numeric()
                    ->minValue(1)
                    ->placeholder('Unlimited'),
                DateTimePicker::make('sale_starts_at')
                    ->label('Sale Starts')
                    ->native(false),
                DateTimePicker::make('sale_ends_at')
                    ->label('Sale Ends')
                    ->native(false),
                Toggle::make('is_active')
                    ->label('Active for Sale')
                    ->default(true),
                Textarea::make('description')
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
                TextColumn::make('price')
                    ->formatStateUsing(fn (TicketType $record): string => $record->formattedPrice()),
                TextColumn::make('quantity_limit')
                    ->label('Available / Cap')
                    ->getStateUsing(fn (TicketType $record): string => $record->quantity_limit === null
                        ? 'Unlimited'
                        : "{$record->availableQuantity()} / {$record->quantity_limit}"),
                TextColumn::make('tickets_count')
                    ->counts('tickets')
                    ->label('Issued')
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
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

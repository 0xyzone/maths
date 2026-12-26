<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Events\TicketAvailabilityUpdated;
use App\Models\Event;
use App\Models\TicketType;
use Filament\Actions\AttachAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DetachAction;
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

    protected static ?string $title = 'Ticket Packages & Pricing';

    protected static ?string $modelLabel = 'Ticket Package';

    public function form(Schema $schema): Schema
    {
        /** @var Event $event */
        $event = $this->getOwnerRecord();

        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Package Name')
                    ->placeholder('e.g. General Visitor, Student Pass, VIP')
                    ->required()
                    ->maxLength(255),
                TextInput::make('price')
                    ->label('Default Price')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->required(),
                TextInput::make('currency')
                    ->default($event->currency ?? 'NPR')
                    ->maxLength(10)
                    ->required(),
                TextInput::make('quantity_limit')
                    ->label('Default Quantity Cap')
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
        /** @var Event $event */
        $event = $this->getOwnerRecord();

        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Package')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('price')
                    ->label('Event Price')
                    ->formatStateUsing(fn (TicketType $record): string => $record->formattedPrice($event)),
                TextColumn::make('quantity_limit')
                    ->label('Available / Cap')
                    ->getStateUsing(function (TicketType $record) use ($event): string {
                        $limit = $record->effectiveQuantityLimit($event);

                        return $limit === null
                            ? 'Unlimited'
                            : "{$record->availableQuantity($event->getKey())} / {$limit}";
                    }),
                TextColumn::make('sold_for_event')
                    ->label('Issued')
                    ->getStateUsing(fn (TicketType $record): int => $record->soldCount($event->getKey()))
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Attach Ticket Package')
                    ->preloadRecordSelect()
                    ->recordSelectOptionsQuery(fn ($query) => $query->where('is_active', true)->orderBy('name'))
                    ->schema(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),
                        TextInput::make('price')
                            ->label('Event Price Override')
                            ->numeric()
                            ->minValue(0)
                            ->placeholder('Leave blank to use package default'),
                        TextInput::make('quantity_limit')
                            ->label('Event Quantity Cap Override')
                            ->numeric()
                            ->minValue(1)
                            ->placeholder('Leave blank to use package default'),
                    ]),
                CreateAction::make()
                    ->label('New Ticket Package'),
            ])
            ->recordActions([
                EditAction::make()
                    ->fillForm(fn (TicketType $record): array => [
                        'pivot_price' => $record->pivot?->price,
                        'pivot_quantity_limit' => $record->pivot?->quantity_limit,
                    ])
                    ->schema([
                        TextInput::make('pivot_price')
                            ->label('Event Price Override')
                            ->numeric()
                            ->minValue(0)
                            ->placeholder('Leave blank to use package default'),
                        TextInput::make('pivot_quantity_limit')
                            ->label('Event Quantity Cap Override')
                            ->numeric()
                            ->minValue(1)
                            ->placeholder('Leave blank to use package default'),
                    ])
                    ->using(function (TicketType $record, array $data) use ($event): TicketType {
                        $event->ticketTypes()->updateExistingPivot($record->getKey(), [
                            'price' => filled($data['pivot_price'] ?? null) ? $data['pivot_price'] : null,
                            'quantity_limit' => filled($data['pivot_quantity_limit'] ?? null) ? (int) $data['pivot_quantity_limit'] : null,
                        ]);

                        TicketAvailabilityUpdated::dispatchSafely($event->getKey());

                        return $record->fresh();
                    }),
                DetachAction::make()
                    ->after(fn () => TicketAvailabilityUpdated::dispatchSafely($event->getKey())),
            ]);
    }
}

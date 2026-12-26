<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Events\TicketOrderUpdated;
use App\Models\Event;
use App\Models\TicketOrder;
use App\Models\TicketType;
use App\Notifications\TicketOrderStatusNotification;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketOrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'ticketOrders';

    protected static ?string $title = 'Ticket Orders & Counter Issue';

    protected static ?string $modelLabel = 'Ticket Order';

    public function table(Table $table): Table
    {
        /** @var Event $event */
        $event = $this->getOwnerRecord();

        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_code')
                    ->label('Order')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('buyer_name')
                    ->label('Buyer')
                    ->searchable(),
                TextColumn::make('ticketType.name')
                    ->label('Pass'),
                TextColumn::make('quantity')
                    ->badge(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state, TicketOrder $record): string => (float) $state <= 0 ? 'Free' : "{$record->ticketType->currency} ".number_format((float) $state, 0)),
                TextColumn::make('reference_number')
                    ->label('Ref')
                    ->default('—'),
                ImageColumn::make('receipt_path')
                    ->label('Receipt')
                    ->disk('public'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        TicketOrder::STATUS_VERIFIED => 'success',
                        TicketOrder::STATUS_REJECTED, TicketOrder::STATUS_CANCELLED => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (?string $state): string => ucfirst((string) $state)),
            ])
            ->headerActions([
                Action::make('issueCounterTicket')
                    ->label('Issue Walk-In / Counter Ticket')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->color('primary')
                    ->schema([
                        Select::make('ticket_type_id')
                            ->label('Pass Tier')
                            ->options(fn (): array => $event->ticketTypes()->where('ticket_types.is_active', true)->pluck('ticket_types.name', 'ticket_types.id')->all())
                            ->native(false)
                            ->required(),
                        TextInput::make('buyer_name')
                            ->label('Attendee / Buyer Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('buyer_phone')
                            ->label('Phone (Optional)')
                            ->tel()
                            ->maxLength(50),
                        TextInput::make('quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->maxValue(20)
                            ->required(),
                        Select::make('payment_method')
                            ->options([
                                'cash' => 'Cash at Counter',
                                'qr_wallet' => 'QR / Wallet at Counter',
                                'free' => 'Complimentary / Free',
                            ])
                            ->default('cash')
                            ->native(false)
                            ->required(),
                    ])
                    ->action(function (array $data) use ($event): void {
                        /** @var TicketType $tier */
                        $tier = $event->ticketTypes()->whereKey($data['ticket_type_id'])->firstOrFail();
                        $qty = (int) $data['quantity'];
                        $unit = $data['payment_method'] === 'free' ? 0.0 : $tier->effectivePrice($event);

                        $order = TicketOrder::create([
                            'event_id' => $event->getKey(),
                            'ticket_type_id' => $tier->getKey(),
                            'buyer_name' => $data['buyer_name'],
                            'buyer_phone' => $data['buyer_phone'] ?? null,
                            'quantity' => $qty,
                            'unit_price' => $unit,
                            'total_amount' => round($unit * $qty, 2),
                            'payment_method' => $data['payment_method'],
                            'status' => TicketOrder::STATUS_VERIFIED,
                            'verified_by' => auth('web')->id(),
                            'verified_at' => now(),
                        ]);

                        $order->issueTickets([], auth('web')->id());

                        Notification::make()
                            ->success()
                            ->title("Issued {$qty} ticket(s) — {$order->order_code}")
                            ->body('Click Print Thermal on the order row to print on 80mm/58mm paper.')
                            ->send();
                    }),
            ])
            ->recordActions([
                Action::make('verifyAndIssue')
                    ->label('Verify & Issue')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (TicketOrder $record): bool => $record->status === TicketOrder::STATUS_PENDING)
                    ->action(function (TicketOrder $record): void {
                        $record->update([
                            'status' => TicketOrder::STATUS_VERIFIED,
                            'verified_by' => auth('web')->id(),
                            'verified_at' => now(),
                            'rejection_reason' => null,
                        ]);

                        $record->issueTickets([], auth('web')->id());

                        $fresh = $record->fresh();
                        TicketOrderUpdated::dispatchSafely($fresh->order_code, TicketOrder::STATUS_VERIFIED);
                        TicketOrderStatusNotification::sendSafely($fresh);

                        Notification::make()
                            ->success()
                            ->title('Order verified & QR tickets issued')
                            ->send();
                    }),
                Action::make('rejectOrder')
                    ->label('Reject')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (TicketOrder $record): bool => $record->status === TicketOrder::STATUS_PENDING)
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->required()
                            ->rows(2),
                    ])
                    ->action(function (TicketOrder $record, array $data): void {
                        $record->update([
                            'status' => TicketOrder::STATUS_REJECTED,
                            'rejection_reason' => $data['rejection_reason'],
                            'verified_by' => auth('web')->id(),
                            'verified_at' => now(),
                        ]);

                        $fresh = $record->fresh();
                        TicketOrderUpdated::dispatchSafely($fresh->order_code, TicketOrder::STATUS_REJECTED);
                        TicketOrderStatusNotification::sendSafely($fresh);

                        Notification::make()
                            ->warning()
                            ->title('Order rejected')
                            ->send();
                    }),
                Action::make('printThermal')
                    ->label('Print Thermal')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->color('info')
                    ->visible(fn (TicketOrder $record): bool => $record->status === TicketOrder::STATUS_VERIFIED && $record->tickets()->exists())
                    ->url(fn (TicketOrder $record): string => route('ticket-orders.print', ['orderCode' => $record->order_code]), shouldOpenInNewTab: true),
            ]);
    }
}

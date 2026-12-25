<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\Event;
use App\Models\EventPayment;
use App\Models\PaymentMethod;
use App\Models\School;
use App\Services\PanelNotificationService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Exhibitor Payments';

    protected static ?string $modelLabel = 'Payment';

    public function form(Schema $schema): Schema
    {
        /** @var Event $event */
        $event = $this->getOwnerRecord();

        return $schema
            ->components([
                Select::make('school_id')
                    ->label('School (Exhibitor)')
                    ->options(fn (): array => School::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (Set $set) use ($event): void {
                        $set('selected_student_ids', []);
                        $set('student_count', 0);
                        if ($event->requiresStudentSelection()) {
                            $set('amount', $event->calculateFeeForStudents(0));
                        }
                    })
                    ->required(),
                Select::make('payment_method_id')
                    ->label('Attached Payment Method (Optional)')
                    ->options(fn (): array => $event->paymentMethods()
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->pluck('name', 'payment_methods.id')
                        ->all())
                    ->native(false)
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        $method = filled($state) ? PaymentMethod::find($state) : null;
                        if ($method instanceof PaymentMethod) {
                            $set('payment_method', $method->type);
                        }
                    }),
                Select::make('payment_method')
                    ->label('Method Type')
                    ->options([
                        EventPayment::METHOD_BANK_TRANSFER => 'Bank Transfer / Deposit',
                        EventPayment::METHOD_QR_WALLET => 'QR / Digital Wallet',
                        EventPayment::METHOD_CASH => 'Cash',
                        EventPayment::METHOD_WAIVED => 'Free / Fee Waived',
                        'other' => 'Other / Custom',
                    ])
                    ->native(false)
                    ->required(),
                Placeholder::make('payment_method_preview')
                    ->hiddenLabel()
                    ->visible(fn (Get $get): bool => filled($get('payment_method_id')))
                    ->content(function (Get $get): HtmlString {
                        $method = PaymentMethod::find($get('payment_method_id'));
                        if (! $method instanceof PaymentMethod) {
                            return new HtmlString('');
                        }

                        return new HtmlString(view('components.payment-method-details-card', ['method' => $method])->render());
                    })
                    ->columnSpanFull(),
                CheckboxList::make('selected_student_ids')
                    ->label('Students Covered by This Payment')
                    ->visible(fn (Get $get): bool => $event->requiresStudentSelection() && filled($get('school_id')))
                    ->options(fn (Get $get): array => filled($get('school_id'))
                        ? School::find($get('school_id'))?->participants()->orderBy('name')->pluck('name', 'id')->all() ?? []
                        : [])
                    ->live()
                    ->afterStateUpdated(function (?array $state, Set $set) use ($event): void {
                        $count = count($state ?? []);
                        $set('student_count', $count);
                        $set('amount', $event->calculateFeeForStudents($count));
                    })
                    ->helperText(fn (Get $get): string => 'Fee: '.$event->formattedFeeLabel().'. Selected: '.count($get('selected_student_ids') ?? []).' student(s).')
                    ->columns(2)
                    ->columnSpanFull(),
                Hidden::make('student_count')
                    ->default(0),
                TextInput::make('amount')
                    ->numeric()
                    ->default(fn (): float => $event->calculateFeeForStudents(0))
                    ->minValue(0)
                    ->required(),
                TextInput::make('currency')
                    ->default($event->currency ?? 'NPR')
                    ->maxLength(10)
                    ->required(),
                TextInput::make('reference_number')
                    ->label('Transaction / Reference ID')
                    ->maxLength(255),
                DatePicker::make('paid_at')
                    ->label('Paid Date')
                    ->native(false),
                FileUpload::make('receipt_path')
                    ->label('Payment Receipt / Proof')
                    ->image()
                    ->disk('public')
                    ->directory('event-receipts')
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('school.name')
                    ->label('School')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('paymentMethod.name')
                    ->label('Account / Channel')
                    ->default('—'),
                TextColumn::make('payment_method')
                    ->label('Method')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        EventPayment::METHOD_BANK_TRANSFER => 'Bank Transfer',
                        EventPayment::METHOD_QR_WALLET => 'QR / Wallet',
                        EventPayment::METHOD_CASH => 'Cash',
                        EventPayment::METHOD_WAIVED => 'Fee Waived',
                        default => (string) $state,
                    }),
                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state, EventPayment $record): string => "{$record->currency} ".number_format((float) $state, 0))
                    ->sortable(),
                TextColumn::make('student_count')
                    ->label('Students')
                    ->default('—')
                    ->toggleable(),
                TextColumn::make('reference_number')
                    ->label('Reference')
                    ->default('—')
                    ->searchable(),
                ImageColumn::make('receipt_path')
                    ->label('Receipt')
                    ->disk('public'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        EventPayment::STATUS_VERIFIED => 'success',
                        EventPayment::STATUS_REJECTED => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (?string $state): string => ucfirst((string) $state)),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $data['status'] = ($data['payment_method'] ?? null) === EventPayment::METHOD_WAIVED
                            ? EventPayment::STATUS_VERIFIED
                            : EventPayment::STATUS_PENDING;

                        if ($data['status'] === EventPayment::STATUS_VERIFIED) {
                            $data['verified_by'] = auth('web')->id();
                            $data['verified_at'] = now();
                        }

                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verify')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (EventPayment $record): bool => $record->status !== EventPayment::STATUS_VERIFIED)
                    ->action(function (EventPayment $record): void {
                        $record->update([
                            'status' => EventPayment::STATUS_VERIFIED,
                            'verified_by' => auth('web')->id(),
                            'verified_at' => now(),
                            'rejection_reason' => null,
                        ]);

                        if ($record->school) {
                            PanelNotificationService::notifySchool(
                                school: $record->school,
                                title: 'Exhibition Payment Verified',
                                body: "Your payment for {$record->event->title} has been verified. An admin can now assign your exhibitor booth.",
                                status: 'success',
                                url: url('/school/exhibitions'),
                                icon: 'heroicon-o-check-badge',
                            );
                        }

                        Notification::make()
                            ->success()
                            ->title('Payment verified')
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (EventPayment $record): bool => $record->status !== EventPayment::STATUS_REJECTED)
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->required()
                            ->rows(2),
                    ])
                    ->action(function (EventPayment $record, array $data): void {
                        $record->update([
                            'status' => EventPayment::STATUS_REJECTED,
                            'rejection_reason' => $data['rejection_reason'],
                            'verified_by' => auth('web')->id(),
                            'verified_at' => now(),
                        ]);

                        if ($record->school) {
                            PanelNotificationService::notifySchool(
                                school: $record->school,
                                title: 'Exhibition Payment Rejected',
                                body: "Your payment for {$record->event->title} was rejected: {$data['rejection_reason']}",
                                status: 'danger',
                                url: url('/school/exhibitions'),
                                icon: 'heroicon-o-x-circle',
                            );
                        }

                        Notification::make()
                            ->warning()
                            ->title('Payment rejected')
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\PaymentMethods;

use Agroezinger\FilamentShieldEnhanced\Traits\HasResourceShield;
use App\Filament\Resources\PaymentMethods\Pages\CreatePaymentMethod;
use App\Filament\Resources\PaymentMethods\Pages\EditPaymentMethod;
use App\Filament\Resources\PaymentMethods\Pages\ListPaymentMethods;
use App\Models\PaymentMethod;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentMethodResource extends Resource
{
    use HasResourceShield;

    protected static ?string $model = PaymentMethod::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|\UnitEnum|null $navigationGroup = 'Competitions';

    protected static ?string $navigationLabel = 'Payment Methods';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 3])
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->columnSpan(['lg' => 2])
                            ->schema([
                                Section::make('Payment Method Configuration')
                                    ->columns(['default' => 1, 'sm' => 2])
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Display Title')
                                            ->placeholder('e.g. NIC Asia Bank or eSewa Business')
                                            ->required()
                                            ->maxLength(255),
                                        Select::make('type')
                                            ->label('Method Type')
                                            ->options([
                                                PaymentMethod::TYPE_BANK_TRANSFER => 'Bank Transfer / Deposit',
                                                PaymentMethod::TYPE_QR_WALLET => 'QR / Digital Wallet',
                                                PaymentMethod::TYPE_CASH => 'Cash Desk',
                                                PaymentMethod::TYPE_OTHER => 'Other / Custom',
                                            ])
                                            ->default(PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->native(false)
                                            ->live()
                                            ->required(),

                                        // Bank fields
                                        TextInput::make('bank_name')
                                            ->label('Bank Name')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->required(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->maxLength(255),
                                        TextInput::make('branch')
                                            ->label('Branch')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->maxLength(255),
                                        TextInput::make('account_number')
                                            ->label('Account Number')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->required(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->maxLength(255),
                                        TextInput::make('swift_code')
                                            ->label('SWIFT / Routing Code')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_BANK_TRANSFER)
                                            ->maxLength(50),

                                        // Wallet fields
                                        TextInput::make('wallet_provider')
                                            ->label('Wallet Provider')
                                            ->placeholder('e.g. eSewa, Khalti, Fonepay')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_QR_WALLET)
                                            ->required(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_QR_WALLET)
                                            ->maxLength(255),
                                        TextInput::make('wallet_id')
                                            ->label('Wallet ID / Phone / Merchant ID')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_QR_WALLET)
                                            ->required(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_QR_WALLET)
                                            ->maxLength(255),

                                        // Shared Account Holder Name for Bank & Wallet
                                        TextInput::make('account_name')
                                            ->label('Account Holder Name')
                                            ->visible(fn (Get $get): bool => in_array($get('type'), [PaymentMethod::TYPE_BANK_TRANSFER, PaymentMethod::TYPE_QR_WALLET], true))
                                            ->required(fn (Get $get): bool => in_array($get('type'), [PaymentMethod::TYPE_BANK_TRANSFER, PaymentMethod::TYPE_QR_WALLET], true))
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        // Cash fields
                                        TextInput::make('cash_location')
                                            ->label('Cash Counter / Desk Location')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_CASH)
                                            ->required(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_CASH)
                                            ->maxLength(255),
                                        TextInput::make('contact_person')
                                            ->label('Contact Person')
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_CASH)
                                            ->maxLength(255),

                                        // Other / Custom fields
                                        Textarea::make('details')
                                            ->label('Payment Details')
                                            ->rows(3)
                                            ->visible(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_OTHER)
                                            ->required(fn (Get $get): bool => $get('type') === PaymentMethod::TYPE_OTHER)
                                            ->columnSpanFull(),

                                        Textarea::make('instructions')
                                            ->label('Payment Instructions for Exhibitors')
                                            ->placeholder('e.g. Mention your school name in remarks and upload screenshot.')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('QR Code & Availability')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true),
                                        FileUpload::make('qr_code_path')
                                            ->label('QR Code Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('payment-qrs')
                                            ->visible(fn (Get $get): bool => $get('type') !== PaymentMethod::TYPE_CASH)
                                            ->helperText('Displayed to exhibitors and admins when this method is selected.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('qr_code_path')
                    ->label('QR')
                    ->disk('public'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (PaymentMethod $record): string => $record->typeLabel()),
                TextColumn::make('account_number')
                    ->label('Account / Wallet / Location')
                    ->getStateUsing(fn (PaymentMethod $record): string => $record->account_number
                        ?? $record->wallet_id
                        ?? $record->cash_location
                        ?? ($record->details ? str($record->details)->limit(30)->toString() : '—')),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('events_count')
                    ->counts('events')
                    ->label('Events')
                    ->badge()
                    ->color('info'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaymentMethods::route('/'),
            'create' => CreatePaymentMethod::route('/create'),
            'edit' => EditPaymentMethod::route('/{record}/edit'),
        ];
    }
}

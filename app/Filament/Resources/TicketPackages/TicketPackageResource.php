<?php

namespace App\Filament\Resources\TicketPackages;

use Agroezinger\FilamentShieldEnhanced\Traits\HasResourceShield;
use App\Filament\Resources\TicketPackages\Pages\CreateTicketPackage;
use App\Filament\Resources\TicketPackages\Pages\EditTicketPackage;
use App\Filament\Resources\TicketPackages\Pages\ListTicketPackages;
use App\Models\TicketType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketPackageResource extends Resource
{
    use HasResourceShield;

    protected static ?string $model = TicketType::class;

    protected static ?string $modelLabel = 'Ticket Package';

    protected static ?string $pluralModelLabel = 'Ticket Packages';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|\UnitEnum|null $navigationGroup = 'Exhibitions';

    protected static ?string $navigationLabel = 'Ticket Packages';

    protected static ?int $navigationSort = 3;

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
                                Section::make('Package Details')
                                    ->columns(['default' => 1, 'sm' => 2])
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Package Name')
                                            ->placeholder('e.g. General Visitor, Student Pass, VIP')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),
                                        TextInput::make('price')
                                            ->label('Default Price')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->required(),
                                        TextInput::make('currency')
                                            ->default('NPR')
                                            ->maxLength(10)
                                            ->required(),
                                        TextInput::make('quantity_limit')
                                            ->label('Default Quantity Cap')
                                            ->numeric()
                                            ->minValue(1)
                                            ->placeholder('Unlimited')
                                            ->helperText('Can be overridden per event after attaching.'),
                                        Textarea::make('description')
                                            ->rows(3)
                                            ->placeholder('What this ticket package includes (e.g. full-day exhibition access).')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Availability & Sale Window')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active Package')
                                            ->default(true)
                                            ->helperText('Only active packages appear in Event selection & public checkout.'),
                                        DateTimePicker::make('sale_starts_at')
                                            ->label('Sale Starts')
                                            ->native(false),
                                        DateTimePicker::make('sale_ends_at')
                                            ->label('Sale Ends')
                                            ->native(false),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Package')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Default Price')
                    ->formatStateUsing(fn (TicketType $record): string => $record->formattedPrice())
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('quantity_limit')
                    ->label('Default Cap')
                    ->formatStateUsing(fn ($state): string => $state !== null ? (string) $state : 'Unlimited'),
                TextColumn::make('events_count')
                    ->label('Events')
                    ->counts('events')
                    ->badge()
                    ->color('gray'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('sale_ends_at')
                    ->label('Sale Ends')
                    ->dateTime('M j, Y g:i A')
                    ->placeholder('Always open')
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => ListTicketPackages::route('/'),
            'create' => CreateTicketPackage::route('/create'),
            'edit' => EditTicketPackage::route('/{record}/edit'),
        ];
    }
}

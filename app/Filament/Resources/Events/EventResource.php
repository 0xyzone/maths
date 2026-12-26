<?php

namespace App\Filament\Resources\Events;

use Agroezinger\FilamentShieldEnhanced\Traits\HasResourceShield;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Events\RelationManagers\ExhibitorsRelationManager;
use App\Filament\Resources\Events\RelationManagers\LiveStreamsRelationManager;
use App\Filament\Resources\Events\RelationManagers\MediaRelationManager;
use App\Filament\Resources\Events\RelationManagers\PaymentsRelationManager;
use App\Filament\Resources\Events\RelationManagers\SessionsRelationManager;
use App\Filament\Resources\Events\RelationManagers\StaffRelationManager;
use App\Filament\Resources\Events\RelationManagers\TicketOrdersRelationManager;
use App\Filament\Resources\Events\RelationManagers\TicketTypesRelationManager;
use App\Models\Event;
use App\Models\TicketType;
use App\Services\PngLogoOptimizer;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EventResource extends Resource
{
    use HasResourceShield;

    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|\UnitEnum|null $navigationGroup = 'Exhibitions';

    protected static ?string $navigationLabel = 'Events';

    protected static ?int $navigationSort = 0;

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
                                Section::make('Exhibition Details')
                                    ->columns(['default' => 1, 'sm' => 2])
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Event Title')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('theme')
                                            ->label('Theme / Edition')
                                            ->placeholder('e.g. Geometry in Motion 2026')
                                            ->maxLength(255),
                                        TextInput::make('venue')
                                            ->label('Venue / Location')
                                            ->maxLength(255)
                                            ->columnSpanFull(),
                                        Textarea::make('description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Event Branding & Backdrop')
                                    ->description('Upload a 1:1 PNG event logo and a 16:9 event banner backdrop (defaults to Mount Everest).')
                                    ->columns(['default' => 1, 'sm' => 2])
                                    ->schema([
                                        FileUpload::make('logo_path')
                                            ->label('Event Logo (1:1 PNG)')
                                            ->image()
                                            ->acceptedFileTypes(['image/png'])
                                            ->imageEditor()
                                            ->imageAspectRatio('1:1')
                                            ->automaticallyOpenImageEditorForAspectRatio()
                                            ->disk('public')
                                            ->directory('event-logos')
                                            ->helperText('PNG only, 1:1 square (auto-opens crop editor if not 1:1).')
                                            ->saveUploadedFileUsing(
                                                fn (TemporaryUploadedFile $file): string => PngLogoOptimizer::optimize($file, 'public', 'event-logos')
                                            ),
                                        FileUpload::make('banner_path')
                                            ->label('Event Banner (16:9)')
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->imageEditor()
                                            ->imageAspectRatio('16:9')
                                            ->automaticallyOpenImageEditorForAspectRatio()
                                            ->disk('public')
                                            ->directory('event-banners')
                                            ->helperText('16:9 widescreen backdrop (auto-opens crop editor). Falls back to Mount Everest if empty.')
                                            ->saveUploadedFileUsing(
                                                fn (TemporaryUploadedFile $file): string => PngLogoOptimizer::optimizeBanner($file, 'public', 'event-banners')
                                            ),
                                    ]),

                                Section::make('Schedule & Deadlines')
                                    ->columns(['default' => 1, 'sm' => 3])
                                    ->schema([
                                        DateTimePicker::make('starts_at')
                                            ->label('Starts At')
                                            ->native(false),
                                        DateTimePicker::make('ends_at')
                                            ->label('Ends At')
                                            ->native(false),
                                        DateTimePicker::make('registration_deadline')
                                            ->label('Registration Deadline')
                                            ->native(false),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('Status & Exhibitor Fee')
                                    ->schema([
                                        Select::make('status')
                                            ->options([
                                                Event::STATUS_DRAFT => 'Draft',
                                                Event::STATUS_OPEN => 'Open for Exhibitors',
                                                Event::STATUS_ONGOING => 'Ongoing',
                                                Event::STATUS_COMPLETED => 'Completed',
                                                Event::STATUS_CANCELLED => 'Cancelled',
                                            ])
                                            ->default(Event::STATUS_OPEN)
                                            ->native(false)
                                            ->required(),
                                        Select::make('fee_type')
                                            ->label('Fee Type')
                                            ->options([
                                                Event::FEE_BULK => 'Bulk School Fee (Flat per School)',
                                                Event::FEE_PER_STUDENT => 'Per Student',
                                                Event::FEE_BOTH => 'Both (Bulk School Fee + Per Student)',
                                            ])
                                            ->default(Event::FEE_BULK)
                                            ->native(false)
                                            ->live()
                                            ->required(),
                                        TextInput::make('exhibitor_fee')
                                            ->label(fn (Get $get): string => match ($get('fee_type')) {
                                                Event::FEE_PER_STUDENT => 'Fee per Student',
                                                Event::FEE_BOTH => 'Bulk School Fee (Flat)',
                                                default => 'Exhibitor Fee (Flat per School)',
                                            })
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->required(),
                                        TextInput::make('per_student_fee')
                                            ->label('Fee per Student')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->visible(fn (Get $get): bool => $get('fee_type') === Event::FEE_BOTH)
                                            ->required(fn (Get $get): bool => $get('fee_type') === Event::FEE_BOTH),
                                        TextInput::make('currency')
                                            ->default('NPR')
                                            ->maxLength(10)
                                            ->required(),
                                        TextInput::make('max_exhibitors')
                                            ->label('Max Exhibitors')
                                            ->numeric()
                                            ->minValue(1)
                                            ->placeholder('Unlimited'),
                                        Select::make('paymentMethods')
                                            ->label('Accepted Payment Methods')
                                            ->relationship(
                                                name: 'paymentMethods',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name'),
                                            )
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->helperText('Exhibitors will see these banking/wallet details & QR codes when submitting payment.'),
                                        Select::make('ticketTypes')
                                            ->label('Ticket Packages')
                                            ->relationship(
                                                name: 'ticketTypes',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('name'),
                                            )
                                            ->getOptionLabelFromRecordUsing(fn (TicketType $record): string => "{$record->name} ({$record->formattedPrice()})")
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->helperText('Attach reusable visitor ticket packages for this event. Override price or cap per event on Edit Event.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('venue')
                    ->searchable()
                    ->default('—'),
                TextColumn::make('starts_at')
                    ->label('Starts')
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->default('—'),
                TextColumn::make('exhibitor_fee')
                    ->label('Fee')
                    ->formatStateUsing(fn ($state, Event $record): string => $record->formattedFeeLabel())
                    ->sortable(),
                TextColumn::make('exhibitors_count')
                    ->counts('exhibitors')
                    ->label('Exhibitors')
                    ->badge()
                    ->color('success'),
                TextColumn::make('payments_count')
                    ->counts('payments')
                    ->label('Payments')
                    ->badge()
                    ->color('info'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Event::STATUS_OPEN => 'Open',
                        Event::STATUS_ONGOING => 'Ongoing',
                        Event::STATUS_COMPLETED => 'Completed',
                        Event::STATUS_CANCELLED => 'Cancelled',
                        default => 'Draft',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        Event::STATUS_OPEN => 'success',
                        Event::STATUS_ONGOING => 'info',
                        Event::STATUS_COMPLETED => 'gray',
                        Event::STATUS_CANCELLED => 'danger',
                        default => 'warning',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        Event::STATUS_DRAFT => 'Draft',
                        Event::STATUS_OPEN => 'Open',
                        Event::STATUS_ONGOING => 'Ongoing',
                        Event::STATUS_COMPLETED => 'Completed',
                        Event::STATUS_CANCELLED => 'Cancelled',
                    ]),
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

    public static function getRelations(): array
    {
        return [
            PaymentsRelationManager::class,
            ExhibitorsRelationManager::class,
            TicketTypesRelationManager::class,
            TicketOrdersRelationManager::class,
            SessionsRelationManager::class,
            StaffRelationManager::class,
            LiveStreamsRelationManager::class,
            MediaRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}

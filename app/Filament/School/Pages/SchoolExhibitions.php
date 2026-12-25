<?php

namespace App\Filament\School\Pages;

use App\Models\Event;
use App\Models\EventExhibitor;
use App\Models\EventPayment;
use App\Models\PaymentMethod;
use App\Models\School;
use App\Services\PanelNotificationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class SchoolExhibitions extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Exhibitions';

    protected static ?string $slug = 'exhibitions';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.school.pages.school-exhibitions';

    #[On('school-data-updated')]
    public function refreshOnBroadcast(): void
    {
        // Triggers Livewire re-render on WebSocket sync
    }

    public function getHeading(): string|Htmlable|null
    {
        return '';
    }

    public static function canAccess(): bool
    {
        return auth('school')->check();
    }

    public function submitPaymentAction(): Action
    {
        return Action::make('submitPayment')
            ->label('Submit Payment')
            ->icon(Heroicon::OutlinedBanknotes)
            ->color('primary')
            ->modalHeading('Submit Exhibition Payment')
            ->modalDescription('Submit your payment details and receipt. An administrator will verify it before confirming your exhibitor booth.')
            ->schema(function (array $arguments): array {
                /** @var School $school */
                $school = auth('school')->user();
                $event = Event::find($arguments['eventId'] ?? null);
                $requiresStudents = $event?->requiresStudentSelection() ?? false;
                $attachedMethods = $event?->paymentMethods()
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->get() ?? collect();

                $methodFields = $attachedMethods->isNotEmpty()
                    ? [
                        Select::make('payment_method_id')
                            ->label('Payment Method')
                            ->options($attachedMethods->mapWithKeys(fn (PaymentMethod $m): array => [
                                $m->getKey() => "{$m->name} ({$m->typeLabel()})",
                            ])->all())
                            ->default($attachedMethods->count() === 1 ? $attachedMethods->first()->getKey() : null)
                            ->native(false)
                            ->live()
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
                            }),
                    ]
                    : [
                        Select::make('payment_method')
                            ->label('Payment Method')
                            ->options([
                                EventPayment::METHOD_BANK_TRANSFER => 'Bank Transfer / Deposit',
                                EventPayment::METHOD_QR_WALLET => 'QR / Digital Wallet (eSewa, Khalti, Fonepay)',
                                EventPayment::METHOD_CASH => 'Cash',
                            ])
                            ->native(false)
                            ->required(),
                    ];

                $studentFields = $requiresStudents
                    ? [
                        CheckboxList::make('selected_student_ids')
                            ->label('Select Students Participating in This Event')
                            ->options($school->participants()->orderBy('name')->pluck('name', 'id')->all())
                            ->live()
                            ->afterStateUpdated(function (?array $state, Set $set) use ($event): void {
                                $count = count($state ?? []);
                                $set('student_count', $count);
                                $set('amount', $event?->calculateFeeForStudents($count) ?? 0);
                            })
                            ->helperText(fn (Get $get): string => 'Fee: '.$event->formattedFeeLabel().' · Selected: '.count($get('selected_student_ids') ?? []).' student(s).')
                            ->columns(2)
                            ->required()
                            ->minItems(1),
                        Hidden::make('student_count')->default(0),
                    ]
                    : [];

                return [
                    ...$studentFields,
                    ...$methodFields,
                    TextInput::make('amount')
                        ->label($requiresStudents ? 'Total Calculated Fee' : 'Amount')
                        ->numeric()
                        ->default($event?->calculateFeeForStudents(0) ?? 0)
                        ->readOnly($requiresStudents)
                        ->minValue(0)
                        ->required(),
                    TextInput::make('reference_number')
                        ->label('Transaction / Reference ID')
                        ->required()
                        ->maxLength(255),
                    DatePicker::make('paid_at')
                        ->label('Payment Date')
                        ->default(now())
                        ->native(false)
                        ->required(),
                    FileUpload::make('receipt_path')
                        ->label('Receipt / Proof Screenshot')
                        ->image()
                        ->disk('public')
                        ->directory('event-receipts')
                        ->required(),
                    Textarea::make('notes')
                        ->rows(2),
                ];
            })
            ->action(function (array $data, array $arguments): void {
                /** @var School $school */
                $school = auth('school')->user();
                $event = Event::findOrFail($arguments['eventId']);

                $selectedMethod = filled($data['payment_method_id'] ?? null)
                    ? PaymentMethod::find($data['payment_method_id'])
                    : null;

                $selectedStudentIds = [];
                $studentCount = null;
                $amount = (float) ($data['amount'] ?? 0);

                if ($event->requiresStudentSelection()) {
                    $selectedStudentIds = $school->participants()
                        ->whereIn('id', $data['selected_student_ids'] ?? [])
                        ->pluck('id')
                        ->all();
                    $studentCount = count($selectedStudentIds);
                    $amount = $event->calculateFeeForStudents($studentCount);
                }

                EventPayment::create([
                    'event_id' => $event->getKey(),
                    'school_id' => $school->getKey(),
                    'payment_method_id' => $selectedMethod?->getKey(),
                    'amount' => $amount,
                    'student_count' => $studentCount,
                    'selected_student_ids' => $selectedStudentIds !== [] ? $selectedStudentIds : null,
                    'currency' => $event->currency ?? 'NPR',
                    'payment_method' => $selectedMethod?->type ?? ($data['payment_method'] ?? EventPayment::METHOD_BANK_TRANSFER),
                    'reference_number' => $data['reference_number'],
                    'receipt_path' => $data['receipt_path'],
                    'paid_at' => $data['paid_at'],
                    'notes' => $data['notes'] ?? null,
                    'status' => EventPayment::STATUS_PENDING,
                ]);

                PanelNotificationService::notifyPortalAdmins(
                    title: 'Exhibition Payment Submitted',
                    body: "{$school->name} submitted payment proof for {$event->title} ({$event->currency} {$data['amount']}).",
                    status: 'warning',
                    url: url("/portal/events/{$event->getKey()}/edit"),
                    icon: 'heroicon-o-banknotes',
                );

                Notification::make()
                    ->success()
                    ->title('Payment submitted')
                    ->body('Your payment has been submitted for administrator verification.')
                    ->send();
            });
    }

    public function manageExhibitAction(): Action
    {
        return Action::make('manageExhibit')
            ->label('Manage Exhibit & Students')
            ->icon(Heroicon::OutlinedAcademicCap)
            ->color('gray')
            ->modalHeading('Exhibit Details & Assigned Students')
            ->fillForm(function (array $arguments): array {
                /** @var School $school */
                $school = auth('school')->user();
                $exhibitor = EventExhibitor::query()
                    ->where('event_id', $arguments['eventId'] ?? 0)
                    ->where('school_id', $school->getKey())
                    ->with('students')
                    ->first();

                return [
                    'exhibit_title' => $exhibitor?->exhibit_title,
                    'category' => $exhibitor?->category,
                    'abstract' => $exhibitor?->abstract,
                    'equipment_notes' => $exhibitor?->equipment_notes,
                    'student_ids' => $exhibitor?->students->pluck('id')->all() ?? [],
                ];
            })
            ->schema(function (): array {
                /** @var School $school */
                $school = auth('school')->user();

                return [
                    TextInput::make('exhibit_title')
                        ->label('Exhibit / Showcase Title')
                        ->maxLength(255),
                    TextInput::make('category')
                        ->label('Maths Category')
                        ->maxLength(100),
                    Textarea::make('abstract')
                        ->label('Showcase Abstract')
                        ->rows(2),
                    Textarea::make('equipment_notes')
                        ->label('Equipment / Setup Notes')
                        ->rows(2),
                    CheckboxList::make('student_ids')
                        ->label('Students Exhibiting in This Event')
                        ->options($school->participants()->orderBy('name')->pluck('name', 'id')->all())
                        ->columns(2),
                ];
            })
            ->action(function (array $data, array $arguments): void {
                /** @var School $school */
                $school = auth('school')->user();
                if ($school->registration_locked) {
                    Notification::make()->danger()->title('Student edits are currently locked by admin.')->send();

                    return;
                }

                $exhibitor = EventExhibitor::query()
                    ->where('event_id', $arguments['eventId'])
                    ->where('school_id', $school->getKey())
                    ->firstOrFail();

                $exhibitor->update([
                    'exhibit_title' => $data['exhibit_title'] ?? null,
                    'category' => $data['category'] ?? null,
                    'abstract' => $data['abstract'] ?? null,
                    'equipment_notes' => $data['equipment_notes'] ?? null,
                ]);

                $validStudentIds = $school->participants()
                    ->whereIn('id', $data['student_ids'] ?? [])
                    ->pluck('id')
                    ->all();

                $exhibitor->students()->sync($validStudentIds);

                Notification::make()
                    ->success()
                    ->title('Exhibit & students updated')
                    ->send();
            });
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var School $school */
        $school = auth('school')->user();

        $events = Event::query()
            ->whereIn('status', [Event::STATUS_OPEN, Event::STATUS_ONGOING, Event::STATUS_COMPLETED])
            ->with([
                'sessions',
                'exhibitors' => fn ($q) => $q->where('school_id', $school->getKey())->with('students'),
                'payments' => fn ($q) => $q->where('school_id', $school->getKey())->latest('id'),
            ])
            ->orderBy('starts_at')
            ->get();

        return [
            'school' => $school,
            'events' => $events,
            'isProd' => app()->environment('production'),
        ];
    }
}

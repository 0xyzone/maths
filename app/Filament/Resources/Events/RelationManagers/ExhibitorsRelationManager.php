<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\Event;
use App\Models\EventExhibitor;
use App\Models\EventPayment;
use App\Models\School;
use App\Services\PanelNotificationService;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExhibitorsRelationManager extends RelationManager
{
    protected static string $relationship = 'exhibitors';

    protected static ?string $title = 'Exhibitors (Payment Verified)';

    protected static ?string $modelLabel = 'Exhibitor';

    public function form(Schema $schema): Schema
    {
        /** @var Event $event */
        $event = $this->getOwnerRecord();

        return $schema
            ->components([
                Toggle::make('is_complimentary')
                    ->label('Complimentary / Fee Waived')
                    ->helperText('Enable only for invited/sponsored schools without a verified payment.')
                    ->default(false)
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('school_id', null))
                    ->columnSpanFull(),

                Select::make('school_id')
                    ->label('School (Exhibitor)')
                    ->options(function (Get $get, ?EventExhibitor $record) use ($event): array {
                        $alreadyAttachedIds = $event->exhibitors()
                            ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                            ->pluck('school_id');

                        $query = School::query()
                            ->whereNotIn('id', $alreadyAttachedIds)
                            ->orderBy('name');

                        if (! (bool) $get('is_complimentary')) {
                            $verifiedSchoolIds = EventPayment::query()
                                ->where('event_id', $event->getKey())
                                ->where('status', EventPayment::STATUS_VERIFIED)
                                ->pluck('school_id');

                            $query->whereIn('id', $verifiedSchoolIds);
                        }

                        return $query->pluck('name', 'id')->all();
                    })
                    ->helperText(fn (Get $get): string => (bool) $get('is_complimentary')
                        ? 'Showing all unattached schools (complimentary).'
                        : 'Only schools with a Verified payment for this event are selectable.')
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set) use ($event): void {
                        if (blank($state)) {
                            $set('students', []);

                            return;
                        }

                        $verifiedPayment = EventPayment::query()
                            ->where('event_id', $event->getKey())
                            ->where('school_id', $state)
                            ->where('status', EventPayment::STATUS_VERIFIED)
                            ->latest('id')
                            ->first();

                        if ($verifiedPayment && is_array($verifiedPayment->selected_student_ids) && $verifiedPayment->selected_student_ids !== []) {
                            $set('students', $verifiedPayment->selected_student_ids);
                        }
                    })
                    ->required()
                    ->disabledOn('edit'),

                Select::make('check_in_status')
                    ->label('Check-in Status')
                    ->options([
                        EventExhibitor::CHECK_IN_REGISTERED => 'Registered',
                        EventExhibitor::CHECK_IN_CHECKED_IN => 'Checked In',
                        EventExhibitor::CHECK_IN_ABSENT => 'Absent',
                    ])
                    ->default(EventExhibitor::CHECK_IN_REGISTERED)
                    ->native(false)
                    ->required(),

                TextInput::make('booth_number')
                    ->label('Booth / Stall #')
                    ->placeholder('e.g. B-12')
                    ->maxLength(50),

                TextInput::make('zone')
                    ->label('Hall / Zone')
                    ->placeholder('e.g. Main Hall A')
                    ->maxLength(100),

                TextInput::make('exhibit_title')
                    ->label('Exhibit / Showcase Title')
                    ->maxLength(255),

                TextInput::make('category')
                    ->label('Maths Category')
                    ->placeholder('e.g. Topology, Number Theory, Applied Maths')
                    ->maxLength(100),

                Textarea::make('abstract')
                    ->label('Showcase Abstract')
                    ->rows(2)
                    ->columnSpanFull(),

                Textarea::make('equipment_notes')
                    ->label('Equipment / Setup Notes')
                    ->placeholder('e.g. 2 tables, power outlet, projector')
                    ->rows(2)
                    ->columnSpanFull(),

                CheckboxList::make('students')
                    ->label('Students Assigned to This Event')
                    ->relationship(
                        name: 'students',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query, Get $get) => $query->where('school_id', $get('school_id') ?? 0),
                    )
                    ->helperText('Select from this school\'s student pool.')
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school.name')
                    ->label('School')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('booth_number')
                    ->label('Booth')
                    ->badge()
                    ->default('TBA'),
                TextColumn::make('exhibit_title')
                    ->label('Exhibit Title')
                    ->limit(35)
                    ->default('—'),
                TextColumn::make('students_count')
                    ->counts('students')
                    ->label('Students')
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_complimentary')
                    ->label('Waived')
                    ->boolean(),
                TextColumn::make('check_in_status')
                    ->label('Check-In')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        EventExhibitor::CHECK_IN_CHECKED_IN => 'success',
                        EventExhibitor::CHECK_IN_ABSENT => 'danger',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (?string $state): string => ucwords(str_replace('_', ' ', (string) $state))),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Attach Exhibitor')
                    ->mutateDataUsing(function (array $data): array {
                        /** @var Event $event */
                        $event = $this->getOwnerRecord();

                        $data['attached_by'] = auth('web')->id();
                        if (! ($data['is_complimentary'] ?? false)) {
                            $paymentId = EventPayment::query()
                                ->where('event_id', $event->getKey())
                                ->where('school_id', $data['school_id'])
                                ->where('status', EventPayment::STATUS_VERIFIED)
                                ->latest('id')
                                ->value('id');

                            $data['event_payment_id'] = $paymentId;
                        }

                        return $data;
                    })
                    ->after(function (EventExhibitor $record): void {
                        if ($record->school) {
                            PanelNotificationService::notifySchool(
                                school: $record->school,
                                title: 'Confirmed as Exhibition Exhibitor',
                                body: "Your school is now confirmed for {$record->event->title}".($record->booth_number ? " (Booth {$record->booth_number})." : '.'),
                                status: 'success',
                                url: url('/school/exhibitions'),
                                icon: 'heroicon-o-sparkles',
                            );
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

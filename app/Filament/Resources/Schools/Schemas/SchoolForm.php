<?php

namespace App\Filament\Resources\Schools\Schemas;

use App\Filament\Support\ContactRepeaterSchema;
use App\Filament\Support\SchoolLogoUpload;
use App\Models\School;
use App\Support\StrongPassword;
use Filament\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 3])
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->columnSpan(['lg' => 2])
                            ->schema([
                                Section::make('School Information')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('School Name')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),
                                        TextInput::make('email')
                                            ->label('School Email')
                                            ->email()
                                            ->unique(ignoreRecord: true)
                                            ->required(fn (Get $get): bool => (bool) $get('is_active'))
                                            ->helperText('Required when School Portal Login is active.')
                                            ->maxLength(255),
                                        TextInput::make('website')
                                            ->label('School Website')
                                            ->url()
                                            ->placeholder('https://example.edu')
                                            ->maxLength(255),
                                        Textarea::make('address')
                                            ->label('School Address')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('School Contacts')
                                    ->description('Representatives, principals, coordinators, or teachers linked to this school. At least 1 contact and 1 primary contact required.')
                                    ->schema([
                                        ContactRepeaterSchema::make([
                                            'Representative',
                                            'Principal',
                                            'Coordinator',
                                            'Teacher',
                                            'Administrator',
                                        ], 'Add School Contact'),
                                    ]),
                            ]),

                        Group::make()
                            ->columnSpan(['lg' => 1])
                            ->schema([
                                Section::make('School Logo')
                                    ->schema([
                                        SchoolLogoUpload::make('logo')
                                            ->hiddenLabel(),
                                        Placeholder::make('pending_logo_preview')
                                            ->label('Pending Logo (Awaiting Admin Approval)')
                                            ->visible(fn (?School $record): bool => filled($record?->pending_logo))
                                            ->content(function (?School $record): HtmlString {
                                                $url = $record?->pending_logo
                                                    ? Storage::disk('public')->url($record->pending_logo)
                                                    : '';

                                                return new HtmlString(
                                                    '<div style="display:flex;align-items:center;gap:0.75rem;">'
                                                    .'<img src="'.e($url).'" alt="Pending school logo" style="width:3.5rem;height:3.5rem;border-radius:0.75rem;object-fit:cover;border:1px solid rgba(245,158,11,0.45);">'
                                                    .'<span style="font-size:0.75rem;color:#fbbf24;">Submitted by school. Use Approve Logo / Reject Logo in table actions.</span>'
                                                    .'</div>'
                                                );
                                            }),
                                    ]),

                                Section::make('School Portal Access (/school)')
                                    ->schema([
                                        Select::make('status')
                                            ->label('Approval Status')
                                            ->options([
                                                School::STATUS_PENDING_VERIFICATION => 'Pending Verification',
                                                School::STATUS_PENDING_APPROVAL => 'Pending Approval',
                                                School::STATUS_APPROVED => 'Approved',
                                                School::STATUS_REJECTED => 'Rejected',
                                            ])
                                            ->default(School::STATUS_APPROVED)
                                            ->native(false)
                                            ->required(),
                                        Toggle::make('is_active')
                                            ->label('Active for School Login')
                                            ->default(false)
                                            ->live()
                                            ->helperText('Allows this school to sign in at /school using its School Email and Password.'),
                                        TextInput::make('password')
                                            ->label('Portal Password')
                                            ->password()
                                            ->revealable()
                                            ->visible(fn (Get $get): bool => (bool) $get('is_active'))
                                            ->required(fn (Get $get, ?School $record): bool => (bool) $get('is_active') && blank($record?->password))
                                            ->rules(StrongPassword::rules())
                                            ->extraInputAttributes(fn (?School $record): array => StrongPassword::inputAttributes(filled($record?->password)))
                                            ->dehydrated(fn (?string $state): bool => filled($state))
                                            ->suffixAction(
                                                Action::make('generatePassword')
                                                    ->icon(Heroicon::OutlinedSparkles)
                                                    ->tooltip('Generate strong password')
                                                    ->action(fn (Set $set) => $set('password', StrongPassword::generate()))
                                            )
                                            ->helperText('8-20 chars with uppercase, lowercase, number, and special character. Leave blank on edit to keep existing.')
                                            ->maxLength(StrongPassword::MAX_LENGTH),
                                        TextInput::make('max_participants')
                                            ->label('Max Participants Cap')
                                            ->numeric()
                                            ->default(50)
                                            ->minValue(1)
                                            ->maxValue(1000)
                                            ->required(),
                                        Toggle::make('registration_locked')
                                            ->label('Lock Participant Edits')
                                            ->default(false)
                                            ->helperText('Freeze participant additions/edits from the /school portal.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}

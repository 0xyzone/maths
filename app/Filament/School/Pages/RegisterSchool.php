<?php

namespace App\Filament\School\Pages;

use App\Models\School;
use App\Notifications\SchoolVerifyEmailNotification;
use App\Services\PanelNotificationService;
use App\Support\StrongPassword;
use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use Filament\Auth\Pages\Register;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class RegisterSchool extends Register
{
    protected Width|string|null $maxWidth = Width::FiveExtraLarge;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 2])
                    ->columnSpanFull()
                    ->schema([
                        Section::make('School Information')
                            ->description('Tell us about your school and official contact email.')
                            ->schema([
                                TextInput::make('name')
                                    ->label('School Name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('email')
                                    ->label('Official School Email')
                                    ->email()
                                    ->required()
                                    ->unique(School::class, 'email')
                                    ->maxLength(255),
                                TextInput::make('website')
                                    ->label('School Website (Optional)')
                                    ->url()
                                    ->placeholder('https://example.edu')
                                    ->maxLength(255),
                                Textarea::make('address')
                                    ->label('School Address')
                                    ->rows(3)
                                    ->maxLength(1000),
                            ]),

                        Group::make()
                            ->schema([
                                Section::make('Primary Contact')
                                    ->description('Who should we reach out to regarding booth setup?')
                                    ->columns(['default' => 1, 'sm' => 2])
                                    ->schema([
                                        TextInput::make('contact_name')
                                            ->label('Contact Name')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('contact_relation')
                                            ->label('Role / Relation')
                                            ->default('Representative')
                                            ->required()
                                            ->maxLength(100),
                                        TextInput::make('contact_phone')
                                            ->label('Phone Number')
                                            ->tel()
                                            ->required()
                                            ->maxLength(50)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Portal Password')
                                    ->schema([
                                        $this->getPasswordFormComponent()
                                            ->rules(StrongPassword::rules())
                                            ->maxLength(StrongPassword::MAX_LENGTH)
                                            ->extraInputAttributes(StrongPassword::inputAttributes())
                                            ->helperText('8-20 chars with upper, lower, number & symbol.'),
                                        $this->getPasswordConfirmationFormComponent()
                                            ->extraInputAttributes(['data-password-confirmation' => 'true']),
                                    ]),
                            ]),
                    ]),

                // Anti-bot honeypot & timing check
                TextInput::make('company_fax')
                    ->hiddenLabel()
                    ->extraAttributes([
                        'style' => 'position:absolute;left:-9999px;opacity:0;height:0;width:0;pointer-events:none;',
                        'tabindex' => '-1',
                        'autocomplete' => 'off',
                        'aria-hidden' => 'true',
                    ]),
                Hidden::make('form_loaded_at')
                    ->default(fn (): int => now()->timestamp),
            ]);
    }

    public function register(): ?RegistrationResponse
    {
        $rateKey = 'school-register:'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            $seconds = RateLimiter::availableIn($rateKey);

            throw ValidationException::withMessages([
                'data.email' => "Too many registration attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        $data = $this->form->getState();

        if (filled($data['company_fax'] ?? null)) {
            throw ValidationException::withMessages([
                'data.email' => 'Registration could not be verified.',
            ]);
        }

        $loadedAt = (int) ($data['form_loaded_at'] ?? 0);
        if ($loadedAt > 0 && (now()->timestamp - $loadedAt) < 3) {
            throw ValidationException::withMessages([
                'data.email' => 'Please take a moment to review your details before submitting.',
            ]);
        }

        RateLimiter::hit($rateKey, 3600);

        $school = $this->handleRegistration($data);

        $school->notify(new SchoolVerifyEmailNotification);

        PanelNotificationService::schoolRegistered($school);

        Notification::make()
            ->success()
            ->title('Registration Submitted')
            ->body('Please check your school email to verify your address. Once verified, an admin will approve your account.')
            ->persistent()
            ->send();

        $this->redirect(route('login'));

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRegistration(array $data): Model
    {
        $school = School::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'website' => $data['website'] ?? null,
            'address' => $data['address'] ?? null,
            'password' => $data['password'],
            'is_active' => false,
            'status' => School::STATUS_PENDING_VERIFICATION,
        ]);

        $school->contacts()->create([
            'relation' => $data['contact_relation'] ?? 'Representative',
            'name' => $data['contact_name'],
            'phone' => $data['contact_phone'],
            'email' => $data['email'],
            'is_primary' => true,
        ]);

        return $school;
    }
}

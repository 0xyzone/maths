<?php

namespace App\Filament\Resources\Schools;

use Agroezinger\FilamentShieldEnhanced\Traits\HasResourceShield;
use App\Filament\Resources\Schools\Pages\CreateSchool;
use App\Filament\Resources\Schools\Pages\EditSchool;
use App\Filament\Resources\Schools\Pages\ListSchools;
use App\Filament\Resources\Schools\RelationManagers\ParticipantsRelationManager;
use App\Filament\Resources\Schools\Schemas\SchoolForm;
use App\Filament\Resources\Schools\Tables\SchoolsTable;
use App\Models\School;
use App\Notifications\SchoolApprovedNotification;
use App\Services\PanelNotificationService;
use App\Support\StrongPassword;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SchoolResource extends Resource
{
    use HasResourceShield;

    protected static ?string $model = School::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|\UnitEnum|null $navigationGroup = 'Competitions';

    public static function form(Schema $schema): Schema
    {
        return SchoolForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ParticipantsRelationManager::class,
        ];
    }

    /**
     * @return array<string, array{text: string, description: string}>
     */
    public static function getShieldResourcePermissions(): array
    {
        return [
            'manageParticipants' => [
                'text' => 'Manage Participants',
                'description' => 'Create, edit, and delete participants inside a school.',
            ],
            'resetPassword' => [
                'text' => 'Reset School Password',
                'description' => 'Reset the /school portal login password for a school.',
            ],
        ];
    }

    public static function approveAction(): Action
    {
        return Action::make('approve')
            ->label('Approve')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->requiresConfirmation()
            ->visible(fn (School $record): bool => $record->status !== School::STATUS_APPROVED)
            ->action(function (School $record): void {
                $record->update([
                    'status' => School::STATUS_APPROVED,
                    'is_active' => true,
                    'approved_at' => now(),
                    'rejected_reason' => null,
                ]);

                if (filled($record->email)) {
                    try {
                        $record->notify(new SchoolApprovedNotification);
                    } catch (\Throwable) {
                        // Mailer may be unavailable in some environments
                    }
                }

                PanelNotificationService::schoolStatusOrAccessUpdated(
                    $record,
                    'School Account Approved',
                    'Your school registration has been approved and portal login is now active.',
                    'success',
                );

                Notification::make()
                    ->success()
                    ->title('School approved')
                    ->body("{$record->name} can now log in at /school.")
                    ->send();
            });
    }

    public static function rejectAction(): Action
    {
        return Action::make('reject')
            ->label('Reject')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->visible(fn (School $record): bool => in_array($record->status, [School::STATUS_PENDING_VERIFICATION, School::STATUS_PENDING_APPROVAL], true))
            ->schema([
                Textarea::make('rejected_reason')
                    ->label('Reason (Optional)')
                    ->rows(3),
            ])
            ->action(function (School $record, array $data): void {
                $record->update([
                    'status' => School::STATUS_REJECTED,
                    'is_active' => false,
                    'rejected_reason' => $data['rejected_reason'] ?? null,
                ]);

                $reason = filled($data['rejected_reason'] ?? null)
                    ? " Reason: {$data['rejected_reason']}"
                    : '';

                PanelNotificationService::schoolStatusOrAccessUpdated(
                    $record,
                    'School Registration Rejected',
                    "Your school registration was marked as rejected.{$reason}",
                    'danger',
                );

                Notification::make()
                    ->warning()
                    ->title('School rejected')
                    ->body("{$record->name} has been marked as rejected.")
                    ->send();
            });
    }

    public static function approveLogoAction(): Action
    {
        return Action::make('approveLogo')
            ->label('Approve Logo')
            ->icon(Heroicon::OutlinedCheckBadge)
            ->color('success')
            ->requiresConfirmation()
            ->visible(fn (School $record): bool => filled($record->pending_logo))
            ->action(function (School $record): void {
                $record->approvePendingLogo();

                PanelNotificationService::schoolLogoReviewed($record, true);

                Notification::make()
                    ->success()
                    ->title('School logo approved')
                    ->body("The new logo for {$record->name} is now live.")
                    ->send();
            });
    }

    public static function rejectLogoAction(): Action
    {
        return Action::make('rejectLogo')
            ->label('Reject Logo')
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->requiresConfirmation()
            ->visible(fn (School $record): bool => filled($record->pending_logo))
            ->action(function (School $record): void {
                $record->rejectPendingLogo();

                PanelNotificationService::schoolLogoReviewed($record, false);

                Notification::make()
                    ->warning()
                    ->title('Pending logo rejected')
                    ->body("The pending logo for {$record->name} has been removed.")
                    ->send();
            });
    }

    public static function resetPasswordAction(): Action
    {
        return Action::make('resetPassword')
            ->label('Reset Password')
            ->icon(Heroicon::OutlinedKey)
            ->color('warning')
            ->visible(fn (): bool => static::canShield('resetPassword'))
            ->modalHeading(fn (School $record): string => "Reset Password for {$record->name}")
            ->modalDescription('Set a new login password for this school (/school).')
            ->schema([
                TextInput::make('new_password')
                    ->label('New Portal Password')
                    ->password()
                    ->revealable()
                    ->required()
                    ->rules(StrongPassword::rules())
                    ->extraInputAttributes(StrongPassword::inputAttributes())
                    ->maxLength(StrongPassword::MAX_LENGTH)
                    ->helperText('8-20 chars with uppercase, lowercase, number, and special character.')
                    ->suffixAction(
                        Action::make('generateResetPassword')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->tooltip('Generate strong password')
                            ->action(fn (Set $set) => $set('new_password', StrongPassword::generate()))
                    ),
            ])
            ->action(function (School $record, array $data): void {
                $record->update([
                    'password' => $data['new_password'],
                ]);

                Notification::make()
                    ->success()
                    ->title('School password updated')
                    ->body("Portal password has been reset for {$record->name}.")
                    ->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchools::route('/'),
            'create' => CreateSchool::route('/create'),
            'edit' => EditSchool::route('/{record}/edit'),
        ];
    }
}

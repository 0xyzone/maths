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
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Str;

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
                    ->minLength(6)
                    ->maxLength(255)
                    ->suffixAction(
                        Action::make('generateResetPassword')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->tooltip('Generate strong password')
                            ->action(fn (Set $set) => $set('new_password', Str::password(12, symbols: false)))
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

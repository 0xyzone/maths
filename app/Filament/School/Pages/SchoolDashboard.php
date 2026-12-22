<?php

namespace App\Filament\School\Pages;

use App\Filament\School\Resources\ParticipantResource;
use App\Filament\School\Widgets\SchoolParticipantsWidget;
use App\Filament\Support\SchoolLogoUpload;
use App\Models\School;
use App\Services\PanelNotificationService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\On;

class SchoolDashboard extends Dashboard
{
    protected static ?string $navigationLabel = 'Overview';

    protected string $view = 'filament.school.pages.school-dashboard';

    #[On('school-data-updated')]
    public function refreshOnBroadcast(): void
    {
        // Triggers Livewire re-render without full page reload
    }

    public function getHeading(): string|Htmlable|null
    {
        return '';
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('uploadLogo')
                ->label('Update School Logo')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('gray')
                ->modalHeading('Upload School Logo')
                ->modalDescription('PNG only, 1:1 square ratio. Your current logo remains active until an administrator approves the new logo.')
                ->schema([
                    SchoolLogoUpload::make('pending_logo')
                        ->label('School Logo (PNG, 1:1)')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    /** @var School $school */
                    $school = auth('school')->user();
                    $school->update([
                        'pending_logo' => $data['pending_logo'],
                    ]);

                    PanelNotificationService::schoolPendingLogoSubmitted($school);

                    Notification::make()
                        ->success()
                        ->title('Logo submitted for approval')
                        ->body('Your new logo will be reflected once approved by an administrator.')
                        ->send();
                }),
        ];
    }

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return [];
    }

    /**
     * @return array<class-string>
     */
    protected function getFooterWidgets(): array
    {
        return [
            SchoolParticipantsWidget::class,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var School $school */
        $school = auth('school')->user();
        $school->load(['contacts', 'participants.contacts']);

        $participantsCount = $school->participants->count();
        $maxParticipants = $school->max_participants ?? 50;

        return [
            'school' => $school,
            'contacts' => $school->contacts,
            'participantsCount' => $participantsCount,
            'maxParticipants' => $maxParticipants,
            'usagePercent' => $maxParticipants > 0 ? min(100, (int) round(($participantsCount / $maxParticipants) * 100)) : 0,
            'canCreateParticipant' => ParticipantResource::canCreate(),
            'createParticipantUrl' => ParticipantResource::getUrl('create'),
            'isProd' => app()->environment('production'),
        ];
    }
}

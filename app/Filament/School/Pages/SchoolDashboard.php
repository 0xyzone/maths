<?php

namespace App\Filament\School\Pages;

use App\Filament\School\Resources\ParticipantResource;
use App\Filament\School\Widgets\SchoolParticipantsWidget;
use App\Models\School;
use Filament\Pages\Dashboard;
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

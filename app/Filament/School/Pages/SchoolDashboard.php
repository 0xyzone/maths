<?php

namespace App\Filament\School\Pages;

use App\Models\School;
use Filament\Pages\Dashboard;

class SchoolDashboard extends Dashboard
{
    protected static ?string $title = 'School Overview';

    protected string $view = 'filament.school.pages.school-dashboard';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var School $school */
        $school = auth('school')->user();
        $school->load(['contacts', 'participants.contacts']);

        return [
            'school' => $school,
            'contacts' => $school->contacts,
            'participantsCount' => $school->participants->count(),
            'isProd' => app()->environment('production'),
        ];
    }
}

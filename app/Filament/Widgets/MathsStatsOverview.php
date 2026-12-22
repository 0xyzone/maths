<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Participant;
use App\Models\School;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Spatie\Activitylog\Models\Activity;

class MathsStatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalSchools = School::count();
        $activeSchools = School::where('is_active', true)->count();
        $totalParticipants = Participant::count();
        $totalContacts = Contact::count();
        $primaryContacts = Contact::where('is_primary', true)->count();
        $recentActions = Activity::where('created_at', '>=', now()->subDay())->count();

        return [
            Stat::make('Registered Schools', $totalSchools)
                ->description("{$activeSchools} active for /school login")
                ->descriptionIcon(Heroicon::OutlinedBuildingLibrary)
                ->color('primary'),

            Stat::make('Participants', $totalParticipants)
                ->description('Students enrolled across schools')
                ->descriptionIcon(Heroicon::OutlinedAcademicCap)
                ->color('success'),

            Stat::make('Contacts', $totalContacts)
                ->description("{$primaryContacts} marked as primary")
                ->descriptionIcon(Heroicon::OutlinedPhone)
                ->color('info'),

            Stat::make('Actions (24h)', $recentActions)
                ->description('Audit log events in last 24 hours')
                ->descriptionIcon(Heroicon::OutlinedClipboardDocumentList)
                ->color('warning'),
        ];
    }
}

<?php

namespace App\Filament\School\Widgets;

use App\Models\School;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        /** @var School|null $school */
        $school = auth('school')->user();

        if ($school === null) {
            return [];
        }

        $participantsCount = $school->participants()->count();
        $maxParticipants = $school->max_participants ?? 50;
        $contactsCount = $school->contacts()->count();
        $primaryContactsCount = $school->contacts()->where('is_primary', true)->count();

        return [
            Stat::make('Registered Students', "{$participantsCount} / {$maxParticipants}")
                ->description($school->registration_locked ? 'Registration locked by admin' : 'Open for student management')
                ->descriptionIcon(Heroicon::OutlinedAcademicCap)
                ->color($school->registration_locked ? 'warning' : 'primary'),

            Stat::make('School Contacts', $contactsCount)
                ->description("{$primaryContactsCount} primary contact(s)")
                ->descriptionIcon(Heroicon::OutlinedPhone)
                ->color('info'),

            Stat::make('Portal Status', $school->is_active ? 'Active' : 'Inactive')
                ->description('Verified school account')
                ->descriptionIcon(Heroicon::OutlinedCheckBadge)
                ->color($school->is_active ? 'success' : 'danger'),

            Stat::make('Exhibitions', (string) $school->eventExhibitors()->count())
                ->description('Confirmed exhibitor booths')
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->color('warning'),
        ];
    }
}

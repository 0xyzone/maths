<?php

namespace App\Services;

use App\Events\PanelNotificationBroadcast;
use App\Models\Participant;
use App\Models\School;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class PanelNotificationService
{
    public static function notifyPortalAdmins(
        string $title,
        string $body,
        string $status = 'info',
        ?string $url = null,
        ?string $icon = null,
    ): void {
        $admins = User::role(['super_admin', 'admin'])->get();

        if ($admins->isNotEmpty()) {
            $notification = Notification::make()
                ->title($title)
                ->body($body)
                ->status($status);

            if (filled($icon)) {
                $notification->icon($icon);
            }

            if (filled($url)) {
                $notification->actions([
                    Action::make('view')
                        ->label('View')
                        ->url($url)
                        ->markAsRead(),
                ]);
            }

            $notification->sendToDatabase($admins);
        }

        PanelNotificationBroadcast::dispatchSafely(
            channelName: 'portal.notifications',
            title: $title,
            body: $body,
            status: $status,
            url: $url,
        );
    }

    public static function notifySchool(
        School $school,
        string $title,
        string $body,
        string $status = 'info',
        ?string $url = null,
        ?string $icon = null,
    ): void {
        $notification = Notification::make()
            ->title($title)
            ->body($body)
            ->status($status);

        if (filled($icon)) {
            $notification->icon($icon);
        }

        if (filled($url)) {
            $notification->actions([
                Action::make('open')
                    ->label('Open')
                    ->url($url)
                    ->markAsRead(),
            ]);
        }

        $notification->sendToDatabase($school);

        PanelNotificationBroadcast::dispatchSafely(
            channelName: "school.{$school->getKey()}",
            title: $title,
            body: $body,
            status: $status,
            url: $url,
        );
    }

    public static function schoolRegistered(School $school): void
    {
        self::notifyPortalAdmins(
            title: 'New School Registered',
            body: "{$school->name} submitted a self-registration and is awaiting email verification.",
            status: 'info',
            url: url("/portal/schools/{$school->getKey()}/edit"),
            icon: 'heroicon-o-academic-cap',
        );
    }

    public static function schoolVerifiedEmail(School $school): void
    {
        self::notifyPortalAdmins(
            title: 'School Email Verified',
            body: "{$school->name} verified its email and is ready for admin approval.",
            status: 'warning',
            url: url("/portal/schools/{$school->getKey()}/edit"),
            icon: 'heroicon-o-check-badge',
        );
    }

    public static function schoolPendingLogoSubmitted(School $school): void
    {
        self::notifyPortalAdmins(
            title: 'New School Logo Submitted',
            body: "{$school->name} uploaded a new 1:1 logo awaiting admin approval.",
            status: 'warning',
            url: url("/portal/schools/{$school->getKey()}/edit"),
            icon: 'heroicon-o-photo',
        );
    }

    public static function schoolParticipantChanged(School $school, Participant $participant, string $action): void
    {
        $verb = match ($action) {
            'created' => 'added',
            'deleted' => 'removed',
            default => 'updated',
        };

        self::notifyPortalAdmins(
            title: 'Participant '.ucfirst($verb),
            body: "{$school->name} {$verb} participant {$participant->name}.",
            status: $action === 'deleted' ? 'warning' : 'info',
            url: url("/portal/schools/{$school->getKey()}/edit"),
            icon: 'heroicon-o-user-group',
        );
    }

    public static function schoolStatusOrAccessUpdated(School $school, string $title, string $body, string $status = 'info'): void
    {
        self::notifySchool(
            school: $school,
            title: $title,
            body: $body,
            status: $status,
            url: url('/school'),
            icon: 'heroicon-o-shield-check',
        );
    }

    public static function schoolLogoReviewed(School $school, bool $approved): void
    {
        self::notifySchool(
            school: $school,
            title: $approved ? 'School Logo Approved' : 'School Logo Rejected',
            body: $approved
                ? 'Your submitted school logo has been approved and is now live.'
                : 'Your submitted school logo was not approved. Please upload a new 1:1 PNG logo.',
            status: $approved ? 'success' : 'danger',
            url: url('/school'),
            icon: 'heroicon-o-photo',
        );
    }

    public static function adminUpdatedSchoolOrParticipant(School $school, string $body): void
    {
        self::notifySchool(
            school: $school,
            title: 'School Profile Updated',
            body: $body,
            status: 'info',
            url: url('/school'),
            icon: 'heroicon-o-building-library',
        );
    }
}

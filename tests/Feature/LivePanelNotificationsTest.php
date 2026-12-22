<?php

namespace Tests\Feature;

use App\Events\PanelNotificationBroadcast;
use App\Filament\Resources\Schools\Pages\EditSchool;
use App\Models\Participant;
use App\Models\School;
use App\Models\User;
use App\Services\PanelNotificationService;
use Database\Seeders\RoleAndAdminSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class LivePanelNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_portal_panel_renders_live_notification_listener(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $this->actingAs($superAdmin, 'web')
            ->get('/portal')
            ->assertStatus(200)
            ->assertSee('portal.notifications', false)
            ->assertSee('databaseNotificationsSent', false)
            ->assertSee('.PanelNotification', false);
    }

    public function test_school_panel_renders_live_notification_listener(): void
    {
        $school = School::create([
            'name' => 'Notif Panel School',
            'email' => 'notif-panel@example.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $this->actingAs($school, 'school')
            ->get('/school')
            ->assertStatus(200)
            ->assertSee("school.{$school->getKey()}", false)
            ->assertSee('databaseNotificationsSent', false)
            ->assertSee('.PanelNotification', false);
    }

    public function test_portal_notifications_channel_authorizes_only_admin_roles(): void
    {
        config([
            'broadcasting.default' => 'reverb',
            'broadcasting.connections.reverb.key' => 'test-key',
            'broadcasting.connections.reverb.secret' => 'test-secret',
            'broadcasting.connections.reverb.app_id' => '123456',
        ]);
        Broadcast::forgetDrivers();
        require base_path('routes/channels.php');

        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();
        $regularUser = User::factory()->create();

        $this->actingAs($superAdmin, 'web')
            ->post('/broadcasting/auth', [
                'channel_name' => 'private-portal.notifications',
                'socket_id' => '1234.5678',
            ])
            ->assertStatus(200);

        $this->actingAs($regularUser, 'web')
            ->post('/broadcasting/auth', [
                'channel_name' => 'private-portal.notifications',
                'socket_id' => '1234.5678',
            ])
            ->assertStatus(403);
    }

    public function test_school_actions_notify_portal_admins_in_database_and_via_reverb(): void
    {
        Event::fake([PanelNotificationBroadcast::class]);

        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $school = School::create([
            'name' => 'Self Reg Notif School',
            'email' => 'selfreg-notif@example.edu',
            'password' => 'StrongPass1!',
            'is_active' => false,
            'status' => School::STATUS_PENDING_VERIFICATION,
        ]);

        PanelNotificationService::schoolRegistered($school);
        Event::assertDispatched(PanelNotificationBroadcast::class, function (PanelNotificationBroadcast $event): bool {
            return $event->channelName === 'portal.notifications'
                && $event->title === 'New School Registered';
        });

        $verifyUrl = URL::signedRoute('school.verify-email', [
            'id' => $school->getKey(),
            'hash' => sha1((string) $school->email),
        ]);
        $this->get($verifyUrl)->assertStatus(200);

        Event::assertDispatched(PanelNotificationBroadcast::class, function (PanelNotificationBroadcast $event): bool {
            return $event->channelName === 'portal.notifications'
                && $event->title === 'School Email Verified';
        });

        $school->update([
            'status' => School::STATUS_APPROVED,
            'is_active' => true,
        ]);

        $this->actingAs($school, 'school');
        Participant::create([
            'school_id' => $school->getKey(),
            'name' => 'Student Notif',
            'grade' => 'Grade 6',
        ]);

        Event::assertDispatched(PanelNotificationBroadcast::class, function (PanelNotificationBroadcast $event): bool {
            return $event->channelName === 'portal.notifications'
                && $event->title === 'Participant Added';
        });

        $this->assertGreaterThanOrEqual(3, $superAdmin->notifications()->count());
    }

    public function test_admin_actions_notify_target_school_in_database_and_via_reverb(): void
    {
        Event::fake([PanelNotificationBroadcast::class]);
        Storage::fake('public');
        Storage::disk('public')->put('school-logos/pending-notif.png', 'bytes');

        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $school = School::create([
            'name' => 'Target Notif School',
            'email' => 'target-notif@example.edu',
            'password' => 'StrongPass1!',
            'is_active' => false,
            'status' => School::STATUS_PENDING_APPROVAL,
            'pending_logo' => 'school-logos/pending-notif.png',
        ]);

        Filament::setCurrentPanel('portal');
        Livewire::actingAs($superAdmin, 'web')
            ->test(EditSchool::class, ['record' => $school->getRouteKey()])
            ->callAction('approveLogo')
            ->assertHasNoActionErrors();

        Event::assertDispatched(PanelNotificationBroadcast::class, function (PanelNotificationBroadcast $event) use ($school): bool {
            return $event->channelName === "school.{$school->getKey()}"
                && $event->title === 'School Logo Approved';
        });

        $this->actingAs($superAdmin, 'web');
        $school->update(['registration_locked' => true]);

        Event::assertDispatched(PanelNotificationBroadcast::class, function (PanelNotificationBroadcast $event) use ($school): bool {
            return $event->channelName === "school.{$school->getKey()}"
                && $event->title === 'Participant Edits Locked';
        });

        $this->assertGreaterThanOrEqual(2, $school->notifications()->count());
    }
}

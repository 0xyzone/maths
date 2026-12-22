<?php

namespace Tests\Feature;

use App\Events\SchoolDataUpdated;
use App\Models\School;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SchoolRealtimeSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_participant_and_contact_changes_broadcast_school_data_updated(): void
    {
        Event::fake([SchoolDataUpdated::class]);

        $school = School::create([
            'name' => 'Realtime Academy',
            'email' => 'realtime@school.test',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        Event::assertDispatched(SchoolDataUpdated::class, fn (SchoolDataUpdated $e): bool => $e->schoolId === $school->id && $e->type === 'school');

        $participant = $school->participants()->create([
            'name' => 'Student Live',
            'grade' => 'Grade 8',
            'age' => 13,
        ]);

        Event::assertDispatched(SchoolDataUpdated::class, fn (SchoolDataUpdated $e): bool => $e->schoolId === $school->id && $e->type === 'participant');

        $participant->contacts()->create([
            'relation' => 'Mother',
            'name' => 'Non Primary Contact',
            'is_primary' => false,
        ]);

        Event::assertDispatched(SchoolDataUpdated::class, fn (SchoolDataUpdated $e): bool => $e->schoolId === $school->id && $e->type === 'contact');
    }

    public function test_school_panel_renders_realtime_sync_script_and_authorizes_own_channel(): void
    {
        config()->set('broadcasting.default', 'reverb');
        config()->set('broadcasting.connections.reverb.key', 'test-key');
        config()->set('broadcasting.connections.reverb.secret', 'test-secret');
        config()->set('broadcasting.connections.reverb.app_id', '123456');
        Broadcast::forgetDrivers();
        require base_path('routes/channels.php');

        $schoolA = School::create([
            'name' => 'Channel School A',
            'email' => 'channelA@school.test',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        $schoolB = School::create([
            'name' => 'Channel School B',
            'email' => 'channelB@school.test',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        $this->actingAs($schoolA, 'school')
            ->get('/school')
            ->assertStatus(200)
            ->assertSee("const schoolId = {$schoolA->id};", false)
            ->assertSee('SchoolDataUpdated', false);

        $this->actingAs($schoolA, 'school')
            ->post('/broadcasting/auth', [
                'socket_id' => '1234.5678',
                'channel_name' => "private-school.{$schoolA->id}",
            ])
            ->assertStatus(200);

        $this->actingAs($schoolA, 'school')
            ->post('/broadcasting/auth', [
                'socket_id' => '1234.5678',
                'channel_name' => "private-school.{$schoolB->id}",
            ])
            ->assertStatus(403);
    }
}

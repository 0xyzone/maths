<?php

namespace Tests\Feature;

use App\Filament\Resources\ActionLogs\ActionLogResource;
use App\Models\School;
use App\Models\User;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ActionLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_model_changes_record_causer_event_and_attribute_diff(): void
    {
        $admin = User::where('email', 'admin@maths.local')->firstOrFail();
        $this->actingAs($admin, 'web');

        $school = School::create([
            'name' => 'Euler High',
            'email' => 'euler@school.test',
        ]);

        $school->update(['name' => 'Euler Academy']);

        $participant = $school->participants()->create([
            'name' => 'Gauss Junior',
            'grade' => 'Grade 10',
            'age' => 15,
        ]);

        $contact = $participant->contacts()->create([
            'relation' => 'Mother',
            'name' => 'Ada Junior',
            'phone' => '555-0300',
            'is_primary' => true,
        ]);

        $schoolUpdateLog = Activity::query()
            ->where('subject_type', School::class)
            ->where('subject_id', $school->id)
            ->where('event', 'updated')
            ->latest('id')
            ->first();

        $this->assertNotNull($schoolUpdateLog);
        $this->assertSame($admin->id, $schoolUpdateLog->causer_id);
        $this->assertSame('Euler High', $schoolUpdateLog->attribute_changes->get('old')['name']);
        $this->assertSame('Euler Academy', $schoolUpdateLog->attribute_changes->get('attributes')['name']);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => get_class($participant),
            'subject_id' => $participant->id,
            'event' => 'created',
            'causer_id' => $admin->id,
        ]);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => get_class($contact),
            'subject_id' => $contact->id,
            'event' => 'created',
            'causer_id' => $admin->id,
        ]);
    }

    public function test_super_admin_can_view_action_logs_resource(): void
    {
        $admin = User::where('email', 'admin@maths.local')->firstOrFail();

        $school = School::create([
            'name' => 'Named Audit Academy',
            'email' => 'named-audit@example.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
        ]);

        Storage::fake('public');
        Storage::disk('public')->put('school-logos/new-logo.png', 'png-bytes');

        $school->update([
            'name' => 'Renamed Audit Academy',
            'max_participants' => 80,
            'logo' => 'school-logos/new-logo.png',
        ]);

        $this->actingAs($admin, 'web')
            ->get('/portal/action-logs')
            ->assertStatus(200)
            ->assertSee('Action Logs')
            ->assertSee('Renamed Audit Academy')
            ->assertSee('Participant Limit')
            ->assertSee('School Logo')
            ->assertSee('school-logos/new-logo.png', false)
            ->assertDontSee("School #{$school->id}");

        $logCountBeforeToken = Activity::count();
        $school->update(['remember_token' => 'ignored-token']);
        $this->assertSame($logCountBeforeToken, Activity::count());

        $school->delete();

        $deletedLog = Activity::query()
            ->where('subject_type', School::class)
            ->where('subject_id', $school->id)
            ->where('event', 'deleted')
            ->latest('id')
            ->firstOrFail();

        $this->assertSame('Renamed Audit Academy', ActionLogResource::formatSubjectLabel($deletedLog));
    }
}

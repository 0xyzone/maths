<?php

namespace Tests\Feature;

use App\Filament\Resources\Schools\Pages\CreateSchool;
use App\Filament\Resources\Schools\Pages\EditSchool;
use App\Filament\School\Widgets\SchoolParticipantsWidget;
use App\Filament\School\Widgets\SchoolStatsOverview;
use App\Filament\Widgets\LatestSchoolsWidget;
use App\Filament\Widgets\MathsStatsOverview;
use App\Filament\Widgets\RecentActionLogsWidget;
use App\Models\Participant;
use App\Models\School;
use App\Models\User;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SchoolAndPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_super_admin_can_access_portal_and_resources(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $this->actingAs($superAdmin, 'web')
            ->get('/portal')
            ->assertStatus(200)
            ->assertSee('data-reverb-indicator', false)
            ->assertDontSee('fi-filament-info-widget')
            ->assertDontSee('Filament Shield</span>', false);

        Livewire::actingAs($superAdmin)
            ->test(MathsStatsOverview::class)
            ->assertSee('Registered Schools')
            ->assertSee('Students')
            ->assertSee('Students associated with schools')
            ->assertSee('Contacts')
            ->assertSee('Actions (24h)');

        Livewire::actingAs($superAdmin)
            ->test(LatestSchoolsWidget::class)
            ->assertSee('Recently Registered Schools');

        Livewire::actingAs($superAdmin)
            ->test(RecentActionLogsWidget::class)
            ->assertSee('Recent Action Logs');

        $this->actingAs($superAdmin, 'web')
            ->get('/portal/users')
            ->assertStatus(200);

        $this->actingAs($superAdmin, 'web')
            ->get('/portal/schools')
            ->assertStatus(200);

        $this->actingAs($superAdmin, 'web')
            ->get('/portal/shield/roles')
            ->assertStatus(200);

        $this->actingAs($superAdmin, 'web')
            ->get('/portal/shield/roles/create')
            ->assertStatus(200)
            ->assertSee('Permissions')
            ->assertSee('Manage Participants')
            ->assertSee('Reset School Password');

        $role = Role::where('name', 'admin')->firstOrFail();

        $this->actingAs($superAdmin, 'web')
            ->get("/portal/shield/roles/{$role->id}/edit")
            ->assertStatus(200)
            ->assertSee('Permissions');
    }

    public function test_user_without_admin_roles_cannot_access_portal(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->get('/portal')
            ->assertStatus(403);
    }

    public function test_school_and_participants_with_contacts_can_be_created(): void
    {
        $school = School::create([
            'name' => 'Apex Academy',
            'address' => '123 Science Way',
            'website' => 'https://apex.edu',
            'email' => 'office@apex.edu',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        $school->contacts()->create([
            'relation' => 'Representative',
            'name' => 'Jane Doe',
            'phone' => '555-0100',
            'alt_phone' => '555-0101',
            'email' => 'jane@apex.edu',
            'is_primary' => true,
        ]);

        $participant = $school->participants()->create([
            'name' => 'Alice Student',
            'grade' => 'Grade 9',
            'date_of_birth' => now()->subYears(14)->toDateString(),
            'age' => 14,
        ]);

        $participant->contacts()->create([
            'relation' => 'Mother',
            'name' => 'Mary Student',
            'phone' => '555-0200',
            'email' => 'mary@example.com',
            'is_primary' => true,
        ]);

        $this->assertCount(1, $school->contacts);
        $this->assertCount(1, $school->participants);
        $this->assertSame(14, $participant->resolved_age);
        $this->assertCount(1, $participant->contacts);
    }

    public function test_school_panel_login_renders_and_scopes_to_authenticated_school(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('favicon-local.svg', false)
            ->assertSee('version-timeline-dialog', false);

        $this->get('/school/login')
            ->assertRedirect(route('login'));

        $schoolA = School::create([
            'name' => 'Alpha School',
            'email' => 'alpha@school.test',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        $schoolB = School::create([
            'name' => 'Beta School',
            'email' => 'beta@school.test',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        Participant::create([
            'school_id' => $schoolA->id,
            'name' => 'Alpha Kid',
            'grade' => 'Grade 7',
            'age' => 12,
        ]);

        Participant::create([
            'school_id' => $schoolB->id,
            'name' => 'Beta Kid',
            'grade' => 'Grade 8',
            'age' => 13,
        ]);

        $this->actingAs($schoolA, 'school')
            ->get('/school')
            ->assertStatus(200)
            ->assertSee('Alpha School');

        Livewire::actingAs($schoolA, 'school')
            ->test(SchoolStatsOverview::class)
            ->assertSee('Registered Students')
            ->assertSee('School Contacts')
            ->assertSee('Portal Status');

        Livewire::actingAs($schoolA, 'school')
            ->test(SchoolParticipantsWidget::class)
            ->assertSee('Students Associated with School')
            ->assertSee('Alpha Kid')
            ->assertDontSee('Beta Kid');

        $this->actingAs($schoolA, 'school')
            ->get('/school/students')
            ->assertStatus(200)
            ->assertSee('Alpha Kid')
            ->assertDontSee('Beta Kid');
    }

    public function test_inactive_school_cannot_access_school_panel(): void
    {
        $inactive = School::create([
            'name' => 'Inactive School',
            'email' => 'inactive@school.test',
            'password' => 'secret123',
            'is_active' => false,
        ]);

        $this->actingAs($inactive, 'school')
            ->get('/school')
            ->assertStatus(403);
    }

    public function test_school_form_conditional_auth_and_reset_password_action(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        Livewire::actingAs($superAdmin)
            ->test(CreateSchool::class)
            ->fillForm([
                'name' => 'No Login School',
                'is_active' => false,
                'contacts' => [
                    [
                        'relation' => 'Representative',
                        'name' => 'Primary Rep',
                        'phone' => '555-0100',
                        'is_primary' => true,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::actingAs($superAdmin)
            ->test(CreateSchool::class)
            ->fillForm([
                'name' => 'Missing Contact School',
                'is_active' => false,
                'contacts' => [],
            ])
            ->call('create')
            ->assertHasFormErrors(['contacts']);

        $this->assertDatabaseHas('schools', [
            'name' => 'No Login School',
            'is_active' => false,
        ]);

        Livewire::actingAs($superAdmin)
            ->test(CreateSchool::class)
            ->fillForm([
                'name' => 'Active Missing Auth School',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['email', 'password']);

        $school = School::where('name', 'No Login School')->firstOrFail();

        Livewire::actingAs($superAdmin)
            ->test(EditSchool::class, ['record' => $school->getRouteKey()])
            ->callAction('resetPassword', data: [
                'new_password' => 'NewSecret123!',
            ])
            ->assertHasNoActionErrors();

        $this->assertTrue(Hash::check('NewSecret123!', $school->fresh()->password));
    }

    public function test_portal_widgets_respect_shield_permissions(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();
        $limitedAdmin = User::factory()->create();
        $limitedAdmin->assignRole('admin');

        $this->actingAs($superAdmin, 'web');
        $this->assertTrue(MathsStatsOverview::canView());
        $this->assertTrue(LatestSchoolsWidget::canView());
        $this->assertTrue(RecentActionLogsWidget::canView());

        $this->actingAs($limitedAdmin, 'web');
        $this->assertFalse(MathsStatsOverview::canView());
        $this->assertFalse(LatestSchoolsWidget::canView());
        $this->assertFalse(RecentActionLogsWidget::canView());
    }

    public function test_only_one_primary_contact_per_school_or_participant_is_allowed(): void
    {
        $schoolA = School::create(['name' => 'Scope School A']);
        $schoolB = School::create(['name' => 'Scope School B']);

        $contactA1 = $schoolA->contacts()->create([
            'relation' => 'Representative',
            'name' => 'A1',
            'is_primary' => true,
        ]);
        $contactB1 = $schoolB->contacts()->create([
            'relation' => 'Representative',
            'name' => 'B1',
            'is_primary' => true,
        ]);

        // Adding a new primary contact to School A demotes A1, but leaves B1 untouched
        $contactA2 = $schoolA->contacts()->create([
            'relation' => 'Principal',
            'name' => 'A2',
            'is_primary' => true,
        ]);

        $this->assertFalse($contactA1->fresh()->is_primary);
        $this->assertTrue($contactA2->fresh()->is_primary);
        $this->assertTrue($contactB1->fresh()->is_primary);
    }
}

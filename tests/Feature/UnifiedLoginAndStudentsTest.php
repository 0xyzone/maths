<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnifiedLoginAndStudentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_unified_login_redirects_admin_to_portal_and_school_to_school_panel(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Unified Portal Access')
            ->assertSee('/school/register', false);

        $this->get('/portal/login')->assertRedirect(route('login'));
        $this->get('/school/login')->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'admin@maths.local',
            'password' => 'password',
        ])->assertRedirect('/portal');

        $this->assertAuthenticated('web');
        $this->assertGuest('school');

        auth('web')->logout();

        $school = School::create([
            'name' => 'Unified Login School',
            'email' => 'unified@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $this->post('/login', [
            'email' => 'unified@school.edu',
            'password' => 'StrongPass1!',
        ])->assertRedirect('/school');

        $this->assertAuthenticatedAs($school, 'school');
        $this->assertGuest('web');
    }

    public function test_unapproved_or_inactive_school_cannot_sign_in_at_unified_login(): void
    {
        School::create([
            'name' => 'Pending School',
            'email' => 'pending@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => false,
            'status' => School::STATUS_PENDING_APPROVAL,
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'pending@school.edu',
                'password' => 'StrongPass1!',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest('school');
    }

    public function test_authenticated_users_are_redirected_away_from_wrong_panel(): void
    {
        $admin = User::where('email', 'admin@maths.local')->firstOrFail();

        $this->actingAs($admin, 'web')
            ->get('/school')
            ->assertRedirect('/portal');

        $this->actingAs($admin, 'web')
            ->get('/login')
            ->assertRedirect('/portal');

        auth('web')->logout();

        $school = School::create([
            'name' => 'Cross Panel School',
            'email' => 'crosspanel@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $this->actingAs($school, 'school')
            ->get('/portal')
            ->assertRedirect('/school');

        $this->actingAs($school, 'school')
            ->get('/login')
            ->assertRedirect('/school');
    }

    public function test_students_terminology_renders_across_school_and_portal(): void
    {
        $school = School::create([
            'name' => 'Students Label School',
            'email' => 'students-label@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $this->actingAs($school, 'school')
            ->get('/school')
            ->assertStatus(200)
            ->assertSee('+ Add Student')
            ->assertSee('Student edits enabled');

        $this->actingAs($school, 'school')
            ->get('/school/students')
            ->assertStatus(200)
            ->assertSee('Students');
    }

    public function test_get_logout_routes_redirect_cleanly_instead_of_405(): void
    {
        $admin = User::where('email', 'admin@maths.local')->firstOrFail();

        $this->actingAs($admin, 'web')
            ->get('/portal/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest('web');

        $school = School::create([
            'name' => 'Logout School',
            'email' => 'logout@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $this->actingAs($school, 'school')
            ->get('/school/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest('school');
    }
}

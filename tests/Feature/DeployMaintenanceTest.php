<?php

namespace Tests\Feature;

use App\Console\Commands\DeployMaintenanceCommand;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DeployMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $flagPath = DeployMaintenanceCommand::flagPath();
        if (file_exists($flagPath)) {
            @unlink($flagPath);
        }

        parent::tearDown();
    }

    public function test_deploy_maintenance_command_toggles_flag_and_status_endpoint(): void
    {
        Event::fake();

        $this->getJson('/deploy-maintenance-status')
            ->assertStatus(200)
            ->assertJson(['active' => false]);

        $this->artisan('deploy:maintenance', [
            'state' => 'on',
            '--message' => 'Deploying test update...',
        ])->assertExitCode(0);

        $this->assertFileExists(DeployMaintenanceCommand::flagPath());

        $this->getJson('/deploy-maintenance-status')
            ->assertStatus(200)
            ->assertJson([
                'active' => true,
                'message' => 'Deploying test update...',
            ]);

        $this->artisan('deploy:maintenance', ['state' => 'off'])
            ->assertExitCode(0);

        $this->assertFileDoesNotExist(DeployMaintenanceCommand::flagPath());

        $this->getJson('/deploy-maintenance-status')
            ->assertStatus(200)
            ->assertJson(['active' => false]);
    }

    public function test_pages_render_deploy_maintenance_wall_and_reverb_indicator_only_for_admins(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false)
            ->assertDontSee('title="WebSocket Server Status"', false);

        $this->get('/changelog')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false)
            ->assertDontSee('title="WebSocket Server Status"', false);

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false);

        $this->get('/portal/login')
            ->assertRedirect(route('login'));

        $this->get('/school/login')
            ->assertRedirect(route('login'));

        $regularUser = User::factory()->create();
        $this->actingAs($regularUser, 'web')
            ->get('/')
            ->assertStatus(200)
            ->assertDontSee('title="WebSocket Server Status"', false);

        $adminUser = User::factory()->create();
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminUser->assignRole($adminRole);

        $this->actingAs($adminUser, 'web')
            ->get('/')
            ->assertStatus(200)
            ->assertSee('title="WebSocket Server Status"', false);

        $superAdmin = User::factory()->create();
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->assignRole($superAdminRole);
        $this->actingAs($superAdmin, 'web')
            ->get('/changelog')
            ->assertStatus(200)
            ->assertSee('title="WebSocket Server Status"', false);

        auth('web')->logout();

        $school = School::create([
            'name' => 'Indicator Visibility School',
            'email' => 'indicator-visibility@example.edu',
            'password' => 'secret123',
            'is_active' => true,
        ]);

        $this->actingAs($school, 'school')
            ->get('/school')
            ->assertStatus(200)
            ->assertDontSee('title="WebSocket Server Status"', false);
    }
}

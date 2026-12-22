<?php

namespace Tests\Feature;

use App\Console\Commands\DeployMaintenanceCommand;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DeployMaintenanceTest extends TestCase
{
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

    public function test_pages_render_deploy_maintenance_wall_and_reverb_indicator(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false)
            ->assertSee('data-reverb-indicator', false);

        $this->get('/changelog')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false)
            ->assertSee('data-reverb-indicator', false);

        $this->get('/portal/login')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false);

        $this->get('/school/login')
            ->assertStatus(200)
            ->assertSee('maths-deploy-maintenance-wall', false);
    }
}

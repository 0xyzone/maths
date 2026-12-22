<?php

namespace Tests\Feature;

use App\Filament\Resources\Schools\Pages\EditSchool;
use App\Models\School;
use App\Models\User;
use App\Services\PngLogoOptimizer;
use Database\Seeders\RoleAndAdminSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

class SchoolLogoManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_png_logo_optimizer_resizes_large_images_to_1024_and_preserves_png(): void
    {
        $upload = UploadedFile::fake()->image('large-logo.png', 1600, 1600);

        $tmpPath = sys_get_temp_dir().'/test_large_'.uniqid().'.png';
        copy($upload->getPathname(), $tmpPath);
        $livewireFile = new class($tmpPath) extends TemporaryUploadedFile
        {
            public function __construct(private string $customPath)
            {
                parent::__construct(basename($customPath), 'local');
            }

            public function getRealPath(): string
            {
                return $this->customPath;
            }
        };

        $storedPath = PngLogoOptimizer::optimize($livewireFile, 'public', 'school-logos');
        @unlink($tmpPath);

        Storage::disk('public')->assertExists($storedPath);
        $this->assertStringEndsWith('.png', $storedPath);

        $info = getimagesizefromstring(Storage::disk('public')->get($storedPath));
        $this->assertNotFalse($info);
        $this->assertSame(1024, $info[0]);
        $this->assertSame(1024, $info[1]);
        $this->assertSame('image/png', $info['mime']);
    }

    public function test_replaced_cleared_and_deleted_school_logos_are_removed_from_storage(): void
    {
        Storage::disk('public')->put('school-logos/first.png', 'first-bytes');
        Storage::disk('public')->put('school-logos/second.png', 'second-bytes');
        Storage::disk('public')->put('school-logos/pending.png', 'pending-bytes');

        $school = School::create([
            'name' => 'Cleanup School',
            'email' => 'cleanup@example.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'logo' => 'school-logos/first.png',
            'pending_logo' => 'school-logos/pending.png',
        ]);

        // Replace logo
        $school->update(['logo' => 'school-logos/second.png']);
        Storage::disk('public')->assertMissing('school-logos/first.png');
        Storage::disk('public')->assertExists('school-logos/second.png');

        // Clear logo
        $school->update(['logo' => null]);
        Storage::disk('public')->assertMissing('school-logos/second.png');

        // Delete school cleans up pending_logo as well
        $school->delete();
        Storage::disk('public')->assertMissing('school-logos/pending.png');
    }

    public function test_school_portal_logo_submission_requires_admin_approval_before_reflecting(): void
    {
        Storage::disk('public')->put('school-logos/current.png', 'current-bytes');
        Storage::disk('public')->put('school-logos/submitted.png', 'submitted-bytes');
        Storage::disk('public')->put('school-logos/rejected.png', 'rejected-bytes');

        $school = School::create([
            'name' => 'Approval Logo School',
            'email' => 'approval-logo@example.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
            'logo' => 'school-logos/current.png',
        ]);

        // School submits a new pending logo via /school dashboard action
        $school->update(['pending_logo' => 'school-logos/submitted.png']);
        $this->assertSame('school-logos/current.png', $school->fresh()->logo);
        $this->assertSame('school-logos/submitted.png', $school->fresh()->pending_logo);

        $this->actingAs($school, 'school')
            ->get('/school')
            ->assertStatus(200)
            ->assertSee('New Logo Pending Approval');

        // Admin views EditSchool and approves the pending logo
        Filament::setCurrentPanel('portal');
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();
        $this->actingAs($superAdmin, 'web')
            ->get("/portal/schools/{$school->getRouteKey()}/edit")
            ->assertStatus(200)
            ->assertSee('Pending Logo (Awaiting Admin Approval)');

        Livewire::actingAs($superAdmin, 'web')
            ->test(EditSchool::class, ['record' => $school->getRouteKey()])
            ->callAction('approveLogo')
            ->assertHasNoActionErrors();

        $school->refresh();
        $this->assertSame('school-logos/submitted.png', $school->logo);
        $this->assertNull($school->pending_logo);
        Storage::disk('public')->assertMissing('school-logos/current.png');
        Storage::disk('public')->assertExists('school-logos/submitted.png');

        // Admin rejects a pending logo
        $school->update(['pending_logo' => 'school-logos/rejected.png']);
        Livewire::actingAs($superAdmin, 'web')
            ->test(EditSchool::class, ['record' => $school->getRouteKey()])
            ->callAction('rejectLogo')
            ->assertHasNoActionErrors();

        $school->refresh();
        $this->assertSame('school-logos/submitted.png', $school->logo);
        $this->assertNull($school->pending_logo);
        Storage::disk('public')->assertMissing('school-logos/rejected.png');
        Storage::disk('public')->assertExists('school-logos/submitted.png');
    }
}

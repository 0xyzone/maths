<?php

namespace Tests\Feature;

use App\Filament\Resources\Schools\Pages\ListSchools;
use App\Filament\School\Pages\RegisterSchool;
use App\Filament\School\Resources\ParticipantResource;
use App\Filament\School\Resources\ParticipantResource\Pages\CreateParticipant;
use App\Models\School;
use App\Models\User;
use App\Notifications\SchoolApprovedNotification;
use App\Notifications\SchoolVerifyEmailNotification;
use Database\Seeders\RoleAndAdminSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class SchoolSelfRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndAdminSeeder::class);
        RateLimiter::clear('school-register:127.0.0.1');
    }

    public function test_school_registration_page_renders(): void
    {
        $this->get('/school/register')
            ->assertStatus(200)
            ->assertSee('School Information');
    }

    public function test_honeypot_and_fast_submit_block_bots(): void
    {
        Notification::fake();

        Livewire::test(RegisterSchool::class)
            ->fillForm([
                'name' => 'Bot School',
                'email' => 'bot@school.test',
                'contact_name' => 'Bot',
                'contact_relation' => 'Representative',
                'contact_phone' => '123456',
                'password' => 'SecretPass123!',
                'passwordConfirmation' => 'SecretPass123!',
                'company_fax' => 'spam-bot-value',
                'form_loaded_at' => now()->subSeconds(10)->timestamp,
            ])
            ->call('register')
            ->assertHasErrors(['data.email']);

        $this->assertDatabaseMissing('schools', ['email' => 'bot@school.test']);

        Livewire::test(RegisterSchool::class)
            ->fillForm([
                'name' => 'Fast Bot School',
                'email' => 'fastbot@school.test',
                'contact_name' => 'Bot',
                'contact_relation' => 'Representative',
                'contact_phone' => '123456',
                'password' => 'SecretPass123!',
                'passwordConfirmation' => 'SecretPass123!',
                'form_loaded_at' => now()->timestamp,
            ])
            ->call('register')
            ->assertHasErrors(['data.email']);

        $this->assertDatabaseMissing('schools', ['email' => 'fastbot@school.test']);
    }

    public function test_full_school_self_registration_verification_approval_and_participant_limits(): void
    {
        Notification::fake();

        Livewire::test(RegisterSchool::class)
            ->fillForm([
                'name' => 'Newton Academy',
                'email' => 'newton@school.test',
                'website' => 'https://newton.edu',
                'address' => '42 Gravity Rd',
                'contact_name' => 'Isaac Rep',
                'contact_relation' => 'Representative',
                'contact_phone' => '555-9999',
                'password' => 'SecretPass123!',
                'passwordConfirmation' => 'SecretPass123!',
                'form_loaded_at' => now()->subSeconds(10)->timestamp,
            ])
            ->call('register')
            ->assertHasNoErrors();

        $school = School::where('email', 'newton@school.test')->firstOrFail();
        $this->assertFalse($school->is_active);
        $this->assertSame(School::STATUS_PENDING_VERIFICATION, $school->status);
        $this->assertCount(1, $school->contacts);

        Notification::assertSentTo($school, SchoolVerifyEmailNotification::class);

        // Cannot access /school before verification & approval
        $this->actingAs($school, 'school')->get('/school')->assertStatus(403);

        // Verify email via signed route
        $verifyUrl = URL::temporarySignedRoute('school.verify-email', now()->addHour(), [
            'id' => $school->id,
            'hash' => sha1((string) $school->email),
        ]);

        $this->get($verifyUrl)
            ->assertStatus(200)
            ->assertSee('Email Verified');

        $school->refresh();
        $this->assertNotNull($school->email_verified_at);
        $this->assertSame(School::STATUS_PENDING_APPROVAL, $school->status);
        $this->assertFalse($school->is_active);

        // Admin approves the school in /portal/schools
        Filament::setCurrentPanel('portal');
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();
        Livewire::actingAs($superAdmin, 'web')
            ->test(ListSchools::class)
            ->callAction(TestAction::make('approve')->table($school))
            ->assertHasNoActionErrors();

        $school->refresh();
        $this->assertSame(School::STATUS_APPROVED, $school->status);
        $this->assertTrue($school->is_active);
        Notification::assertSentTo($school, SchoolApprovedNotification::class);

        // Approved school can now access /school and create participants up to max_participants
        $school->update(['max_participants' => 1]);

        $this->actingAs($school, 'school')
            ->get('/school/participants')
            ->assertStatus(200)
            ->assertSee('New participant');

        $this->actingAs($school, 'school')
            ->get('/school/participants/create')
            ->assertStatus(200);

        Filament::setCurrentPanel('school');
        Livewire::actingAs($school, 'school')
            ->test(CreateParticipant::class)
            ->fillForm([
                'name' => 'Student One',
                'grade' => 'Grade 10',
                'date_of_birth' => now()->subYears(15)->toDateString(),
                'contacts' => [
                    [
                        'relation' => 'Mother',
                        'name' => 'Parent One',
                        'phone' => '555-1234',
                        'is_primary' => true,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('participants', [
            'school_id' => $school->id,
            'name' => 'Student One',
        ]);

        // Cap reached -> cannot create another participant
        $this->actingAs($school, 'school');
        $this->assertFalse(ParticipantResource::canCreate());

        // Registration locked -> cannot edit or create
        $school->update(['max_participants' => 50, 'registration_locked' => true]);
        $this->assertFalse($school->fresh()->canManageParticipants());
    }
}

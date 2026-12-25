<?php

namespace Tests\Feature;

use App\Filament\Resources\Schools\Pages\CreateSchool;
use App\Filament\Resources\Schools\Pages\EditSchool;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\School\Pages\RegisterSchool;
use App\Models\School;
use App\Models\User;
use App\Support\StrongPassword;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StrongPasswordValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_strong_password_rules_and_generator(): void
    {
        $weakPasswords = [
            'Short1!',                      // < 8 chars
            'TooLongPassword123456!',        // > 20 chars
            'alllowercase1!',                // no uppercase
            'ALLUPPERCASE1!',                // no lowercase
            'NoNumbersHere!',                // no digit
            'NoSymbolsHere1',                // no symbol
        ];

        foreach ($weakPasswords as $weak) {
            $validator = Validator::make(
                ['password' => $weak],
                ['password' => StrongPassword::rules()],
            );

            $this->assertTrue($validator->fails(), "Expected weak password '{$weak}' to fail validation.");
        }

        for ($i = 0; $i < 10; $i++) {
            $generated = StrongPassword::generate();
            $validator = Validator::make(
                ['password' => $generated],
                ['password' => StrongPassword::rules()],
            );

            $this->assertFalse($validator->fails(), "Generated password '{$generated}' failed validation.");
            $this->assertSame(12, strlen($generated));
        }
    }

    public function test_school_form_and_reset_password_reject_weak_passwords(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        Livewire::actingAs($superAdmin)
            ->test(CreateSchool::class)
            ->fillForm([
                'name' => 'Weak Password School',
                'email' => 'weak-school@example.edu',
                'is_active' => true,
                'password' => 'weakpass',
            ])
            ->call('create')
            ->assertHasFormErrors(['password']);

        $school = School::create([
            'name' => 'Strong Password School',
            'email' => 'strong-school@example.edu',
            'password' => 'ValidPass1!',
            'is_active' => true,
        ]);

        Livewire::actingAs($superAdmin)
            ->test(EditSchool::class, ['record' => $school->getRouteKey()])
            ->callAction('resetPassword', data: [
                'new_password' => 'NoSymbol123',
            ])
            ->assertHasActionErrors(['new_password']);
    }

    public function test_user_form_rejects_weak_passwords_on_create_and_allows_blank_on_edit(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();
        $adminRole = Role::where('name', 'admin')->firstOrFail();

        Livewire::actingAs($superAdmin)
            ->test(CreateUser::class)
            ->fillForm([
                'name' => 'Weak Admin',
                'email' => 'weak-admin@maths.local',
                'password' => 'weak123',
                'roles' => [$adminRole->id],
            ])
            ->call('create')
            ->assertHasFormErrors(['password']);

        $targetUser = User::factory()->create();
        $targetUser->assignRole($adminRole);

        Livewire::actingAs($superAdmin)
            ->test(EditUser::class, ['record' => $targetUser->getRouteKey()])
            ->fillForm([
                'name' => 'Updated Admin Name',
                'email' => $targetUser->email,
                'password' => '',
                'roles' => [$adminRole->id],
            ])
            ->call('save')
            ->assertHasNoFormErrors();
    }

    public function test_school_self_registration_rejects_weak_passwords_and_renders_live_meter(): void
    {
        Notification::fake();

        $this->get('/school/register')
            ->assertStatus(200)
            ->assertSee('data-strong-password="true"', false)
            ->assertSee('data-password-confirmation="true"', false)
            ->assertSee('maths-pw-meter', false)
            ->assertSee('maths-pw-confirm-meter', false);

        Livewire::test(RegisterSchool::class)
            ->fillForm([
                'name' => 'Weak Reg School',
                'email' => 'weak-reg@example.edu',
                'contact_name' => 'Jane Doe',
                'contact_relation' => 'Principal',
                'contact_phone' => '9800000000',
                'password' => 'simple123',
                'passwordConfirmation' => 'simple123',
                'form_loaded_at' => now()->subSeconds(5)->timestamp,
            ])
            ->call('register')
            ->assertHasFormErrors(['password']);
    }
}

<?php

namespace Tests\Feature;

use App\Events\EventMediaUpdated;
use App\Events\PanelNotificationBroadcast;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\RelationManagers\ExhibitorsRelationManager;
use App\Filament\Resources\Events\RelationManagers\PaymentsRelationManager;
use App\Filament\Resources\PaymentMethods\Pages\CreatePaymentMethod;
use App\Filament\School\Pages\SchoolExhibitions;
use App\Models\Event;
use App\Models\EventExhibitor;
use App\Models\EventLiveStream;
use App\Models\EventMedia;
use App\Models\EventPayment;
use App\Models\EventSession;
use App\Models\EventStaff;
use App\Models\Participant;
use App\Models\PaymentMethod;
use App\Models\School;
use App\Models\User;
use Database\Seeders\RoleAndAdminSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event as EventFacade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class ExhibitionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_admin_can_create_event_and_exhibitor_requires_verified_payment_or_waiver(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        Filament::setCurrentPanel('portal');
        Livewire::actingAs($superAdmin, 'web')
            ->test(CreateEvent::class)
            ->fillForm([
                'title' => 'National Maths Exhibition 2026',
                'theme' => 'Topology & Fractals',
                'venue' => 'Kathmandu Convention Hall',
                'exhibitor_fee' => 5000,
                'currency' => 'NPR',
                'status' => Event::STATUS_OPEN,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::where('title', 'National Maths Exhibition 2026')->firstOrFail();

        $school = School::create([
            'name' => 'Euler Academy',
            'email' => 'euler@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        // Unpaid school cannot be attached unless complimentary
        $this->expectException(ValidationException::class);
        EventExhibitor::create([
            'event_id' => $event->getKey(),
            'school_id' => $school->getKey(),
            'is_complimentary' => false,
            'booth_number' => 'A-01',
        ]);
    }

    public function test_full_payment_verification_to_exhibitor_attachment_and_student_assignment(): void
    {
        EventFacade::fake([PanelNotificationBroadcast::class]);
        Storage::disk('public')->put('event-receipts/proof.png', 'png-bytes');

        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $event = Event::create([
            'title' => 'Pro Maths Showcase 2026',
            'theme' => 'Prime Numbers',
            'venue' => 'City Science Center',
            'exhibitor_fee' => 3000,
            'currency' => 'NPR',
            'status' => Event::STATUS_OPEN,
        ]);

        EventSession::create([
            'event_id' => $event->getKey(),
            'title' => 'Dr. Ramanujan Keynote',
            'session_type' => EventSession::TYPE_KEYNOTE,
            'speaker_name' => 'Prof. A. Mathematician',
            'zone_or_hall' => 'Auditorium',
            'starts_at' => now()->addDays(10),
        ]);

        EventStaff::create([
            'event_id' => $event->getKey(),
            'name' => 'Lead Coordinator',
            'role' => EventStaff::ROLE_COORDINATOR,
            'assigned_zone' => 'Auditorium',
        ]);

        $school = School::create([
            'name' => 'Gauss High School',
            'email' => 'gauss@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $studentOne = Participant::create([
            'school_id' => $school->getKey(),
            'name' => 'Ada Student',
            'grade' => 'Grade 10',
        ]);

        $studentTwo = Participant::create([
            'school_id' => $school->getKey(),
            'name' => 'Alan Student',
            'grade' => 'Grade 9',
        ]);

        // School views /school/exhibitions and submits payment
        $this->actingAs($school, 'school')
            ->get('/school/exhibitions')
            ->assertStatus(200)
            ->assertSee('Pro Maths Showcase 2026')
            ->assertSee('Submit Payment');

        $payment = EventPayment::create([
            'event_id' => $event->getKey(),
            'school_id' => $school->getKey(),
            'amount' => 3000,
            'currency' => 'NPR',
            'payment_method' => EventPayment::METHOD_QR_WALLET,
            'reference_number' => 'KHALTI-9988',
            'receipt_path' => 'event-receipts/proof.png',
            'paid_at' => now(),
            'status' => EventPayment::STATUS_PENDING,
        ]);

        // Admin verifies payment in /portal
        Filament::setCurrentPanel('portal');
        Livewire::actingAs($superAdmin, 'web')
            ->test(PaymentsRelationManager::class, [
                'ownerRecord' => $event,
                'pageClass' => EditEvent::class,
            ])
            ->callTableAction('verify', $payment)
            ->assertHasNoTableActionErrors();

        $this->assertSame(EventPayment::STATUS_VERIFIED, $payment->fresh()->status);

        // Admin attaches school as Exhibitor & assigns Ada Student (leaving Alan unassigned)
        Livewire::actingAs($superAdmin, 'web')
            ->test(ExhibitorsRelationManager::class, [
                'ownerRecord' => $event,
                'pageClass' => EditEvent::class,
            ])
            ->callTableAction('create', data: [
                'is_complimentary' => false,
                'school_id' => $school->getKey(),
                'booth_number' => 'B-14',
                'zone' => 'Hall B',
                'exhibit_title' => 'Visualizing Prime Spirals',
                'category' => 'Number Theory',
                'check_in_status' => EventExhibitor::CHECK_IN_REGISTERED,
                'students' => [$studentOne->getKey()],
            ])
            ->assertHasNoTableActionErrors();

        $exhibitor = EventExhibitor::where('event_id', $event->getKey())
            ->where('school_id', $school->getKey())
            ->firstOrFail();

        $this->assertSame('B-14', $exhibitor->booth_number);
        $this->assertSame([$studentOne->getKey()], $exhibitor->students()->pluck('participants.id')->all());

        // School sees Confirmed Exhibitor, Booth B-14, Schedule, and Assigned Student
        $this->actingAs($school, 'school')
            ->get('/school/exhibitions')
            ->assertStatus(200)
            ->assertSee('Confirmed Exhibitor')
            ->assertSee('B-14')
            ->assertSee('Visualizing Prime Spirals')
            ->assertSee('Ada Student')
            ->assertSee('Dr. Ramanujan Keynote');
    }

    public function test_admin_can_configure_payment_methods_attach_to_event_and_exhibitor_sees_qr_details(): void
    {
        Storage::disk('public')->put('payment-qrs/bank-qr.png', 'qr-bytes');
        Storage::disk('public')->put('payment-qrs/new-qr.png', 'new-qr-bytes');

        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        Filament::setCurrentPanel('portal');
        Livewire::actingAs($superAdmin, 'web')
            ->test(CreatePaymentMethod::class)
            ->fillForm([
                'name' => 'NIC Asia Bank - Maths Expo',
                'type' => PaymentMethod::TYPE_BANK_TRANSFER,
                'is_active' => true,
                'bank_name' => 'NIC Asia Bank',
                'branch' => 'New Road',
                'account_number' => '0123456789012345',
                'account_name' => 'Maths Exhibition Trust',
                'instructions' => 'Include your school name in remarks.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $method = PaymentMethod::where('name', 'NIC Asia Bank - Maths Expo')->firstOrFail();
        $method->update(['qr_code_path' => 'payment-qrs/bank-qr.png']);

        // Replacing QR deletes old QR file
        $method->update(['qr_code_path' => 'payment-qrs/new-qr.png']);
        Storage::disk('public')->assertMissing('payment-qrs/bank-qr.png');
        Storage::disk('public')->assertExists('payment-qrs/new-qr.png');

        $event = Event::create([
            'title' => 'QR Payment Exhibition',
            'exhibitor_fee' => 2500,
            'currency' => 'NPR',
            'status' => Event::STATUS_OPEN,
        ]);
        $event->paymentMethods()->attach($method->getKey());

        $school = School::create([
            'name' => 'Noether College',
            'email' => 'noether@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $renderedCard = view('components.payment-method-details-card', ['method' => $method])->render();
        $this->assertStringContainsString('NIC Asia Bank', $renderedCard);
        $this->assertStringContainsString('0123456789012345', $renderedCard);
        $this->assertStringContainsString('Maths Exhibition Trust', $renderedCard);
        $this->assertStringContainsString('payment-qrs/new-qr.png', $renderedCard);

        Filament::setCurrentPanel('school');
        Livewire::actingAs($school, 'school')
            ->test(SchoolExhibitions::class)
            ->callAction('submitPayment', data: [
                'payment_method_id' => $method->getKey(),
                'amount' => 2500,
                'reference_number' => 'NICASIA-7788',
                'paid_at' => now()->toDateString(),
                'receipt_path' => UploadedFile::fake()->image('receipt.png'),
            ], arguments: [
                'eventId' => $event->getKey(),
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('event_payments', [
            'event_id' => $event->getKey(),
            'school_id' => $school->getKey(),
            'payment_method_id' => $method->getKey(),
            'payment_method' => PaymentMethod::TYPE_BANK_TRANSFER,
            'reference_number' => 'NICASIA-7788',
            'status' => EventPayment::STATUS_PENDING,
        ]);
    }

    public function test_per_student_fee_calculates_total_from_selected_students_and_prefills_exhibitor_students(): void
    {
        $event = Event::create([
            'title' => 'Per Student Maths Expo',
            'exhibitor_fee' => 750,
            'fee_type' => Event::FEE_PER_STUDENT,
            'currency' => 'NPR',
            'status' => Event::STATUS_OPEN,
        ]);

        $this->assertTrue($event->isPerStudentFee());
        $this->assertSame('NPR 750 / student', $event->formattedFeeLabel());
        $this->assertSame(1500.0, $event->calculateFeeForStudents(2));

        $school = School::create([
            'name' => 'Per Student Academy',
            'email' => 'perstudent@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $s1 = Participant::create(['school_id' => $school->getKey(), 'name' => 'Student A', 'grade' => 'Grade 8']);
        $s2 = Participant::create(['school_id' => $school->getKey(), 'name' => 'Student B', 'grade' => 'Grade 9']);
        Participant::create(['school_id' => $school->getKey(), 'name' => 'Student C', 'grade' => 'Grade 10']);

        Filament::setCurrentPanel('school');
        Livewire::actingAs($school, 'school')
            ->test(SchoolExhibitions::class)
            ->assertSee('NPR 750 / student')
            ->callAction('submitPayment', data: [
                'selected_student_ids' => [$s1->getKey(), $s2->getKey()],
                'payment_method' => EventPayment::METHOD_QR_WALLET,
                'amount' => 1500,
                'reference_number' => 'PER-STUDENT-2',
                'paid_at' => now()->toDateString(),
                'receipt_path' => UploadedFile::fake()->image('receipt.png'),
            ], arguments: [
                'eventId' => $event->getKey(),
            ])
            ->assertHasNoActionErrors();

        $payment = EventPayment::where('reference_number', 'PER-STUDENT-2')->firstOrFail();
        $this->assertSame(2, $payment->student_count);
        $this->assertSame(1500.0, (float) $payment->amount);
        $this->assertSame([$s1->getKey(), $s2->getKey()], $payment->selected_student_ids);
    }

    public function test_portal_event_create_renders_custom_12h_datetime_picker(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $this->actingAs($superAdmin, 'web')
            ->get('/portal/events/create')
            ->assertOk()
            ->assertSee('maths-12h-time-wrap', false)
            ->assertSee('fi-fo-date-time-picker', false);
    }

    public function test_both_fee_type_combines_bulk_school_fee_and_per_student_fee(): void
    {
        $event = Event::create([
            'title' => 'Hybrid Fee Maths Expo',
            'exhibitor_fee' => 2000,
            'per_student_fee' => 500,
            'fee_type' => Event::FEE_BOTH,
            'currency' => 'NPR',
            'status' => Event::STATUS_OPEN,
        ]);

        $this->assertTrue($event->isBothFee());
        $this->assertTrue($event->requiresStudentSelection());
        $this->assertSame('NPR 2,000 (Bulk) + NPR 500 / student', $event->formattedFeeLabel());
        $this->assertSame(2000.0, $event->calculateFeeForStudents(0));
        $this->assertSame(3500.0, $event->calculateFeeForStudents(3));

        $school = School::create([
            'name' => 'Hybrid Fee Academy',
            'email' => 'hybrid@school.edu',
            'password' => 'StrongPass1!',
            'is_active' => true,
            'status' => School::STATUS_APPROVED,
        ]);

        $s1 = Participant::create(['school_id' => $school->getKey(), 'name' => 'Student 1', 'grade' => 'Grade 8']);
        $s2 = Participant::create(['school_id' => $school->getKey(), 'name' => 'Student 2', 'grade' => 'Grade 9']);
        $s3 = Participant::create(['school_id' => $school->getKey(), 'name' => 'Student 3', 'grade' => 'Grade 10']);

        Filament::setCurrentPanel('school');
        Livewire::actingAs($school, 'school')
            ->test(SchoolExhibitions::class)
            ->assertSee('NPR 2,000 (Bulk) + NPR 500 / student')
            ->callAction('submitPayment', data: [
                'selected_student_ids' => [$s1->getKey(), $s2->getKey(), $s3->getKey()],
                'payment_method' => EventPayment::METHOD_BANK_TRANSFER,
                'amount' => 3500,
                'reference_number' => 'HYBRID-3500',
                'paid_at' => now()->toDateString(),
                'receipt_path' => UploadedFile::fake()->image('receipt.png'),
            ], arguments: [
                'eventId' => $event->getKey(),
            ])
            ->assertHasNoActionErrors();

        $payment = EventPayment::where('reference_number', 'HYBRID-3500')->firstOrFail();
        $this->assertSame(3, $payment->student_count);
        $this->assertSame(3500.0, (float) $payment->amount);
    }

    public function test_event_live_streams_and_gallery_render_and_broadcast_updates(): void
    {
        EventFacade::fake([EventMediaUpdated::class]);

        $event = Event::create([
            'title' => 'Live Broadcast Maths Expo',
            'status' => Event::STATUS_OPEN,
        ]);

        $stream = EventLiveStream::create([
            'event_id' => $event->getKey(),
            'title' => 'Main Stage Keynote',
            'platform' => EventLiveStream::PLATFORM_YOUTUBE,
            'stream_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_live' => true,
        ]);

        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0&modestbranding=1', $stream->resolvedEmbedUrl());

        $photoPath = UploadedFile::fake()->image('booth.png')->store('event-gallery', 'public');
        $media = EventMedia::create([
            'event_id' => $event->getKey(),
            'title' => 'Fractal Origami Booth',
            'caption' => 'Live student showcase',
            'media_type' => EventMedia::TYPE_IMAGE,
            'file_path' => $photoPath,
            'is_published' => true,
        ]);

        EventFacade::assertDispatched(EventMediaUpdated::class, function (EventMediaUpdated $e) use ($event): bool {
            return $e->eventId === $event->getKey();
        });

        $this->get("/events/{$event->slug}")
            ->assertOk()
            ->assertSee('Main Stage Keynote')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0&amp;modestbranding=1', false)
            ->assertSee('Fractal Origami Booth')
            ->assertSee('EventMediaUpdated');

        $this->getJson("/events/{$event->slug}/media-feed")
            ->assertOk()
            ->assertJsonPath('streamsCount', 1)
            ->assertJsonPath('mediaCount', 1);

        $media->delete();
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_event_logo_and_banner_rendering_and_media_cleanup(): void
    {
        Storage::fake('public');

        $event = Event::create([
            'title' => 'Himalayan Maths Expo',
            'slug' => 'himalayan-maths-expo',
            'status' => Event::STATUS_OPEN,
            'fee_type' => Event::FEE_BULK,
            'exhibitor_fee' => 0,
            'currency' => 'NPR',
        ]);

        // Defaults to Mount Everest fallback banner when no banner is uploaded
        $this->assertStringContainsString('images/everest-default-banner.jpg', $event->bannerUrl());
        $this->assertNull($event->logoUrl());

        $this->get("/events/{$event->slug}")
            ->assertOk()
            ->assertSee('images/everest-default-banner.jpg', false);

        $logoPath = UploadedFile::fake()->image('logo.png', 200, 200)->store('event-logos', 'public');
        $bannerPath = UploadedFile::fake()->image('banner.jpg', 1280, 720)->store('event-banners', 'public');

        $event->update([
            'logo_path' => $logoPath,
            'banner_path' => $bannerPath,
        ]);

        $this->get("/events/{$event->slug}")
            ->assertOk()
            ->assertSee($event->logoUrl(), false)
            ->assertSee($event->bannerUrl(), false)
            ->assertDontSee('images/everest-default-banner.jpg', false);

        $newLogoPath = UploadedFile::fake()->image('logo2.png', 200, 200)->store('event-logos', 'public');
        $event->update(['logo_path' => $newLogoPath]);
        Storage::disk('public')->assertMissing($logoPath);

        $event->delete();
        Storage::disk('public')->assertMissing($newLogoPath);
        Storage::disk('public')->assertMissing($bannerPath);
    }
}

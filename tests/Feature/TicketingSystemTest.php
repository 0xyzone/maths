<?php

namespace Tests\Feature;

use App\Filament\Pages\TicketScanner;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\RelationManagers\TicketOrdersRelationManager;
use App\Filament\Resources\Events\RelationManagers\TicketTypesRelationManager;
use App\Filament\Resources\TicketPackages\Pages\CreateTicketPackage;
use App\Models\Event;
use App\Models\PaymentMethod;
use App\Models\Ticket;
use App\Models\TicketOrder;
use App\Models\TicketType;
use App\Models\User;
use App\Notifications\TicketOrderStatusNotification;
use Database\Seeders\RoleAndAdminSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TicketingSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(RoleAndAdminSeeder::class);
    }

    public function test_public_event_pages_free_ticket_instant_issue_and_thermal_print(): void
    {
        $event = Event::create([
            'title' => 'Public Maths Expo',
            'theme' => 'Calculus & Art',
            'venue' => 'Main Hall',
            'starts_at' => now()->addDays(5),
            'status' => Event::STATUS_OPEN,
        ]);

        $freeTier = TicketType::create([
            'event_id' => $event->getKey(),
            'name' => 'Student Visitor Pass',
            'price' => 0,
            'currency' => 'NPR',
            'quantity_limit' => 100,
            'is_active' => true,
        ]);

        $this->get('/events')
            ->assertStatus(200)
            ->assertSee('Public Maths Expo');

        $this->get("/events/{$event->slug}")
            ->assertStatus(200)
            ->assertSee('Student Visitor Pass');

        $this->get("/events/{$event->slug}/tickets")
            ->assertStatus(200)
            ->assertSee('Book Tickets');

        $response = $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $freeTier->getKey(),
            'quantity' => 2,
            'buyer_name' => 'Visitor One',
            'buyer_phone' => '9800000001',
            'buyer_email' => 'visitor@example.com',
            'form_loaded_at' => now()->subSeconds(5)->timestamp,
        ]);

        $order = TicketOrder::where('buyer_name', 'Visitor One')->firstOrFail();
        $this->assertSame(TicketOrder::STATUS_VERIFIED, $order->status);
        $this->assertCount(2, $order->tickets);

        $response->assertRedirect(route('ticket-orders.show', ['orderCode' => $order->order_code]));

        $this->get("/ticket-orders/{$order->order_code}")
            ->assertStatus(200)
            ->assertSee($order->order_code)
            ->assertSee($order->tickets->first()->ticket_code);

        $ticket = $order->tickets->first();
        $this->get("/tickets/{$ticket->ticket_code}/print?width=58")
            ->assertStatus(200)
            ->assertSee($ticket->ticket_code)
            ->assertSee('<svg', false);
    }

    public function test_paid_ticket_order_admin_verification_and_security_qr_scanner(): void
    {
        $event = Event::create([
            'title' => 'VIP Maths Gala',
            'venue' => 'Grand Auditorium',
            'status' => Event::STATUS_OPEN,
        ]);

        $paidTier = TicketType::create([
            'event_id' => $event->getKey(),
            'name' => 'VIP Pass',
            'price' => 500,
            'currency' => 'NPR',
            'is_active' => true,
        ]);

        $method = PaymentMethod::create([
            'name' => 'Khalti Business',
            'type' => PaymentMethod::TYPE_QR_WALLET,
            'wallet_provider' => 'Khalti',
            'wallet_id' => '9800000000',
            'account_name' => 'Maths Expo',
            'is_active' => true,
        ]);
        $event->paymentMethods()->attach($method->getKey());

        $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $paidTier->getKey(),
            'quantity' => 1,
            'buyer_name' => 'Paid Visitor',
            'buyer_phone' => '9811111111',
            'payment_method_id' => $method->getKey(),
            'reference_number' => 'KHL-5544',
            'receipt' => UploadedFile::fake()->image('receipt.png'),
            'form_loaded_at' => now()->subSeconds(5)->timestamp,
        ])->assertRedirect();

        $order = TicketOrder::where('reference_number', 'KHL-5544')->firstOrFail();
        $this->assertSame(TicketOrder::STATUS_PENDING, $order->status);
        $this->assertCount(0, $order->tickets);

        $admin = User::where('email', 'admin@maths.local')->firstOrFail();
        Filament::setCurrentPanel('portal');

        Livewire::actingAs($admin, 'web')
            ->test(TicketOrdersRelationManager::class, [
                'ownerRecord' => $event,
                'pageClass' => EditEvent::class,
            ])
            ->callTableAction('verifyAndIssue', $order)
            ->assertHasNoTableActionErrors();

        $order->refresh();
        $this->assertSame(TicketOrder::STATUS_VERIFIED, $order->status);
        $this->assertCount(1, $order->tickets);

        $ticket = $order->tickets->first();

        // Security role user can access TicketScanner and scan QR token
        $securityUser = User::factory()->create();
        $securityUser->assignRole('security');

        $this->actingAs($securityUser, 'web')
            ->get('/portal/ticket-scanner')
            ->assertStatus(200)
            ->assertSee('Camera QR Scanner');

        // Security user cannot access Events management
        $this->actingAs($securityUser, 'web')
            ->get('/portal/events')
            ->assertStatus(403);

        // First scan -> valid & checked in
        Livewire::actingAs($securityUser, 'web')
            ->test(TicketScanner::class)
            ->call('verifyScan', $ticket->qr_token)
            ->assertSee('VALID ENTRY')
            ->assertSee('Paid Visitor');

        $this->assertSame(Ticket::STATUS_USED, $ticket->fresh()->status);

        // Second scan -> already checked in
        Livewire::actingAs($securityUser, 'web')
            ->test(TicketScanner::class)
            ->call('verifyScan', $ticket->ticket_code)
            ->assertSee('ALREADY CHECKED IN');

        // Unknown code -> invalid
        Livewire::actingAs($securityUser, 'web')
            ->test(TicketScanner::class)
            ->call('verifyScan', 'MTH-UNKNOWN')
            ->assertSee('INVALID TICKET');
    }

    public function test_admin_can_create_reusable_ticket_package_and_attach_during_event_creation(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        Filament::setCurrentPanel('portal');
        Livewire::actingAs($superAdmin, 'web')
            ->test(CreateTicketPackage::class)
            ->fillForm([
                'name' => 'VIP Mathematician Pass',
                'price' => 500,
                'currency' => 'NPR',
                'quantity_limit' => 50,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $package = TicketType::where('name', 'VIP Mathematician Pass')->firstOrFail();
        $this->assertNull($package->event_id);

        Livewire::actingAs($superAdmin, 'web')
            ->test(CreateEvent::class)
            ->fillForm([
                'title' => 'National Math Showcase',
                'status' => Event::STATUS_OPEN,
                'fee_type' => Event::FEE_BULK,
                'exhibitor_fee' => 0,
                'currency' => 'NPR',
                'ticketTypes' => [$package->getKey()],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::where('title', 'National Math Showcase')->firstOrFail();
        $this->assertTrue($event->ticketTypes()->whereKey($package->getKey())->exists());

        // Per-event pivot price override should apply to this event only
        $event->ticketTypes()->updateExistingPivot($package->getKey(), ['price' => 750, 'quantity_limit' => 25]);
        $attached = $event->ticketTypes()->whereKey($package->getKey())->firstOrFail();
        $this->assertSame(750.0, $attached->effectivePrice($event));
        $this->assertSame(25, $attached->effectiveQuantityLimit($event));
        $this->assertSame(500.0, (float) $package->fresh()->price);

        $this->get("/events/{$event->slug}")
            ->assertOk()
            ->assertSee('VIP Mathematician Pass')
            ->assertSee('NPR 750');
    }

    public function test_public_can_download_order_and_individual_ticket_pdfs(): void
    {
        $event = Event::create([
            'title' => 'PDF Pass Expo',
            'slug' => 'pdf-pass-expo',
            'status' => Event::STATUS_OPEN,
            'fee_type' => Event::FEE_BULK,
            'exhibitor_fee' => 0,
            'currency' => 'NPR',
        ]);

        $freeTier = TicketType::create([
            'event_id' => $event->getKey(),
            'name' => 'General Admission',
            'price' => 0,
            'currency' => 'NPR',
            'is_active' => true,
        ]);

        $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $freeTier->getKey(),
            'quantity' => 2,
            'buyer_name' => 'Ada Lovelace',
            'buyer_email' => 'ada@example.com',
            'buyer_phone' => '9800000001',
            'form_loaded_at' => now()->subSeconds(5)->timestamp,
        ])->assertRedirect();

        $order = TicketOrder::where('buyer_email', 'ada@example.com')->with('tickets')->firstOrFail();
        $ticket = $order->tickets->firstOrFail();

        $this->get(route('ticket-orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Download All Tickets (PDF)')
            ->assertSee('Download PDF Pass');

        $orderPdf = $this->get(route('ticket-orders.pdf', $order->order_code));
        $orderPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $orderPdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $orderPdf->getContent());

        $singlePdf = $this->get(route('tickets.pdf', $ticket->ticket_code));
        $singlePdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $singlePdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $singlePdf->getContent());
    }

    public function test_ticket_purchase_blocks_bots_and_enforces_remaining_cap(): void
    {
        $event = Event::create([
            'title' => 'Limited Cap Expo',
            'slug' => 'limited-cap-expo',
            'status' => Event::STATUS_OPEN,
            'fee_type' => Event::FEE_BULK,
            'exhibitor_fee' => 0,
            'currency' => 'NPR',
        ]);

        $tier = TicketType::create([
            'event_id' => $event->getKey(),
            'name' => 'Front Row',
            'price' => 0,
            'currency' => 'NPR',
            'quantity_limit' => 3,
            'is_active' => true,
        ]);

        // Honeypot filled -> blocked
        $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $tier->getKey(),
            'quantity' => 1,
            'buyer_name' => 'Bot Buyer',
            'buyer_phone' => '9800000099',
            'website_url' => 'https://spam.example.com',
            'form_loaded_at' => now()->subSeconds(10)->timestamp,
        ])->assertSessionHasErrors(['buyer_name']);

        // Too fast (< 3s) -> blocked
        $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $tier->getKey(),
            'quantity' => 1,
            'buyer_name' => 'Fast Bot',
            'buyer_phone' => '9800000098',
            'form_loaded_at' => now()->timestamp,
        ])->assertSessionHasErrors(['buyer_name']);

        // Exceeding remaining quantity -> blocked
        $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $tier->getKey(),
            'quantity' => 5,
            'buyer_name' => 'Over Buyer',
            'buyer_phone' => '9800000097',
            'form_loaded_at' => now()->subSeconds(5)->timestamp,
        ])->assertSessionHasErrors(['quantity']);

        $this->assertSame(0, TicketOrder::where('event_id', $event->getKey())->count());
    }

    public function test_admin_can_override_ticket_package_price_and_cap_in_event_relation_manager(): void
    {
        $superAdmin = User::where('email', 'admin@maths.local')->firstOrFail();

        $event = Event::create([
            'title' => 'Override Expo',
            'slug' => 'override-expo',
            'status' => Event::STATUS_OPEN,
            'fee_type' => Event::FEE_BULK,
            'exhibitor_fee' => 0,
            'currency' => 'NPR',
        ]);

        $package = TicketType::create([
            'name' => 'Standard Pass',
            'price' => 300,
            'currency' => 'NPR',
            'quantity_limit' => 100,
            'is_active' => true,
        ]);

        $event->ticketTypes()->attach($package->getKey());

        Filament::setCurrentPanel('portal');

        Livewire::actingAs($superAdmin, 'web')
            ->test(TicketTypesRelationManager::class, [
                'ownerRecord' => $event,
                'pageClass' => EditEvent::class,
            ])
            ->callTableAction('edit', $package, data: [
                'pivot_price' => 650,
                'pivot_quantity_limit' => 15,
            ])
            ->assertHasNoTableActionErrors();

        $attached = $event->ticketTypes()->whereKey($package->getKey())->firstOrFail();
        $this->assertSame(650.0, $attached->effectivePrice($event));
        $this->assertSame(15, $attached->effectiveQuantityLimit($event));
        $this->assertSame(15, $attached->availableQuantity($event->getKey()));

        // Global package defaults remain untouched
        $this->assertSame(300.0, (float) $package->fresh()->price);
        $this->assertSame(100, $package->fresh()->quantity_limit);
    }

    public function test_public_can_track_tickets_by_order_code_or_email_with_phone_and_receives_email_notifications(): void
    {
        Notification::fake();

        $event = Event::create([
            'title' => 'Tracked Expo',
            'slug' => 'tracked-expo',
            'status' => Event::STATUS_OPEN,
            'fee_type' => Event::FEE_BULK,
            'exhibitor_fee' => 0,
            'currency' => 'NPR',
        ]);

        $freeTier = TicketType::create([
            'event_id' => $event->getKey(),
            'name' => 'Free Pass',
            'price' => 0,
            'currency' => 'NPR',
            'is_active' => true,
        ]);

        $this->post("/events/{$event->slug}/tickets", [
            'ticket_type_id' => $freeTier->getKey(),
            'quantity' => 1,
            'buyer_name' => 'Grace Hopper',
            'buyer_email' => 'grace@example.com',
            'buyer_phone' => '+977 980-111-2233',
            'form_loaded_at' => now()->subSeconds(5)->timestamp,
        ])->assertRedirect();

        $order = TicketOrder::where('buyer_email', 'grace@example.com')->firstOrFail();

        Notification::assertSentOnDemand(
            TicketOrderStatusNotification::class,
            fn ($notification, $channels, $notifiable) => ($notifiable->routes['mail'] ?? null) === 'grace@example.com'
        );

        $this->get(route('tickets.track'))
            ->assertOk()
            ->assertSee('Track Tickets');

        // Order Code + normalized phone -> direct redirect
        $this->post(route('tickets.track.lookup'), [
            'order_code' => $order->order_code,
            'phone' => '9779801112233',
        ])->assertRedirect(route('ticket-orders.show', ['orderCode' => $order->order_code]));

        // Email + phone -> lists order
        $this->post(route('tickets.track.lookup'), [
            'email' => 'grace@example.com',
            'phone' => '9779801112233',
        ])
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Tracked Expo');

        // Wrong phone -> no matches
        $this->post(route('tickets.track.lookup'), [
            'order_code' => $order->order_code,
            'phone' => '9999999999',
        ])
            ->assertOk()
            ->assertSee('Matching Orders (0)');
    }
}

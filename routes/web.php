<?php

use App\Console\Commands\DeployMaintenanceCommand;
use App\Http\Controllers\PublicEventsController;
use App\Http\Controllers\UnifiedLoginController;
use App\Models\School;
use App\Services\PanelNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UnifiedLoginController::class, 'show'])->name('login');
Route::post('/login', [UnifiedLoginController::class, 'authenticate'])
    ->middleware('throttle:10,1')
    ->name('login.submit');

Route::get('/portal/logout', function (Request $request) {
    if (Auth::guard('web')->check()) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return redirect()->route('login');
});

Route::get('/school/logout', function (Request $request) {
    if (Auth::guard('school')->check()) {
        Auth::guard('school')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return redirect()->route('login');
});

Route::get('/changelog', function () {
    return view('changelog');
})->name('changelog');

Route::get('/events', [PublicEventsController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [PublicEventsController::class, 'show'])->name('events.show');
Route::get('/events/{event:slug}/media-feed', [PublicEventsController::class, 'mediaFeed'])->name('events.media-feed');
Route::get('/events/{event:slug}/tickets', [PublicEventsController::class, 'checkout'])->name('events.checkout');
Route::post('/events/{event:slug}/tickets', [PublicEventsController::class, 'purchase'])
    ->middleware('throttle:15,1')
    ->name('events.purchase');
Route::get('/tickets/track', [PublicEventsController::class, 'trackForm'])->name('tickets.track');
Route::post('/tickets/track', [PublicEventsController::class, 'trackLookup'])
    ->middleware('throttle:15,1')
    ->name('tickets.track.lookup');
Route::get('/ticket-orders/{orderCode}', [PublicEventsController::class, 'showOrder'])->name('ticket-orders.show');
Route::get('/ticket-orders/{orderCode}/print', [PublicEventsController::class, 'printOrder'])->name('ticket-orders.print');
Route::get('/ticket-orders/{orderCode}/pdf', [PublicEventsController::class, 'downloadOrderPdf'])->name('ticket-orders.pdf');
Route::get('/tickets/{ticketCode}/print', [PublicEventsController::class, 'printTicket'])->name('tickets.print');
Route::get('/tickets/{ticketCode}/pdf', [PublicEventsController::class, 'downloadTicketPdf'])->name('tickets.pdf');

Route::get('/school/verify-email/{id}/{hash}', function (int $id, string $hash) {
    $school = School::findOrFail($id);

    abort_unless(hash_equals(sha1((string) $school->email), $hash), 403);

    if ($school->email_verified_at === null) {
        $school->forceFill([
            'email_verified_at' => now(),
            'status' => $school->status === School::STATUS_PENDING_VERIFICATION
                ? School::STATUS_PENDING_APPROVAL
                : $school->status,
        ])->save();

        PanelNotificationService::schoolVerifiedEmail($school);
    }

    return view('school-verified', ['school' => $school]);
})->middleware('signed')->name('school.verify-email');

Route::get('/deploy-maintenance-status', function () {
    $flagPath = DeployMaintenanceCommand::flagPath();
    if (! file_exists($flagPath)) {
        return response()->json(['active' => false]);
    }

    $payload = json_decode((string) @file_get_contents($flagPath), true);

    return response()->json([
        'active' => is_array($payload) && ! empty($payload['active']),
        'message' => $payload['message'] ?? null,
    ]);
})->name('deploy-maintenance-status');

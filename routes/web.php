<?php

use App\Console\Commands\DeployMaintenanceCommand;
use App\Http\Controllers\UnifiedLoginController;
use App\Models\School;
use App\Services\PanelNotificationService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UnifiedLoginController::class, 'show'])->name('login');
Route::post('/login', [UnifiedLoginController::class, 'authenticate'])
    ->middleware('throttle:10,1')
    ->name('login.submit');

Route::get('/changelog', function () {
    return view('changelog');
})->name('changelog');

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

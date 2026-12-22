<?php

use App\Console\Commands\DeployMaintenanceCommand;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/changelog', function () {
    return view('changelog');
})->name('changelog');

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

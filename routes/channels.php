<?php

use App\Models\School;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id): bool {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('school.{schoolId}', function ($user, int $schoolId): bool {
    return $user instanceof School && (int) $user->getKey() === $schoolId;
}, ['guards' => ['school']]);

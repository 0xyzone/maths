<?php

use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id): bool {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('portal.notifications', function ($user): bool {
    return $user instanceof User && $user->hasAnyRole(['super_admin', 'admin']);
}, ['guards' => ['web']]);

Broadcast::channel('school.{schoolId}', function ($user, int $schoolId): bool {
    return $user instanceof School && (int) $user->getKey() === $schoolId;
}, ['guards' => ['school']]);

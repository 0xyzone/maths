<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Participant;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ParticipantPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('View:School') || $authUser->can('ManageParticipants:School');
    }

    public function view(AuthUser $authUser, Participant $participant): bool
    {
        return $authUser->can('View:School') || $authUser->can('ManageParticipants:School');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('ManageParticipants:School');
    }

    public function update(AuthUser $authUser, Participant $participant): bool
    {
        return $authUser->can('ManageParticipants:School');
    }

    public function delete(AuthUser $authUser, Participant $participant): bool
    {
        return $authUser->can('ManageParticipants:School');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ManageParticipants:School');
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Participant;
use App\Models\School;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ParticipantPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        if ($authUser instanceof School) {
            return $authUser->is_active && $authUser->status === School::STATUS_APPROVED;
        }

        return $authUser->can('View:School') || $authUser->can('ManageParticipants:School');
    }

    public function view(AuthUser $authUser, Participant $participant): bool
    {
        if ($authUser instanceof School) {
            return (int) $participant->school_id === (int) $authUser->getKey();
        }

        return $authUser->can('View:School') || $authUser->can('ManageParticipants:School');
    }

    public function create(AuthUser $authUser): bool
    {
        if ($authUser instanceof School) {
            return $authUser->canManageParticipants() && ! $authUser->hasReachedParticipantLimit();
        }

        return $authUser->can('ManageParticipants:School');
    }

    public function update(AuthUser $authUser, Participant $participant): bool
    {
        if ($authUser instanceof School) {
            return $authUser->canManageParticipants()
                && (int) $participant->school_id === (int) $authUser->getKey();
        }

        return $authUser->can('ManageParticipants:School');
    }

    public function delete(AuthUser $authUser, Participant $participant): bool
    {
        if ($authUser instanceof School) {
            return $authUser->canManageParticipants()
                && (int) $participant->school_id === (int) $authUser->getKey();
        }

        return $authUser->can('ManageParticipants:School');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        if ($authUser instanceof School) {
            return false;
        }

        return $authUser->can('ManageParticipants:School');
    }
}

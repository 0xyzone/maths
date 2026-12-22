<?php

namespace App\Filament\School\Resources\ParticipantResource\Pages;

use App\Filament\School\Resources\ParticipantResource;
use App\Models\School;
use Filament\Resources\Pages\CreateRecord;

class CreateParticipant extends CreateRecord
{
    protected static string $resource = ParticipantResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        /** @var School $school */
        $school = auth('school')->user();
        abort_unless($school->canManageParticipants() && ! $school->hasReachedParticipantLimit(), 403);

        $data['school_id'] = $school->getKey();

        return $data;
    }
}

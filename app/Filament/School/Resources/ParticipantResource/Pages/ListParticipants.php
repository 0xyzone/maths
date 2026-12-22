<?php

namespace App\Filament\School\Resources\ParticipantResource\Pages;

use App\Filament\School\Resources\ParticipantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\On;

class ListParticipants extends ListRecords
{
    protected static string $resource = ParticipantResource::class;

    #[On('school-data-updated')]
    public function refreshOnBroadcast(): void
    {
        // Triggers Livewire table re-render without full page reload
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

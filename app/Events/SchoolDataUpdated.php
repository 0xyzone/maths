<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SchoolDataUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public int $schoolId,
        public string $type = 'school',
    ) {}

    public static function dispatchSafely(?int $schoolId, string $type = 'school'): void
    {
        if ($schoolId === null || $schoolId <= 0) {
            return;
        }

        try {
            broadcast(new static($schoolId, $type));
        } catch (\Throwable) {
            // Keep model saves resilient if Reverb is offline
        }
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("school.{$this->schoolId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'SchoolDataUpdated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'school_id' => $this->schoolId,
            'type' => $this->type,
        ];
    }
}

<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EventMediaUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public int $eventId,
        public string $section = 'all',
    ) {}

    public static function dispatchSafely(?int $eventId, string $section = 'all'): void
    {
        if ($eventId === null || $eventId <= 0) {
            return;
        }

        try {
            broadcast(new static($eventId, $section));
        } catch (\Throwable) {
            // Keep admin saves resilient if Reverb is offline
        }
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("event.{$this->eventId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'EventMediaUpdated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'event_id' => $this->eventId,
            'section' => $this->section,
            'updated_at' => now()->toIso8601String(),
        ];
    }
}

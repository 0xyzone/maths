<?php

namespace App\Events;

use App\Models\Event;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketAvailabilityUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * @param  array<int|string, array{available: int|null, on_sale: bool}>  $tiers
     */
    public function __construct(
        public int $eventId,
        public array $tiers,
    ) {}

    public static function dispatchSafely(?int $eventId): void
    {
        if ($eventId === null || $eventId <= 0) {
            return;
        }

        try {
            $event = Event::query()
                ->with(['ticketTypes' => fn ($q) => $q->where('is_active', true)])
                ->find($eventId);

            if (! $event) {
                return;
            }

            $tiers = $event->ticketTypes->mapWithKeys(fn ($tier) => [
                $tier->getKey() => [
                    'available' => $tier->availableQuantity($event->getKey()),
                    'on_sale' => $tier->isOnSale($event->getKey()),
                ],
            ])->all();

            broadcast(new static($event->getKey(), $tiers));
        } catch (\Throwable) {
            // Keep ticket operations resilient if Reverb is offline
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
        return 'TicketAvailabilityUpdated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'event_id' => $this->eventId,
            'tiers' => $this->tiers,
        ];
    }
}

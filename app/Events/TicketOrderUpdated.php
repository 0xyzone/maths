<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketOrderUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public string $orderCode,
        public string $status,
    ) {}

    public static function dispatchSafely(?string $orderCode, string $status): void
    {
        if (blank($orderCode)) {
            return;
        }

        try {
            broadcast(new static($orderCode, $status));
        } catch (\Throwable) {
            // Keep order updates resilient if Reverb is offline
        }
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("ticket-order.{$this->orderCode}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'TicketOrderUpdated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'order_code' => $this->orderCode,
            'status' => $this->status,
        ];
    }
}

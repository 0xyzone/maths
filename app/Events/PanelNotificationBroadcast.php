<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PanelNotificationBroadcast implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public string $channelName,
        public string $title,
        public string $body,
        public string $status = 'info',
        public ?string $url = null,
    ) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel($this->channelName),
        ];
    }

    public function broadcastAs(): string
    {
        return 'PanelNotification';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'status' => $this->status,
            'url' => $this->url,
        ];
    }

    public static function dispatchSafely(
        string $channelName,
        string $title,
        string $body,
        string $status = 'info',
        ?string $url = null,
    ): void {
        try {
            event(new self($channelName, $title, $body, $status, $url));
        } catch (\Throwable) {
            // Keep database notifications resilient when Reverb is offline.
        }
    }
}
